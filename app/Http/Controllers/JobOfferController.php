<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\JobOffer;
use App\Models\Skill;
use Illuminate\Http\Request;

class JobOfferController extends Controller
{
    public function index(Request $request)
    {
        $offers = JobOffer::with(['company', 'skills'])
            ->where('is_active', true)
            ->when($request->q, function ($query, $term) {
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->when($request->location, fn ($query, $loc) => $query->where('location', 'like', "%{$loc}%"))
            ->when($request->skill, function ($query, $skillId) {
                $query->whereHas('skills', fn ($s) => $s->where('skills.id', $skillId));
            })
            ->latest()
            ->get();

        return view('offers.index', [
            'offers' => $offers,
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function show(JobOffer $jobOffer)
    {
        $jobOffer->load(['company', 'skills']);

        return view('offers.show', ['offer' => $jobOffer]);
    }

    public function mine()
    {
        $offers = $this->company()
            ->jobOffers()
            ->withCount('applications')
            ->latest()
            ->get();

        return view('offers.mine', ['offers' => $offers]);
    }

    public function create()
    {
        $this->company();

        return view('offers.form', [
            'offer' => null,
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $data = $request->validate($this->rules());

        $offer = $company->jobOffers()->create($this->offerData($data, $request));
        $offer->skills()->sync($data['skills']);

        return redirect()->route('offers.mine')->with('status', 'Oferta publicada.');
    }

    public function edit(JobOffer $jobOffer)
    {
        $this->ownOffer($jobOffer);

        return view('offers.form', [
            'offer' => $jobOffer->load('skills'),
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, JobOffer $jobOffer)
    {
        $this->ownOffer($jobOffer);
        $data = $request->validate($this->rules());

        $jobOffer->update($this->offerData($data, $request));
        $jobOffer->skills()->sync($data['skills']);

        return redirect()->route('offers.mine')->with('status', 'Oferta actualizada.');
    }

    public function destroy(JobOffer $jobOffer)
    {
        $this->ownOffer($jobOffer);
        $jobOffer->delete();

        return redirect()->route('offers.mine')->with('status', 'Oferta eliminada.');
    }

    private function company(): CompanyProfile
    {
        $user = auth()->user();
        $company = $user->companyProfile;

        abort_unless($user->role === 'company' && $company, 403);

        return $company;
    }

    private function ownOffer(JobOffer $offer): void
    {
        abort_unless($offer->company_profile_id === $this->company()->id, 403);
    }

    private function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'contract_type' => 'nullable|string|max:100',
            'salary' => 'nullable|integer|min:0',
            'skills' => 'required|array|min:1',
            'skills.*' => 'exists:skills,id',
        ];
    }

    private function offerData(array $data, Request $request): array
    {
        return collect($data)->except('skills')->all()
            + ['is_active' => $request->boolean('is_active')];
    }
}