@extends('layouts.admin.app')

{{-- @section('title', 'Laporan & Analitik: ' . $questionnaire->title) --}}

@push('styles')
    <style>
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
    </style>
@endpush

@section('content')
    <div class="content-header mt-0">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Laporan: {{ $questionnaire->title }}</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.questionnaires.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('admin.questionnaires.export', $questionnaire->id) }}" class="btn btn-success"
                        target="_blank">
                        <i class="fas fa-file-excel"></i> Ekspor CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <!-- Summary Widgets -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalResponses }}</h3>
                            <p>Total Responden</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $questionnaire->segments->count() }}</h3>
                            <p>Total Segmen Kuesioner</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="card">
                        <div class="card-header border-0">
                            <h3 class="card-title">Filter / Status</h3>
                        </div>
                        <div class="card-body py-1">
                            <strong>Tgl Dimulai:</strong> {{ $questionnaire->start_date ?? '-' }} <br>
                            <strong>Tgl Selesai:</strong> {{ $questionnaire->end_date ?? '-' }} <br>
                            <strong>Publikasi:</strong> {!! $questionnaire->is_published
                                ? '<span class="badge badge-success">Aktif</span>'
                                : '<span class="badge badge-secondary">Draft</span>' !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Peta Sebaran Responden per Prodi -->
                <div class="col-md-5">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-chart-pie me-1"></i> Sebaran Responden Berdasarkan Prodi
                            </h3>
                        </div>
                        <div class="card-body">
                            @if ($prodiStats->count() > 0)
                                <div class="chart-container">
                                    <canvas id="prodiChart"></canvas>
                                </div>
                                <table class="table table-sm mt-3">
                                    <thead>
                                        <tr>
                                            <th>Kode Prodi</th>
                                            <th>Nama Prodi</th>
                                            <th class="text-center">Jumlah Responden</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($prodiStats as $stat)
                                            <tr>
                                                <td>{{ $stat->study_program_code }}</td>
                                                <td>{{ $prodis->has($stat->study_program_code) ? $prodis[$stat->study_program_code]->name : '-' }}
                                                </td>
                                                <td class="text-center"><span
                                                        class="badge badge-primary">{{ $stat->total }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-info text-center mt-3">Belum ada responden.</div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Detail Pertanyaan (Analitik Jawaban) -->
                <div class="col-md-7">
                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list-alt me-1"></i> Rekapitulasi Jawaban (Sample)</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="accordion" id="accordionQuestions">
                                @foreach ($questionnaire->segments as $sIndex => $segment)
                                    <div class="card mb-0 shadow-none border-bottom">
                                        <div class="card-header bg-light">
                                            <h4 class="card-title w-100">
                                                <a class="d-block w-100 text-dark font-weight-bold" data-toggle="collapse"
                                                    href="#collapseSegment{{ $segment->id }}">
                                                    Segmen {{ $sIndex + 1 }}: {{ $segment->name }}
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseSegment{{ $segment->id }}"
                                            class="collapse {{ $sIndex == 0 ? 'show' : '' }}"
                                            data-parent="#accordionQuestions">
                                            <div class="card-body">

                                                @forelse($segment->questions as $qIndex => $question)
                                                    <div class="mb-4">
                                                        <h6 class="font-weight-bold">{{ $qIndex + 1 }}.
                                                            {{ $question->question_text }}</h6>

                                                        @if (in_array($question->type, ['radio', 'select', 'checkbox']))
                                                            @php
                                                                // Hitung distribusi opsi dari responses
                                                                $ansForQ = $groupedAnswers->has($question->id)
                                                                    ? $groupedAnswers[$question->id]
                                                                    : collect();
                                                                $optionCounts = [];
                                                                $totalAnswers = $ansForQ->count();

                                                                foreach ($question->options as $opt) {
                                                                    $valToMatch = $opt->value ?? $opt->option_text;
                                                                    // karena checkbox bisa multi, kita pakai logic string contains untuk simplicity, atau explode jika koma
                                                                    $countMatch = $ansForQ
                                                                        ->filter(function ($ans) use ($valToMatch) {
                                                                            $ansArray = array_map(
                                                                                'trim',
                                                                                explode(',', $ans->answer_text),
                                                                            );
                                                                            return in_array($valToMatch, $ansArray);
                                                                        })
                                                                        ->count();

                                                                    $optionCounts[] = [
                                                                        'text' => $opt->option_text,
                                                                        'count' => $countMatch,
                                                                        'pct' =>
                                                                            $totalResponses > 0
                                                                                ? round(
                                                                                    ($countMatch / $totalResponses) *
                                                                                        100,
                                                                                    1,
                                                                                )
                                                                                : 0,
                                                                    ];
                                                                }
                                                            @endphp
                                                            <!-- Tampilkan Progress Bar -->
                                                            <div class="mt-2">
                                                                @foreach ($optionCounts as $oc)
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <small>{{ $oc['text'] }}
                                                                            ({{ $oc['count'] }})
                                                                        </small>
                                                                        <small>{{ $oc['pct'] }}%</small>
                                                                    </div>
                                                                    <div class="progress progress-sm mb-2">
                                                                        <div class="progress-bar bg-primary"
                                                                            style="width: {{ $oc['pct'] }}%"></div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @elseif(in_array($question->type, ['text', 'textarea']))
                                                            @php
                                                                $ansForQ = $groupedAnswers->has($question->id)
                                                                    ? $groupedAnswers[$question->id]
                                                                        ->pluck('answer_text')
                                                                        ->filter()
                                                                    : collect();
                                                            @endphp
                                                            <div class="bg-light p-2 rounded small mt-1"
                                                                style="max-height: 150px; overflow-y: auto;">
                                                                @forelse($ansForQ->take(10) as $txt)
                                                                    <div class="border-bottom pb-1 mb-1">
                                                                        "{{ Str::limit($txt, 150) }}"</div>
                                                                @empty
                                                                    <div class="text-muted">Belum ada jawaban teks.</div>
                                                                @endforelse
                                                                @if ($ansForQ->count() > 10)
                                                                    <div class="text-center text-muted mt-2">... dan
                                                                        {{ $ansForQ->count() - 10 }} jawaban lainnya.
                                                                        (Lihat di CSV Export)</div>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <div class="text-muted small mt-1">
                                                                Total diisi:
                                                                {{ $groupedAnswers->has($question->id) ? $groupedAnswers[$question->id]->count() : 0 }}
                                                                responden.
                                                            </div>
                                                        @endif
                                                    </div>
                                                @empty
                                                    <div class="alert alert-secondary text-center mb-0">Segmen ini belum
                                                        memiliki pertanyaan.</div>
                                                @endforelse

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if ($prodiStats->count() > 0)
                const ctx = document.getElementById('prodiChart').getContext('2d');
                const prodiData = @json($prodiStats);
                const prodiMap = @json($prodis);

                const labels = prodiData.map(item => prodiMap[item.study_program_code] ? prodiMap[item
                    .study_program_code].name : item.study_program_code);
                const data = prodiData.map(item => item.total);

                // Generate random colors
                const bgColors = data.map(() => {
                    const r = Math.floor(Math.random() * 200) + 50;
                    const g = Math.floor(Math.random() * 200) + 50;
                    const b = Math.floor(Math.random() * 200) + 50;
                    return `rgba(${r}, ${g}, ${b}, 0.7)`;
                });

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Responden per Prodi',
                            data: data,
                            backgroundColor: bgColors,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            @endif
        });
    </script>
@endpush
