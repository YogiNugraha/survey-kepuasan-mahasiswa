@extends('layouts.admin.app')
@section('title', 'Data Program Studi')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Program Studi</h3>
            <div class="card-tools">
                <a href="{{ route('admin.study-programs.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Prodi
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Fakultas</th>
                        <th>Kode Prodi</th>
                        <th>Nama Program Studi</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($studyPrograms as $prodi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $prodi->faculty->name }}</td>
                            <td>{{ $prodi->code }}</td>
                            <td>{{ $prodi->name }}</td>
                            <td>
                                <a href="{{ route('admin.study-programs.edit', $prodi) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.study-programs.destroy', $prodi) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus prodi ini?')">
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
                            <td colspan="5" class="text-center">Belum ada data program studi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
