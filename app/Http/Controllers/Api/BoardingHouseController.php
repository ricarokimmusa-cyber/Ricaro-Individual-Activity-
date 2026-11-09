<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardingHouse;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;

class BoardingHouseController extends Controller
{
    use ApiResponses;

    /**
     * GET - Display all boarding houses.
     */
    public function index()
    {
        $boardingHouses = BoardingHouse::all();

        return $this->ok(
            'Boarding houses retrieved successfully.',
            $boardingHouses
        );
    }

    /**
     * POST - Create a new boarding house.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $boardingHouse = BoardingHouse::create($validated);

        return $this->success(
            'Boarding house created successfully.',
            $boardingHouse,
            201
        );
    }

    /**
     * GET - Display a specific boarding house.
     */
    public function show(string $id)
    {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return $this->error(
                'Boarding house not found.',
                404
            );
        }

        return $this->ok(
            'Boarding house retrieved successfully.',
            $boardingHouse
        );
    }

    /**
     * PUT/PATCH - Update a boarding house.
     */
    public function update(Request $request, string $id)
    {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return $this->error(
                'Boarding house not found.',
                404
            );
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string',
            'contact_number' => 'sometimes|nullable|string|max:20',
            'description' => 'sometimes|nullable|string',
        ]);

        $boardingHouse->update($validated);

        return $this->ok(
            'Boarding house updated successfully.',
            $boardingHouse->fresh()
        );
    }

    /**
     * DELETE - Delete a boarding house.
     */
    public function destroy(string $id)
    {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return $this->error(
                'Boarding house not found.',
                404
            );
        }

        $boardingHouse->delete();

        return $this->ok(
            'Boarding house deleted successfully.'
        );
    }
}
