@extends('layouts.admin.app')
@section('title', 'Pertanyaan: ' . $segment->name)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.question-segments.index', ['questionnaire_id' => $segment->questionnaire_id]) }}"
            class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Segmen
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Pertanyaan</h3>
            <div class="card-tools">
                <a href="{{ route('admin.questions.create', ['segment_id' => $segment->id]) }}"
                    class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Pertanyaan
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th style="width: 50px">Urutan</th>
                        <th>Pertanyaan</th>
                        <th>Tipe</th>
                        <th>Wajib?</th>
                        <th>Target Prodi (Tampil Untuk)</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $question)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-info">{{ $question->order }}</span></td>
                            <td>
                                <strong>{{ $question->question_text }}</strong>
                                @if ($question->help_text)
                                    <br><small class="text-muted"><i class="fas fa-info-circle"></i>
                                        {{ $question->help_text }}</small>
                                @endif
                                @if ($question->placeholder)
                                    <br><small class="text-muted"><i class="fas fa-pen"></i>
                                        [{{ $question->placeholder }}]</small>
                                @endif
                                @if (in_array($question->type, ['radio', 'checkbox', 'select']))
                                    <ul class="mt-2 pl-3 text-muted" style="font-size: 0.9em;">
                                        @foreach ($question->options as $opt)
                                            <li>{{ $opt->option_text }} {!! $opt->value ? "(Value: {$opt->value})" : '' !!}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>
                            <td>
                                @if ($question->type == 'radio')
                                    <span class="badge bg-primary">Pilihan Tunggal</span>
                                @elseif($question->type == 'checkbox')
                                    <span class="badge bg-success">Pilihan Ganda</span>
                                @elseif($question->type == 'select')
                                    <span class="badge bg-info">Dropdown</span>
                                @elseif($question->type == 'text')
                                    <span class="badge bg-secondary">Teks Singkat</span>
                                @elseif($question->type == 'textarea')
                                    <span class="badge bg-secondary">Teks Panjang</span>
                                @elseif($question->type == 'number')
                                    <span class="badge bg-dark">Angka</span>
                                @elseif($question->type == 'email')
                                    <span class="badge bg-dark">Email</span>
                                @elseif($question->type == 'date')
                                    <span class="badge bg-dark">Tanggal</span>
                                @else
                                    <span class="badge bg-secondary">{{ $question->type }}</span>
                                @endif
                            </td>
                            <td>{!! $question->is_required
                                ? '<span class="text-success"><i class="fas fa-check"></i></span>'
                                : '<span class="text-muted"><i class="fas fa-times"></i></span>' !!}</td>
                            <td>
                                @if ($question->targets->count() > 0)
                                    @foreach ($question->targets as $trg)
                                        <span
                                            class="badge bg-warning text-dark">{{ $trg->studyProgram->code ?? 'Unknown' }}</span>
                                    @endforeach
                                @else
                                    <span class="badge bg-secondary">Semua Prodi (Global)</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.questions.edit', $question) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.questions.destroy', $question) }}" method="POST"
                                    class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada pertanyaan di segmen ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
