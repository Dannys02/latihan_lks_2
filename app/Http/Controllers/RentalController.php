<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::latest()->get();
        return view('rental.index', compact('rentals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'rental_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        Rental::create([
            'customer_name' => $validated['customer_name'],
            'rental_date' => $validated['rental_date'],
            'return_date' => $validated['return_date'],
            'actual_return_date' => null,
            'total_price' => 0,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Berhasil menambahkan rental');
    }

    public function edit(Rental $rental)
    {
        $rentals = Rental::latest()->get();;
        return view('rental.index', compact('rentals', 'rental'));
    }

    public function update(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'rental_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:rental_date',
        ]);

        $rental->update($validated);

        return redirect()->route('rentals.index')->with('success', 'Berhasil mengubah rental');
    }

    public function returnRental(Rental $rental)
    {
        $rental->update([
            'actual_return_date' => now()->toDateString(),
            'status' => 'dikembalikan',
        ]);

        return redirect()->back()->with('success', 'Berhasil mengembalikan rental');
    }

    public function destroy(Rental $rental)
    {
        $rental->delete();

        return redirect()->back()->with('success', 'Berhasil menghapus rental');
    }
}
