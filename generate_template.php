<?php

/**
 * Script untuk generate template Excel import pertanyaan
 * Jalankan: php generate_template.php
 * Output: public/templates/template_import_pertanyaan.xlsx
 */

require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Border;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Template Import Pertanyaan');

// ---- HEADER ----
$headers = [
  'A1' => 'question_text',
  'B1' => 'type',
  'C1' => 'is_required',
  'D1' => 'order',
  'E1' => 'options',
  'F1' => 'option_values',
  'G1' => 'help_text',
  'H1' => 'placeholder',
];
foreach ($headers as $cell => $value) {
  $sheet->setCellValue($cell, $value);
}

// Style header
$headerStyle = [
  'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
  'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D6F42']],
  'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
  'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
];
$sheet->getStyle('A1:H1')->applyFromArray($headerStyle);

// ---- CONTOH DATA ----
// [question_text, type, is_required, order, options, option_values, help_text, placeholder]
$examples = [
  ['Bagaimana penilaian Anda terhadap kualitas pengajaran dosen?', 'radio',    1, 1, 'Sangat Puas;Puas;Cukup;Kurang;Sangat Kurang', '5;4;3;2;1', 'Pilih salah satu', ''],
  ['Metode pembelajaran apa yang paling sering digunakan?',        'checkbox', 1, 2, 'Ceramah;Diskusi;Praktikum;Studi Kasus',         '',          'Boleh pilih lebih dari satu', ''],
  ['Bagaimana aksesibilitas sarana belajar di kampus?',            'select',   0, 3, 'Sangat Baik;Baik;Cukup;Buruk',                 '4;3;2;1',   '', ''],
  ['Berikan saran atau masukan untuk perbaikan program studi',     'textarea', 0, 4, '', '', 'Tulis dengan jelas dan objektif', 'Ketik saran Anda di sini...'],
  ['Berapa rata-rata IP Anda semester ini?',                       'number',   1, 5, '', '', 'Isi dengan angka desimal', 'Contoh: 3.75'],
];

foreach ($examples as $i => $row) {
  $rowNum = $i + 2;
  $sheet->setCellValue("A{$rowNum}", $row[0]);
  $sheet->setCellValue("B{$rowNum}", $row[1]);
  $sheet->setCellValue("C{$rowNum}", $row[2]);
  $sheet->setCellValue("D{$rowNum}", $row[3]);
  $sheet->setCellValue("E{$rowNum}", $row[4]);
  $sheet->setCellValue("F{$rowNum}", $row[5]); // option_values
  $sheet->setCellValue("G{$rowNum}", $row[6]); // help_text
  $sheet->setCellValue("H{$rowNum}", $row[7]); // placeholder
}

// Zebra striping
for ($r = 2; $r <= 6; $r++) {
  $bgColor = ($r % 2 === 0) ? 'F2F2F2' : 'FFFFFF';
  $sheet->getStyle("A{$r}:H{$r}")->applyFromArray([
    'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']]],
  ]);
}

// ---- COLUMN WIDTHS ----
$sheet->getColumnDimension('A')->setWidth(55);
$sheet->getColumnDimension('B')->setWidth(12);
$sheet->getColumnDimension('C')->setWidth(14);
$sheet->getColumnDimension('D')->setWidth(10);
$sheet->getColumnDimension('E')->setWidth(42);
$sheet->getColumnDimension('F')->setWidth(20);
$sheet->getColumnDimension('G')->setWidth(30);
$sheet->getColumnDimension('H')->setWidth(30);

// Wrap text kolom A & E
$sheet->getStyle('A2:A100')->getAlignment()->setWrapText(true);
$sheet->getStyle('E2:E100')->getAlignment()->setWrapText(true);

// ---- PETUNJUK di row ke-8 ----
$sheet->setCellValue('A8', '--- PETUNJUK ---');
$sheet->setCellValue('A9',  'Kolom "type" yang valid: radio | checkbox | select | text | textarea | number | email | date');
$sheet->setCellValue('A10', 'Kolom "is_required": isi 1 (wajib) atau 0 (opsional)');
$sheet->setCellValue('A11', 'Kolom "options": pisahkan pilihan dengan ; — hanya untuk radio/checkbox/select. Contoh: Sangat Puas;Puas;Cukup');
$sheet->setCellValue('A12', 'Kolom "option_values" (opsional): skor integer per opsi, pisahkan dengan ; — Contoh: 5;4;3');
$sheet->setCellValue('A13', 'Hapus baris contoh sebelum diisi dengan data asli Anda');
$sheet->mergeCells('A8:H8');
$sheet->getStyle('A8')->applyFromArray([
  'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
  'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
]);
$sheet->getStyle('A9:A13')->getFont()->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('7F7F7F'));

// ---- SIMPAN ----
if (!is_dir(__DIR__ . '/public/templates')) {
  mkdir(__DIR__ . '/public/templates', 0755, true);
}
$writer = new Xlsx($spreadsheet);
$writer->save(__DIR__ . '/public/templates/template_import_pertanyaan.xlsx');
echo "Template berhasil dibuat: public/templates/template_import_pertanyaan.xlsx\n";
