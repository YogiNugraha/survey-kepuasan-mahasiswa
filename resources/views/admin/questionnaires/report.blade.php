@extends('layouts.admin.app')

@push('styles')
    <style>
        .stat-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .filter-bar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 20px;
        }

        .segment-header {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: #fff;
            border-radius: 8px;
            padding: 10px 18px;
            margin-bottom: 16px;
        }

        .question-card {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .question-card .q-header {
            background: #f1f5f9;
            padding: 10px 16px;
            font-weight: 600;
            font-size: .92rem;
        }

        .question-card .q-body {
            padding: 14px 16px;
        }

        .score-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 700;
        }

        .opt-bar {
            height: 18px;
            border-radius: 4px;
            transition: width .4s;
        }

        .avg-score-indicator {
            font-size: 2rem;
            font-weight: 800;
        }

        .chart-small {
            height: 180px;
        }

        .chart-medium {
            height: 260px;
        }

        .nav-tabs .nav-link.active {
            font-weight: 600;
            border-bottom: 3px solid #4f46e5;
            color: #4f46e5;
        }
    </style>
@endpush

{{-- @section('title', 'Laporan: ' . $questionnaire->title) --}}
@section('content')
    {{-- ===== BREADCRUMB ===== --}}
    <div class="content-header mt-0 pb-0">
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h4 class="mb-0 font-weight-bold">📊 Laporan Kuesioner</h4>
                    <small class="text-muted">{{ $questionnaire->title }}</small>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    {{-- <a href="{{ route('admin.questionnaires.export', $questionnaire->id) }}" class="btn btn-success btn-sm"
                        target="_blank">
                        <i class="fas fa-file-csv"></i> Ekspor CSV
                    </a> --}}
                    <a href="{{ route('admin.questionnaires.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content pt-2">
        <div class="container-fluid">

            {{-- ===== FILTER BAR ===== --}}
            <form method="GET" action="{{ route('admin.questionnaires.report', $questionnaire->id) }}"
                class="filter-bar mb-4">
                <div class="row align-items-end g-2">
                    <div class="col-sm-4">
                        <label class="small font-weight-bold text-muted mb-1">Filter Fakultas</label>
                        <select name="fakultas" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">— Semua Fakultas —</option>
                            @foreach ($fakulties as $code => $fak)
                                <option value="{{ $code }}" {{ $filterFakultas == $code ? 'selected' : '' }}>
                                    {{ $fak->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <label class="small font-weight-bold text-muted mb-1">Filter Program Studi</label>
                        <select name="prodi" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">— Semua Prodi —</option>
                            @foreach ($allProdis as $sp)
                                <option value="{{ $sp->code }}" {{ $filterProdi == $sp->code ? 'selected' : '' }}>
                                    {{ $sp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4">
                        @if ($filterProdi || $filterFakultas)
                            <a href="{{ route('admin.questionnaires.report', $questionnaire->id) }}"
                                class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-times"></i> Reset Filter
                            </a>
                        @else
                            <span class="text-muted small"><i class="fas fa-filter"></i> Menampilkan semua data</span>
                        @endif
                    </div>
                </div>
            </form>

            {{-- ===== STAT CARDS ===== --}}
            @php
                $allQuestions = $questionnaire->segments->flatMap->questions;
                $numericQuestions = $allQuestions->filter(
                    fn($q) => in_array($q->type, ['radio', 'select', 'checkbox']) &&
                        $avgScores->has($q->id) &&
                        $avgScores[$q->id] !== null,
                );
                $overallAvg = $numericQuestions->isNotEmpty()
                    ? round($numericQuestions->avg(fn($q) => $avgScores[$q->id]), 2)
                    : null;
            @endphp
            <div class="row mb-4">
                <div class="col-6 col-sm-3 mb-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="stat-icon" style="background:#ede9fe;">
                                <i class="fas fa-users text-primary"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold" style="font-size:1.6rem;line-height:1">
                                    {{ number_format($totalResponses) }}</div>
                                <small class="text-muted">Total Responden</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-3 mb-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="stat-icon" style="background:#d1fae5;">
                                <i class="fas fa-star text-success"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold" style="font-size:1.6rem;line-height:1">
                                    {{ $overallAvg !== null ? number_format($overallAvg, 2) : '-' }}
                                </div>
                                <small class="text-muted">Rata-rata Skor</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-3 mb-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="stat-icon" style="background:#fef9c3;">
                                <i class="fas fa-question-circle text-warning"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold" style="font-size:1.6rem;line-height:1">
                                    {{ $allQuestions->count() }}</div>
                                <small class="text-muted">Total Pertanyaan</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-3 mb-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="stat-icon" style="background:#fce7f3;">
                                <i class="fas fa-layer-group" style="color:#db2777;"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold" style="font-size:1.6rem;line-height:1">
                                    {{ $questionnaire->segments->count() }}</div>
                                <small class="text-muted">Segmen</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== TABS ===== --}}
            <ul class="nav nav-tabs mb-0" id="reportTabs">
                <li class="nav-item"><a class="nav-link active" href="#tab-pertanyaan" data-toggle="tab"><i
                            class="fas fa-chart-bar mr-1"></i>Analitik Pertanyaan</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-prodi" data-toggle="tab"><i
                            class="fas fa-university mr-1"></i>Sebaran Prodi</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-skor" data-toggle="tab"><i
                            class="fas fa-list-ol mr-1"></i>Rata-rata Skor</a></li>
            </ul>
            <div class="tab-content card card-outline p-0" style="border-top:none;border-radius:0 0 10px 10px;">

                {{-- ===== TAB 1: ANALITIK PERTANYAAN ===== --}}
                <div class="tab-pane fade show active p-3" id="tab-pertanyaan">
                    @foreach ($questionnaire->segments as $sIdx => $segment)
                        <div class="segment-header">
                            <i class="fas fa-layer-group mr-1"></i> Segmen {{ $sIdx + 1 }}: {{ $segment->name }}
                            @php
                                $segAvg = $segment->questions
                                    ->filter(fn($q) => $avgScores->has($q->id) && $avgScores[$q->id] !== null)
                                    ->avg(fn($q) => $avgScores[$q->id]);
                            @endphp
                            @if ($segAvg)
                                <span class="badge badge-light text-dark ml-2">Avg: {{ round($segAvg, 2) }}</span>
                            @endif
                        </div>

                        @forelse($segment->questions as $qIdx => $question)
                            @php
                                $ansForQ = $groupedAnswers->get($question->id, collect());
                                $totalAns = $ansForQ->count();
                                $qAvg = $avgScores->get($question->id);
                                $optionList = $question->options->values();
                            @endphp
                            <div class="question-card">
                                <div class="q-header d-flex justify-content-between align-items-start">
                                    <span>{{ $sIdx * 10 + $qIdx + 1 }}. {{ $question->question_text }}</span>
                                    @if ($qAvg !== null)
                                        @php
                                            $color =
                                                $qAvg >= 4.5
                                                    ? '#16a34a'
                                                    : ($qAvg >= 3.5
                                                        ? '#2563eb'
                                                        : ($qAvg >= 2.5
                                                            ? '#d97706'
                                                            : '#dc2626'));
                                        @endphp
                                        <span class="score-badge ml-2 flex-shrink-0"
                                            style="background:{{ $color }}22;color:{{ $color }};border:1px solid {{ $color }}55;">
                                            ★ {{ number_format($qAvg, 2) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="q-body">
                                    @if (in_array($question->type, ['radio', 'select', 'checkbox']) && $optionList->count() > 0)
                                        @php
                                            $optData = [];
                                            foreach ($optionList as $oIdx => $opt) {
                                                $cnt = $ansForQ
                                                    ->filter(function ($ans) use ($opt, $oIdx, $optionList) {
                                                        $raw = trim((string) $ans->answer_text);
                                                        if ($opt->value !== null && (string) $opt->value === $raw) {
                                                            return true;
                                                        }
                                                        if (strtolower($opt->option_text) === strtolower($raw)) {
                                                            return true;
                                                        }
                                                        if (
                                                            is_numeric($raw) &&
                                                            $opt->value === null &&
                                                            (int) $raw === $oIdx + 1
                                                        ) {
                                                            return true;
                                                        }
                                                        $parts = array_map('trim', preg_split('/[,;]/', $raw));
                                                        return in_array($opt->option_text, $parts, true);
                                                    })
                                                    ->count();
                                                $pct =
                                                    $totalResponses > 0 ? round(($cnt / $totalResponses) * 100, 1) : 0;
                                                $optData[] = [
                                                    'text' => $opt->option_text,
                                                    'count' => $cnt,
                                                    'pct' => $pct,
                                                ];
                                            }
                                            $colors = ['#dc2626', '#f97316', '#f59e0b', '#3b82f6', '#16a34a'];
                                        @endphp
                                        <div class="row align-items-center">
                                            <div class="col-md-5">
                                                @foreach ($optData as $i => $od)
                                                    <div class="d-flex justify-content-between mb-1"
                                                        style="font-size:.83rem;">
                                                        <span>{{ $od['text'] }} <span
                                                                class="text-muted">({{ $od['count'] }})</span></span>
                                                        <strong>{{ $od['pct'] }}%</strong>
                                                    </div>
                                                    <div class="progress mb-2" style="height:10px;border-radius:6px;">
                                                        <div class="progress-bar"
                                                            style="width:{{ $od['pct'] }}%;background:{{ $colors[$i % count($colors)] }};border-radius:6px;">
                                                        </div>
                                                    </div>
                                                @endforeach
                                                <small class="text-muted">{{ $totalAns }} dari {{ $totalResponses }}
                                                    menjawab</small>
                                            </div>
                                            <div class="col-md-7">
                                                <canvas id="chart_q{{ $question->id }}" class="chart-small"></canvas>
                                            </div>
                                        </div>
                                    @elseif(in_array($question->type, ['text', 'textarea']))
                                        @php $textAns = $ansForQ->pluck('answer_text')->filter(); @endphp
                                        <div class="small text-muted mb-1">{{ $textAns->count() }} jawaban teks</div>
                                        <div class="bg-light p-2 rounded"
                                            style="max-height:140px;overflow-y:auto;font-size:.85rem;">
                                            @forelse($textAns->take(8) as $txt)
                                                <div class="border-bottom pb-1 mb-1">"{{ Str::limit($txt, 120) }}"</div>
                                            @empty
                                                <span class="text-muted">Belum ada jawaban.</span>
                                            @endforelse
                                            @if ($textAns->count() > 8)
                                                <div class="text-center text-muted">... {{ $textAns->count() - 8 }}
                                                    jawaban
                                                    lainnya (lihat CSV)</div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-muted small">{{ $totalAns }} responden mengisi</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-secondary">Belum ada pertanyaan.</div>
                        @endforelse
                    @endforeach
                </div>

                {{-- ===== TAB 2: SEBARAN PRODI ===== --}}
                <div class="tab-pane fade p-3" id="tab-prodi">
                    <div class="row">
                        <div class="col-md-5">
                            <canvas id="chartProdi" class="chart-medium"></canvas>
                        </div>
                        <div class="col-md-7">
                            <table class="table table-sm table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Kode Prodi</th>
                                        <th>Nama Prodi</th>
                                        <th>Fakultas</th>
                                        <th class="text-center">Responden</th>
                                        <th class="text-center">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($prodiStats->sortByDesc('total') as $i => $stat)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td><code>{{ $stat->study_program_code }}</code></td>
                                            <td>{{ $prodis->has($stat->study_program_code) ? $prodis[$stat->study_program_code]->name : '-' }}
                                            </td>
                                            <td class="small text-muted">
                                                {{ $prodis->has($stat->study_program_code) ? $prodis[$stat->study_program_code]->faculty->name ?? '-' : '-' }}
                                            </td>
                                            <td class="text-center"><span
                                                    class="badge badge-primary">{{ $stat->total }}</span></td>
                                            <td class="text-center">
                                                {{ $prodiStats->sum('total') > 0 ? round(($stat->total / $prodiStats->sum('total')) * 100, 1) : 0 }}%
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- ===== TAB 3: RATA-RATA SKOR ===== --}}
                <div class="tab-pane fade p-3" id="tab-skor">
                    <div style="position:relative; height:320px; width:100%;">
                        <canvas id="chartAvgScore"></canvas>
                    </div>

                    <table class="table table-sm table-bordered mt-3">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Pertanyaan</th>
                                <th class="text-center">Rata-rata</th>
                                <th class="text-center">Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($questionnaire->segments as $segment)
                                @foreach ($segment->questions as $q)
                                    @php
                                        $avg = $avgScores->get($q->id);
                                        if ($avg !== null) {
                                            $cat =
                                                $avg >= 4.5
                                                    ? ['Sangat Baik', 'success']
                                                    : ($avg >= 3.5
                                                        ? ['Baik', 'primary']
                                                        : ($avg >= 2.5
                                                            ? ['Cukup', 'warning']
                                                            : ['Kurang', 'danger']));
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td style="font-size:.86rem;">{{ Str::limit($q->question_text, 80) }}</td>
                                        <td class="text-center font-weight-bold">
                                            {{ $avg !== null ? number_format($avg, 2) : '—' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($avg !== null)
                                                <span class="badge badge-{{ $cat[1] }}">{{ $cat[0] }}</span>
                                            @else
                                                <span class="badge badge-secondary">Teks Bebas</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach

                        </tbody>
                    </table>
                </div>

            </div>{{-- end tab-content --}}
        </div>{{-- end container --}}
    </div>{{-- end content --}}
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const palette = ['#dc2626', '#f97316', '#f59e0b', '#3b82f6', '#16a34a', '#8b5cf6', '#06b6d4',
                '#ec4899'
            ];

            // === Donut chart per pertanyaan ===
            @foreach ($questionnaire->segments as $segment)
                @foreach ($segment->questions as $q)
                    @if (in_array($q->type, ['radio', 'select', 'checkbox']) && $q->options->count() > 0)
                        @php
                            $optList = $q->options->values();
                            $ansQ = $groupedAnswers->get($q->id, collect());
                            $chartData = [];
                            $chartLabels = [];
                            foreach ($optList as $oIdx => $opt) {
                                $cnt = $ansQ
                                    ->filter(function ($ans) use ($opt, $oIdx, $optList) {
                                        $raw = trim((string) $ans->answer_text);
                                        if ($opt->value !== null && (string) $opt->value === $raw) {
                                            return true;
                                        }
                                        if (strtolower($opt->option_text) === strtolower($raw)) {
                                            return true;
                                        }
                                        if (is_numeric($raw) && $opt->value === null && (int) $raw === $oIdx + 1) {
                                            return true;
                                        }
                                        return false;
                                    })
                                    ->count();
                                $chartData[] = $cnt;
                                $chartLabels[] = $opt->option_text;
                            }
                        @endphp
                            (function() {
                                const el = document.getElementById('chart_q{{ $q->id }}');
                                if (!el) return;
                                new Chart(el.getContext('2d'), {
                                    type: 'doughnut',
                                    data: {
                                        labels: @json($chartLabels),
                                        datasets: [{
                                            data: @json($chartData),
                                            backgroundColor: palette,
                                            borderWidth: 1
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: {
                                                position: 'right',
                                                labels: {
                                                    font: {
                                                        size: 11
                                                    },
                                                    boxWidth: 12
                                                }
                                            }
                                        }
                                    }
                                });
                            })();
                    @endif
                @endforeach
            @endforeach

            // === Pie chart sebaran prodi ===
            @php
                $prodiLabels = $prodiStats->map(fn($s) => $prodis->has($s->study_program_code) ? $prodis[$s->study_program_code]->short_name ?? $s->study_program_code : $s->study_program_code)->values();
                $prodiData = $prodiStats->pluck('total')->values();
            @endphp
            const ctxProdi = document.getElementById('chartProdi');
            if (ctxProdi) {
                new Chart(ctxProdi.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: @json($prodiLabels),
                        datasets: [{
                            data: @json($prodiData),
                            backgroundColor: palette,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            // === Bar chart rata-rata skor ===
            @php
                $avgLabels = collect();
                $avgVals = collect();
                $no = 1;
                foreach ($questionnaire->segments as $seg) {
                    foreach ($seg->questions as $q2) {
                        if ($avgScores->has($q2->id) && $avgScores[$q2->id] !== null) {
                            $avgLabels->push('S' . ($questionnaire->segments->search(fn($s) => $s->id === $seg->id) + 1) . '-Q' . $no);
                            $avgVals->push($avgScores[$q2->id]);
                            $no++;
                        }
                    }
                }
            @endphp
            const ctxAvg = document.getElementById('chartAvgScore');
            if (ctxAvg) {
                const avgColors = @json($avgVals->map(fn($v) => $v >= 4.5 ? '#16a34a' : ($v >= 3.5 ? '#3b82f6' : ($v >= 2.5 ? '#f59e0b' : '#dc2626')))->values());
                new Chart(ctxAvg.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: @json($avgLabels->values()),
                        datasets: [{
                            label: 'Rata-rata Skor',
                            data: @json($avgVals->values()),
                            backgroundColor: avgColors,
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                min: 1,
                                max: 5,
                                ticks: {
                                    stepSize: 1
                                },
                                grid: {
                                    color: '#f1f5f9'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: ctx => ' Avg: ' + ctx.raw
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
