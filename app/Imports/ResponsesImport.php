<?php

namespace App\Imports;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Response;
use App\Models\StudyProgram;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ResponsesImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
  protected int $questionnaireId;
  public int $imported   = 0;
  public int $skipped    = 0;
  public array $warnings = [];

  // Cache pertanyaan: slug_header => Question
  protected array $questionMap = [];

  public function __construct(int $questionnaireId)
  {
    $this->questionnaireId = $questionnaireId;

    // Build question map: normalize question_text → Question model
    Question::whereHas('segment', fn($q) => $q->where('questionnaire_id', $questionnaireId))
      ->get()
      ->each(function (Question $q) {
        $key = $this->normalizeHeader($q->question_text);
        $this->questionMap[$key] = $q;
      });
  }

  public function collection(Collection $rows)
  {
    foreach ($rows as $index => $row) {
      $rowNum = $index + 2;

      // Ambil kolom wajib
      $sessionId       = trim((string) ($row['id_response'] ?? $row['id response'] ?? ''));
      $studyProgramCode = trim((string) ($row['kode_prodi'] ?? $row['kode prodi'] ?? ''));

      if (empty($sessionId) || empty($studyProgramCode)) {
        $this->warnings[] = "Baris {$rowNum}: kolom 'Id Response' atau 'Kode Prodi' kosong, dilewati.";
        $this->skipped++;
        continue;
      }

      // Cegah duplikat session_id per kuesioner
      if (Response::where('questionnaire_id', $this->questionnaireId)
        ->where('session_id', $sessionId)->exists()
      ) {
        $this->skipped++;
        continue;
      }

      // Cari faculty_code dari Kode Prodi
      $studyProgram = StudyProgram::where('code', $studyProgramCode)->first();
      $facultyCode  = $studyProgram?->faculty?->code ?? 'UNKNOWN';

      // Buat Response
      $response = Response::create([
        'questionnaire_id'  => $this->questionnaireId,
        'session_id'        => $sessionId,
        'study_program_code' => $studyProgramCode,
        'faculty_code'      => $facultyCode,
      ]);

      // Loop setiap kolom sebagai jawaban
      $answeredCount = 0;
      foreach ($row as $header => $value) {
        // Skip kolom metadata
        $normalizedHeader = $this->normalizeHeader((string) $header);
        if (in_array($normalizedHeader, ['id_response', 'id response', 'kode_prodi', 'kode prodi'])) {
          continue;
        }
        if ((string) $value === '') continue;

        // Cari pertanyaan yang cocok
        $question = $this->questionMap[$normalizedHeader] ?? null;
        if (!$question) {
          // Coba partial match (untuk header yang dipotong Excel)
          foreach ($this->questionMap as $key => $q) {
            if (Str::startsWith($key, substr($normalizedHeader, 0, 30))) {
              $question = $q;
              break;
            }
          }
        }

        if ($question) {
          Answer::create([
            'response_id' => $response->id,
            'question_id' => $question->id,
            'answer_text' => trim((string) $value),
          ]);
          $answeredCount++;
        }
      }

      if ($answeredCount === 0) {
        // Tidak ada kolom yang cocok — hapus response kosong
        $response->delete();
        $this->warnings[] = "Baris {$rowNum}: tidak ada kolom pertanyaan yang cocok, respons dilewati.";
        $this->skipped++;
      } else {
        $this->imported++;
      }
    }
  }

  /**
   * Normalisasi header agar matching lebih toleran:
   * huruf kecil semua, spasi/underscore disamakan, trim
   */
  protected function normalizeHeader(string $header): string
  {
    $header = mb_strtolower(trim($header));
    $header = preg_replace('/[\s_]+/', ' ', $header);
    $header = preg_replace('/[^\w\s]/u', '', $header);
    return trim($header);
  }
}
