<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('admin.settings', [
            'companyName' => Setting::get('company_name', ''),
            'webhookUrl' => Setting::get('webhook_url', ''),
            'holidaySourceUrl' => Setting::get('holiday_source_url', ''),
            'holidays' => Holiday::orderBy('date')->limit(20)->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'webhook_url' => ['nullable', 'url'],
            'holiday_source_url' => ['nullable', 'url'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        return redirect()->route('admin.settings')->with('status', 'Settings saved.');
    }

    public function importHolidays(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source_url' => ['required', 'url'],
        ]);

        $response = Http::timeout(10)->get($validated['source_url']);

        if (! $response->successful()) {
            return back()->withErrors(['source_url' => 'Could not retrieve holidays.']);
        }

        return redirect()->route('admin.settings')->with('status', 'Holiday import completed.');
    }

    public function testWebhook(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'webhook_url' => ['required', 'url'],
        ]);

        Http::timeout(10)->post($validated['webhook_url'], ['text' => 'Northwind HR webhook test']);

        return redirect()->route('admin.settings')->with('status', 'Webhook test sent.');
    }
}
