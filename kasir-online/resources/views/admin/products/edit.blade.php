@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<div class="min-vh-100 position-relative" style="background: #ffffff; overflow: hidden;">
    <div class="coffee-pattern"></div>

    <div class="container py-5 position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4" style="background: #ffffff; border: 1px solid #f0e6dc;">
                    <div class="card-header border-0 rounded-top-4 px-4 py-4" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #fff;">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <p class="mb-1 text-uppercase fw-semibold" style="letter-spacing: 1.2px; opacity: 0.9; font-size: 0.85rem;">FazzCoffee</p>
                                <h4 class="mb-0 fw-bold d-flex align-items-center gap-2">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit Produk</span>
                                </h4>
                            </div>
                            <span class="badge rounded-pill px-4 py-2 shadow-sm" style="background: #ffffff; color: #6f4e37; border: 1px solid #f0e6dc;">
                                Menu Coffee
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                            @csrf @method('PUT')
                            
                            <div class="col-12">
                                <label for="category_id" class="form-label fw-semibold" style="color: #6f4e37;">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select coffee-input @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach(\App\Models\Category::all() as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="name" class="form-label fw-semibold" style="color: #6f4e37;">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ $product->name }}" 
                                       class="form-control coffee-input @error('name') is-invalid @enderror" placeholder="Contoh: Vanilla Cold Brew" required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="price" class="form-label fw-semibold" style="color: #6f4e37;">Harga <span class="text-danger">*</span></label>
                                <input type="number" name="price" id="price" value="{{ $product->price }}" 
                                       class="form-control coffee-input @error('price') is-invalid @enderror" required>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="stock" class="form-label fw-semibold" style="color: #6f4e37;">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stock" id="stock" value="{{ $product->stock }}" 
                                       class="form-control coffee-input @error('stock') is-invalid @enderror" required>
                                @error('stock')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="image" class="form-label fw-semibold" style="color: #6f4e37;">Gambar (biarkan kosong jika tidak diganti)</label>
                                <input type="file" name="image" id="image" class="form-control coffee-input @error('image') is-invalid @enderror" 
                                       accept="image/*">
                                @if($product->image)
                                    <div class="mt-3">
                                        <div class="rounded-3 overflow-hidden border" style="border-color: #f0e6dc !important; width: 180px; height: 120px; background: #f9f5f0;">
                                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="object-fit: cover; width: 100%; height: 100%;">
                                        </div>
                                    </div>
                                @endif
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2 pt-2">
                                <button type="submit" class="btn text-white px-4 fw-bold" style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); box-shadow: 0 10px 18px rgba(111,78,55,0.18);">
                                    <i class="fas fa-save me-2"></i> Update Produk
                                </button>
                                <a href="{{ route('products.index') }}" class="btn" style="color: #6f4e37; border: 1px solid #f0e6dc; background: #fff;">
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