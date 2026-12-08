<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\FestivalRepositoryInterface;

class FestivalController extends Controller
{
    protected $festivalRepository;

    public function __construct(FestivalRepositoryInterface $festivalRepository)
    {
        $this->festivalRepository = $festivalRepository;
    }

    public function index()
    {
        $festivals = $this->festivalRepository->getAll();

        return response()->json([
            'success' => true,
            'message' => 'Daftar festival berhasil diambil',
            'data' => $festivals
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled'
        ]);

        $festival = $this->festivalRepository->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Festival berhasil ditambahkan',
            'data' => $festival
        ], 201);
    }

    public function show(string $id)
    {
        $festival = $this->festivalRepository->findById((int) $id);

        abort_if(!$festival, 404, 'Festival tidak ditemukan');

        return response()->json([
            'success' => true,
            'message' => 'Detail festival berhasil diambil',
            'data' => $festival
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
            'status' => 'sometimes|required|in:upcoming,ongoing,completed,cancelled'
        ]);

        $festival = $this->festivalRepository->update(
            (int) $id,
            $validated
        );

        abort_if(!$festival, 404, 'Festival tidak ditemukan');

        return response()->json([
            'success' => true,
            'message' => 'Festival berhasil diperbarui',
            'data' => $festival
        ]);
    }

    public function destroy(string $id)
    {
        $deleted = $this->festivalRepository->delete((int) $id);

        abort_if(!$deleted, 404, 'Festival tidak ditemukan');

        return response()->json([
            'success' => true,
            'message' => 'Festival berhasil dihapus'
        ]);
    }
}
