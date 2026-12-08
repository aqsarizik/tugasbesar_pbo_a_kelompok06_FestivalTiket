<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Festival;
use Illuminate\Http\Request;

class FestivalController extends Controller
{
    // Menampilkan semua festival
    public function index()
    {
        $festivals = Festival::with('ticketCategories')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar festival berhasil diambil',
            'data' => $festivals
        ]);
    }

    // Menambahkan festival
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'sometimes|in:upcoming,ongoing,completed,cancelled',
        ]);

        $festival = Festival::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Festival berhasil ditambahkan',
            'data' => $festival
        ], 201);
    }

    // Menampilkan satu festival
    public function show(string $id)
    {
        $festival = Festival::with('ticketCategories')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $festival
        ]);
    }

    // Mengubah festival
    public function update(Request $request, string $id)
    {
        $festival = Festival::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'location' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
            'status' => 'sometimes|in:upcoming,ongoing,completed,cancelled',
        ]);

        $festival->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Festival berhasil diperbarui',
            'data' => $festival
        ]);
    }

    // Menghapus festival
    public function destroy(string $id)
    {
        $festival = Festival::findOrFail($id);
        $festival->delete();

        return response()->json([
            'success' => true,
            'message' => 'Festival berhasil dihapus'
        ]);
    }
}