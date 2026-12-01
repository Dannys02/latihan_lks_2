<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use Illuminate\Support\Facades\Storage;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::all();
        return view('rental.index', compact('rentals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,png,jpeg',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rental', 'public');
        }

        Rental::create($validated);

        return redirect()->back()->with('success', 'Berhasil menambahkan rental');
    }

    public function edit(Rental $rental)
    {
        $rentals = Rental::all();
        return view('rental.index', compact('rentals', 'rental'));
    }

    public function update(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($rental->image) {
                Storage::disk('public')->delete($rental->image);
            }

            $validated['image'] = $request->file('image')->store('rental', 'public');
        }

        $rental->update($validated);

        return redirect()->back()->with('success', 'Berhasil mengubah rental');
    }

    public function destroy(Rental $rental)
    {
        if ($rental->image) {
            Storage::disk('public')->delete($rental->image);
        }

        $rental->delete();

        return redirect()->back()->with('success', 'Berhasil menghapus rental');
    }
}
