@extends('layouts.admin.app')
@section('title', 'Manajemen Segmen Kuesioner')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Segmen</h3>
            <div class="card-tools">
                <a href="{{ route('admin.question-segments.create', ['questionnaire_id' => $questionnaire->id]) }}"
                    class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Segmen
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Nama Segmen</th>
                        <th>Deskripsi</th>
                        <th>Urutan</th>
                        <th style="width: 270px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($segments as $segment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $segment->name }}</td>
                            <td>{{ Str::limit($segment->description, 50) }}</td>
                            <td><span class="badge bg-info">{{ $segment->order }}</span></td>
                            <td>
                                <a href="{{ route('admin.questions.index', ['segment_id' => $segment->id]) }}"
                                    class="btn btn-info btn-sm">
                                    <i class="fas fa-list"></i> Pertanyaan
                                </a>
                                <a href="{{ route('admin.question-segments.edit', $segment) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.question-segments.destroy', $segment) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus segmen ini? Semua pertanyaan didalamnya akan terhapus.')">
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
                            <td colspan="5" class="text-center">Belum ada data segmen</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
