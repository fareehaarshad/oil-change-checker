<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\OilCheck;

class OilCheckController extends Controller
{
    public function show(): View {
        return view('form');
    }

    public function check(Request $request): RedirectResponse {
        $validated = $request->validate(
        [
            'current_odometer' => [
                'required',
                'integer',
                'min:0',
                'gte:previous_odometer',
            ],
            'previous_odometer' => [
                'required',
                'integer',
                'min:0',
            ],
            'previous_oil_change_date' => [
                'required',
                'integer',
                'before:today',
            ],
        ],
        [
            'current_odometer.gte' => 'Current odometer must be greater than or equal to the previous odometer',
            'previous_oil_change_date.before' => 'The date of the previous oil change must be in the past'
        ]);

        $oilCheck = OilCheck::create($validated);
        return redirect()->route('result', $oilCheck); 
    }

    public function result(OilCheck $oilChange): View {
        return view('result', compact('oilCheck'));
    }
}
