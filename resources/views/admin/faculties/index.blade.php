@extends('layouts.admin.app')
@section('title', 'Data Fakultas')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Fakultas</h3>
            <div class="card-tools">
                <a href="{{ route('admin.faculties.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Fakultas
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Kode Fakultas</th>
                        <th>Nama Fakultas</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faculties as $faculty)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $faculty->code }}</td>
                            <td>{{ $faculty->name }}</td>
                            <td>
                                <a href="{{ route('admin.faculties.edit', $faculty) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.faculties.destroy', $faculty) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Semua data relasi (Study Program dsb) akan ikut terhapus.')">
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
                            <td colspan="4" class="text-center">Belum ada data fakultas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
