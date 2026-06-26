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

        <form action="{{ route('admin.update-book-details', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-5">
                <div class="col-md-4">
                    <div class="text-uppercase fw-semibold d-flex align-items-center gap-3 mb-3">
                        <i class="text-primary fas fa-info-circle" style="color: #374151;"></i>
                        <span style="letter-spacing: 1px;">Book Cover</span>
                    </div>

                    <div class="book-cover mb-4">
                        @if ($book->cover_image)
                            @php
                                $coverImage = filter_var($book->cover_image, FILTER_VALIDATE_URL)
                                    ? $book->cover_image
                                    : asset('books/' . $book->cover_image);
                            @endphp

                            <img id="coverPreview" src="{{ $coverImage }}" alt="Book cover {{ $book->title }}"
                                class="cover-image" loading="lazy">
                        @else
                            <div class="cover-placeholder">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                        @endif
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
                                value="{{ old('isbn', $book->isbn) }}">
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Published Year</small>
                            <input type="number" class="form-control" id="published_year" name="published_year"
                                value="{{ old('published_year', $book->published_year) }}">
                        </div>

                        <div class="col-md-12">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Book Title</small>
                            <input type="string" class="form-control" id="title" name="title"
                                value="{{ old('title', $book->title) }}">
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Author</small>
                            <input type="string" class="form-control" id="author" name="author"
                                value="{{ old('author', $book->author) }}">
                        </div>

                        <div class="col-md-6">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Publisher</small>
                            <input type="string" class="form-control" id="publisher" name="publisher"
                                value="{{ old('publisher', $book->publisher) }}">
                        </div>

                        <div class="col-md-12">
                            <small class="text-title text-secondary fw-semibold mb-2 d-flex">Description</small>
                            <textarea class="form-control" name="description" id="description" rows="5" style="resize: none;">{{ old('description', $book->description) }}</textarea>
                        </div>
                    </div>

                    <div class="text-uppercase fw-semibold d-flex align-items-center gap-3">
                        <i class="text-primary fas fa-info-circle" style="color: #374151;"></i>
                        <span style="letter-spacing: 1px;">Inventory Management</span>
                    </div>

                    <hr class="my-3">

                    <div class="bg-light rounded-4 p-4 mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-title text-secondary fw-semibold mb-2 d-flex">Total Stock</small>
                                <input type="number" class="form-control" id="total_stock" name="total_stock"
                                    min="1" value="{{ old('total_stock', $book->total_stock) }}">
                                <small class="text-secondary fst-italic">* Changing this value automatically updates the
                                    available stock.</small>
                            </div>

                            <div class="col-md-6">
                                <small class="text-title text-secondary fw-semibold mb-2 d-flex">Available Stock</small>
                                <input type="number" class="form-control" id="available_stock" name="available_stock"
                                    value="{{ old('available_stock', $book->available_stock) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('admin.book-management') }}" class="btn button-light px-4">Cancel</a>

                        <button type="submit" class="btn button-primary px-4">
                            <i class="fas fa-save me-2"></i>
                            Save Changes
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
            const bookCover = document.querySelector('.book-cover');

            if (!coverFile || !bookCover) return;

            coverFile.addEventListener('change', function() {
                const file = this.files[0];

                if (!file) return;

                let coverPreview = document.getElementById('coverPreview');

                if (!coverPreview) {
                    const placeholder = bookCover.querySelector('.cover-placeholder');

                    if (placeholder) {
                        placeholder.remove();
                    }

                    coverPreview = document.createElement('img');
                    coverPreview.id = 'coverPreview';
                    coverPreview.className = 'cover-image';
                    bookCover.appendChild(coverPreview);
                }

                coverPreview.src = URL.createObjectURL(file);
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const totalStock = document.getElementById('total_stock');
            const availableStock = document.getElementById('available_stock');

            let previousTotal = parseInt(totalStock.value) || 0;

            totalStock.addEventListener('input', function() {
                let currentTotal = parseInt(totalStock.value) || 0;
                let currentAvailable = parseInt(availableStock.value) || 0;

                const diff = currentTotal - previousTotal;

                if (diff < 0 && currentAvailable <= 0) {
                    totalStock.value = previousTotal;
                    return;
                }

                let newAvailable = currentAvailable + diff;

                if (newAvailable < 0) {
                    newAvailable = 0;
                    totalStock.value = previousTotal;
                    return;
                }

                availableStock.value = newAvailable;
                previousTotal = currentTotal;
            });
        });
    </script>
@endsection
