<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class CommissionLevelsController extends Controller
{
    /**
     * Display commission levels configuration
     */
    public function index()
    {
        $levels = [];
        for ($i = 1; $i <= 5; $i++) {
            $levels[$i] = [
                'percentage' => Setting::get("commission_level_{$i}_percentage", $this->getDefaultPercentage($i)),
                'enabled' => Setting::get("commission_level_{$i}_enabled", true),
                'description' => $this->getLevelDescription($i),
            ];
        }

        return view('admin.commission-levels.index', compact('levels'));
    }

    /**
     * Update commission levels
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'level_1_percentage' => 'required|numeric|min:0|max:100',
            'level_1_enabled' => 'boolean',
            'level_2_percentage' => 'nullable|numeric|min:0|max:100',
            'level_2_enabled' => 'boolean',
            'level_3_percentage' => 'nullable|numeric|min:0|max:100',
            'level_3_enabled' => 'boolean',
            'level_4_percentage' => 'nullable|numeric|min:0|max:100',
            'level_4_enabled' => 'boolean',
            'level_5_percentage' => 'nullable|numeric|min:0|max:100',
            'level_5_enabled' => 'boolean',
        ]);

        // Validate total doesn't exceed 100%
        $total = 0;
        for ($i = 1; $i <= 5; $i++) {
            $percentage = $validated["level_{$i}_percentage"] ?? 0;
            if ($request->has("level_{$i}_enabled")) {
                $total += $percentage;
            }
        }

        if ($total > 100) {
            return back()->with('error', 'Total commission percentage cannot exceed 100%. Current total: ' . $total . '%');
        }

        // Save all levels
        for ($i = 1; $i <= 5; $i++) {
            $enabled = $request->has("level_{$i}_enabled");
            $percentage = $validated["level_{$i}_percentage"] ?? 0;

            Setting::set("commission_level_{$i}_enabled", $enabled);
            Setting::set("commission_level_{$i}_percentage", $percentage);
        }

        return redirect()->route('admin.commission-levels.index')
                       ->with('success', 'Commission levels updated successfully!');
    }

    /**
     * Get default percentage based on level
     */
    private function getDefaultPercentage($level)
    {
        $defaults = [
            1 => 10,
            2 => 5,
            3 => 3,
            4 => 2,
            5 => 1,
        ];
        return $defaults[$level] ?? 0;
    }

    /**
     * Get level description
     */
    private function getLevelDescription($level)
    {
        $descriptions = [
            1 => 'Direct recruits',
            2 => 'Recruits of your recruits',
            3 => 'Third generation recruits',
            4 => 'Fourth generation recruits',
            5 => 'Fifth generation recruits',
        ];
        return $descriptions[$level] ?? '';
    }
}
