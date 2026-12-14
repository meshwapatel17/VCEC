@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster')

@section('testcontent')
@php
    $gallery_images = DB::table('app_program_gallary')
        ->where('affiliate_id', $adminlogin->id)
        ->orderBy('id', 'desc')
        ->get();

    $currentDateTime = \Carbon\Carbon::now();
    $total_images = $gallery_images->count();
@endphp

<style>
    .gallery-upload-card {
        border: 2px dashed #696cff;
        border-radius: 14px;
        background: #f8f9ff;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .gallery-upload-card:hover, .gallery-upload-card.dragover {
        background: #eef0ff;
        border-color: #5f61e6;
        transform: translateY(-2px);
    }
    .gallery-upload-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #e7e7ff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        color: #696cff;
        font-size: 28px;
    }
    .preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 15px;
    }
    .preview-item {
        position: relative;
        width: 100px;
        height: 100px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .preview-item .remove-preview-btn {
        position: absolute;
        top: 4px;
        right: 4px;
        background: rgba(220, 53, 69, 0.9);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        font-size: 11px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .gallery-card {
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        position: relative;
        border: 1px solid #edf2f7;
    }
    .gallery-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.12);
    }
    .gallery-card-img-wrap {
        position: relative;
        width: 100%;
        padding-top: 68%; /* 16:11 aspect ratio */
        overflow: hidden;
        background: #f1f5f9;
    }
    .gallery-card-img-wrap img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .gallery-card:hover .gallery-card-img-wrap img {
        transform: scale(1.05);
    }
    .gallery-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.65) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .gallery-card:hover .gallery-card-overlay {
        opacity: 1;
    }
    .gallery-action-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #fff;
        color: #333;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        box-shadow: 0 4px 10px rgba(0,0,0,0.25);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .gallery-action-btn:hover {
        transform: scale(1.1);
    }
    .gallery-action-btn.btn-delete:hover {
        background: #ff3e1d;
        color: #fff;
    }
    .gallery-action-btn.btn-view:hover {
        background: #696cff;
        color: #fff;
    }
</style>

