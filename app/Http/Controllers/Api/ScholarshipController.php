<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    // Get all scholarships
    public function index()
    {
        $scholarships = Scholarship::latest()->get();

        return response()->json([
            'scholarships' => $scholarships
        ]);
    }

    // Get one scholarship
    public function show($id)
    {
        $scholarship = Scholarship::find($id);

        if (!$scholarship) {
            return response()->json([
                'message' => 'Scholarship not found'
            ], 404);
        }

        return response()->json([
            'scholarship' => $scholarship
        ]);
    }

    // Create scholarship
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'provider' => 'required|string|max:255',
            'description' => 'required|string',
            'country' => 'nullable|string|max:100',
            'education_level' => 'nullable|string|max:100',
            'field_of_study' => 'nullable|string|max:150',
            'minimum_gpa' => 'nullable|numeric|min:0|max:100',
            'deadline' => 'nullable|date',
            'application_url' => 'nullable|url',
            'image' => 'nullable|string|max:255',
            'status' => 'nullable|in:open,closed',
        ]);

        $scholarship = Scholarship::create($validated);

        return response()->json([
            'message' => 'Scholarship created successfully',
            'scholarship' => $scholarship
        ], 201);
    }

    // Update scholarship
    public function update(Request $request, $id)
    {
        $scholarship = Scholarship::find($id);

        if (!$scholarship) {
            return response()->json([
                'message' => 'Scholarship not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'provider' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'country' => 'nullable|string|max:100',
            'education_level' => 'nullable|string|max:100',
            'field_of_study' => 'nullable|string|max:150',
            'minimum_gpa' => 'nullable|numeric|min:0|max:100',
            'deadline' => 'nullable|date',
            'application_url' => 'nullable|url',
            'image' => 'nullable|string|max:255',
            'status' => 'nullable|in:open,closed',
        ]);

        $scholarship->update($validated);

        return response()->json([
            'message' => 'Scholarship updated successfully',
            'scholarship' => $scholarship
        ]);
    }

    // Delete scholarship
    public function destroy($id)
    {
        $scholarship = Scholarship::find($id);

        if (!$scholarship) {
            return response()->json([
                'message' => 'Scholarship not found'
            ], 404);
        }

        $scholarship->delete();

        return response()->json([
            'message' => 'Scholarship deleted successfully'
        ]);
    }
}