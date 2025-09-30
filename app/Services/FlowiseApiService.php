<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Application;
use App\Models\User;
use Carbon\Carbon;

class FlowiseApiService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.flowise.base_url', 'http://localhost:3000');
        $this->apiKey = config('services.flowise.api_key');
    }

    /**
     * Generate AI-powered interview schedule using Flowise API
     */
    public function generateInterviewSchedule(Application $application, array $availableInterviewers)
    {
        try {
            $payload = $this->prepareSchedulePayload($application, $availableInterviewers);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/api/v1/prediction/schedule-interview', $payload);

            if ($response->successful()) {
                $data = $response->json();
                return $this->processScheduleResponse($data, $application);
            } else {
                Log::error('Flowise API error: ' . $response->body());
                return $this->fallbackSchedule($application, $availableInterviewers);
            }
        } catch (\Exception $e) {
            Log::error('Flowise API exception: ' . $e->getMessage());
            return $this->fallbackSchedule($application, $availableInterviewers);
        }
    }

    /**
     * Generate AI-powered onboarding schedule using Flowise API
     */
    public function generateOnboardingSchedule(Application $application, array $onboardingTasks)
    {
        try {
            $payload = $this->prepareOnboardingPayload($application, $onboardingTasks);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/api/v1/prediction/schedule-onboarding', $payload);

            if ($response->successful()) {
                $data = $response->json();
                return $this->processOnboardingResponse($data, $application);
            } else {
                Log::error('Flowise API error: ' . $response->body());
                return $this->fallbackOnboardingSchedule($application, $onboardingTasks);
            }
        } catch (\Exception $e) {
            Log::error('Flowise API exception: ' . $e->getMessage());
            return $this->fallbackOnboardingSchedule($application, $onboardingTasks);
        }
    }

    /**
     * Prepare payload for interview scheduling
     */
    private function prepareSchedulePayload(Application $application, array $availableInterviewers)
    {
        return [
            'application' => [
                'id' => $application->id,
                'applicant_name' => $application->applicant->first_name . ' ' . $application->applicant->last_name,
                'position' => $application->job->title,
                'department' => $application->job->department,
                'experience_level' => $application->job->experience_level,
                'priority' => $application->priority_level ?? 'medium',
                'applied_at' => $application->applied_at->toISOString(),
            ],
            'available_interviewers' => collect($availableInterviewers)->map(function ($interviewer) {
                return [
                    'id' => $interviewer->id,
                    'name' => $interviewer->name,
                    'role' => $interviewer->role,
                    'expertise' => $interviewer->expertise ?? 'general',
                    'availability' => $this->getInterviewerAvailability($interviewer),
                ];
            })->toArray(),
            'constraints' => [
                'preferred_interview_types' => ['video', 'in_person'],
                'timezone' => 'UTC',
                'business_hours' => [
                    'start' => '09:00',
                    'end' => '17:00',
                ],
                'max_duration_minutes' => 60,
                'buffer_time_minutes' => 15,
            ],
        ];
    }

    /**
     * Prepare payload for onboarding scheduling
     */
    private function prepareOnboardingPayload(Application $application, array $onboardingTasks)
    {
        return [
            'application' => [
                'id' => $application->id,
                'applicant_name' => $application->applicant->first_name . ' ' . $application->applicant->last_name,
                'position' => $application->job->title,
                'department' => $application->job->department,
                'start_date' => $application->onboarding->start_date ?? Carbon::now()->addWeek(),
            ],
            'onboarding_tasks' => $onboardingTasks,
            'constraints' => [
                'preferred_duration_days' => 5,
                'max_concurrent_tasks' => 3,
                'business_hours' => [
                    'start' => '09:00',
                    'end' => '17:00',
                ],
            ],
        ];
    }

    /**
     * Process the response from Flowise API for interview scheduling
     */
    private function processScheduleResponse(array $data, Application $application)
    {
        if (isset($data['scheduled_interview'])) {
            $schedule = $data['scheduled_interview'];

            return [
                'success' => true,
                'interviewer_id' => $schedule['interviewer_id'],
                'scheduled_at' => Carbon::parse($schedule['scheduled_at']),
                'type' => $schedule['type'] ?? 'video',
                'duration_minutes' => $schedule['duration_minutes'] ?? 60,
                'location' => $schedule['location'] ?? null,
                'notes' => $schedule['notes'] ?? null,
                'ai_reasoning' => $schedule['reasoning'] ?? null,
            ];
        }

        return [
            'success' => false,
            'message' => 'No schedule generated from AI',
        ];
    }

    /**
     * Process the response from Flowise API for onboarding scheduling
     */
    private function processOnboardingResponse(array $data, Application $application)
    {
        if (isset($data['scheduled_onboarding'])) {
            $schedule = $data['scheduled_onboarding'];

            return [
                'success' => true,
                'tasks' => $schedule['tasks'] ?? [],
                'start_date' => Carbon::parse($schedule['start_date']),
                'duration_days' => $schedule['duration_days'] ?? 5,
                'ai_reasoning' => $schedule['reasoning'] ?? null,
            ];
        }

        return [
            'success' => false,
            'message' => 'No onboarding schedule generated from AI',
        ];
    }

    /**
     * Fallback scheduling when AI fails
     */
    private function fallbackSchedule(Application $application, array $availableInterviewers)
    {
        // Simple fallback: assign to first available interviewer at next available slot
        $nextSlot = Carbon::now()->addDay()->setTime(10, 0); // 10 AM tomorrow

        return [
            'success' => true,
            'interviewer_id' => $availableInterviewers[0]->id ?? 1,
            'scheduled_at' => $nextSlot,
            'type' => 'video',
            'duration_minutes' => 60,
            'location' => null,
            'notes' => 'Fallback schedule - AI unavailable',
            'ai_reasoning' => 'Fallback scheduling used due to AI service unavailability',
        ];
    }

    /**
     * Fallback onboarding scheduling when AI fails
     */
    private function fallbackOnboardingSchedule(Application $application, array $onboardingTasks)
    {
        return [
            'success' => true,
            'tasks' => $onboardingTasks,
            'start_date' => Carbon::now()->addWeek(),
            'duration_days' => 5,
            'ai_reasoning' => 'Fallback onboarding schedule used due to AI service unavailability',
        ];
    }

    /**
     * Get interviewer availability for the next 2 weeks
     */
    private function getInterviewerAvailability(User $interviewer)
    {
        $availability = [];
        $startDate = Carbon::now()->addDay();
        $endDate = Carbon::now()->addWeeks(2);

        for ($date = $startDate; $date <= $endDate; $date->addDay()) {
            if ($date->isWeekend())
                continue;

            $daySlots = [];
            for ($hour = 9; $hour <= 17; $hour++) {
                $slotTime = $date->copy()->setTime($hour, 0);

                // Check if slot is already taken
                $existingInterview = \App\Models\InterviewSchedule::where('interviewer_id', $interviewer->id)
                    ->where('scheduled_at', $slotTime)
                    ->where('status', '!=', 'cancelled')
                    ->first();

                $daySlots[] = [
                    'time' => $slotTime->format('H:i'),
                    'available' => !$existingInterview,
                ];
            }

            $availability[] = [
                'date' => $date->format('Y-m-d'),
                'slots' => $daySlots,
            ];
        }

        return $availability;
    }
}





