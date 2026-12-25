<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Get the authenticated user's profile
    public function show(Request $request)
    {
        $profile = $request->user()->profile;

        return response()->json([
            'success' => true,
            'message' => 'Profile retrieved successfully',
            'data' => $profile,
        ], 200);
    }

    // Create or update the authenticated user's profile
    public function update(Request $request)
    {
        $validated = $request->validate([
            'gender' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
        ]);

        $profile = $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => $profile,
        ], 200);
    }
}
