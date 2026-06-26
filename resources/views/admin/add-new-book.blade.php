@extends('base.base')

@section('content')
    {{-- Back --}}
    <a href="{{ route('admin.book-management') }}" class="btn button-light px-3 py-2 mb-4">
        <i class="fa-solid fa-arrow-left me-2"></i>
        Back
    </a>

    <div class="edit-card p-4">
        <div class="d-flex align-items-center" style="color: #03346E;">
            <i class="fs-4 fas fa-edit me-3"></i>
            <h4 class="fw-bold mb-0">
                Edit Book Details & Inventory
            </h4>
        </div>

        <hr>

        <form action="{{ route('admin.save-book') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-5">
                <div class="col-md-4">
                    <div class="text-uppercase fw-semibold d-flex align-items-center gap-3 mb-3">
                        <i class="text-primary fas fa-info-circle" style="color: #374151;"></i>
                        <span style="letter-spacing: 1px;">Book Cover</span>
                    </div>

                    <div class="book-cover mb-4">
                        <div class="cover-placeholder" id="coverPlaceholder">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                        <img id="coverPreview" alt="Book cover" class="cover-image d-none" loading="lazy">
                    </div>

                    {{-- File Input --}}
                    <div id="fileInputWrapper">
                        <input id="coverFile" type="file" name="cover_image" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="text-uppercase fw-semibold d-flex align-items-center gap-3">
                        <i class="text-primary fas fa-info-circle" style="color: #374151;"></i>
                        <span style="letter-spacing: 1px;">Book Information</span>
                    </div>

                    <hr class="my-3">

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">ISBN</small>
                            <input type="string" class="form-control" id="isbn" name="isbn"
                                value="{{ old('isbn') }}">
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Published Year</small>
                            <input type="number" class="form-control" id="published_year" name="published_year"
                                value="{{ old('published_year') }}">
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Book Title</small>
                            <input type="string" class="form-control" id="title" name="title"
                                value="{{ old('title') }}">
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Genre</small>
                            <select class="form-select" id="category" name="category">
                                <option value="" selected disabled>Select a category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Author</small>
                            <input type="string" class="form-control" id="author" name="author"
                                value="{{ old('author') }}">
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Publisher</small>
                            <input type="string" class="form-control" id="publisher" name="publisher"
                                value="{{ old('publisher') }}">
                        </div>

                        <div class="col-md-12">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Description</small>
                            <textarea class="form-control" name="description" id="description" rows="5" style="resize: none;">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="text-uppercase fw-semibold d-flex align-items-center gap-3">
                        <i class="text-primary fas fa-info-circle" style="color: #374151;"></i>
                        <span style="letter-spacing: 1px;">Inventory Management</span>
                    </div>

                    <hr class="my-3">

                    <div class="bg-light rounded-4 p-4 mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-title text-secondary fw-semibold mb-2 d-flex">Total Stock</small>
                                <input type="number" class="form-control" id="total_stock" name="total_stock"
                                    min="1" value="1">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('admin.book-management') }}" class="btn button-light px-4">Cancel</a>

                        <button type="submit" class="btn button-primary px-4">
                            <i class="fas fa-save me-2"></i>
                            Save Collection
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <style>
        .book-cover {
            position: relative;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cover-image {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            border-radius: 8px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .15);
        }

        .cover-placeholder {
            width: 300px;
            height: 400px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #03346E 0%, #0f9b8e 100%);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .15);
        }

        .cover-placeholder i {
            font-size: 4rem;
            color: rgba(255, 255, 255, .35);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #03346E;
        }

        .edit-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eef0f2;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            height: 100%;
        }

        .text-title {
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const coverFile = document.getElementById('coverFile');
            const coverPreview = document.getElementById('coverPreview');
            const coverPlaceholder = document.getElementById('coverPlaceholder');

            if (!coverFile || !coverPreview || !coverPlaceholder) return;

            coverFile.addEventListener('change', function() {
                const file = this.files[0];

                if (!file) return;

                coverPreview.src = URL.createObjectURL(file);
                coverPreview.classList.remove('d-none');
                coverPlaceholder.classList.add('d-none');
            });
        });
    </script>
@endsection
