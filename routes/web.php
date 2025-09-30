<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\InterviewController as AdminInterviewController;
use App\Http\Controllers\Admin\JobRequisitionController as AdminJobRequisitionController;
use App\Http\Controllers\Admin\CandidateController as AdminCandidateController;
use App\Http\Controllers\Admin\CandidateProfilesApiController as AdminCandidateProfilesApiController;
use App\Http\Controllers\HrStaff\DashboardController as HrStaffDashboardController;
use App\Http\Controllers\HrStaff\JobController as HrStaffJobController;
use App\Http\Controllers\HrStaff\ApplicationController as HrStaffApplicationController;
use App\Http\Controllers\HrStaff\InterviewController as HrStaffInterviewController;
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\Applicant\JobController as ApplicantJobController;
use App\Http\Controllers\Applicant\ApplicationController as ApplicantApplicationController;
use App\Http\Controllers\Applicant\InterviewController as ApplicantInterviewController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('landing');
});

// Hiring Manager Routes
Route::middleware(['auth', 'role:hiring_manager'])->prefix('hiring-manager')->name('hiring-manager.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\HiringManager\DashboardController::class, 'index'])->name('dashboard');

    // Review Job Requisitions submitted by HR Staff
    Route::get('requisitions', [App\Http\Controllers\HiringManager\RequisitionReviewController::class, 'index'])->name('requisitions.index');
    Route::get('requisitions/{requisition}', [App\Http\Controllers\HiringManager\RequisitionReviewController::class, 'show'])->name('requisitions.show');
    Route::post('requisitions/{requisition}/comment', [App\Http\Controllers\HiringManager\RequisitionReviewController::class, 'addComment'])->name('requisitions.comment');
    Route::post('requisitions/{requisition}/forward', [App\Http\Controllers\HiringManager\RequisitionReviewController::class, 'forwardToAdmin'])->name('requisitions.forward');

    // Job Posting Suggestions
    Route::get('suggestions', [App\Http\Controllers\HiringManager\JobSuggestionController::class, 'index'])->name('suggestions.index');
    Route::get('suggestions/create', [App\Http\Controllers\HiringManager\JobSuggestionController::class, 'create'])->name('suggestions.create');
    Route::post('suggestions', [App\Http\Controllers\HiringManager\JobSuggestionController::class, 'store'])->name('suggestions.store');
    Route::post('suggestions/{suggestion}/forward', [App\Http\Controllers\HiringManager\JobSuggestionController::class, 'forwardToAdmin'])->name('suggestions.forward');

    // Monitor Reports (view-only)
    Route::get('reports', [App\Http\Controllers\HiringManager\ReportsController::class, 'index'])->name('reports.index');
    Route::get('reports/{report}', [App\Http\Controllers\HiringManager\ReportsController::class, 'show'])->name('reports.show');

    // Profile Settings (reuse pattern)
    Route::get('profile-settings', [App\Http\Controllers\HiringManager\ProfileController::class, 'settings'])->name('profile-settings');
    Route::put('profile-settings', [App\Http\Controllers\HiringManager\ProfileController::class, 'update'])->name('profile-settings.update');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Admin Login Redirect
Route::get('/admin', function () {
    return redirect()->route('login');
})->name('admin.login');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Job Management
    Route::resource('jobs', AdminJobController::class);
    Route::get('jobs/{job}/details', [AdminJobController::class, 'showDetails'])->name('jobs.details');
    Route::resource('job-requisitions', AdminJobRequisitionController::class);
    Route::post('job-requisitions/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveJobRequisition'])->name('job-requisitions.approve');
    Route::post('job-requisitions/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectJobRequisition'])->name('job-requisitions.reject');

    // Bulk operations for job requisitions
    Route::post('job-requisitions/bulk-approve', [AdminJobRequisitionController::class, 'bulkApprove'])->name('job-requisitions.bulk-approve');
    Route::post('job-requisitions/bulk-create-jobs', [AdminJobRequisitionController::class, 'bulkCreateJobs'])->name('job-requisitions.bulk-create-jobs');

    // Onboarding Management
    Route::get('onboarding-scheduler', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'index'])->name('onboarding-scheduler');
    Route::post('onboarding-scheduler', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'store'])->name('onboarding-scheduler.store');
    Route::put('onboarding-scheduler/{schedule}', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'update'])->name('onboarding-scheduler.update');
    Route::delete('onboarding-scheduler/{schedule}', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'destroy'])->name('onboarding-scheduler.destroy');
    Route::get('job-requisitions/export', [AdminJobRequisitionController::class, 'export'])->name('job-requisitions.export');

    // Job Templates
    Route::get('job-templates/{template}', [AdminJobController::class, 'showTemplate'])->name('job-templates.show');

    // Application Management
    Route::resource('applications', AdminApplicationController::class);
    Route::post('applications/{application}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveApplicant'])->name('applications.approve');
    Route::post('applications/{application}/deny', [App\Http\Controllers\Admin\AdminController::class, 'denyApplicant'])->name('applications.deny');
    Route::post('applications/{application}/forward-pre-boarding', [App\Http\Controllers\Admin\AdminController::class, 'forwardToPreBoarding'])->name('applications.forward-pre-boarding');
    Route::post('applications/{application}/verify-documents', [App\Http\Controllers\Admin\AdminController::class, 'verifyDocuments'])->name('applications.verify-documents');
    Route::post('applications/{application}/assign-interview', [App\Http\Controllers\Admin\AdminController::class, 'assignInterview'])->name('applications.assign-interview');
    Route::post('applications/{application}/assign-onboarding', [App\Http\Controllers\Admin\AdminController::class, 'assignOnboarding'])->name('applications.assign-onboarding');
    Route::post('applications/{application}/set-probation-goals', [App\Http\Controllers\Admin\AdminController::class, 'setProbationGoals'])->name('applications.set-probation-goals');
    Route::post('applications/{application}/save-probation-feedback', [App\Http\Controllers\Admin\AdminController::class, 'saveProbationFeedback'])->name('applications.save-probation-feedback');
    Route::post('applications/bulk-update', [AdminApplicationController::class, 'bulkUpdate'])->name('applications.bulk-update');
    Route::post('applications/{application}/assign', [AdminApplicationController::class, 'assign'])->name('applications.assign');
    Route::post('applications/{application}/validate', [AdminApplicationController::class, 'validate'])->name('applications.validate');
    Route::get('applications/{application}/documents', [AdminApplicationController::class, 'getDocuments'])->name('applications.documents');
    Route::get('applications/csv-upload', [AdminApplicationController::class, 'csvUpload'])->name('applications.csv-upload');
    Route::get('applications/ingestion-channels', [AdminApplicationController::class, 'ingestionChannels'])->name('applications.ingestion-channels');

    // Application Intake
    Route::get('application-intake', [App\Http\Controllers\Admin\ApplicationIntakeController::class, 'index'])->name('application-intake.index');
    Route::post('application-intake/filter', [App\Http\Controllers\Admin\ApplicationIntakeController::class, 'filter'])->name('application-intake.filter');

    // Candidate Profiles
    Route::get('candidate-profiles', [AdminApplicationController::class, 'candidateProfiles'])->name('candidate-profiles.index');
    // Candidate Profiles JSON + Actions
    Route::get('candidate-profiles/{user}', [AdminCandidateProfilesApiController::class, 'show'])->name('candidate-profiles.show-json');
    Route::post('candidate-profiles/{user}/generate', [AdminCandidateProfilesApiController::class, 'generate'])->name('candidate-profiles.generate');
    Route::post('candidate-profiles/assign', [AdminCandidateProfilesApiController::class, 'assign'])->name('candidate-profiles.assign');
    Route::post('candidate-profiles/{profile}/ranking', [AdminCandidateProfilesApiController::class, 'updateRanking'])->name('candidate-profiles.update-ranking');
    Route::get('hr-staff/list', [AdminCandidateProfilesApiController::class, 'hrStaffList'])->name('hr-staff.list');

    // Screening
    Route::get('screening', [App\Http\Controllers\Admin\ScreeningController::class, 'index'])->name('screening.index');
    Route::get('screening/{application}/details', [App\Http\Controllers\Admin\ScreeningController::class, 'showDetails'])->name('screening.details');
    Route::post('screening/{application}/forward', [App\Http\Controllers\Admin\ScreeningController::class, 'forwardToInterview'])->name('screening.forward');
    Route::post('screening/create-test', [App\Http\Controllers\Admin\ScreeningController::class, 'createTestApplication'])->name('screening.create-test');

    // Test route for debugging approval
    Route::get('test-approval/{id}', function ($id) {
        $requisition = \App\Models\JobRequisitionRequest::find($id);
        if (!$requisition) {
            return response()->json(['error' => 'Requisition not found']);
        }

        try {
            \DB::beginTransaction();

            $requisition->update([
                'status' => 'approved',
                'approved_by' => 22,
                'approved_at' => now(),
                'approval_notes' => 'Test approval'
            ]);

            $job = \App\Models\Job::create([
                'title' => $requisition->title,
                'description' => $requisition->job_description ?? $requisition->justification,
                'requirements' => $requisition->requirements,
                'location' => $requisition->location ?? 'N/A',
                'employment_type' => $requisition->position_type,
                'department' => $requisition->department,
                'salary_min' => $requisition->salary_min ?? 0,
                'salary_max' => $requisition->salary_max ?? 0,
                'status' => 'active',
                'posted_by' => 22,
                'requisition_id' => $requisition->id,
                'deadline' => $requisition->deadline ?? now()->addDays(30),
                'experience_level' => $requisition->experience_level ?? 'entry',
                'skills_required' => $requisition->skills_required,
                'benefits' => $requisition->benefits,
                'remote_allowed' => $requisition->remote_allowed ?? 0,
            ]);

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Approval successful',
                'job_id' => $job->id
            ]);

        } catch (\Exception $e) {
            \DB::rollback();
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    })->name('test.approval');

    // AI Scheduler
    Route::get('ai-scheduler', [App\Http\Controllers\Admin\AiSchedulerController::class, 'index'])->name('ai-scheduler.index');
    Route::post('ai-scheduler/generate', [App\Http\Controllers\Admin\AiSchedulerController::class, 'generateSchedule'])->name('ai-scheduler.generate');
    Route::post('ai-scheduler/manual', [App\Http\Controllers\Admin\AiSchedulerController::class, 'manualSchedule'])->name('ai-scheduler.manual');
    Route::put('ai-scheduler/{schedule}/reschedule', [App\Http\Controllers\Admin\AiSchedulerController::class, 'reschedule'])->name('ai-scheduler.reschedule');
    Route::post('ai-scheduler/{schedule}/cancel', [App\Http\Controllers\Admin\AiSchedulerController::class, 'cancel'])->name('ai-scheduler.cancel');
    Route::post('ai-scheduler/{schedule}/complete', [App\Http\Controllers\Admin\AiSchedulerController::class, 'complete'])->name('ai-scheduler.complete');
    Route::get('ai-scheduler/interviewer-availability', [App\Http\Controllers\Admin\AiSchedulerController::class, 'getInterviewerAvailability'])->name('ai-scheduler.interviewer-availability');

    // AI-Based Scheduling Routes
    Route::post('schedule/interview', [App\Http\Controllers\InterviewScheduleController::class, 'autoScheduleInterview'])->name('schedule.interview');
    Route::post('schedule/onboarding', [App\Http\Controllers\OnboardingScheduleController::class, 'autoScheduleOnboarding'])->name('schedule.onboarding');

    // Onboarding Scheduler
    Route::get('onboarding-scheduler', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'index'])->name('onboarding-scheduler.index');

    // Hiring Decisions
    Route::get('hiring-decisions', [AdminApplicationController::class, 'hiringDecisions'])->name('hiring-decisions.index');

    // Orientation
    Route::get('orientation', [AdminApplicationController::class, 'orientation'])->name('orientation.index');

    // Probation Goals
    Route::get('probation-goals', [AdminApplicationController::class, 'probationGoals'])->name('probation-goals.index');

    // Performance Monitoring
    Route::get('performance-monitoring', [AdminApplicationController::class, 'performanceMonitoring'])->name('performance-monitoring.index');

    // Settings
    Route::get('settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('settings/reset', [App\Http\Controllers\Admin\SettingsController::class, 'resetToDefaults'])->name('settings.reset');
    Route::post('settings/test-email', [App\Http\Controllers\Admin\SettingsController::class, 'testEmail'])->name('settings.test-email');
    Route::post('settings/test-flowise', [App\Http\Controllers\Admin\SettingsController::class, 'testFlowiseConnection'])->name('settings.test-flowise');

    // Interview Management
    Route::resource('interviews', AdminInterviewController::class);
    Route::post('interviews/ai-schedule', [AdminInterviewController::class, 'aiSchedule'])->name('interviews.ai-schedule');

    // Candidate Management
    Route::resource('candidates', AdminCandidateController::class);
    Route::get('candidates/{candidate}/applications', [AdminCandidateController::class, 'applications'])->name('candidates.applications');
    Route::patch('candidates/{candidate}/status', [AdminCandidateController::class, 'updateStatus'])->name('candidates.update-status');

    // Job Suggestions from Hiring Managers
    Route::get('job-suggestions', [App\Http\Controllers\Admin\JobSuggestionController::class, 'index'])->name('job-suggestions.index');
    Route::post('job-suggestions/{suggestion}/approve', [App\Http\Controllers\Admin\JobSuggestionController::class, 'approve'])->name('job-suggestions.approve');
    Route::post('job-suggestions/{suggestion}/reject', [App\Http\Controllers\Admin\JobSuggestionController::class, 'reject'])->name('job-suggestions.reject');

    // Compliance Management
    Route::get('compliance', [AdminApplicationController::class, 'compliance'])->name('compliance.index');

    // Approvals Management
    Route::resource('approvals', AdminApplicationController::class);
    Route::post('approvals/{approval}/log-hiring-decision', [AdminApplicationController::class, 'logHiringDecision'])->name('approvals.log-hiring-decision');

    // Resource Allocation
    Route::get('resource-allocation', [AdminApplicationController::class, 'resourceAllocation'])->name('resource-allocation.index');

    // Onboarding Management
    Route::get('onboarding/pre-boarding', [AdminApplicationController::class, 'preBoarding'])->name('onboarding.pre-boarding');
    Route::get('pre-boarding', [App\Http\Controllers\Admin\PreBoardingController::class, 'index'])->name('pre-boarding.index');
    Route::get('pre-boarding/{application}', [App\Http\Controllers\Admin\PreBoardingController::class, 'show'])->name('pre-boarding.show');
    Route::post('pre-boarding/{application}/task', [App\Http\Controllers\Admin\PreBoardingController::class, 'createTask'])->name('pre-boarding.create-task');
    Route::post('pre-boarding/task/{task}/verify', [App\Http\Controllers\Admin\PreBoardingController::class, 'verifyTask'])->name('pre-boarding.verify-task');
    Route::post('pre-boarding/task/{task}/upload', [App\Http\Controllers\Admin\PreBoardingController::class, 'uploadDocument'])->name('pre-boarding.upload-document');
    Route::get('onboarding/scheduler', [AdminApplicationController::class, 'scheduler'])->name('onboarding.scheduler');
    Route::get('onboarding/orientation', [AdminApplicationController::class, 'orientation'])->name('onboarding.orientation');
    Route::get('onboarding/training-tracking', [AdminApplicationController::class, 'trainingTracking'])->name('onboarding.training-tracking');
    Route::get('onboarding-scheduler', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'index'])->name('onboarding-scheduler.index');
    Route::post('onboarding-scheduler/generate-ai', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'generateAiSchedule'])->name('onboarding-scheduler.generate-ai');
    Route::post('onboarding-scheduler/ai-generate', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'generateAiSchedule'])->name('onboarding-scheduler.ai-generate');
    Route::post('onboarding-scheduler/manual', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'manualSchedule'])->name('onboarding-scheduler.manual');
    Route::get('onboarding-scheduler/{schedule}', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'show'])->name('onboarding-scheduler.show');
    Route::put('onboarding-scheduler/{schedule}', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'update'])->name('onboarding-scheduler.update');
    Route::post('onboarding-scheduler/{schedule}/resolve-conflicts', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'resolveConflicts'])->name('onboarding-scheduler.resolve-conflicts');
    Route::get('onboarding-scheduler/analytics', [App\Http\Controllers\Admin\OnboardingSchedulerController::class, 'analytics'])->name('onboarding-scheduler.analytics');

    // Performance Management
    Route::get('performance/probation-goals', [AdminApplicationController::class, 'probationGoals'])->name('performance.probation-goals');
    Route::get('performance/performance-monitoring', [AdminApplicationController::class, 'performanceMonitoring'])->name('performance.performance-monitoring');
    Route::get('performance/probation-review', [AdminApplicationController::class, 'probationReview'])->name('performance.probation-review');

    // Social Recognition
    Route::get('social-recognition/milestone-badges', [AdminApplicationController::class, 'milestoneBadges'])->name('social-recognition.milestone-badges.index');
    Route::post('social-recognition/milestone-badges', [AdminApplicationController::class, 'storeMilestoneBadge'])->name('social-recognition.milestone-badges.store');
    Route::put('social-recognition/milestone-badges/{badge}', [AdminApplicationController::class, 'updateMilestoneBadge'])->name('social-recognition.milestone-badges.update');
    Route::delete('social-recognition/milestone-badges/{badge}', [AdminApplicationController::class, 'deleteMilestoneBadge'])->name('social-recognition.milestone-badges.delete');
    Route::get('social-recognition/milestone-badges/{badge}/edit', [AdminApplicationController::class, 'editMilestoneBadge'])->name('social-recognition.milestone-badges.edit');
    Route::post('social-recognition/milestone-badges/apply-template/{type}', [AdminApplicationController::class, 'applyBadgeTemplate'])->name('social-recognition.milestone-badges.apply-template');
    Route::post('social-recognition/milestone-badges/update', [AdminApplicationController::class, 'updateBadgeSettings'])->name('social-recognition.milestone-badges.update-settings');
    Route::post('social-recognition/milestone-badges/manual-assign', [AdminApplicationController::class, 'manualAssignBadge'])->name('social-recognition.milestone-badges.manual-assign');

    Route::get('social-recognition/peer-recognition', [AdminApplicationController::class, 'peerRecognition'])->name('social-recognition.peer-recognition.index');
    Route::post('social-recognition/peer-recognition', [AdminApplicationController::class, 'storePeerRecognition'])->name('social-recognition.peer-recognition.store');
    Route::post('social-recognition/peer-recognition/{recognition}/approve', [AdminApplicationController::class, 'approveRecognition'])->name('social-recognition.peer-recognition.approve');
    Route::delete('social-recognition/peer-recognition/{recognition}', [AdminApplicationController::class, 'deleteRecognition'])->name('social-recognition.peer-recognition.delete');

    Route::get('social-recognition/analytics', [AdminApplicationController::class, 'socialAnalytics'])->name('social-recognition.analytics.index');

    // Training Management
    Route::get('training-management/training-programs/{program}', [AdminApplicationController::class, 'showTrainingProgram'])->name('training-management.training-programs.show');
    Route::get('training-management/training-progress', [AdminApplicationController::class, 'trainingProgress'])->name('training-management.training-progress');

    // Profile Settings
    Route::get('profile-settings', [App\Http\Controllers\Admin\ProfileController::class, 'settings'])->name('profile-settings');
    Route::put('profile-settings', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile-settings.update');

    // View Applicant Profile (for admin)
    Route::get('applications/{application}/profile', [App\Http\Controllers\Applicant\ProfileController::class, 'viewApplicantProfile'])->name('applications.profile');
    Route::get('applications/{application}/profile-data', [App\Http\Controllers\Applicant\ProfileController::class, 'getProfileData'])->name('applications.profile-data');

    // Requisition Reviews
    Route::resource('requisition-reviews', App\Http\Controllers\Admin\RequisitionReviewController::class)->parameters(['requisition-reviews' => 'requisition']);
    Route::post('requisition-reviews/{requisition}/approve', [App\Http\Controllers\Admin\RequisitionReviewController::class, 'approve'])->name('requisition-reviews.approve');
    Route::post('requisition-reviews/{requisition}/decline', [App\Http\Controllers\Admin\RequisitionReviewController::class, 'decline'])->name('requisition-reviews.decline');
    Route::post('requisition-reviews/bulk-action', [App\Http\Controllers\Admin\RequisitionReviewController::class, 'bulkAction'])->name('requisition-reviews.bulk-action');
    Route::get('requisition-reviews/stats', [App\Http\Controllers\Admin\RequisitionReviewController::class, 'getRequisitionStats'])->name('requisition-reviews.stats');
    Route::get('requisition-reviews/recent-activity', [App\Http\Controllers\Admin\RequisitionReviewController::class, 'getRecentActivity'])->name('requisition-reviews.recent-activity');
});

