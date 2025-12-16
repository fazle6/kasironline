@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div class="coffee-pattern"></div>

    <div class="container py-5 position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4" style="background: #ffffff; border: 1px solid #f0e6dc;">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-uppercase small" style="letter-spacing: 1px; opacity: 0.85;">FazzCoffee</p>
                                <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Edit Kategori</h5>
                            </div>
                            <span class="badge bg-light text-dark rounded-pill px-3 py-2" style="color:#6f4e37 !important;">Kategori</span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('categories.update', $category) }}" method="POST" class="row g-3">
                            @csrf
                            @method('PUT')

                            <div class="col-12">
                                <label for="name" class="form-label fw-semibold" style="color: #6f4e37;">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" class="form-control coffee-input @error('name') is-invalid @enderror"
                                       id="name" name="name" placeholder="Contoh: Minuman, Makanan Ringan"
                                       value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold" style="color: #6f4e37;">Deskripsi (Opsional)</label>
                                <textarea class="form-control coffee-input @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="4"
                                          placeholder="Berikan deskripsi singkat tentang kategori ini...">{{ old('description', $category->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2 pt-2">
                                <button type="submit" class="btn text-white px-4 fw-bold" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); box-shadow: 0 10px 18px rgba(111,78,55,0.18);">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('categories.index') }}" class="btn" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff;">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12 d-flex justify-content-end">
                <a href="{{ route('dashboard') }}" class="btn" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff;">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    html, body { background: #ffffff !important; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    .coffee-pattern {
        position: absolute;
        inset: 0;
        opacity: 0.03;
        background-image:
            radial-gradient(circle at 20% 30%, #6f4e37 2px, transparent 2px),
            radial-gradient(circle at 60% 70%, #8b6f47 2px, transparent 2px),
            radial-gradient(circle at 80% 10%, #6f4e37 1.5px, transparent 1.5px),
            radial-gradient(circle at 40% 80%, #8b6f47 1.5px, transparent 1.5px);
        background-size: 200px 200px, 150px 150px, 180px 180px, 220px 220px;
        background-position: 0 0, 50px 60px, 110px 20px, 70px 100px;
        pointer-events: none;
    }

    .coffee-input {
        border: 1px solid #f0e6dc;
        border-radius: 0.75rem;
        padding: 0.85rem 1rem;
        background: #fff;
    }

    .coffee-input:focus {
        border-color: #8b6f47;
        box-shadow: 0 0 0 0.2rem rgba(111,78,55,0.1);
    }

    .btn:focus { box-shadow: none !important; }
</style>
@endpush
