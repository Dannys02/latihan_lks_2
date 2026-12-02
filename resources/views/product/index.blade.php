@extends('layouts.app')

@section('content')
    <div>
        <h2>buat produk</h2>
        <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}" method="POST"
            enctype="multipart/form-data">
            @method('POST')
            @csrf
            @isset($product)
                @method('PUT')
            @endisset
            <input type="file" name="image" value="{{ old('image', $product->image ?? '') }}" />
            @error('image')
                <span>{{ $message }}</span>
            @enderror
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="nama produk" />
            @error('name')
                <span>{{ $message }}</span>
            @enderror
            <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}"
                placeholder="Harga min: 0" />
            @error('price')
                <span>{{ $message }}</span>
            @enderror
            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? '') }}"
                placeholder=" Stok min: 0" />
            @error('stock')
                <span>{{ $message }}</span>
            @enderror
            <textarea name="description" placeholder="Deskripsi produk">{{ old('description', $product->description ?? '') }}</textarea>
            @error('description')
                <span>{{ $message }}</span>
            @enderror

            @if(isset($product))
            <button type="submit">Edit</button>
            @else
            <button type="submit">Tambah</button>
            @endif
        </form>
    </div>

    <div>
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>nama</th>
                    <th>harga</th>
                    <th>stok</th>
                    <th>deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $p->image) }}" alt="Gambar" width="100" />
                        </td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->price }}</td>
                        <td>{{ $p->stock }}</td>
                        <td>{{ $p->description }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('products.edit', $p->id) }}">Edit</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">data produk kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
