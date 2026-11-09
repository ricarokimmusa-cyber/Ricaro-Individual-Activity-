<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardingHouse;
use Illuminate\Http\Request;

class BoardingHouseController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => BoardingHouse::all()
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $boardingHouse = BoardingHouse::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Boarding house created successfully.',
            'data' => $boardingHouse
        ], 201);
    }

    public function show(string $id)
    {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return response()->json([
                'success' => false,
                'message' => 'Boarding house not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $boardingHouse
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return response()->json([
                'success' => false,
                'message' => 'Boarding house not found.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string',
            'contact_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $boardingHouse->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Boarding house updated successfully.',
            'data' => $boardingHouse
        ], 200);
    }

    public function destroy(string $id)
    {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return response()->json([
                'success' => false,
                'message' => 'Boarding house not found.'
            ], 404);
        }

        $boardingHouse->delete();

        return response()->json([
            'success' => true,
            'message' => 'Boarding house deleted successfully.'
        ], 200);
    }
}
