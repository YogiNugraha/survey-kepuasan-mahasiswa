@extends('layouts.frontend')

@section('title', ' - ' . $questionnaire->title)

@push('styles')
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .form-label {
            font-weight: 600;
            color: #495057;
        }
    </style>
@endpush

@section('content')
    <!-- Header Card -->
    <div class="card mt-4 border-top-primary" style="border-top: 5px solid #0d6efd;">
        <div class="card-header card-header-custom text-center">
            <h2 class="h4 mb-1 fw-bold">{{ $questionnaire->title }}</h2>
            @if ($questionnaire->description)
                <p class="text-muted mb-0 mt-2">{{ $questionnaire->description }}</p>
            @endif
        </div>
        <div class="card-body p-4">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> Kuesioner ini bersifat <strong>Anonim</strong>. Kami tidak
                mengumpulkan nama maupun NIM Anda. Identitas akademis di bawah ini hanya digunakan untuk keperluan statistik
                fakultas/program studi.
            </div>

            <form action="{{ route('survey.start', $questionnaire->slug) }}" method="POST">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4 mt-4">
                    <h5 class="fw-bold fs-6 border-bottom pb-2 mb-3">Informasi Akademis Anda</h5>

                    <div class="mb-3">
                        <label for="faculty_code" class="form-label">Fakultas <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="faculty_code" name="faculty_code" required>
                            <option value="">-- Pilih Fakultas --</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->code }}">{{ $faculty->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="study_program_code" class="form-label">Program Studi <span
                                class="text-danger">*</span></label>
                        <select class="form-select select2" id="study_program_code" name="study_program_code" required
                            disabled>
                            <option value="">-- Pilih Fakultas Terlebih Dahulu --</option>
                        </select>
                        <div id="loadingProdi" class="form-text text-primary" style="display:none;"><i
                                class="fas fa-spinner fa-spin"></i> Memuat daftar prodi...</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="academic_year" class="form-label">Tahun Akademik <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="academic_year" name="academic_year" required>
                                <option value="">-- Pilih --</option>
                                @php
                                    $currentYear = date('Y');
                                    for ($i = $currentYear; $i >= $currentYear - 4; $i--) {
                                        $label = $i . '/' . ($i + 1);
                                        echo "<option value=\"$label\">$label</option>";
                                    }
                                @endphp
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                            <select class="form-select" id="semester" name="semester" required>
                                <option value="">-- Pilih --</option>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                                <option value="Antara">Pendek / Antara</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Mulai Isi Kuesioner <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    <div class="text-center text-muted small mt-2">
                        <i class="fas fa-lock text-success ms-1"></i> Data Anda dienkripsi dan dijamin kerahasiaannya.
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                theme: 'bootstrap-5'
            });

            // Load Study Programs via AJAX when Faculty changes
            $('#faculty_code').change(function() {
                var facultyCode = $(this).val();
                var prodiSelect = $('#study_program_code');

                prodiSelect.empty().append('<option value="">-- Pilih Prodi --</option>').prop('disabled',
                    true);

                if (facultyCode) {
                    $('#loadingProdi').show();

                    $.ajax({
                        url: "{{ route('api.prodi-by-faculty') }}",
                        type: "GET",
                        data: {
                            faculty_code: facultyCode
                        },
                        dataType: "json",
                        success: function(data) {
                            $.each(data, function(key, value) {
                                prodiSelect.append('<option value="' + value.code +
                                    '">' + value.name + '</option>');
                            });
                            prodiSelect.prop('disabled', false);
                        },
                        error: function() {
                            alert('Gagal mengambil data program studi. Silakan coba lagi.');
                        },
                        complete: function() {
                            $('#loadingProdi').hide();
                        }
                    });
                }
            });
        });
    </script>
@endpush
