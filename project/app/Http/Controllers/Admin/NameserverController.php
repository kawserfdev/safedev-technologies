<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSettings;
use Illuminate\Http\Request;

class NameserverController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('admin.otp');
    }

    public function edit()
    {
        $gs = GeneralSettings::first();

        return view('admin.nameservers.edit', [
            'ns1' => $gs->nameserver1 ?? '',
            'ns2' => $gs->nameserver2 ?? '',
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nameserver1' => 'required|string|max:255',
            'nameserver2' => 'nullable|string|max:255',
        ]);

        $gs = GeneralSettings::firstOrFail();
        $gs->nameserver1 = trim($data['nameserver1']);
        $gs->nameserver2 = trim((string) ($data['nameserver2'] ?? ''));
        $gs->save();

        return back()->with('success', __('Nameservers saved.'));
    }
}
