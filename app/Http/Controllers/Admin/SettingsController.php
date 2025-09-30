<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = $this->getSettings();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'contact_email' => 'nullable|email',
            'timezone' => 'nullable|string',
            'date_format' => 'nullable|string',
            'applications_per_page' => 'nullable|integer|min:5|max:100',
            'auto_archive_days' => 'nullable|integer|min:30|max:365',
            'email_notifications' => 'nullable|boolean',
            'maintenance_mode' => 'nullable|boolean',
            'flowise_base_url' => 'nullable|url',
            'flowise_api_key' => 'nullable|string',
            'smtp_host' => 'nullable|string',
            'smtp_port' => 'nullable|integer',
            'smtp_username' => 'nullable|string',
            'smtp_password' => 'nullable|string',
            'smtp_encryption' => 'nullable|in:tls,ssl',
            'default_interview_duration' => 'nullable|integer|min:15|max:240',
            'business_hours_start' => 'nullable|string',
            'business_hours_end' => 'nullable|string',
            'max_concurrent_interviews' => 'nullable|integer|min:1|max:10',
            'auto_schedule_interviews' => 'nullable|boolean',
            'interview_buffer_minutes' => 'nullable|integer|min:0|max:60',
        ]);

        // Save settings to cache/database
        foreach ($validated as $key => $value) {
            if ($value !== null) {
                $this->setSetting($key, $value);
            }
        }

        // Clear cache to ensure new settings are loaded
        Cache::forget('system_settings');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }

    public function resetToDefaults()
    {
        $defaultSettings = [
            'site_name' => 'HR1 Recruitment System',
            'site_description' => 'Comprehensive HR recruitment and onboarding management system',
            'contact_email' => 'hr@company.com',
            'timezone' => 'UTC',
            'date_format' => 'Y-m-d',
            'applications_per_page' => 15,
            'auto_archive_days' => 90,
            'email_notifications' => true,
            'maintenance_mode' => false,
            'flowise_base_url' => 'http://localhost:3000',
            'flowise_api_key' => '',
            'smtp_host' => 'smtp.mailtrap.io',
            'smtp_port' => 2525,
            'smtp_username' => '',
            'smtp_password' => '',
            'smtp_encryption' => 'tls',
            'default_interview_duration' => 60,
            'business_hours_start' => '09:00',
            'business_hours_end' => '17:00',
            'max_concurrent_interviews' => 3,
            'auto_schedule_interviews' => true,
            'interview_buffer_minutes' => 15,
        ];

        foreach ($defaultSettings as $key => $value) {
            $this->setSetting($key, $value);
        }

        Cache::forget('system_settings');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings reset to defaults successfully!');
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email'
        ]);

        try {
            // Test email configuration
            $settings = $this->getSettings();

            // Configure mail settings
            Config::set('mail.mailers.smtp.host', $settings['smtp_host'] ?? 'smtp.mailtrap.io');
            Config::set('mail.mailers.smtp.port', $settings['smtp_port'] ?? 2525);
            Config::set('mail.mailers.smtp.username', $settings['smtp_username'] ?? '');
            Config::set('mail.mailers.smtp.password', $settings['smtp_password'] ?? '');
            Config::set('mail.mailers.smtp.encryption', $settings['smtp_encryption'] ?? 'tls');

            // Send test email
            \Mail::raw('This is a test email from HR1 Recruitment System', function ($message) use ($request) {
                $message->to($request->test_email)
                    ->subject('HR1 System - Test Email');
            });

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testFlowiseConnection(Request $request)
    {
        try {
            $settings = $this->getSettings();
            $baseUrl = $settings['flowise_base_url'] ?? 'http://localhost:3000';
            $apiKey = $settings['flowise_api_key'] ?? '';

            $response = \Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->get($baseUrl . '/api/v1/health');

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Flowise API connection successful!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Flowise API connection failed: ' . $response->status()
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Flowise API connection failed: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getSettings()
    {
        return Cache::remember('system_settings', 3600, function () {
            return [
                'site_name' => config('app.name', 'HR1 Recruitment System'),
                'site_description' => config('app.description', 'Comprehensive HR recruitment and onboarding management system'),
                'contact_email' => config('mail.from.address', 'hr@company.com'),
                'timezone' => config('app.timezone', 'UTC'),
                'date_format' => 'Y-m-d',
                'applications_per_page' => 15,
                'auto_archive_days' => 90,
                'email_notifications' => true,
                'maintenance_mode' => false,
                'flowise_base_url' => config('services.flowise.base_url', 'http://localhost:3000'),
                'flowise_api_key' => config('services.flowise.api_key', ''),
                'smtp_host' => config('mail.mailers.smtp.host', 'smtp.mailtrap.io'),
                'smtp_port' => config('mail.mailers.smtp.port', 2525),
                'smtp_username' => config('mail.mailers.smtp.username', ''),
                'smtp_password' => config('mail.mailers.smtp.password', ''),
                'smtp_encryption' => config('mail.mailers.smtp.encryption', 'tls'),
                'default_interview_duration' => 60,
                'business_hours_start' => '09:00',
                'business_hours_end' => '17:00',
                'max_concurrent_interviews' => 3,
                'auto_schedule_interviews' => true,
                'interview_buffer_minutes' => 15,
            ];
        });
    }

    private function setSetting($key, $value)
    {
        // In a real application, you would save to database
        // For now, we'll use cache
        $settings = $this->getSettings();
        $settings[$key] = $value;
        Cache::put('system_settings', $settings, 3600);
    }
}
