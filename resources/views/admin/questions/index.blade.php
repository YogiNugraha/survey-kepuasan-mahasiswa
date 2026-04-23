@extends('layouts.admin.app')
@section('title', 'Pertanyaan: ' . $segment->name)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.question-segments.index', ['questionnaire_id' => $segment->questionnaire_id]) }}"
            class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Segmen
        </a>
    </div>

    {{-- Kartu Utama: Daftar Pertanyaan --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Pertanyaan</h3>
            <div class="card-tools">
                <a href="{{ route('admin.questions.create', ['segment_id' => $segment->id]) }}"
                    class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Pertanyaan
                </a>
                <button type="button" class="btn btn-success btn-sm ml-1" data-toggle="modal" data-target="#modalImport">
                    <i class="fas fa-file-excel"></i> Import Excel
                </button>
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
                                            class="badge bg-warning text-dark">{{ $trg->studyProgram->short_name ?? 'Unknown' }}</span>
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

    {{-- ======================== --}}
    {{-- MODAL IMPORT EXCEL       --}}
    {{-- ======================== --}}
    <div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="modalImportLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalImportLabel">
                        <i class="fas fa-file-excel mr-2"></i>Import Pertanyaan dari Excel
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.questions.import', $segment) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        {{-- Panduan Format --}}
                        <div class="alert alert-info py-2 mb-3">
                            <strong><i class="fas fa-info-circle"></i> Format kolom Excel:</strong>
                            <ul class="mb-0 mt-1 pl-3" style="font-size: 0.875rem; line-height: 1.8;">
                                <li><code>question_text</code> — Teks pertanyaan <span class="text-danger">(wajib)</span>
                                </li>
                                <li><code>type</code> — radio / checkbox / select / text / textarea / number / email / date
                                    <span class="text-danger">(wajib)</span>
                                </li>
                                <li><code>is_required</code> — 1 (wajib) atau 0 (opsional)</li>
                                <li><code>order</code> — Nomor urutan (angka)</li>
                                <li><code>options</code> — Opsi pilihan, pisahkan dengan <code>;</code> (hanya untuk
                                    radio/checkbox/select)</li>
                                <li><code>help_text</code> — Teks bantuan (opsional)</li>
                                <li><code>placeholder</code> — Placeholder input (opsional)</li>
                            </ul>
                        </div>

                        {{-- Download Template --}}
                        <div class="mb-3">
                            <a href="{{ asset('templates/template_import_pertanyaan.xlsx') }}" download
                                class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-download"></i> Download Template Excel
                            </a>
                        </div>

                        {{-- Upload Form --}}
                        <div class="form-group mb-0">
                            <label for="excel_file">Pilih File Excel <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('excel_file') is-invalid @enderror"
                                    id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv">
                                <label class="custom-file-label" for="excel_file">Pilih file...</label>
                            </div>
                            @error('excel_file')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Format: .xlsx, .xls, atau .csv. Maks: 5MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-upload"></i> Import Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Update label custom file input ketika file dipilih
        document.getElementById('excel_file').addEventListener('change', function() {
            const fileName = this.files[0] ? this.files[0].name : 'Pilih file...';
            this.nextElementSibling.textContent = fileName;
        });

        // Buka modal otomatis jika ada validation error untuk excel_file
        @if ($errors->has('excel_file'))
            $(document).ready(function() {
                $('#modalImport').modal('show');
            });
        @endif
    </script>
@endpush
