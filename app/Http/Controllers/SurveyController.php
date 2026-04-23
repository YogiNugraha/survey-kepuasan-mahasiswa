<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\Response;
use Illuminate\Support\Str;

class SurveyController extends Controller
{
    public function show($slug)
    {
        $questionnaire = Questionnaire::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $faculties = Faculty::orderBy('name', 'asc')->get();

        return view('survey.show', compact('questionnaire', 'faculties'));
    }

    public function getProdiByFaculty(Request $request)
    {
        $facultyCode = $request->query('faculty_code');
        $faculty = Faculty::where('code', $facultyCode)->first();

        if (!$faculty) {
            return response()->json([]);
        }

        $studyPrograms = StudyProgram::where('faculty_id', $faculty->id)
            ->orderBy('name', 'asc')
            ->get(['code', 'name']);

        return response()->json($studyPrograms);
    }

    public function start(Request $request, $slug)
    {
        $request->validate([
            'faculty_code' => 'required',
            'study_program_code' => 'required',
            'academic_year' => 'required',
            'semester' => 'required',
        ]);

        $questionnaire = Questionnaire::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Generate unik session id
        $sessionId = (string) Str::uuid();

        // Buat record session response
        $response = Response::create([
            'questionnaire_id' => $questionnaire->id,
            'session_id' => $sessionId,
            'faculty_code' => $request->faculty_code,
            'study_program_code' => $request->study_program_code,
            'academic_year' => $request->academic_year,
            'semester' => $request->semester,
        ]);

        // Simpan session id di PHP session agar user bisa lanjut ke form wizard
        session(['survey_session_id' => $sessionId]);

        return redirect()->route('survey.wizard', $slug);
    }

    public function wizard($slug)
    {
        $sessionId = session('survey_session_id');

        if (!$sessionId) {
            return redirect()->route('survey.show', $slug)->withErrors(['Silakan isi identitas fakultas dan prodi terlebih dahulu.']);
        }

        $questionnaire = Questionnaire::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $response = Response::where('session_id', $sessionId)
            ->where('questionnaire_id', $questionnaire->id)
            ->first();

        if (!$response) {
            return redirect()->route('survey.show', $slug)->withErrors(['Sesi tidak valid, silakan ulangi.']);
        }

        return view('survey.wizard', compact('questionnaire', 'response'));
    }

    public function getQuestions(Request $request, $slug)
    {
        try {
            $sessionId = session('survey_session_id');
            if (!$sessionId) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $questionnaire = Questionnaire::where('slug', $slug)
                ->where('is_published', true)
                ->with(['segments' => function ($q) {
                    $q->orderBy('order', 'asc');
                }, 'segments.questions' => function ($q) {
                    $q->orderBy('order', 'asc');
                }, 'segments.questions.options' => function ($q) {
                    $q->orderBy('order', 'asc');
                }, 'segments.questions.targets'])
                ->firstOrFail();

            $response = Response::where('session_id', $sessionId)
                ->where('questionnaire_id', $questionnaire->id)
                ->first();

            if (!$response) {
                return response()->json(['error' => 'Invalid session'], 401);
            }

            $prodiCode = $response->study_program_code;
            $prodi = StudyProgram::where('code', $prodiCode)->first();
            $prodiId = $prodi ? $prodi->id : null;

            $formattedSegments = [];

            foreach ($questionnaire->segments as $segment) {
                $filteredQuestions = [];
                foreach ($segment->questions as $question) {
                    // Konsep filtering: 
                    // Jika targets kosong -> Untuk semua prodi
                    // Jika ada targets -> Cek apakah prodi user termasuk di dalamnya
                    if ($question->targets->count() == 0 || ($prodiId && $question->targets->contains('study_program_id', $prodiId))) {
                        $filteredQuestions[] = [
                            'id' => $question->id,
                            'question_text' => $question->question_text,
                            'help_text' => $question->help_text,
                            'placeholder' => $question->placeholder,
                            'type' => $question->type,
                            'is_required' => $question->is_required,
                            'options' => $question->options->map(function ($opt) {
                                return [
                                    'id' => $opt->id,
                                    'text' => $opt->option_text,
                                    'value' => $opt->value
                                ];
                            })->toArray()
                        ];
                    }
                }

                // Hanya masukkan segmen jika ada pertanyaannya
                if (count($filteredQuestions) > 0) {
                    $formattedSegments[] = [
                        'id' => $segment->id,
                        'name' => $segment->name,
                        'description' => $segment->description,
                        'questions' => $filteredQuestions
                    ];
                }
            }

            return response()->json([
                'segments' => $formattedSegments
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Wizard API Error: ' . $e->getMessage() . ' Line: ' . $e->getLine());
            return response()->json([
                'error' => 'Server Error: ' . $e->getMessage() . ' at line ' . $e->getLine()
            ], 500);
        }
    }

    public function submit(Request $request, $slug)
    {
        $sessionId = session('survey_session_id');
        if (!$sessionId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized / Session Expired'], 401);
        }

        $questionnaire = Questionnaire::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $response = Response::where('session_id', $sessionId)
            ->where('questionnaire_id', $questionnaire->id)
            ->first();

        if (!$response) {
            return response()->json(['success' => false, 'message' => 'Invalid session'], 401);
        }

        // Simpan jawaban
        $answersData = $request->input('answers');
        if (is_array($answersData)) {
            foreach ($answersData as $questionId => $answer) {
                // Handle multiple choices (checkbox)
                if (is_array($answer)) {
                    $answer = implode(', ', $answer);
                }

                \App\Models\Answer::updateOrCreate(
                    [
                        'response_id' => $response->id,
                        'question_id' => $questionId
                    ],
                    [
                        'answer_text' => $answer
                    ]
                );
            }
        }

        // Hapus session survey agar responden tidak bisa isi ulang dari tombol back
        session()->forget('survey_session_id');

        return response()->json(['success' => true, 'message' => 'Kuesioner berhasil dikirim.']);
    }
}