<div class="layout-page">
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            {{-- Page Header --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">
                        <i class="bx bx-images text-primary me-2"></i>Gallery Management
                    </h4>
                    <p class="text-muted mb-0">Upload, organize, and manage photos displayed on your public website gallery.</p>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                    <span class="badge bg-label-primary px-3 py-2 fs-6">
                        <i class="bx bx-photo-album me-1"></i> Total Photos: <b>{{ $total_images }}</b>
                    </span>
                    <a href="{{ url('gallery') }}" target="_blank" class="btn btn-outline-primary">
                        <i class="bx bx-link-external me-1"></i> View Live Gallery
                    </a>
                </div>
            </div>

            {{-- Upload Section --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-semibold text-primary">
                        <i class="bx bx-cloud-upload me-2"></i>Upload Photos to Gallery
                    </h5>
                    <span class="text-muted small">Supports: JPG, PNG, WEBP, GIF (Max 10MB per file)</span>
                </div>
                <div class="card-body">
                    <form id="gallery_upload_form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="affiliate_id" id="affiliate_id" value="{{ $adminlogin->id }}">

                        <div class="gallery-upload-card" id="dropzone">
                            <div class="gallery-upload-icon">
                                <i class="bx bx-cloud-upload"></i>
                            </div>
                            <h5 class="fw-bold mb-1">Drag &amp; drop photos here, or click to browse</h5>
                            <p class="text-muted small mb-3">You can select multiple images at once to upload together.</p>
                            <input type="file" name="pictures[]" id="gallery_file_input" multiple accept="image/*" class="d-none">
                            <button type="button" class="btn btn-primary px-4" onclick="$('#gallery_file_input').click();">
                                <i class="bx bx-folder-open me-1"></i> Choose Photos
                            </button>
                        </div>

                        {{-- Preview Grid Before Upload --}}
                        <div id="preview_area" class="d-none mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold text-dark">Selected Images (<span id="preview_count">0</span>):</span>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="clear_all_previews">
                                    <i class="bx bx-trash me-1"></i> Clear Selection
                                </button>
                            </div>
                            <div class="preview-container" id="preview_container"></div>

                            <div class="mt-3 text-end">
                                <button type="submit" class="btn btn-success btn-lg px-4" id="upload_submit_btn">
                                    <i class="bx bx-check-circle me-1"></i> Start Upload
                                </button>
                            </div>
                        </div>

                        {{-- Progress bar --}}
                        <div id="upload_progress_wrapper" class="progress mt-3 d-none" style="height: 10px;">
                            <div id="upload_progress_bar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%"></div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Existing Photos Grid --}}
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bx bx-grid-alt me-2 text-primary"></i>Uploaded Institute Gallery Photos
                    </h5>
                    <span class="text-muted small">Showing {{ $total_images }} photo(s)</span>
                </div>
                <div class="card-body">
                    @if($gallery_images->isEmpty())
                        <div class="text-center py-5">
                            <div class="mb-3 text-muted" style="font-size: 54px;">
                                <i class="bx bx-images"></i>
                            </div>
                            <h5 class="fw-bold text-muted">No Gallery Photos Uploaded Yet</h5>
                            <p class="text-muted small">Upload your institute's photos above so visitors and students can see them on your website gallery page.</p>
                            <button type="button" class="btn btn-primary mt-2" onclick="$('#gallery_file_input').click();">
                                <i class="bx bx-plus me-1"></i> Add First Photo
                            </button>
                        </div>
                    @else
                        <div class="row g-4" id="gallery_grid">
                            @foreach($gallery_images as $img)
                                <div class="col-6 col-md-4 col-lg-3 gallery-item-col" id="gallery_col_{{ $img->id }}">
                                    <div class="gallery-card">
                                        <div class="gallery-card-img-wrap">
                                            <img src="{{ asset($img->picture) }}" alt="Gallery Image #{{ $img->id }}" loading="lazy" onerror="this.src='https://placehold.co/400x300?text=Image+Not+Found';">
                                            <div class="gallery-card-overlay">
                                                <button type="button" class="gallery-action-btn btn-view" title="View Fullscreen" onclick="viewFullImage('{{ asset($img->picture) }}', 'Photo #{{ $img->id }}')">
                                                    <i class="bx bx-zoom-in"></i>
                                                </button>
                                                <button type="button" class="gallery-action-btn btn-delete text-danger" title="Delete Photo" onclick="deleteGalleryImage({{ $img->id }})">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="p-2 d-flex justify-content-between align-items-center bg-white border-top">
                                            <span class="badge bg-label-secondary small">#{{ $img->id }}</span>
                                            <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="deleteGalleryImage({{ $img->id }})">
                                                <i class="bx bx-trash me-1"></i>Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Lightbox Modal --}}
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold" id="imageModalTitle">Photo Preview</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-dark">
                <img id="imageModalImg" src="" alt="Preview" class="img-fluid" style="max-height: 80vh; object-fit: contain;">
            </div>
            <div class="modal-footer py-2 d-flex justify-content-between">
                <a id="imageModalDownload" href="" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bx bx-download me-1"></i> Open Original
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let selectedFiles = [];

    // Drag and Drop
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('gallery_file_input');

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('dragover');
        }, false);
    });

    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles(files);
    });

    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        for (let i = 0; i < files.length; i++) {
            if (files[i].type.startsWith('image/')) {
                selectedFiles.push(files[i]);
            }
        }
        renderPreviews();
    }

    function renderPreviews() {
        const container = $('#preview_container');
        container.empty();

        if (selectedFiles.length === 0) {
            $('#preview_area').addClass('d-none');
            return;
        }

        $('#preview_area').removeClass('d-none');
        $('#preview_count').text(selectedFiles.length);

        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const item = $(`
                    <div class="preview-item">
                        <img src="${e.target.result}" alt="${file.name}">
                        <button type="button" class="remove-preview-btn" data-index="${index}" title="Remove photo">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                `);
                container.append(item);
            };
            reader.readAsDataURL(file);
        });
    }

    $(document).on('click', '.remove-preview-btn', function() {
        const idx = $(this).data('index');
        selectedFiles.splice(idx, 1);
        renderPreviews();
    });

    $('#clear_all_previews').click(function() {
        selectedFiles = [];
        fileInput.value = '';
        renderPreviews();
    });

    // Submit form via AJAX
    $('#gallery_upload_form').on('submit', function(e) {
        e.preventDefault();

        if (selectedFiles.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Images Selected',
                text: 'Please select one or more photos to upload.'
            });
            return;
        }

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('affiliate_id', $('#affiliate_id').val());

        selectedFiles.forEach(file => {
            formData.append('pictures[]', file);
        });

        $('#upload_submit_btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Uploading...');
        $('#upload_progress_wrapper').removeClass('d-none');
        $('#upload_progress_bar').css('width', '30%');

        $.ajax({
            url: "{{ url('add_picture') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                        $('#upload_progress_bar').css('width', percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                $('#upload_progress_bar').css('width', '100%');
                Swal.fire({
                    icon: 'success',
                    title: 'Upload Successful!',
                    text: response.message || 'Photos added to gallery successfully.',
                    timer: 1600,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            },
            error: function(xhr) {
                $('#upload_submit_btn').prop('disabled', false).html('<i class="bx bx-check-circle me-1"></i> Start Upload');
                $('#upload_progress_wrapper').addClass('d-none');
                $('#upload_progress_bar').css('width', '0%');

                let errMsg = 'Something went wrong while uploading.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: errMsg
                });
            }
        });
    });

    // Delete gallery image
    function deleteGalleryImage(id) {
        Swal.fire({
            title: 'Delete this photo?',
            text: 'This photo will be permanently removed from your website gallery.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff3e1d',
            cancelButtonColor: '#8592a3',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('delete_picture') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        deleted_id: id
                    },
                    success: function() {
                        $('#gallery_col_' + id).fadeOut(300, function() {
                            $(this).remove();
                            if ($('.gallery-item-col').length === 0) {
                                window.location.reload();
                            }
                        });
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Photo deleted successfully.',
                            timer: 1300,
                            showConfirmButton: false
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Unable to delete image. Please try again.'
                        });
                    }
                });
            }
        });
    }

    // Fullscreen View
    function viewFullImage(src, title) {
        $('#imageModalImg').attr('src', src);
        $('#imageModalTitle').text(title || 'Photo Preview');
        $('#imageModalDownload').attr('href', src);
        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
        modal.show();
    }
</script>
@endsection
@endforeach
@else
<script>
    window.location = "{{ url('admin/login') }}";
</script>
@endif