// HR Staff Routes
Route::middleware(['auth', 'role:hr_staff'])->prefix('hr-staff')->name('hr-staff.')->group(function () {
    Route::get('/dashboard', [HrStaffDashboardController::class, 'index'])->name('dashboard');

    // Application Intake (View Only)
    Route::get('application-intake', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'index'])->name('application-intake.index');
    Route::get('application-intake/{application}', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'show'])->name('application-intake.show');
    Route::post('application-intake/filter', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'filter'])->name('application-intake.filter');

    // Application Actions
    Route::post('applications/{application}/review-profile', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'reviewProfile'])->name('applications.review-profile');
    Route::post('applications/{application}/tag-screening', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'tagScreening'])->name('applications.tag-screening');
    Route::post('applications/{application}/forward-to-admin', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'forwardToAdmin'])->name('applications.forward-to-admin');
    Route::post('applications/{application}/upload-interview-feedback', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'uploadInterviewFeedback'])->name('applications.upload-interview-feedback');
    Route::post('applications/{application}/update-training-progress', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'updateTrainingProgress'])->name('applications.update-training-progress');
    Route::post('applications/{application}/update-orientation-progress', [App\Http\Controllers\HrStaff\ApplicationIntakeController::class, 'updateOrientationProgress'])->name('applications.update-orientation-progress');

    // Screening & Review
    Route::get('screening', [App\Http\Controllers\HrStaff\ScreeningController::class, 'index'])->name('screening.index');
    Route::get('screening/{application}/screen', [App\Http\Controllers\HrStaff\ScreeningController::class, 'screen'])->name('screening.screen');
    Route::post('screening/{application}/store', [App\Http\Controllers\HrStaff\ScreeningController::class, 'store'])->name('screening.store');
    Route::get('screening/result/{screeningResult}', [App\Http\Controllers\HrStaff\ScreeningController::class, 'show'])->name('screening.show');
    Route::post('screening/result/{screeningResult}/forward', [App\Http\Controllers\HrStaff\ScreeningController::class, 'forwardToAdmin'])->name('screening.forward');
    Route::post('screening/bulk-forward', [App\Http\Controllers\HrStaff\ScreeningController::class, 'bulkForward'])->name('screening.bulk-forward');
    Route::put('screening/result/{screeningResult}', [App\Http\Controllers\HrStaff\ScreeningController::class, 'update'])->name('screening.update');

    // Interview Support
    Route::get('interview-support', [App\Http\Controllers\HrStaff\InterviewSupportController::class, 'index'])->name('interview-support.index');
    Route::get('interview-support/{interview}', [App\Http\Controllers\HrStaff\InterviewSupportController::class, 'show'])->name('interview-support.show');
    Route::post('interview-support/{interview}/confirm', [App\Http\Controllers\HrStaff\InterviewSupportController::class, 'confirmParticipation'])->name('interview-support.confirm');
    Route::post('interview-support/{interview}/complete', [App\Http\Controllers\HrStaff\InterviewSupportController::class, 'completeInterview'])->name('interview-support.complete');
    Route::post('interview-support/{interview}/feedback', [App\Http\Controllers\HrStaff\InterviewSupportController::class, 'submitFeedback'])->name('interview-support.feedback');
    Route::put('interview-support/feedback/{feedback}', [App\Http\Controllers\HrStaff\InterviewSupportController::class, 'updateFeedback'])->name('interview-support.update-feedback');
    Route::get('interview-support/calendar', [App\Http\Controllers\HrStaff\InterviewSupportController::class, 'calendar'])->name('interview-support.calendar');

    // Interview Management (HR)
    Route::get('interviews', [App\Http\Controllers\HrStaff\InterviewController::class, 'index'])->name('interviews.index');
    Route::get('interviews/create', [App\Http\Controllers\HrStaff\InterviewController::class, 'create'])->name('interviews.create');
    Route::post('interviews', [App\Http\Controllers\HrStaff\InterviewController::class, 'store'])->name('interviews.store');
    Route::get('interviews/{interview}', [App\Http\Controllers\HrStaff\InterviewController::class, 'show'])->name('interviews.show');
    Route::put('interviews/{interview}', [App\Http\Controllers\HrStaff\InterviewController::class, 'update'])->name('interviews.update');

    // AI Scheduler access for HR
    Route::post('schedule/interview', [App\Http\Controllers\InterviewScheduleController::class, 'autoScheduleInterview'])->name('schedule.interview');

    // Candidate Profile Management
    Route::get('candidate-profiles', [App\Http\Controllers\HrStaff\CandidateProfileController::class, 'index'])->name('candidate-profiles.index');
    Route::get('candidate-profiles/{profile}', [App\Http\Controllers\HrStaff\CandidateProfileController::class, 'show'])->name('candidate-profiles.show');
    Route::post('candidate-profiles/{application}/generate', [App\Http\Controllers\HrStaff\CandidateProfileController::class, 'generateProfile'])->name('candidate-profiles.generate');
    Route::put('candidate-profiles/{profile}/ranking', [App\Http\Controllers\HrStaff\CandidateProfileController::class, 'updateRanking'])->name('candidate-profiles.update-ranking');
    Route::post('candidate-profiles/{profile}/notes', [App\Http\Controllers\HrStaff\CandidateProfileController::class, 'addNotes'])->name('candidate-profiles.add-notes');
    Route::get('candidate-profiles/top-candidates', [App\Http\Controllers\HrStaff\CandidateProfileController::class, 'topCandidates'])->name('candidate-profiles.top-candidates');
    Route::get('candidate-profiles/ranking-stats', [App\Http\Controllers\HrStaff\CandidateProfileController::class, 'rankingStats'])->name('candidate-profiles.ranking-stats');

    // Pre-Boarding Assistance
    Route::get('pre-boarding-assistance', [App\Http\Controllers\HrStaff\PreBoardingAssistanceController::class, 'index'])->name('pre-boarding-assistance.index');
    Route::get('pre-boarding-assistance/{application}', [App\Http\Controllers\HrStaff\PreBoardingAssistanceController::class, 'show'])->name('pre-boarding-assistance.show');
    Route::post('pre-boarding-assistance/task/{task}/flag', [App\Http\Controllers\HrStaff\PreBoardingAssistanceController::class, 'flagIssue'])->name('pre-boarding-assistance.flag-issue');
    Route::post('pre-boarding-assistance/task/{task}/notes', [App\Http\Controllers\HrStaff\PreBoardingAssistanceController::class, 'addNote'])->name('pre-boarding-assistance.add-note');
    Route::post('pre-boarding-assistance/task/{task}/complete', [App\Http\Controllers\HrStaff\PreBoardingAssistanceController::class, 'markComplete'])->name('pre-boarding-assistance.complete');
    Route::post('pre-boarding-assistance/{application}/send-admin', [App\Http\Controllers\HrStaff\PreBoardingAssistanceController::class, 'sendToAdmin'])->name('pre-boarding-assistance.send-admin');
    Route::get('pre-boarding-assistance/{application}/progress', [App\Http\Controllers\HrStaff\PreBoardingAssistanceController::class, 'progressReport'])->name('pre-boarding-assistance.progress');

    // Interview Evaluations
    Route::resource('interview-evaluations', App\Http\Controllers\HrStaff\InterviewEvaluationController::class);
    Route::post('interview-evaluations/{interviewEvaluation}/submit', [App\Http\Controllers\HrStaff\InterviewEvaluationController::class, 'submit'])->name('interview-evaluations.submit');
    Route::get('interview-evaluations/applications/for-evaluation', [App\Http\Controllers\HrStaff\InterviewEvaluationController::class, 'getApplicationsForEvaluation'])->name('interview-evaluations.applications');

    // Requisitions to Hire
    Route::resource('requisitions', App\Http\Controllers\HrStaff\RequisitionController::class);
    Route::post('requisitions/{requisition}/submit', [App\Http\Controllers\HrStaff\RequisitionController::class, 'submit'])->name('requisitions.submit');
    Route::get('requisitions/evaluations/passed', [App\Http\Controllers\HrStaff\RequisitionController::class, 'getPassedEvaluations'])->name('requisitions.passed-evaluations');

    // Orientation & Training Tracking
    Route::get('orientation-tracking', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'index'])->name('orientation-tracking.index');
    Route::get('orientation-tracking/{activity}', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'show'])->name('orientation-tracking.show');
    Route::post('orientation-tracking/{activity}/attendance', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'updateAttendance'])->name('orientation-tracking.attendance');
    Route::post('orientation-tracking/{activity}/flag', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'flagConcern'])->name('orientation-tracking.flag');
    Route::post('orientation-tracking/{activity}/progress', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'updateProgress'])->name('orientation-tracking.progress');
    Route::post('orientation-tracking/{activity}/complete', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'markComplete'])->name('orientation-tracking.complete');
    Route::post('orientation-tracking/{activity}/notes', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'addNote'])->name('orientation-tracking.add-note');
    Route::get('orientation-tracking/{application}/report', [App\Http\Controllers\HrStaff\OrientationTrackingController::class, 'trainingReport'])->name('orientation-tracking.report');

    // Job Requisition & Posting
    Route::get('job-requisition', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'index'])->name('job-requisition.index');
    Route::get('job-requisition/create', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'create'])->name('job-requisition.create');
    Route::post('job-requisition', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'store'])->name('job-requisition.store');
    Route::get('job-requisition/{request}', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'show'])->name('job-requisition.show');
    Route::get('job-requisition/{request}/edit', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'edit'])->name('job-requisition.edit');
    Route::put('job-requisition/{request}', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'update'])->name('job-requisition.update');
    Route::delete('job-requisition/{request}', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'destroy'])->name('job-requisition.destroy');
    Route::get('job-requisition/job/{job}', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'showJob'])->name('job-requisition.show-job');
    Route::get('job-requisition/create-posting', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'createJobPosting'])->name('job-requisition.create-posting');
    Route::post('job-requisition/posting', [App\Http\Controllers\HrStaff\JobRequisitionController::class, 'storeJobPosting'])->name('job-requisition.store-posting');

    // Job Details View
    Route::get('jobs/{job}/details', [App\Http\Controllers\Applicant\JobController::class, 'show'])->name('jobs.details');

    // Profile Settings
    Route::get('profile-settings', [App\Http\Controllers\HrStaff\ProfileController::class, 'settings'])->name('profile-settings');
    Route::put('profile-settings', [App\Http\Controllers\HrStaff\ProfileController::class, 'update'])->name('profile-settings.update');

    // View Applicant Profile (for HR staff)
    Route::get('applications/{application}/profile', [App\Http\Controllers\Applicant\ProfileController::class, 'viewApplicantProfile'])->name('applications.profile');
    Route::get('applications/{application}/profile-data', [App\Http\Controllers\Applicant\ProfileController::class, 'getProfileData'])->name('applications.profile-data');
});

