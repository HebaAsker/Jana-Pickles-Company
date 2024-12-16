<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClinicInformation;

class ClinicInformationController extends Controller
{
    public function showSettingsForm()
    {
        // جلب البيانات إذا كانت موجودة
        $clinicInformation = ClinicInformation::first();

        return view('admin.settings.setting', compact('clinicInformation'));
    }

    public function storeSettings(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'starting_balance' => 'required|numeric',
        ]);

        ClinicInformation::updateOrCreate(
            ['id' => 1],
            $request->only('name', 'address', 'phone_number', 'starting_balance')
        );

        return redirect()->back()->with('success', __('keywords.clinic.updated'));
    }
}
