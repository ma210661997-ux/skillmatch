<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobOffer;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'candidates' => User::where('role', 'candidate')->count(),
            'companies' => User::where('role', 'company')->count(),
            'offers' => JobOffer::count(),
            'active_offers' => JobOffer::where('is_active', true)->count(),
            'applications' => JobApplication::count(),
            'skills' => Skill::count(),
        ];

        $byStatus = JobApplication::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $topSkills = DB::table('job_offer_skill')
            ->join('skills', 'skills.id', '=', 'job_offer_skill.skill_id')
            ->select('skills.name', DB::raw('count(*) as total'))
            ->groupBy('skills.name')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $topOffers = JobOffer::with('company')
            ->withCount('applications')
            ->orderByDesc('applications_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'byStatus' => $byStatus,
            'topSkills' => $topSkills,
            'topOffers' => $topOffers,
            'latestUsers' => User::latest()->limit(5)->get(),
        ]);
    }

    public function users()
    {
        return view('admin.users', [
            'users' => User::orderBy('role')->latest()->get(),
        ]);
    }

    public function destroyUser(User $user)
    {
        abort_if($user->role === 'admin', 403);

        $user->delete();

        return back()->with('status', 'Usuario eliminado.');
    }

    public function offers()
    {
        return view('admin.offers', [
            'offers' => JobOffer::with('company')->withCount('applications')->latest()->get(),
        ]);
    }

    public function toggleOffer(JobOffer $jobOffer)
    {
        $jobOffer->update(['is_active' => ! $jobOffer->is_active]);

        return back()->with('status', 'Estado de la oferta actualizado.');
    }

    public function destroyOffer(JobOffer $jobOffer)
    {
        $jobOffer->delete();

        return back()->with('status', 'Oferta eliminada.');
    }

    public function skills()
    {
        return view('admin.skills', [
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function storeSkill(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:skills,name',
        ]);

        Skill::create($data);

        return back()->with('status', 'Habilidad añadida.');
    }

    public function destroySkill(Skill $skill)
    {
        $skill->delete();

        return back()->with('status', 'Habilidad eliminada.');
    }

    public function reportOffers(): StreamedResponse
    {
        $offers = JobOffer::with(['company', 'skills'])->withCount('applications')->get();

        return response()->streamDownload(function () use ($offers) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'ID', 'Título', 'Empresa', 'Ubicación', 'Contrato',
                'Salario', 'Activa', 'Habilidades', 'Inscritos',
            ], ';', '"', '');

            foreach ($offers as $offer) {
                fputcsv($out, [
                    $offer->id,
                    $offer->title,
                    $offer->company->company_name,
                    $offer->location,
                    $offer->contract_type,
                    $offer->salary,
                    $offer->is_active ? 'Sí' : 'No',
                    $offer->skills->pluck('name')->implode(', '),
                    $offer->applications_count,
                ], ';', '"', '');
            }

            fclose($out);
        }, 'informe_ofertas.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}