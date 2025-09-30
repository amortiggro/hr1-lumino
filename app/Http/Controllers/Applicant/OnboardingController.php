<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\ApplicantOnboarding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OnboardingController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        $onboarding = ApplicantOnboarding::where('applicant_id', $applicant->id)
            ->with(['onboardingSchedule', 'onboardingTasks'])
            ->first();

        return view('applicant.onboarding.index', compact('onboarding'));
    }

    public function show(ApplicantOnboarding $onboarding)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure the onboarding belongs to the authenticated applicant
        if ($onboarding->applicant_id !== $applicant->id) {
            abort(403);
        }

        return view('applicant.onboarding.show', compact('onboarding'));
    }

    public function uploadDocuments(Request $request)
    {
        $request->validate([
            'documents.*' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'document_type' => 'required|string|in:resume,id_proof,address_proof,education_certificates,experience_certificates,other'
        ]);

        $applicant = Auth::guard('applicant')->user();

        $uploadedFiles = [];
        foreach ($request->file('documents') as $file) {
            $path = $file->store('applicant-documents/' . $applicant->id, 'public');
            $uploadedFiles[] = [
                'filename' => $file->getClientOriginalName(),
                'path' => $path,
                'type' => $request->document_type,
                'uploaded_at' => now()
            ];
        }

        // Store document information in the database
        $onboarding = ApplicantOnboarding::firstOrCreate(
            ['applicant_id' => $applicant->id],
            ['status' => 'document_upload_pending']
        );

        $onboarding->documents = array_merge($onboarding->documents ?? [], $uploadedFiles);
        $onboarding->save();

        return redirect()->route('applicant.onboarding.index')
            ->with('success', 'Documents uploaded successfully!');
    }

    public function signContract(Request $request)
    {
        $request->validate([
            'contract_agreement' => 'required|accepted'
        ]);

        $applicant = Auth::guard('applicant')->user();

        $onboarding = ApplicantOnboarding::firstOrCreate(
            ['applicant_id' => $applicant->id],
            ['status' => 'contract_pending']
        );

        $onboarding->update([
            'contract_signed' => true,
            'contract_signed_at' => now(),
            'status' => 'contract_signed'
        ]);

        return redirect()->route('applicant.onboarding.index')
            ->with('success', 'Contract signed successfully!');
    }
}






