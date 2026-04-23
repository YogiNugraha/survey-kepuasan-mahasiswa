@extends('layouts.admin.app')
@section('title', isset($questionnaire) ? 'Edit Paket Kuesioner' : 'Tambah Paket Kuesioner')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ isset($questionnaire) ? 'Form Edit Paket Kuesioner' : 'Form Tambah Paket Kuesioner' }}
            </h3>
        </div>
        <form
            action="{{ isset($questionnaire) ? route('admin.questionnaires.update', $questionnaire) : route('admin.questionnaires.store') }}"
            method="POST">
            @csrf
            @if (isset($questionnaire))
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
                    <label for="title">Judul Paket Kuesioner <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" id="title"
                        placeholder="Misal: Kuesioner Kepuasan Layanan Mahasiswa 2026"
                        value="{{ old('title', $questionnaire->title ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Singkat (Opsional)</label>
                    <textarea name="description" class="form-control" id="description" rows="3"
                        placeholder="Jelaskan tujuan dari kuesioner ini...">{{ old('description', $questionnaire->description ?? '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="start_date">Tanggal Mulai (Opsional)</label>
                            <input type="date" name="start_date" class="form-control" id="start_date"
                                value="{{ old('start_date', $questionnaire->start_date ?? '') }}">
                            <small class="text-muted">Kosongkan jika kuesioner dibuka kapan saja.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_date">Tanggal Berakhir (Opsional)</label>
                            <input type="date" name="end_date" class="form-control" id="end_date"
                                value="{{ old('end_date', $questionnaire->end_date ?? '') }}">
                            <small class="text-muted">Lewat batas tanggal ini, mahasiswa tidak bisa lagi mengisi.</small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                        <input type="checkbox" class="custom-control-input" id="customSwitchPublish" name="is_published"
                            value="1" {{ old('is_published', $questionnaire->is_published ?? 0) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="customSwitchPublish">Publish Kuesioner Ini?</label>
                    </div>
                    <small class="text-muted d-block mt-1">Jika belum di-publish (Draft), link kuesioner tidak akan bisa
                        diakses walau sudah memasuki tanggal mulai.</small>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Paket</button>
                <a href="{{ route('admin.questionnaires.index') }}" class="btn btn-default float-right">Batal</a>
            </div>
        </form>
    </div>
@endsection
