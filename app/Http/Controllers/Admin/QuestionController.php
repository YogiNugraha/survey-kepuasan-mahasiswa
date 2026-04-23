<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Question;
use App\Models\QuestionSegment;
use App\Models\QuestionTarget;
use App\Models\QuestionOption;
use App\Models\StudyProgram;
use App\Imports\QuestionsImport;
use Maatwebsite\Excel\Facades\Excel;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $segmentId = $request->query('segment_id');
        $segment = QuestionSegment::findOrFail($segmentId);
        $questions = Question::where('segment_id', $segmentId)
            ->with(['options', 'targets.studyProgram'])
            ->orderBy('order', 'asc')->get();

        return view('admin.questions.index', compact('segment', 'questions'));
    }

    public function create(Request $request)
    {
        $segmentId = $request->query('segment_id');
        $segment = QuestionSegment::findOrFail($segmentId);
        $studyPrograms = StudyProgram::with('faculty')->get();
        return view('admin.questions.create', compact('segment', 'studyPrograms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'segment_id' => 'required|exists:question_segments,id',
            'question_text' => 'required',
            'type' => 'required|in:radio,checkbox,select,text,textarea,number,email,date',
            'order' => 'required|integer',
            'is_required' => 'required|boolean',
            'help_text' => 'nullable|string',
            'placeholder' => 'nullable|string',
        ]);

        $question = Question::create($request->only('segment_id', 'question_text', 'type', 'order', 'is_required', 'help_text', 'placeholder'));

        // Handle Targets
        if ($request->has('target_study_programs') && is_array($request->target_study_programs)) {
            foreach ($request->target_study_programs as $spId) {
                QuestionTarget::create([
                    'question_id' => $question->id,
                    'study_program_id' => $spId
                ]);
            }
        }

        // Handle Options (If type is radio, checkbox, or select)
        if (in_array($request->type, ['radio', 'checkbox', 'select']) && $request->has('options')) {
            foreach ($request->options as $index => $optText) {
                if (!empty($optText)) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $optText,
                        'value' => $request->option_values[$index] ?? null,
                        'order' => $index + 1
                    ]);
                }
            }
        }

        return redirect()->route('admin.questions.index', ['segment_id' => $request->segment_id])->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function edit(Question $question)
    {
        $segment = $question->segment;
        $studyPrograms = StudyProgram::with('faculty')->get();
        // Pluck target study programs
        $selectedTargets = $question->targets()->pluck('study_program_id')->toArray();
        return view('admin.questions.edit', compact('question', 'segment', 'studyPrograms', 'selectedTargets'));
    }

    public function update(Request $request, Question $question)
    {
        $request->validate([
            'question_text' => 'required',
            'type' => 'required|in:radio,checkbox,select,text,textarea,number,email,date',
            'order' => 'required|integer',
            'is_required' => 'required|boolean',
            'help_text' => 'nullable|string',
            'placeholder' => 'nullable|string',
        ]);

        $question->update($request->only('question_text', 'type', 'order', 'is_required', 'help_text', 'placeholder'));

        // Sync Targets
        $question->targets()->delete();
        if ($request->has('target_study_programs') && is_array($request->target_study_programs)) {
            foreach ($request->target_study_programs as $spId) {
                QuestionTarget::create([
                    'question_id' => $question->id,
                    'study_program_id' => $spId
                ]);
            }
        }

        // Update Options
        if (in_array($request->type, ['radio', 'checkbox', 'select'])) {
            $question->options()->delete();
            if ($request->has('options')) {
                foreach ($request->options as $index => $optText) {
                    if (!empty($optText)) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optText,
                            'value' => $request->option_values[$index] ?? null,
                            'order' => $index + 1
                        ]);
                    }
                }
            }
        } else {
            // untuk text, textarea, number, email, date
            $question->options()->delete();
        }

        return redirect()->route('admin.questions.index', ['segment_id' => $question->segment_id])->with('success', 'Pertanyaan berhasil diupdate.');
    }

    public function destroy(Question $question)
    {
        $segmentId = $question->segment_id;
        $question->delete();
        return redirect()->route('admin.questions.index', ['segment_id' => $segmentId])->with('success', 'Pertanyaan berhasil dihapus.');
    }

    // ========================
    // IMPORT FROM EXCEL
    // ========================

    public function import(Request $request, QuestionSegment $segment)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel_file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'excel_file.mimes'    => 'File harus berformat .xlsx, .xls, atau .csv.',
            'excel_file.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        try {
            Excel::import(new QuestionsImport($segment->id), $request->file('excel_file'));
            return redirect()
                ->route('admin.questions.index', ['segment_id' => $segment->id])
                ->with('success', 'Pertanyaan berhasil diimport dari Excel.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $messages = [];
            foreach ($failures as $failure) {
                $messages[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return redirect()
                ->route('admin.questions.index', ['segment_id' => $segment->id])
                ->with('error', 'Gagal import: ' . implode(' | ', $messages));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.questions.index', ['segment_id' => $segment->id])
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
