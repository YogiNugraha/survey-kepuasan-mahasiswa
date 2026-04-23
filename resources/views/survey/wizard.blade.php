@extends('layouts.frontend')

@section('title', ' - Isi Kuesioner')

@push('styles')
    <style>
        .wizard-step {
            display: none;
        }

        .wizard-step.active {
            display: block;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .progress {
            height: 10px;
            border-radius: 5px;
        }

        .question-card {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .question-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .required-asterisk {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
@endpush

@section('content')
    <div class="card mt-4 border-top-primary" style="border-top: 5px solid #0d6efd;">
        <div class="card-header bg-white pb-0 border-bottom-0 pt-4 px-4">
            <h3 class="fw-bold mb-1">{{ $questionnaire->title }}</h3>
            <p class="text-muted small mb-3">Mohon perhatikan setiap pertanyaan dan isi sesuai dengan keadaan sebenarnya.</p>

            <!-- Progress Bar -->
            <div class="mb-4">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span id="progress-text">Memuat...</span>
                    <span id="progress-percentage">0%</span>
                </div>
                <div class="progress">
                    <div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                        role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>

        <div class="card-body p-4 bg-light" id="wizard-container"
            style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">

            <div class="text-center py-5" id="loading-spinner">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Mempersiapkan Kuesioner...</p>
            </div>

            <!-- Form Area (Empty initially, populated by AJAX) -->
            <form id="surveyForm" action="#" method="POST" onsubmit="return false;">
                @csrf
                <div id="segments-wrapper"></div>

                <div class="d-flex justify-content-between mt-4" id="navigation-buttons" style="display: none !important;">
                    <button type="button" class="btn btn-outline-secondary px-4" id="btn-prev" style="display: none;"><i
                            class="fas fa-arrow-left me-2"></i> Sebelumnya</button>
                    <button type="button" class="btn btn-primary px-5 ms-auto" id="btn-next">Lanjut <i
                            class="fas fa-arrow-right ms-2"></i></button>
                    <button type="button" class="btn btn-success px-5 ms-auto" id="btn-submit" style="display: none;"><i
                            class="fas fa-paper-plane me-2"></i> Kirim Kuesioner</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let segments = [];
            let currentStepIndex = 0;

            // Fetch Data from Server
            $.ajax({
                url: "{{ route('survey.api.questions', $questionnaire->slug) }}",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    segments = response.segments;
                    $('#loading-spinner').hide();

                    if (segments.length === 0) {
                        $('#segments-wrapper').html(
                            '<div class="alert alert-warning">Belum ada pertanyaan kuesioner yang tersedia untuk Anda.</div>'
                        );
                        return;
                    }

                    renderAllSegments();
                    showStep(currentStepIndex);
                    $('#navigation-buttons').show();
                },
                error: function() {
                    $('#loading-spinner').html(
                        '<div class="alert alert-danger">Terjadi kesalahan memuat kuesioner. Silakan refresh halaman.</div>'
                    );
                }
            });

            function renderAllSegments() {
                let wrapper = $('#segments-wrapper');
                wrapper.empty();

                segments.forEach((segment, sIndex) => {
                    let segmentHtml = `
                    <div class="wizard-step" id="step-${sIndex}">
                        <h4 class="fw-bold text-primary mb-1">${segment.name}</h4>
                        ${segment.description ? `<p class="text-muted mb-4">${segment.description}</p>` : '<div class="mb-4"></div>'}
                `;

                    segment.questions.forEach((q, qIndex) => {
                        let reqAsterisk = q.is_required ?
                            '<span class="required-asterisk">*</span>' : '';
                        let reqAttr = q.is_required ? 'required' : '';
                        let inputName = `answers[${q.id}]`;
                        let inputHtml = '';

                        // Switch by type
                        switch (q.type) {
                            case 'radio':
                                q.options.forEach(opt => {
                                    inputHtml += `
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="${inputName}" id="q${q.id}_opt${opt.id}" value="${opt.value ?? opt.text}" ${reqAttr}>
                                    <label class="form-check-label" for="q${q.id}_opt${opt.id}">${opt.text}</label>
                                </div>`;
                                });
                                break;
                            case 'checkbox':
                                q.options.forEach(opt => {
                                    inputHtml += `
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="${inputName}[]" id="q${q.id}_opt${opt.id}" value="${opt.value ?? opt.text}">
                                    <label class="form-check-label" for="q${q.id}_opt${opt.id}">${opt.text}</label>
                                </div>`;
                                });
                                if (q.is_required) {
                                    // For checkbox required, we handle manually in validate
                                    inputHtml +=
                                        `<input type="hidden" class="checkbox-required-flag" data-name="${inputName}[]" value="1">`;
                                }
                                break;
                            case 'select':
                                inputHtml +=
                                    `<select class="form-select" name="${inputName}" ${reqAttr}><option value="">-- Pilih --</option>`;
                                q.options.forEach(opt => {
                                    inputHtml +=
                                        `<option value="${opt.value ?? opt.text}">${opt.text}</option>`;
                                });
                                inputHtml += `</select>`;
                                break;
                            case 'text':
                                inputHtml +=
                                    `<input type="text" class="form-control" name="${inputName}" placeholder="${q.placeholder || ''}" ${reqAttr}>`;
                                break;
                            case 'textarea':
                                inputHtml +=
                                    `<textarea class="form-control" name="${inputName}" rows="3" placeholder="${q.placeholder || ''}" ${reqAttr}></textarea>`;
                                break;
                            case 'number':
                                inputHtml +=
                                    `<input type="number" class="form-control" name="${inputName}" placeholder="${q.placeholder || ''}" ${reqAttr}>`;
                                break;
                            case 'email':
                                inputHtml +=
                                    `<input type="email" class="form-control" name="${inputName}" placeholder="${q.placeholder || ''}" ${reqAttr}>`;
                                break;
                            case 'date':
                                inputHtml +=
                                    `<input type="date" class="form-control" name="${inputName}" ${reqAttr}>`;
                                break;
                        }

                        segmentHtml += `
                        <div class="question-card">
                            <div class="question-title">${sIndex + 1}.${qIndex + 1}. ${q.question_text} ${reqAsterisk}</div>
                            ${q.help_text ? `<div class="text-muted small mb-3">${q.help_text}</div>` : ''}
                            <div class="question-input mt-2">
                                ${inputHtml}
                            </div>
                        </div>
                    `;
                    });

                    segmentHtml += `</div>`;
                    wrapper.append(segmentHtml);
                });
            }

            function showStep(index) {
                $('.wizard-step').removeClass('active');
                $(`#step-${index}`).addClass('active');

                // Progress bar
                let progressPercent = ((index + 1) / segments.length) * 100;
                $('#progress-bar').css('width', progressPercent + '%');
                $('#progress-percentage').text(Math.round(progressPercent) + '%');
                $('#progress-text').text(`Bagian ${index + 1} dari ${segments.length}`);

                // Buttons
                if (index === 0) {
                    $('#btn-prev').hide();
                } else {
                    $('#btn-prev').show();
                }

                if (index === segments.length - 1) {
                    $('#btn-next').hide();
                    $('#btn-submit').show();
                } else {
                    $('#btn-next').show();
                    $('#btn-submit').hide();
                }
            }

            function validateCurrentStep() {
                let isValid = true;
                let currentStepObj = $(`#step-${currentStepIndex}`);

                // Clear previous validation styles
                currentStepObj.find('.is-invalid').removeClass('is-invalid');
                currentStepObj.find('.question-card.border-danger').removeClass('border-danger');

                // Validate standard HTML5 required attributes
                currentStepObj.find('[required]').each(function() {
                    if ($(this).is(':radio')) {
                        let name = $(this).attr('name');
                        if ($(`input[name="${name}"]:checked`).length === 0) {
                            isValid = false;
                            $(this).closest('.question-card').addClass('border-danger');
                        } else {
                            $(this).closest('.question-card').removeClass('border-danger');
                        }
                    } else if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                // Validate checkboxes (at least one checked if required)
                currentStepObj.find('.checkbox-required-flag').each(function() {
                    let name = $(this).data('name');
                    if ($(`input[name="${name}"]:checked`).length === 0) {
                        isValid = false;
                        $(this).closest('.question-card').addClass('border-danger');
                    } else {
                        $(this).closest('.question-card').removeClass('border-danger');
                    }
                });

                if (!isValid) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Mohon isi semua pertanyaan yang wajib dijawab (*).',
                        confirmButtonColor: '#0d6efd'
                    });
                }

                return isValid;
            }

            $('#btn-next').click(function() {
                if (validateCurrentStep()) {
                    currentStepIndex++;
                    showStep(currentStepIndex);
                    window.scrollTo(0, 0);
                }
            });

            $('#btn-prev').click(function() {
                currentStepIndex--;
                showStep(currentStepIndex);
                window.scrollTo(0, 0);
            });

            $('#btn-submit').click(function() {
                if (validateCurrentStep()) {
                    Swal.fire({
                        title: 'Kirim Kuesioner?',
                        text: "Pastikan semua jawaban Anda sudah sesuai.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Kirim Sekarang'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#btn-submit').prop('disabled', true).html(
                                '<i class="fas fa-spinner fa-spin"></i> Mengirim...');
                            let formData = $('#surveyForm').serialize();

                            $.ajax({
                                url: "{{ route('survey.submit', $questionnaire->slug) }}",
                                type: "POST",
                                data: formData,
                                dataType: "json",
                                success: function(res) {
                                    if (res.success) {
                                        Swal.fire({
                                            title: 'Berhasil!',
                                            text: res.message,
                                            icon: 'success',
                                            confirmButtonText: 'Tutup'
                                        }).then(() => {
                                            window.location.href =
                                                "{{ route('survey.show', $questionnaire->slug) }}";
                                        });
                                    } else {
                                        Swal.fire('Error', res.message, 'error');
                                        $('#btn-submit').prop('disabled', false).html(
                                            '<i class="fas fa-paper-plane me-2"></i> Kirim Kuesioner'
                                            );
                                    }
                                },
                                error: function(err) {
                                    Swal.fire('Error',
                                        'Terjadi kesalahan sistem saat mengirim jawaban.',
                                        'error');
                                    $('#btn-submit').prop('disabled', false).html(
                                        '<i class="fas fa-paper-plane me-2"></i> Kirim Kuesioner'
                                        );
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>
@endpush
