<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentProfileController extends Controller
{
    public function show(Request $request)
    {
        $profile = $request->user()->studentProfile;

        return response()->json([
            'profile' => $profile,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|max:30',
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'university' => 'nullable|string|max:150',
            'education_level' => 'nullable|string|max:100',
            'field_of_study' => 'nullable|string|max:150',
            'gpa' => 'nullable|numeric|min:0|max:100',
            'bio' => 'nullable|string',
        ]);

        $profile = $request->user()->studentProfile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'message' => 'Student profile saved successfully',
            'profile' => $profile,
        ], 201);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'sometimes|nullable|string|max:20',
            'gender' => 'sometimes|nullable|string|max:30',
            'country' => 'sometimes|nullable|string|max:100',
            'city' => 'sometimes|nullable|string|max:100',
            'university' => 'sometimes|nullable|string|max:150',
            'education_level' => 'sometimes|nullable|string|max:100',
            'field_of_study' => 'sometimes|nullable|string|max:150',
            'gpa' => 'sometimes|nullable|numeric|min:0|max:100',
            'bio' => 'sometimes|nullable|string',
        ]);

        $profile = $request->user()->studentProfile;

        if (!$profile) {
            return response()->json(['message' => 'Student profile not found'], 404);
        }

        $profile->update($validated);

        return response()->json([
            'message' => 'Student profile updated successfully',
            'profile' => $profile,
        ]);
    }

    public function destroy(Request $request)
    {
        $profile = $request->user()->studentProfile;

        if (!$profile) {
            return response()->json(['message' => 'Student profile not found'], 404);
        }

        $profile->delete();

        return response()->json([
            'message' => 'Student profile deleted successfully',
        ]);
    }
}
