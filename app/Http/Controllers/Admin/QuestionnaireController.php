<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Questionnaire;
use Illuminate\Support\Str;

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

    public function report(Questionnaire $questionnaire)
    {
        $totalResponses = $questionnaire->responses()->count();

        // Rekapitulasi per Prodi
        $prodiStats = $questionnaire->responses()
            ->select('study_program_code', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('study_program_code')
            ->get();

        // Ambil data nama prodinya
        $prodiCodes = $prodiStats->pluck('study_program_code');
        $prodis = \App\Models\StudyProgram::whereIn('code', $prodiCodes)->get()->keyBy('code');

        // Rekapitulasi per soal pilihan ganda / checkbox / select
        // kita butuh segments beserta questions
        $questionnaire->load(['segments.questions.options']);

        // Ambil semua answers untuk questionnaire ini
        $answers = \App\Models\Answer::whereHas('response', function ($q) use ($questionnaire) {
            $q->where('questionnaire_id', $questionnaire->id);
        })->get();

        // Mengelompokkan answers berdasarkan question_id
        $groupedAnswers = $answers->groupBy('question_id');

        return view('admin.questionnaires.report', compact('questionnaire', 'totalResponses', 'prodiStats', 'prodis', 'groupedAnswers'));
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
}
