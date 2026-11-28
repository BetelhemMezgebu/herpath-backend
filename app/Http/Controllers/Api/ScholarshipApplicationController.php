<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;

class ScholarshipApplicationController extends Controller
{
    public function store(Request $request, $scholarshipId)
    {
        $request->validate([
            'motivation_letter' => 'nullable|string|max:5000',
        ]);

        $scholarship = Scholarship::where('status', 'open')
            ->findOrFail($scholarshipId);

        // Prevent duplicate applications
        $existingApplication = ScholarshipApplication::where('user_id', $request->user()->id)
            ->where('scholarship_id', $scholarship->id)
            ->exists();

        if ($existingApplication) {
            return response()->json([
                'message' => 'You have already applied for this scholarship.',
            ], 409);
        }

        $application = ScholarshipApplication::create([
            'user_id' => $request->user()->id,
            'scholarship_id' => $scholarship->id,
            'motivation_letter' => $request->motivation_letter,
            'status' => 'pending',
            'applied_at' => now()->toDateString(),
        ]);

        return response()->json([
            'message' => 'Scholarship application submitted successfully',
            'application' => $application,
        ], 201);
    }

    public function index(Request $request)
    {
        $applications = ScholarshipApplication::with('scholarship')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'total_applications' => $applications->count(),
            'applications' => $applications,
        ]);
    }

    public function show(Request $request, $id)
    {
        $application = ScholarshipApplication::with('scholarship')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'application' => $application,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $application = ScholarshipApplication::where('user_id', $request->user()->id)
            ->findOrFail($id);

        if ($application->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending applications can be cancelled.',
            ], 422);
        }

        $application->delete();

        return response()->json([
            'message' => 'Application cancelled successfully',
        ]);
    }
}