<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$qs = \App\Models\Question::whereHas('segment', function ($q) {
  $q->where('questionnaire_id', 1);
})->with('options')->orderBy('segment_id')->orderBy('order')->get();

echo str_pad('QID', 5) . str_pad('Type', 10) . str_pad('Ans#', 7) . str_pad('OptVal?', 10) . "Question (55 char)\n";
echo str_repeat('-', 100) . "\n";
foreach ($qs as $i => $q) {
  $c      = \App\Models\Answer::where('question_id', $q->id)->count();
  $optVal = $q->options->pluck('value')->implode('|');
  $optTxt = $q->options->pluck('option_text')->first();
  echo str_pad($q->id, 5)
    . str_pad($q->type, 10)
    . str_pad("($c)", 7)
    . str_pad("val:[{$optVal}]", 20)
    . substr($q->question_text, 0, 50)
    . PHP_EOL;
}

// Sample answers untuk pertanyaan #5 (index 4)
if ($qs->count() >= 5) {
  $q5 = $qs->get(4);
  echo "\n=== Q5: {$q5->question_text} ===\n";
  echo "Options: " . $q5->options->map(fn($o) => "{$o->option_text}(val={$o->value})")->implode(', ') . "\n";
  $samples = \App\Models\Answer::where('question_id', $q5->id)->limit(5)->pluck('answer_text');
  echo "Sample answers: " . $samples->implode(', ') . "\n";
  echo "Total answers: " . \App\Models\Answer::where('question_id', $q5->id)->count() . "\n";
}