// Applicant Routes
Route::prefix('applicant')->name('applicant.')->group(function () {
    // Public authentication routes (no auth required)
    Route::get('login', [App\Http\Controllers\Applicant\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [App\Http\Controllers\Applicant\AuthController::class, 'login'])->name('login.post');
    Route::get('register', [App\Http\Controllers\Applicant\AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [App\Http\Controllers\Applicant\AuthController::class, 'register'])->name('register.post');

    // Protected routes (auth required)
    Route::middleware('applicant')->group(function () {
        Route::post('logout', [App\Http\Controllers\Applicant\AuthController::class, 'logout'])->name('logout');

        Route::get('dashboard', [App\Http\Controllers\Applicant\DashboardController::class, 'index'])->name('dashboard');

        // Profile Management
        Route::get('profile', [App\Http\Controllers\Applicant\ProfileController::class, 'show'])->name('profile.show');
        Route::get('profile/edit', [App\Http\Controllers\Applicant\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [App\Http\Controllers\Applicant\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [App\Http\Controllers\Applicant\ProfileController::class, 'changePassword'])->name('profile.password');

        // View Applicant Profile (for admin/HR staff)
        Route::get('applications/{application}/profile', [App\Http\Controllers\Applicant\ProfileController::class, 'viewApplicantProfile'])->name('applications.profile');

        // Profile Settings (Account Settings)
        Route::get('profile-settings', [App\Http\Controllers\Applicant\ProfileSettingsController::class, 'index'])->name('profile-settings.index');
        Route::put('profile-settings', [App\Http\Controllers\Applicant\ProfileSettingsController::class, 'update'])->name('profile-settings.update');

        // Job Browsing and Application
        Route::get('jobs', [App\Http\Controllers\Applicant\JobController::class, 'index'])->name('jobs.index');
        Route::get('jobs/{job}', [App\Http\Controllers\Applicant\JobController::class, 'show'])->name('jobs.show');
        Route::post('jobs/{job}/apply', [App\Http\Controllers\Applicant\JobController::class, 'apply'])->name('jobs.apply');

        // Application Management
        Route::get('applications', [App\Http\Controllers\Applicant\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/{application}', [App\Http\Controllers\Applicant\ApplicationController::class, 'show'])->name('applications.show');
        Route::put('applications/{application}', [App\Http\Controllers\Applicant\ApplicationController::class, 'update'])->name('applications.update');
        Route::get('applications/{application}/resume', [App\Http\Controllers\Applicant\ApplicationController::class, 'downloadResume'])->name('applications.resume.download');
        Route::post('applications/{application}/confirm-interview', [App\Http\Controllers\Applicant\ApplicationController::class, 'confirmInterview'])->name('applications.confirm-interview');
        Route::post('applications/{application}/withdraw', [App\Http\Controllers\Applicant\ApplicationController::class, 'withdrawApplication'])->name('applications.withdraw');
        Route::post('applications/{application}/reschedule-interview', [App\Http\Controllers\Applicant\ApplicationController::class, 'rescheduleInterview'])->name('applications.reschedule-interview');
        Route::post('applications/{application}/decline-interview', [App\Http\Controllers\Applicant\ApplicationController::class, 'declineInterview'])->name('applications.decline-interview');

        // Screening & Interview Updates
        Route::get('screening', [App\Http\Controllers\Applicant\ScreeningController::class, 'index'])->name('screening.index');
        Route::get('screening/{screening}', [App\Http\Controllers\Applicant\ScreeningController::class, 'show'])->name('screening.show');
        Route::get('interviews', [App\Http\Controllers\Applicant\InterviewController::class, 'index'])->name('interviews.index');
        Route::get('interviews/{interview}', [App\Http\Controllers\Applicant\InterviewController::class, 'show'])->name('interviews.show');
        Route::post('interviews/{interview}/confirm', [App\Http\Controllers\Applicant\InterviewController::class, 'confirmAttendance'])->name('interviews.confirm');

        // Pre-Boarding & Onboarding
        Route::get('onboarding', [App\Http\Controllers\Applicant\OnboardingController::class, 'index'])->name('onboarding.index');
        Route::get('onboarding/{onboarding}', [App\Http\Controllers\Applicant\OnboardingController::class, 'show'])->name('onboarding.show');
        Route::post('onboarding/documents', [App\Http\Controllers\Applicant\OnboardingController::class, 'uploadDocuments'])->name('onboarding.upload-documents');
        Route::post('onboarding/contract', [App\Http\Controllers\Applicant\OnboardingController::class, 'signContract'])->name('onboarding.sign-contract');

        // Orientation & Training Progress
        Route::get('training', [App\Http\Controllers\Applicant\TrainingController::class, 'index'])->name('training.index');
        Route::get('training/{training}', [App\Http\Controllers\Applicant\TrainingController::class, 'show'])->name('training.show');
        Route::post('training/{training}/complete', [App\Http\Controllers\Applicant\TrainingController::class, 'completeModule'])->name('training.complete');
        Route::get('orientation', [App\Http\Controllers\Applicant\OrientationController::class, 'index'])->name('orientation.index');
        Route::get('orientation/{orientation}', [App\Http\Controllers\Applicant\OrientationController::class, 'show'])->name('orientation.show');

        // Documents Management
        Route::get('documents', [App\Http\Controllers\Applicant\DocumentController::class, 'index'])->name('documents.index');
        Route::post('documents/upload', [App\Http\Controllers\Applicant\DocumentController::class, 'upload'])->name('documents.upload');
        Route::delete('documents/{document}', [App\Http\Controllers\Applicant\DocumentController::class, 'destroy'])->name('documents.destroy');

        // Resume Management
        Route::get('resume', [App\Http\Controllers\Applicant\ResumeController::class, 'index'])->name('resume.index');
        Route::post('resume/upload', [App\Http\Controllers\Applicant\ResumeController::class, 'upload'])->name('resume.upload');
        Route::delete('resume/{resume}', [App\Http\Controllers\Applicant\ResumeController::class, 'destroy'])->name('resume.destroy');

        // Settings
        Route::get('settings', [App\Http\Controllers\Applicant\SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [App\Http\Controllers\Applicant\SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/delete-account', [App\Http\Controllers\Applicant\SettingsController::class, 'deleteAccount'])->name('settings.delete-account');
        Route::get('settings/export-data', [App\Http\Controllers\Applicant\SettingsController::class, 'exportData'])->name('settings.export-data');

        // Notifications (derived from application status history and events)
        Route::get('notifications', [App\Http\Controllers\Applicant\NotificationController::class, 'index'])->name('notifications.index');
    });
});

// Public Job Listings (for non-authenticated users) - Redirect to landing page
Route::get('/jobs', function () {
    return redirect()->route('landing');
})->name('jobs.public');
// Job details should show the actual job page
Route::get('/jobs/{job}', [App\Http\Controllers\PublicJobController::class, 'show'])->name('jobs.public.show');

// Public Landing Page
Route::get('/', [App\Http\Controllers\LandingController::class, 'index'])->name('landing');

// Default Dashboard Route
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
