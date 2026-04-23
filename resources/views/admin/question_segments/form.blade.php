@extends('layouts.admin.app')
@section('title', isset($questionSegment) ? 'Edit Segmen Kuesioner' : 'Tambah Segmen Kuesioner')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ isset($questionSegment) ? 'Form Edit' : 'Form Tambah' }} - Paket:
                {{ $questionnaire->title ?? '' }}</h3>
        </div>
        <form
            action="{{ isset($questionSegment) ? route('admin.question-segments.update', $questionSegment) : route('admin.question-segments.store') }}"
            method="POST">
            @csrf
            @if (isset($questionSegment))
                @method('PUT')
            @endif

            <input type="hidden" name="questionnaire_id"
                value="{{ $questionnaire->id ?? $questionSegment->questionnaire_id }}">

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
                    <label for="name">Nama Segmen <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" id="name"
                        placeholder="Misal: Layanan Akademik" value="{{ old('name', $questionSegment->name ?? '') }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi (Opsional)</label>
                    <textarea name="description" class="form-control" id="description" rows="3"
                        placeholder="Penjelasan singkat mengenai segmen ini">{{ old('description', $questionSegment->description ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="order">Urutan Tampil <span class="text-danger">*</span></label>
                    <input type="number" name="order" class="form-control" id="order" placeholder="Misal: 1"
                        value="{{ old('order', $questionSegment->order ?? 1) }}" required>
                    <small class="form-text text-muted">Angka lebih kecil akan tampil lebih dulu di kuesioner.</small>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.question-segments.index', ['questionnaire_id' => $questionnaire->id ?? $questionSegment->questionnaire_id]) }}"
                    class="btn btn-default float-right">Batal</a>
            </div>
        </form>
    </div>
@endsection
