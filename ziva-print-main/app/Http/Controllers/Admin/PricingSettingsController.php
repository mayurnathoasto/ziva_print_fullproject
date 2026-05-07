<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingSetting;
use App\Services\PricingEngine;
use Illuminate\Http\Request;

class PricingSettingsController extends Controller
{
    /**
     * Show the Pricing Settings admin page.
     * Groups all settings by category for display.
     */
    public function index()
    {
        $groups = PricingSetting::orderBy('id')->get()->groupBy('category');

        // Define display order & labels for each group
        $categoryMeta = [
            'margin'      => ['label' => 'Margin & GST',          'icon' => '💰', 'color' => 'purple'],
            'wastage'     => ['label' => 'Wastage Slabs',          'icon' => '🗑️', 'color' => 'orange'],
            'paper_cost'  => ['label' => 'Paper Costs (per sheet)','icon' => '📄', 'color' => 'blue'],
            'print_rate'  => ['label' => 'Print Rates (per impression)','icon' => '🖨️', 'color' => 'teal'],
            'setup'       => ['label' => 'Setup / Job Costs',      'icon' => '⚙️', 'color' => 'gray'],
            'delivery'    => ['label' => 'Delivery Charges',       'icon' => '🚚', 'color' => 'green'],
        ];

        return view('admin.pricing-settings.index', compact('groups', 'categoryMeta'));
    }

    /**
     * Update one or more pricing settings.
     * Accepts a flat array of key => value pairs.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'settings'        => 'required|array',
            'settings.*'      => 'required|numeric|min:0|max:999999',
        ]);

        $updated = 0;
        foreach ($data['settings'] as $key => $value) {
            $rows = PricingSetting::where('key', $key)->update(['value' => (float) $value]);
            if ($rows) $updated++;
        }

        // Flush PricingEngine cache so next calculation uses fresh values
        PricingEngine::flushCache();

        return back()->with('success', "✅ {$updated} settings updated successfully. Pricing engine cache refreshed.");
    }

    /**
     * Reset all settings to Excel defaults.
     */
    public function reset()
    {
        // Re-run the seeder logic
        \Artisan::call('db:seed', ['--class' => 'PricingSettingsSeeder', '--force' => true]);
        PricingEngine::flushCache();

        return back()->with('success', '✅ All pricing settings reset to Excel defaults.');
    }
}
