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
                        <th>Aksi</th>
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
                                    <i class="fas fa-list"></i> Builder Pertanyaan
                                </a>
                                <a href="{{ route('admin.questionnaires.report', $q->id) }}" class="btn btn-success btn-sm"
                                    title="Lihat Laporan & Analitik">
                                    <i class="fas fa-chart-pie"></i> Laporan
                                </a>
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
