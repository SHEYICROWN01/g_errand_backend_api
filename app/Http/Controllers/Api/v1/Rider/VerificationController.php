<?php

namespace App\Http\Controllers\Api\v1\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Rider\StoreVerificationDocsRequest;
use App\Models\RequiredDocument;
use App\Models\User;
use App\Notifications\RiderDocumentSubmittedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class VerificationController extends Controller
{
    /**
     * Get the current verification status for the authenticated rider.
     */
    public function status(Request $request)
    {
        $user = Auth::user();
        $riderProfile = $user->riderProfile;

        $allRequiredDocs = RequiredDocument::all();
        $submittedDocs = $riderProfile->riderDocuments()->with('requiredDocument')->get()->keyBy('required_document_id');

        $documentStatuses = $allRequiredDocs->map(function ($requiredDoc) use ($submittedDocs) {
            $submittedDoc = $submittedDocs->get($requiredDoc->id);

            return [
                'id' => $requiredDoc->id,
                'name' => $requiredDoc->name,
                'type' => $requiredDoc->type,
                'is_required' => $requiredDoc->is_required,
                'status' => $submittedDoc ? $submittedDoc->status : 'not_submitted',
                'submitted_value' => $submittedDoc ? $submittedDoc->value : null,
                'rejection_reason' => $submittedDoc ? $submittedDoc->rejection_reason : null,
            ];
        });

        $overallStatus = 'approved';
        if ($documentStatuses->where('is_required', true)->where('status', 'pending')->isNotEmpty()) {
            $overallStatus = 'pending_approval';
        }
        if ($documentStatuses->where('is_required', true)->whereIn('status', ['not_submitted', 'rejected'])->isNotEmpty()) {
            $overallStatus = 'pending_submission';
        }

        return response()->json([
            'overall_status' => $overallStatus,
            'documents' => $documentStatuses,
        ]);
    }

    /**
     * Store or update a rider's verification documents.
     */
    public function store(StoreVerificationDocsRequest $request)
    {
        $user = Auth::user();
        $riderProfile = $user->riderProfile;
        $validatedData = $request->validated();

        // Get all admin users to notify them
        $admins = User::whereHas('roles', fn ($query) => $query->where('name', 'Admin'))->get();

        foreach ($validatedData['documents'] as $index => $documentData) {
            $submittedValue = $documentData['value'];
            $requiredDoc = RequiredDocument::find($documentData['id']);

            if (!$requiredDoc) {
                continue; // Skip if the required document ID is invalid
            }

            $fileKey = "documents.{$index}.value";
            if ($request->hasFile($fileKey)) {
                $path = $request->file($fileKey)->store('rider_documents', 'public');
                $submittedValue = url('storage/' . $path);
            }

            $riderProfile->riderDocuments()->updateOrCreate(
                ['required_document_id' => $requiredDoc->id],
                [
                    'value' => $submittedValue,
                    'status' => 'pending',
                    'rejection_reason' => null,
                ]
            );

            // Send notification to all admins for each submitted document
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new RiderDocumentSubmittedNotification($user, $requiredDoc->name));
            }
        }

        return response()->json([
            'message' => 'Your documents have been submitted successfully and are pending review.',
        ]);
    }
}
