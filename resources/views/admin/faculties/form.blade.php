@extends('layouts.admin.app')
@section('title', isset($faculty) ? 'Edit Data Fakultas' : 'Tambah Data Fakultas')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ isset($faculty) ? 'Form Edit' : 'Form Tambah' }}</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form action="{{ isset($faculty) ? route('admin.faculties.update', $faculty) : route('admin.faculties.store') }}"
            method="POST">
            @csrf
            @if (isset($faculty))
                @method('PUT')
            @endif

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="code">Kode Fakultas</label>
                    <input type="text" name="code" class="form-control" id="code" placeholder="Misal: FMIPA"
                        value="{{ old('code', $faculty->code ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="short_name">Singkatan Fakultas</label>
                    <input type="text" name="short_name" class="form-control" id="short_name" placeholder="Misal: FMIPA"
                        value="{{ old('short_name', $faculty->short_name ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="name">Nama Fakultas</label>
                    <input type="text" name="name" class="form-control" id="name"
                        placeholder="Misal: Fakultas MIPA" value="{{ old('name', $faculty->name ?? '') }}" required>
                </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.faculties.index') }}" class="btn btn-default float-right">Batal</a>
            </div>
        </form>
    </div>
@endsection
