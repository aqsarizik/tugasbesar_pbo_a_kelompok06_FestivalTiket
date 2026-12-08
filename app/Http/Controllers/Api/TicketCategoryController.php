<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    public function index()
    {
        $categories = TicketCategory::with('festival')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori tiket berhasil diambil',
            'data' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'festival_id' => 'required|exists:festivals,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
        ]);

        $category = TicketCategory::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori tiket berhasil ditambahkan',
            'data' => $category,
        ], 201);
    }

    public function show(string $id)
    {
        $category = TicketCategory::with('festival')->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tiket tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori tiket berhasil diambil',
            'data' => $category,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $category = TicketCategory::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tiket tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'quota' => 'sometimes|required|integer|min:1',
        ]);

        if (isset($validated['quota']) && $validated['quota'] < $category->sold) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota tidak boleh lebih kecil dari tiket yang sudah terjual',
            ], 422);
        }

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori tiket berhasil diperbarui',
            'data' => $category,
        ]);
    }

    public function destroy(string $id)
    {
        $category = TicketCategory::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tiket tidak ditemukan',
            ], 404);
        }

        if ($category->sold > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tiket yang sudah terjual tidak dapat dihapus',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori tiket berhasil dihapus',
        ]);
    }
}
