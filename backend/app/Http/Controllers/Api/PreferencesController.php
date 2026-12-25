<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PreferencesController extends Controller
{
    // Get authenticated user's preferences
    public function show(Request $request)
    {
        $preferences = $request->user()->preferences;

        return response()->json([
            'success' => true,
            'message' => 'Preferences retrieved successfully',
            'data' => $preferences,
        ], 200);
    }

    // Create or update user preferences
    public function update(Request $request)
    {
        $validated = $request->validate([
            'daily_budget' => 'nullable|numeric|min:0',

            'dietary_preferences' => 'nullable|array',
            'dietary_preferences.*' => 'string|max:100',

            'food_interests' => 'nullable|array',
            'food_interests.*' => 'string|max:100',

            'lifestyle_interests' => 'nullable|array',
            'lifestyle_interests.*' => 'string|max:100',
        ]);

        $preferences = $request->user()->preferences()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully',
            'data' => $preferences,
        ], 200);
    }
}
