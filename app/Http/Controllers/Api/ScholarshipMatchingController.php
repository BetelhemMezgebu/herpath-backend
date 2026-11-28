<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipMatchingController extends Controller
{
    public function recommendations(Request $request)
    {
        $profile = $request->user()->studentProfile;

        if (!$profile) {
            return response()->json([
                'message' => 'Please complete your student profile first.'
            ], 404);
        }

        $recommendations = Scholarship::where('status', 'open')
            ->get()
            ->filter(function ($scholarship) use ($profile) {
                if (
                    $profile->education_level &&
                    $scholarship->education_level &&
                    strcasecmp($profile->education_level, $scholarship->education_level) !== 0
                ) {
                    return false;
                }

                if (
                    $profile->field_of_study &&
                    $scholarship->field_of_study &&
                    stripos($scholarship->field_of_study, $profile->field_of_study) === false
                ) {
                    return false;
                }

                if (
                    $profile->gpa !== null &&
                    $scholarship->minimum_gpa !== null &&
                    $profile->gpa < $scholarship->minimum_gpa
                ) {
                    return false;
                }

                return true;
            })
            ->map(function ($scholarship) use ($profile) {
                $score = 0;

                if (
                    $profile->education_level &&
                    strcasecmp($profile->education_level, $scholarship->education_level ?? '') === 0
                ) {
                    $score += 35;
                }

                if (
                    $profile->field_of_study &&
                    $scholarship->field_of_study &&
                    stripos($scholarship->field_of_study, $profile->field_of_study) !== false
                ) {
                    $score += 35;
                }

                if (
                    $profile->gpa !== null &&
                    $scholarship->minimum_gpa !== null &&
                    $profile->gpa >= $scholarship->minimum_gpa
                ) {
                    $score += 30;
                } elseif ($scholarship->minimum_gpa === null) {
                    $score += 30;
                }

                $scholarship->match_score = $score;

                return $scholarship;
            })
            ->sortByDesc('match_score')
            ->values();

        return response()->json([
            'message' => 'Scholarship recommendations retrieved successfully',
            'total_matches' => $recommendations->count(),
            'recommendations' => $recommendations
        ]);
    }
}

