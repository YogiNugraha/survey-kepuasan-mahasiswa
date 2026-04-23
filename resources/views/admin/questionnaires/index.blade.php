@extends('layouts.admin.app')
@section('title', 'Manajemen Paket Kuesioner')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Paket Kuesioner (Survey)</h3>
            <div class="card-tools">
                <a href="{{ route('admin.questionnaires.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Paket Baru
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-bordered text-center">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th class="text-left">Judul Survey</th>
                        <th>Jadwal Berlaku</th>
                        <th>Status Publish</th>
                        <th>Lingkaran (Link)</th>
                        <th style="width: 300px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questionnaires as $q)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-left">
                                <strong>{{ $q->title }}</strong><br>
                                <small class="text-muted">{{ Str::limit($q->description, 50) }}</small>
                            </td>
                            <td>
                                @if ($q->start_date || $q->end_date)
                                    {{ $q->start_date ? \Carbon\Carbon::parse($q->start_date)->format('d M Y') : 'Kapan saja' }}
                                    -
                                    {{ $q->end_date ? \Carbon\Carbon::parse($q->end_date)->format('d M Y') : 'Selamanya' }}
                                @else
                                    <span class="badge bg-secondary">Tanpa Batas Waktu</span>
                                @endif
                            </td>
                            <td>
                                @if ($q->is_published)
                                    <span class="badge bg-success">Publish</span>
                                @else
                                    <span class="badge bg-warning">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ url('/s/' . $q->slug) }}" target="_blank" class="btn btn-sm btn-outline-info"
                                    title="Lihat Link Frontend">
                                    <i class="fas fa-external-link-alt"></i> Link
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('admin.question-segments.index', ['questionnaire_id' => $q->id]) }}"
                                    class="btn btn-info btn-sm" title="Kelola Segmen & Pertanyaan">
                                    <i class="fas fa-list"></i> Pertanyaan
                                </a>
                                <a href="{{ route('admin.questionnaires.report', $q->id) }}" class="btn btn-success btn-sm"
                                    title="Lihat Laporan & Analitik">
                                    <i class="fas fa-chart-pie"></i> Laporan
                                </a>
                                {{-- Tombol Import Jawaban --}}
                                <button type="button" class="btn btn-sm" style="background:#7c3aed;color:#fff;"
                                    title="Import Jawaban dari Excel" data-toggle="modal"
                                    data-target="#modalImportResponses-{{ $q->id }}">
                                    <i class="fas fa-file-import"></i>
                                </button>
                                {{-- Tombol Duplikasi Pertanyaan --}}
                                <button type="button" class="btn btn-sm" style="background:#ea580c;color:#fff;"
                                    title="Duplikasi Pertanyaan dari Paket Lain" data-toggle="modal"
                                    data-target="#modalCopyFrom-{{ $q->id }}">
                                    <i class="fas fa-copy"></i>
                                </button>

                                <a href="{{ route('admin.questionnaires.edit', $q) }}" class="btn btn-warning btn-sm"
                                    title="Edit Paket">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.questionnaires.destroy', $q) }}" method="POST"
                                    class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Paket">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- ============================== --}}
                        {{-- MODAL IMPORT JAWABAN per item  --}}
                        {{-- ============================== --}}
                        <div class="modal fade" id="modalImportResponses-{{ $q->id }}" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header text-white" style="background:#7c3aed;">
                                        <h5 class="modal-title">
                                            <i class="fas fa-file-import mr-2"></i>Import Jawaban —
                                            {{ Str::limit($q->title, 40) }}
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.questionnaires.import-responses', $q->id) }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-body">

                                            {{-- Panduan --}}
                                            <div class="alert alert-info py-2 mb-3">
                                                <strong><i class="fas fa-info-circle"></i> Format kolom Excel yang wajib
                                                    ada:</strong>
                                                <ul class="mb-0 mt-1 pl-3" style="font-size:0.875rem;line-height:1.8;">
                                                    <li><code>Id Response</code> — nomor/ID unik per responden</li>
                                                    <li><code>Kode Prodi</code> — kode program studi</li>
                                                    <li><strong>Kolom jawaban</strong> — header harus <em>sama persis</em>
                                                        dengan teks pertanyaan di sistem, nilai = angka</li>
                                                </ul>
                                            </div>

                                            {{-- Upload --}}
                                            <div class="form-group mb-0">
                                                <label for="excel_responses_{{ $q->id }}">File Excel Jawaban <span
                                                        class="text-danger">*</span></label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input"
                                                        id="excel_responses_{{ $q->id }}" name="excel_file"
                                                        accept=".xlsx,.xls,.csv">
                                                    <label class="custom-file-label"
                                                        for="excel_responses_{{ $q->id }}">Pilih file...</label>
                                                </div>
                                                <small class="form-text text-muted">Format: .xlsx, .xls, atau .csv. Maks:
                                                    20MB.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn text-white" style="background:#7c3aed;">
                                                <i class="fas fa-upload"></i> Import Sekarang
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- ============================== --}}
                        {{-- MODAL DUPLIKASI PERTANYAAN     --}}
                        {{-- ============================== --}}
                        <div class="modal fade" id="modalCopyFrom-{{ $q->id }}" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header text-white" style="background:#ea580c;">
                                        <h5 class="modal-title">
                                            <i class="fas fa-copy mr-2"></i>Duplikasi Pertanyaan ke:
                                            {{ Str::limit($q->title, 35) }}
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.questionnaires.copy-from', $q->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="alert alert-warning py-2">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <strong>Perhatian:</strong> Paket <strong>"{{ $q->title }}"</strong>
                                                harus masih kosong (belum punya pertanyaan). Jika sudah ada pertanyaan,
                                                proses akan dibatalkan.
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold">Salin Pertanyaan dari Paket: <span
                                                        class="text-danger">*</span></label>
                                                <select name="source_id" class="form-control" required>
                                                    <option value="">— Pilih paket sumber —</option>
                                                    @foreach ($questionnaires as $src)
                                                        @if ($src->id !== $q->id)
                                                            <option value="{{ $src->id }}">{{ $src->title }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                                <small class="text-muted">Semua segmen, pertanyaan, opsi, dan target akan
                                                    disalin persis.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn text-white" style="background:#ea580c;">
                                                <i class="fas fa-copy"></i> Duplikasi Sekarang
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada paket kuesioner yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Update label custom-file saat file dipilih
        document.querySelectorAll('.custom-file-input').forEach(function(input) {
            input.addEventListener('change', function() {
                var fileName = this.files[0] ? this.files[0].name : 'Pilih file...';
                this.nextElementSibling.textContent = fileName;
            });
        });
    </script>
@endpush
