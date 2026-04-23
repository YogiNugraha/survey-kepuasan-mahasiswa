@extends('layouts.admin.app')
@section('title', isset($question) ? 'Edit Pertanyaan' : 'Tambah Pertanyaan')

@push('styles')
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endpush

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.questions.index', ['segment_id' => $segment->id]) }}" class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left"></i> Batal / Kembali
        </a>
    </div>

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ isset($question) ? 'Edit Pertanyaan' : 'Tambah Pertanyaan Baru' }} - Segmen:
                {{ $segment->name }}</h3>
        </div>
        <form action="{{ isset($question) ? route('admin.questions.update', $question) : route('admin.questions.store') }}"
            method="POST">
            @csrf
            @if (isset($question))
                @method('PUT')
            @endif

            <input type="hidden" name="segment_id" value="{{ $segment->id }}">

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

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Teks Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="question_text" class="form-control" rows="3" required>{{ old('question_text', $question->question_text ?? '') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Keterangan Tambahan (Opsional)</label>
                                <input type="text" name="help_text" class="form-control"
                                    value="{{ old('help_text', $question->help_text ?? '') }}"
                                    placeholder="Contoh: Isikan dengan jujur">
                                <small class="text-muted">Teks kecil di bawah pertanyaan (Help block).</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Teks Placeholder (Opsional)</label>
                                <input type="text" name="placeholder" class="form-control"
                                    value="{{ old('placeholder', $question->placeholder ?? '') }}"
                                    placeholder="Contoh: Ketik di sini...">
                                <small class="text-muted">Hanya berlaku untuk tipe input teks/angka.</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipe Inputan <span class="text-danger">*</span></label>
                                    <select name="type" id="question_type" class="form-control" required>
                                        <option value="radio"
                                            {{ old('type', $question->type ?? '') == 'radio' ? 'selected' : '' }}>Pilihan
                                            Tunggal (Radio)</option>
                                        <option value="checkbox"
                                            {{ old('type', $question->type ?? '') == 'checkbox' ? 'selected' : '' }}>
                                            Pilihan Ganda (Checkbox)</option>
                                        <option value="select"
                                            {{ old('type', $question->type ?? '') == 'select' ? 'selected' : '' }}>Dropdown
                                            Select</option>
                                        <option value="text"
                                            {{ old('type', $question->type ?? '') == 'text' ? 'selected' : '' }}>Isian Teks
                                            Singkat</option>
                                        <option value="textarea"
                                            {{ old('type', $question->type ?? '') == 'textarea' ? 'selected' : '' }}>Isian
                                            Teks Panjang</option>
                                        <option value="number"
                                            {{ old('type', $question->type ?? '') == 'number' ? 'selected' : '' }}>Angka
                                            (Number)</option>
                                        <option value="email"
                                            {{ old('type', $question->type ?? '') == 'email' ? 'selected' : '' }}>Email
                                        </option>
                                        <option value="date"
                                            {{ old('type', $question->type ?? '') == 'date' ? 'selected' : '' }}>Tanggal
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Wajib Diisi? <span class="text-danger">*</span></label>
                                    <select name="is_required" class="form-control" required>
                                        <option value="1"
                                            {{ old('is_required', $question->is_required ?? 1) == 1 ? 'selected' : '' }}>
                                            Ya, Wajib</option>
                                        <option value="0"
                                            {{ old('is_required', $question->is_required ?? 1) == 0 ? 'selected' : '' }}>
                                            Tidak, Opsional</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Urutan Tampil <span class="text-danger">*</span></label>
                                    <input type="number" name="order" class="form-control"
                                        value="{{ old('order', $question->order ?? 1) }}" required>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <!-- OPTIONS SECTION -->
                        <div id="options_section" style="display: none;">
                            <label>Pilihan Jawaban (Options)</label>
                            <div class="alert alert-info py-1 px-2" style="font-size: 0.9em;">
                                Kosongkan `Nilai/Value` jika tidak mendasarkan pada scoring (misal Skala Likert).
                            </div>

                            <table class="table table-bordered table-sm" id="dynamic_options_table">
                                <thead>
                                    <tr>
                                        <th>Teks Pilihan</th>
                                        <th style="width: 150px">Nilai / Value</th>
                                        <th style="width: 50px">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($question) && in_array($question->type, ['radio', 'checkbox', 'select']) && $question->options->count() > 0)
                                        @foreach ($question->options as $opt)
                                            <tr>
                                                <td><input type="text" name="options[]" class="form-control"
                                                        value="{{ $opt->option_text }}" required></td>
                                                <td><input type="number" name="option_values[]" class="form-control"
                                                        value="{{ $opt->value }}"></td>
                                                <td><button type="button" class="btn btn-danger btn-sm btn-remove-row"><i
                                                            class="fas fa-times"></i></button></td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <!-- Default empty row -->
                                        <tr>
                                            <td><input type="text" name="options[]" class="form-control"
                                                    placeholder="Contoh: Sangat Setuju" required></td>
                                            <td><input type="number" name="option_values[]" class="form-control"
                                                    placeholder="4"></td>
                                            <td><button type="button" class="btn btn-danger btn-sm btn-remove-row"><i
                                                        class="fas fa-times"></i></button></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <button type="button" id="btn_add_option" class="btn btn-sm btn-success mt-1"><i
                                    class="fas fa-plus"></i> Tambah Pilihan</button>
                        </div>

                    </div>
                    <!-- SIDEBAR KANAN: TARGET PRODI -->
                    <div class="col-md-4">
                        <div class="card card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title">Target Pertanyaan</h3>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small">Secara default, jika dibiarkan kosong, pertanyaan ini akan
                                    muncul untuk <b>Semua Prodi/Fakultas</b>.</p>

                                <div class="form-group">
                                    <label>Hanya Tampilkan Untuk Prodi:</label>
                                    <select class="select2bs4" multiple="multiple" name="target_study_programs[]"
                                        data-placeholder="Pilih Prodi Spesifik" style="width: 100%;">
                                        @foreach ($studyPrograms as $sp)
                                            @php
                                                $isSelected = false;
                                                if (old('target_study_programs')) {
                                                    $isSelected = in_array($sp->id, old('target_study_programs'));
                                                } elseif (isset($selectedTargets)) {
                                                    $isSelected = in_array($sp->id, $selectedTargets);
                                                }
                                            @endphp
                                            <option value="{{ $sp->id }}" {{ $isSelected ? 'selected' : '' }}>
                                                {{ $sp->faculty->short_name }} - {{ $sp->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- /.card-body -->

            <div class="card-footer">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Simpan
                    Pertanyaan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
        $(function() {
            // Initialize Select2 Elements
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })

            // On Type Change Logic
            const typeSelect = $('#question_type');
            const optionsSection = $('#options_section');

            function toggleOptionsSection() {
                const type = typeSelect.val();
                if (type === 'radio' || type === 'checkbox' || type === 'select') {
                    optionsSection.show();
                    // Enable inputs
                    $('#options_section input').prop('disabled', false);
                } else {
                    optionsSection.hide();
                    // Disable inputs to avoid sending unnecessary array
                    $('#options_section input').prop('disabled', true);
                }
            }

            // Run on load
            toggleOptionsSection();

            // Run on change
            typeSelect.change(function() {
                toggleOptionsSection();
            });

            // Add Row Logic
            $('#btn_add_option').click(function() {
                const html = `
                <tr>
                    <td><input type="text" name="options[]" class="form-control" placeholder="Pilihan baru..." required></td>
                    <td><input type="number" name="option_values[]" class="form-control"></td>
                    <td><button type="button" class="btn btn-danger btn-sm btn-remove-row"><i class="fas fa-times"></i></button></td>
                </tr>
            `;
                $('#dynamic_options_table tbody').append(html);
            });

            // Remove Row Logic
            $(document).on('click', '.btn-remove-row', function() {
                // pastikan sisa minimal 1 baris
                if ($('#dynamic_options_table tbody tr').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    alert('Minimal harus ada 1 pilihan jawaban.');
                }
            });
        });
    </script>
@endpush
