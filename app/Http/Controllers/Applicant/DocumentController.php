<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();

        // Get documents from storage
        $documents = [];
        $storagePath = 'applicant-documents/' . $applicant->id;

        if (Storage::disk('public')->exists($storagePath)) {
            $files = Storage::disk('public')->files($storagePath);
            foreach ($files as $file) {
                $documents[] = [
                    'name' => basename($file),
                    'path' => $file,
                    'size' => Storage::disk('public')->size($file),
                    'uploaded_at' => Storage::disk('public')->lastModified($file)
                ];
            }
        }

        return view('applicant.documents.index', compact('documents'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'documents.*' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'document_type' => 'required|string|in:resume,id_proof,address_proof,education_certificates,experience_certificates,other'
        ]);

        $applicant = Auth::guard('applicant')->user();

        $uploadedFiles = [];
        foreach ($request->file('documents') as $file) {
            $path = $file->store('applicant-documents/' . $applicant->id, 'public');
            $uploadedFiles[] = $path;
        }

        return redirect()->route('applicant.documents.index')
            ->with('success', count($uploadedFiles) . ' document(s) uploaded successfully!');
    }

    public function destroy(Request $request, $document)
    {
        $applicant = Auth::guard('applicant')->user();
        $documentPath = 'applicant-documents/' . $applicant->id . '/' . $document;

        if (Storage::disk('public')->exists($documentPath)) {
            Storage::disk('public')->delete($documentPath);
            return redirect()->route('applicant.documents.index')
                ->with('success', 'Document deleted successfully!');
        }

        return redirect()->route('applicant.documents.index')
            ->with('error', 'Document not found!');
    }
}






