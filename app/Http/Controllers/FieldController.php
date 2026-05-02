<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    // Tampilkan semua lapangan yang tersedia
    public function index(Request $request)
    {
        $query = Field::where('status', 'available');

        // Filter berdasarkan harga
        if ($request->filled('max_price')) {
            $query->where('price_per_hour', '<=', $request->max_price);
        }

        // Urutkan
        $sort = $request->get('sort', 'name');
        $query->orderBy($sort);

        $fields = $query->withCount('bookings')->get();

        return view('fields.index', compact('fields'));
    }

    // Tampilkan detail lapangan
    public function show(Field $field)
    {
        $reviews = $field->reviews()->with('user')->latest()->take(5)->get();
        $avgRating = $field->reviews()->avg('rating') ?? 0;

        return view('fields.show', compact('field', 'reviews', 'avgRating'));
    }
}
