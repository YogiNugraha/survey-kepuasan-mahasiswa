@extends('layouts.admin.app')
@section('title', isset($studyProgram) ? 'Edit Data Program Studi' : 'Tambah Data Program Studi')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ isset($studyProgram) ? 'Form Edit' : 'Form Tambah' }}</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form
            action="{{ isset($studyProgram) ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store') }}"
            method="POST">
            @csrf
            @if (isset($studyProgram))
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
                    <label for="faculty_id">Fakultas</label>
                    <select name="faculty_id" id="faculty_id" class="form-control" required>
                        <option value="">-- Pilih Fakultas --</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty->id }}"
                                {{ old('faculty_id', $studyProgram->faculty_id ?? '') == $faculty->id ? 'selected' : '' }}>
                                {{ $faculty->name }} ({{ $faculty->code }})
                            </option>
                        @endforeach
                    </select>
                </div>



                <div class="form-group">
                    <label for="code">Kode Program Studi</label>
                    <input type="text" name="code" class="form-control" id="code" placeholder="Misal: SI"
                        value="{{ old('code', $studyProgram->code ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="short_name">Singkatan Program Studi</label>
                    <input type="text" name="short_name" class="form-control" id="short_name" placeholder="Misal: SI"
                        value="{{ old('short_name', $studyProgram->short_name ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="name">Nama Program Studi</label>
                    <input type="text" name="name" class="form-control" id="name"
                        placeholder="Misal: Sistem Informasi" value="{{ old('name', $studyProgram->name ?? '') }}" required>
                </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.study-programs.index') }}" class="btn btn-default float-right">Batal</a>
            </div>
        </form>
    </div>
@endsection
