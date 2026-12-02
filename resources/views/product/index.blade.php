@extends('layouts.app')
<style>
    .img-product {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .img-product:hover {
        transform: scale(1.1);
    }
</style>
@section('content')
    <div class="d-flex flex-column gap-4">
        <div>
            <h2>Tambah produk</h2>
            <p>Masukan informasi produk rental baru</p>

            <form class="form-control" action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @isset($product)
                    @method('PUT')
                @endisset

                <div class="container">
                    <div class="row">
                        <div class="mb-3 col">
                            <label class="form-label" for="name">Pilih gambar</label>
                            <input class="form-control" type="file" name="image"
                                value="{{ old('image', $product->image ?? '') }}" />
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3 col">
                            <label class="form-label" for="name">Nama Produk</label>
                            <input type="text" class="form-control" name="name"
                                value="{{ old('name', $product->name ?? '') }}" placeholder="nama produk" />
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col">
                            <label class="form-label" for="name">Harga</label>
                            <input type="number" class="form-control" name="price"
                                value="{{ old('price', $product->price ?? '') }}" placeholder="Harga min: 0" />
                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3 col">
                            <label class="form-label" for="stock">Stok</label>
                            <input type="number" class="form-control" name="stock"
                                value="{{ old('stock', $product->stock ?? '') }}" placeholder=" Stok min: 0" />
                            @error('stock')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="stock">Deskripsi</label>
                        <textarea name="description" class="form-control" placeholder="Deskripsi produk">{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        @if (isset($product))
                            <button class="btn btn-primary" type="submit">Edit</button>
                        @else
                            <button class="btn btn-primary" type="submit">Tambah</button>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div>
            <h2>Katalog produk</h2>
            <div class="row row-cols-1 row-cols-md-3 gap-4 g-3">
                @forelse ($products as $p)
                    <div style="width: fit-content">
                        <div style="overflow: hidden; width: 200px; border-radius: 10px 10px 0 0; height: 200px; border: 1px solid rgb(180, 180, 247); border-radius: 25px"
                            class="">
                            <img src="{{ asset('storage/' . $p->image) }}" class="img-product" />
                        </div>

                        <div class="pt-4">
                            <h2 style="font-weight: bold; font-size:24px;">{{ $p->name }}</h2>
                            <p style="font-size:14px;">Rp {{ number_format($p->price, 0, ',', '.') }} / hari</p>

                            <span class="py-0.5 px-2 text-white font-bold"
                                style="background:rgb(10, 153, 255); border-radius: 50px">Stok {{ $p->stock }}</span>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </div>
@endsection
