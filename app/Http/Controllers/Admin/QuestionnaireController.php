<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Questionnaire;
use App\Imports\ResponsesImport;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class QuestionnaireController extends Controller
{
    public function index()
    {
        $questionnaires = Questionnaire::orderBy('created_at', 'desc')->get();
        return view('admin.questionnaires.index', compact('questionnaires'));
    }

    public function create()
    {
        return view('admin.questionnaires.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_published' => 'boolean'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title) . '-' . time(); // ensure unique
        $data['is_published'] = $request->has('is_published');

        Questionnaire::create($data);

        return redirect()->route('admin.questionnaires.index')->with('success', 'Paket Survey berhasil ditambahkan.');
    }

    public function edit(Questionnaire $questionnaire)
    {
        return view('admin.questionnaires.edit', compact('questionnaire'));
    }

    public function update(Request $request, Questionnaire $questionnaire)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_published' => 'boolean'
        ]);

        $data = $request->all();
        $data['is_published'] = $request->has('is_published');
        // We might not want to update slug to preserve old links, but for now we keep it stable.

        $questionnaire->update($data);

        return redirect()->route('admin.questionnaires.index')->with('success', 'Paket Survey berhasil diperbarui.');
    }

    public function destroy(Questionnaire $questionnaire)
    {
        $questionnaire->delete();
        return redirect()->route('admin.questionnaires.index')->with('success', 'Paket Survey berhasil dihapus.');
    }

    /**
     * Duplikasi segmen + pertanyaan + opsi + target dari paket sumber ke paket ini.
     */
    public function copyFrom(\Illuminate\Http\Request $request, Questionnaire $questionnaire)
    {
        $request->validate([
            'source_id' => 'required|exists:questionnaires,id|different:' . $questionnaire->id,
        ], [
            'source_id.required'  => 'Pilih paket sumber terlebih dahulu.',
            'source_id.different' => 'Paket sumber tidak boleh sama dengan paket tujuan.',
        ]);

        // Tolak jika paket tujuan sudah ada pertanyaan
        if ($questionnaire->segments()->count() > 0) {
            return back()->with('error', 'Paket tujuan sudah memiliki segmen/pertanyaan. Hapus dulu sebelum menduplikasi.');
        }

        $source = Questionnaire::with(['segments.questions.options', 'segments.questions.targets'])->findOrFail($request->source_id);

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($source, $questionnaire) {
                foreach ($source->segments as $seg) {
                    $newSeg = \App\Models\QuestionSegment::create([
                        'questionnaire_id' => $questionnaire->id,
                        'name'             => $seg->name,
                        'description'      => $seg->description,
                        'order'            => $seg->order,
                    ]);

                    foreach ($seg->questions as $q) {
                        $newQ = \App\Models\Question::create([
                            'segment_id'    => $newSeg->id,
                            'question_text' => $q->question_text,
                            'help_text'     => $q->help_text,
                            'placeholder'   => $q->placeholder,
                            'type'          => $q->type,
                            'is_required'   => $q->is_required,
                            'order'         => $q->order,
                        ]);

                        foreach ($q->options as $opt) {
                            \App\Models\QuestionOption::create([
                                'question_id' => $newQ->id,
                                'option_text' => $opt->option_text,
                                'value'       => $opt->value,
                                'order'       => $opt->order,
                            ]);
                        }

                        foreach ($q->targets as $target) {
                            \App\Models\QuestionTarget::create([
                                'question_id'      => $newQ->id,
                                'study_program_id' => $target->study_program_id,
                            ]);
                        }
                    }
                }
            });

            $total = $source->segments->flatMap->questions->count();
            return redirect()->route('admin.questionnaires.index')
                ->with('success', "Berhasil menduplikasi {$total} pertanyaan dari paket \"{$source->title}\" ke \"{$questionnaire->title}\".");

        } catch (\Exception $e) {
            return redirect()->route('admin.questionnaires.index')
                ->with('error', 'Gagal duplikasi: ' . $e->getMessage());
        }
    }

    public function report(Request $request, Questionnaire $questionnaire)
    {
        // ---- Filter ----
        $filterProdi    = $request->input('prodi');
        $filterFakultas = $request->input('fakultas');

        $responsesQuery = $questionnaire->responses();
        if ($filterProdi) {
            $responsesQuery->where('study_program_code', $filterProdi);
        }
        if ($filterFakultas) {
            $responsesQuery->where('faculty_code', $filterFakultas);
        }

        $totalResponses = (clone $responsesQuery)->count();
        $filteredIds    = (clone $responsesQuery)->pluck('id');

        // ---- Rekap per Prodi ----
        $prodiStats = $questionnaire->responses()
            ->select('study_program_code', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('study_program_code')
            ->get();

        $prodiCodes = $prodiStats->pluck('study_program_code');
        $prodis     = \App\Models\StudyProgram::whereIn('code', $prodiCodes)
            ->with('faculty')->get()->keyBy('code');

        // ---- Rekap per Fakultas (untuk filter dropdown) ----
        $faktStats = $questionnaire->responses()
            ->select('faculty_code', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('faculty_code')->get();
        $fakulties = \App\Models\Faculty::whereIn('code', $faktStats->pluck('faculty_code'))->get()->keyBy('code');

        // ---- Load Segments + Questions ----
        $questionnaire->load(['segments.questions.options']);

        // ---- Answers (sudah difilter) ----
        $answers = \App\Models\Answer::whereIn('response_id', $filteredIds)->get();
        $groupedAnswers = $answers->groupBy('question_id');

        // ---- Rata-rata skor per pertanyaan (hanya angka) ----
        $avgScores = $groupedAnswers->map(function ($ans) {
            $nums = $ans->filter(fn($a) => is_numeric(trim($a->answer_text)));
            return $nums->count() > 0
                ? round($nums->avg(fn($a) => (float) trim($a->answer_text)), 2)
                : null;
        });

        // ---- Semua prodi (untuk dropdown filter) ----
        $allProdis = \App\Models\StudyProgram::orderBy('name')->get();

        return view('admin.questionnaires.report', compact(
            'questionnaire',
            'totalResponses',
            'prodiStats',
            'prodis',
            'groupedAnswers',
            'avgScores',
            'allProdis',
            'fakulties',
            'filterProdi',
            'filterFakultas',
            'faktStats'
        ));
    }

    public function export(Questionnaire $questionnaire)
    {
        $responses = $questionnaire->responses()->with('answers.question')->get();

        $fileName = 'rekap_survey_' . $questionnaire->slug . '_' . date('Ymd_His') . '.csv';
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = ['ID Responden', 'Tanggal Submit', 'Fakultas', 'Program Studi', 'Tahun Akademik', 'Semester'];

        // Ambil semua pertanyaan yang ada sebagai Header CSV
        $questions = \App\Models\Question::whereHas('segment', function ($q) use ($questionnaire) {
            $q->where('questionnaire_id', $questionnaire->id);
        })->orderBy('segment_id', 'asc')->orderBy('order', 'asc')->get();

        foreach ($questions as $q) {
            $columns[] = 'Q: ' . $q->question_text;
        }

        $callback = function () use ($responses, $columns, $questions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($responses as $resp) {
                $row['ID Responden'] = $resp->id;
                $row['Tanggal Submit'] = $resp->created_at->format('Y-m-d H:i:s');
                $row['Fakultas'] = $resp->faculty_code;
                $row['Program Studi'] = $resp->study_program_code;
                $row['Tahun Akademik'] = $resp->academic_year;
                $row['Semester'] = $resp->semester;

                // Mengisi jawaban
                $respAnswers = $resp->answers->keyBy('question_id');
                foreach ($questions as $q) {
                    $ans = $respAnswers->get($q->id);
                    $row['Q: ' . $q->question_text] = $ans ? $ans->answer_text : '-';
                }

                fputcsv($file, array_values($row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ========================
    // IMPORT RESPONSES FROM EXCEL
    // ========================

    public function importResponses(Request $request, Questionnaire $questionnaire)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ], [
            'excel_file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'excel_file.mimes'    => 'File harus berformat .xlsx, .xls, atau .csv.',
            'excel_file.max'      => 'Ukuran file maksimal 20MB.',
        ]);

        try {
            $import = new ResponsesImport($questionnaire->id);
            Excel::import($import, $request->file('excel_file'));

            $msg = "Berhasil mengimport {$import->imported} responden.";
            if ($import->skipped > 0) {
                $msg .= " {$import->skipped} baris dilewati (duplikat atau kosong).";
            }
            if (!empty($import->warnings)) {
                $msg .= ' Peringatan: ' . implode(' | ', array_slice($import->warnings, 0, 5));
                if (count($import->warnings) > 5) {
                    $msg .= ' ... dan ' . (count($import->warnings) - 5) . ' peringatan lainnya.';
                }
            }

            return redirect()
                ->route('admin.questionnaires.index')
                ->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.questionnaires.index')
                ->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }
}
