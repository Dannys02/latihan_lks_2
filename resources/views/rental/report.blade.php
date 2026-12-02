@extends('layouts.app')

@section('content')
    <h2>Laporan Penyewaan</h2>

    <form action="{{ route('rentals.report') }}" method="GET">
        @csrf
        <select name="status">
            <option value="">Semua status</option>
            <option value="pending">Pending</option>
            <option value="disewa">Disewa</option>
            <option value="dikembalikan">Dikembalikan</option>
        </select>

        <button type="submit">Filter status</button>
    </form>

    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Tanggal meminjam</th>
                <th>Tanggal dikembalikan</th>
                <th>Total harga</th>
                <th>Status</th>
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
                </tr>
            @empty
                <tr>
                    <td colspan="6">Data rental kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
