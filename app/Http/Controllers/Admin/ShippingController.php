<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingSetting;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /**
     * Display a listing of shipping settings.
     */
    public function index()
    {
        $settings = ShippingSetting::all();
        return view('admin.shipping.index', compact('settings'));
    }

    /**
     * Update the shipping costs.
     */
    public function update(Request $request)
    {
        $request->validate([
            'inside_valley_cost' => 'required|numeric|min:0',
            'outside_valley_cost' => 'required|numeric|min:0',
        ]);

        ShippingSetting::where('key', 'inside_valley_cost')->update(['value' => $request->inside_valley_cost]);
        ShippingSetting::where('key', 'outside_valley_cost')->update(['value' => $request->outside_valley_cost]);

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping costs updated successfully!');
    }
}
