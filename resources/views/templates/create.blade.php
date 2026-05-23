@extends('layouts.default')
@section('title', 'Mail Template - Lasu C&S Chapter')
@section('TopSectionName', 'Create New Template')
@section('style')
    <style>
        #unsplash-results {
            max-height: 60vh;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 6px;
            scroll-behavior: smooth;
        }

        #unsplash-results::-webkit-scrollbar {
            width: 8px;
        }

        #unsplash-results::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 4px;
        }

        #unsplash-results::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.4);
        }

        #clear-image-url {
            position: absolute;
            right: 180px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 20px;
            cursor: pointer;
            z-index: 5;
            transition: color 0.2s ease;
        }

        #clear-image-url:hover {
            color: #dc3545;
        }

        #image_url {
            padding-right: 50px;
        }
    </style>
@endsection

@section('content')
    @include('includes.topsection')

    <section class="button-area">
        <div class="container box_1170 border-top-generic">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="contact-title">Add Record</h2>
                        <a href="{{ route('templates.index') }}" class="btn" style="padding: 10px">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                    <hr>

                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" id="success-alert">
                            {{ session()->get('success') }}
                        </div>
                        <script>
                            setTimeout(function() {
                                let alert = document.getElementById('success-alert');
                                if (alert) {
                                    alert.classList.remove('show');
                                    setTimeout(() => alert.remove(), 900);
                                }
                            }, 8000);
                        </script>
                    @endif

                    @if ($errors->any())
                        <div class="mx-auto text-center shadow-sm mb-3">
                            <ul class="d-md-inline-flex">
                                @foreach ($errors->all() as $error)
                                    <li class="text-danger m-2">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="col-lg-12">
                    <form class="form-contact contact_form" id="templateForm" action="{{ route('templates.store') }}"
                        enctype="multipart/form-data" method="POST" autocomplete="off">
                        @csrf

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="subject" class="form-label">
                                        Subject <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="subject" id="subject" class="form-control" minlength="5"
                                        maxlength="100" required value="{{ old('subject') }}"
                                        placeholder="Enter Subject (ex: Something big is coming!)">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="content" class="form-label">
                                        Content <span class="text-danger">*</span>
                                    </label>
                                    <input type="hidden" name="content" id="content" required>
                                    <div id="editor" class="quill-editor" style="min-height:150px;"></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="image_url" class="form-label">
                                        Add Image <small class="text-warning">(optional)</small>
                                    </label>
                                    <div class="input-group mb-2 position-relative">
                                        <input type="url" name="image_url" id="image_url" class="form-control"
                                            placeholder="Search to add Image" value="{{ old('image_url') }}" readonly>

                                        <span id="clear-image-url" title="Clear field">
                                            <i class="fa fa-times"></i>
                                        </span>

                                        <button type="button" class="btn btn-secondary" id="openUnsplashBtn"
                                            style="padding: 20px 25px;">
                                            Search Image
                                        </button>
                                    </div>

                                    <img src="{{ old('image_url', '') }}" id="selected-image-preview" class="img-fluid mt-2"
                                        style="max-height:200px; display: {{ old('image_url') ? 'block' : 'none' }};">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="image" class="form-label">
                                        Upload Flyer <small class="text-warning">(optional)</small>
                                    </label>
                                    <input type="file" name="image" id="imageUrl2" class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp">
                                    <small class="text-muted">Only JPG, JPEG, PNG, WEBP • Max 20MB</small>
                                </div>
                                <div class="my-2">
                                    <img src="" id="previewUploadImg" class="rounded border" style="display:none;"
                                        width="150" height="150" alt="Upload Preview">
                                    <span id="clearPreview" class="text-danger" style="display:none; cursor:pointer;"
                                        title="Remove Upload">
                                        <small><i class="fa fa-times"></i> Remove</small>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Add New</button>
                    </form>
                </div>
            </div>

            <!-- Unsplash Modal -->
            <div class="modal fade" id="unsplashModal" tabindex="-1" aria-labelledby="unsplashModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content p-3">

                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title" id="unsplashModalLabel">Search Images</h5>
                            <button type="button" class="btn-close" id="closeUnsplashBtn"></button>
                        </div>

                        <div class="mb-3 d-flex gap-2 p-3">
                            <input type="text" id="unsplash-search" class="form-control" autocomplete="off"
                                placeholder="Search for images...">
                            <button type="button" class="btn btn-primary px-4" id="unsplash-search-btn">Search</button>
                        </div>

                        <div class="row px-3" id="unsplash-results"></div>

                        <div class="mt-3 text-end p-3">
                            <button type="button" class="btn btn-secondary" id="closeUnsplashBottom">Close</button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        // ===== Modal instance (stored once, reused everywhere) =====
        const unsplashModalEl = document.getElementById('unsplashModal');
        let unsplashModal = null;

        function getModal() {
            if (!unsplashModal) {
                unsplashModal = new bootstrap.Modal(unsplashModalEl);
            }
            return unsplashModal;
        }

        // Open
        document.getElementById('openUnsplashBtn').addEventListener('click', function() {
            getModal().show();
        });

        // Close — X button
        document.getElementById('closeUnsplashBtn').addEventListener('click', function() {
            getModal().hide();
        });

        // Close — bottom button
        document.getElementById('closeUnsplashBottom').addEventListener('click', function() {
            getModal().hide();
        });

        // ===== Clear image URL =====
        const clearBtn = document.getElementById('clear-image-url');
        const imageInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('selected-image-preview');

        clearBtn.addEventListener('click', () => {
            imageInput.value = '';
            imagePreview.src = '';
            imagePreview.style.display = 'none';
        });

        // ===== Quill editor =====
        var quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Type your content here...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    ['link'],
                    ['clean']
                ]
            }
        });

        // ===== Form submit =====
        $("#templateForm").on("submit", function(e) {
            let quillContent = quill.root.innerHTML.trim();
            let quillEmpty = quill.getText().trim().length === 0 ||
                quillContent === "<p><br></p>" ||
                quillContent === "<br>" ||
                quillContent === "";

            if (quillEmpty) {
                e.preventDefault();
                alert("Please fill in the content field.");
                return;
            }

            $("#content").val(quillContent);
        });

        // ===== Unsplash search =====
        const UNSPLASH_KEY = "jdNwT-Xu39mdi5HJukfztWUI4zBcEGt8Oo3RynNPmhY";

        function searchUnsplash() {
            let query = document.getElementById('unsplash-search').value.trim();
            let results = document.getElementById('unsplash-results');

            if (!query) return;

            results.innerHTML = '<p class="text-muted p-3">Searching...</p>';

            axios.get('https://api.unsplash.com/search/photos', {
                    params: {
                        query,
                        per_page: 30,
                        client_id: UNSPLASH_KEY
                    }
                })
                .then(response => {
                    results.innerHTML = '';

                    if (!response.data.results.length) {
                        results.innerHTML = '<p class="text-muted p-3">No results found.</p>';
                        return;
                    }

                    response.data.results.forEach(img => {
                        let col = document.createElement('div');
                        col.classList.add('col-6', 'col-md-3', 'mb-3');
                        col.innerHTML = `
                        <img src="${img.urls.small}"
                            class="img-fluid rounded"
                            style="cursor:pointer; height:150px; object-fit:cover; width:100%;">
                    `;
                        col.querySelector('img').addEventListener('click', function() {
                            imageInput.value = img.urls.full;
                            imagePreview.src = img.urls.small;
                            imagePreview.style.display = 'block';
                            getModal().hide(); // ✅ uses stored instance
                        });
                        results.appendChild(col);
                    });
                })
                .catch(() => {
                    results.innerHTML = '<p class="text-danger p-3">Error fetching images. Check your connection.</p>';
                });
        }

        document.getElementById('unsplash-search-btn').addEventListener('click', searchUnsplash);

        // Enter key triggers search
        document.getElementById('unsplash-search').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchUnsplash();
            }
        });

        // ===== Flyer upload preview =====
        $("#imageUrl2").on("change", e => {
            let file = e.target.files[0];
            if (file) {
                $("#previewUploadImg").attr("src", URL.createObjectURL(file)).show();
                $("#clearPreview").show();
            }
        });

        $("#clearPreview").on("click", () => {
            $("#imageUrl2").val("");
            $("#previewUploadImg").hide();
            $("#clearPreview").hide();
        });
    </script>
@endsection
