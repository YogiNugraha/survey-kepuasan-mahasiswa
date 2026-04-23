<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\QuestionOption;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Illuminate\Support\Collection;

class QuestionsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
  protected int $segmentId;
  protected array $validTypes = ['radio', 'checkbox', 'select', 'text', 'textarea', 'number', 'email', 'date'];

  public function __construct(int $segmentId)
  {
    $this->segmentId = $segmentId;
  }

  public function collection(Collection $rows)
  {
    $errors = [];

    foreach ($rows as $index => $row) {
      $rowNum = $index + 2; // +2 karena baris 1 = header

      $questionText = trim((string) ($row['question_text'] ?? ''));
      $type         = strtolower(trim((string) ($row['type'] ?? '')));

      // Skip baris yang tidak memiliki question_text (baris petunjuk/kosong)
      if (empty($questionText)) {
        continue;
      }

      // Validasi tipe
      if (!in_array($type, $this->validTypes)) {
        $errors[] = "Baris {$rowNum}: nilai 'type' tidak valid ('{$type}'). Gunakan: " . implode(', ', $this->validTypes);
        continue;
      }

      $question = Question::create([
        'segment_id'    => $this->segmentId,
        'question_text' => $questionText,
        'help_text'     => trim((string) ($row['help_text'] ?? '')) ?: null,
        'placeholder'   => trim((string) ($row['placeholder'] ?? '')) ?: null,
        'type'          => $type,
        'is_required'   => (bool) ($row['is_required'] ?? 0),
        'order'         => (int) ($row['order'] ?? 1),
      ]);

      // Buat opsi jika tipe pilihan & ada kolom 'options'
      $optionsRaw     = trim((string) ($row['options'] ?? ''));
      $optionValsRaw  = trim((string) ($row['option_values'] ?? ''));

      if (in_array($type, ['radio', 'checkbox', 'select']) && !empty($optionsRaw)) {
        $optionList  = array_filter(array_map('trim', explode(';', $optionsRaw)));
        // Kolom opsional: option_values berisi skor integer pisah (;), misal: 5;4;3;2;1
        $valueList   = !empty($optionValsRaw)
          ? array_map('trim', explode(';', $optionValsRaw))
          : [];

        foreach ($optionList as $i => $optText) {
          $scoreVal = isset($valueList[$i]) && is_numeric($valueList[$i])
            ? (int) $valueList[$i]
            : null;

          QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => $optText,
            'value'       => $scoreVal,  // integer atau null
            'order'       => $i + 1,
          ]);
        }
      }
    }

    // Jika ada error validasi tipe, lempar exception agar controller bisa tangkap
    if (!empty($errors)) {
      throw new \Exception(implode(' | ', $errors));
    }
  }
}
