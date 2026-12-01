<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobOffer;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function store(JobOffer $jobOffer)
    {
        $user = auth()->user();
        abort_unless($user->role === 'candidate', 403);
        abort_unless($jobOffer->is_active, 404);

        JobApplication::firstOrCreate(
            ['user_id' => $user->id, 'job_offer_id' => $jobOffer->id],
            ['status' => 'pending']
        );

        return back()->with('status', 'Te has inscrito en la oferta.');
    }

    public function mine()
    {
        $user = auth()->user();
        abort_unless($user->role === 'candidate', 403);

        $applications = $user->applications()
            ->with('jobOffer.company')
            ->latest()
            ->get();

        return view('applications.mine', ['applications' => $applications]);
    }

    public function applicants(JobOffer $jobOffer)
    {
        $this->ownOffer($jobOffer);

        $applications = $jobOffer->applications()
            ->with(['user.candidateProfile', 'user.skills'])
            ->latest()
            ->get();

        return view('applications.applicants', [
            'offer' => $jobOffer,
            'applications' => $applications,
        ]);
    }

    public function updateStatus(Request $request, JobApplication $jobApplication)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $this->ownOffer($jobApplication->jobOffer);

        $jobApplication->update($data);

        return back()->with('status', 'Estado actualizado.');
    }

    private function ownOffer(JobOffer $offer): void
    {
        $user = auth()->user();
        $company = $user->companyProfile;

        abort_unless(
            $user->role === 'company' && $company && $offer->company_profile_id === $company->id,
            403
        );
    }
}