<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::withCount('bookings')->latest()->paginate(10);
        return view('admin.fields.index', compact('fields'));
    }

    public function create()
    {
        return view('admin.fields.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'type'           => 'required|string',
            'description'    => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
            'status'         => 'required|in:available,maintenance,closed',
            'open_time'      => 'required',
            'close_time'     => 'required',
            'capacity'       => 'required|integer|min:1',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('fields', 'public');
        }

        Field::create($validated);

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Field $field)
    {
        return view('admin.fields.edit', compact('field'));
    }

    public function update(Request $request, Field $field)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'type'           => 'required|string',
            'description'    => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
            'status'         => 'required|in:available,maintenance,closed',
            'open_time'      => 'required',
            'close_time'     => 'required',
            'capacity'       => 'required|integer|min:1',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('fields', 'public');
        }

        $field->update($validated);

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Field $field)
    {
        $field->delete();
        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}
