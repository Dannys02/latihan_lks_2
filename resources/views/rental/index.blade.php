@extends('layouts.app')

@section('content')
    <div>
        <h2>buat rental</h2>
        <a href="{{ route('rentals.report') }}">Bikin laporan</a>
        <form action="{{ isset($rental) ? route('rentals.update', $rental->id) : route('rentals.store') }}" method="POST">
            @csrf
            @isset($rental)
                @method('PUT')
            @endisset

            <input type="text" name="customer_name" value="{{ old('customer_name', $rental->customer_name ?? '') }}"
                placeholder="nama customer" />
            @error('customer_name')
                <span>{{ $message }}</span>
            @enderror
            <input type="date" name="rental_date"
                value="{{ old('rental_date', isset($rental) ? \Carbon\Carbon::parse($rental->rental_date)->format('Y-m-d') : '') }}" />
            @error('rental_date')
                <span>{{ $message }}</span>
            @enderror
            <input type="date" name="return_date"
                value="{{ old('return_date', isset($rental) ? \Carbon\Carbon::parse($rental->return_date)->format('Y-m-d') : '') }}" />
            @error('return_date')
                <span>{{ $message }}</span>
            @enderror


            @if (isset($rental))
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
                    <th>Nama customer</th>
                    <th>Tanggal sewa</th>
                    <th>Tanggal dikembalikan</th>
                    <th>Total harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rentals as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->customer_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($r->rental_date)->format('Y-m-d') }}</td>
                        <td>{{ \Carbon\Carbon::parse($r->return_date)->format('Y-m-d') }}</td>
                        <td>{{ $r->total_price }}</td>
                        <td>{{ $r->status }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('rentals.show', $r->id) }}">Detail</a>
                            <a href="{{ route('rentals.edit', $r->id) }}">Edit</a>
                            <form action="{{ route('rentals.destroy', $r->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">data sewa kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
