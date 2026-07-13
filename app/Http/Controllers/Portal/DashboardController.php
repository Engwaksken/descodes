<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use App\Models\MentorActivity;
use App\Models\Venture;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isVenture()) {
            $venture = $user->venture()->with('cohort', 'mentors')->first();

            return view('portal.dashboard.venture', [
                'venture' => $venture,
                'sectors' => Venture::sectors(),
                'stages' => Venture::stages(),
            ]);
        }

        if ($user->isInvestor()) {
            $investor = $user->investor()->first();

            // Investors get visibility into the approved venture pipeline.
            $ventures = Venture::approved()->with('cohort')->latest()->get();

            return view('portal.dashboard.investor', [
                'investor' => $investor,
                'ventures' => $ventures,
                'types' => Investor::types(),
            ]);
        }

        if ($user->isMentor()) {
            $mentor = $user->mentor()->with(['ventures' => function ($q) {
                $q->with('cohort');
            }, 'activities' => function ($q) {
                $q->with('venture')->latest('activity_date')->limit(20);
            }])->first();

            return view('portal.dashboard.mentor', [
                'mentor' => $mentor,
            ]);
        }

        abort(403);
    }

    public function updateVenture(Request $request)
    {
        $venture = $request->user()->venture;
        abort_if(! $venture, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'founder_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'sector' => ['nullable', 'string', 'max:100'],
            'stage' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $venture->update($data);

        return back()->with('status', 'Your venture profile has been updated.');
    }

    public function updateInvestor(Request $request)
    {
        $investor = $request->user()->investor;
        abort_if(! $investor, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'investor_type' => ['required', Rule::in(array_keys(Investor::types()))],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'focus_areas' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
        ]);

        $investor->update($data);

        return back()->with('status', 'Your profile has been updated.');
    }

    public function storeMentorActivity(Request $request)
    {
        $mentor = $request->user()->mentor;
        abort_if(! $mentor, 404);

        $data = $request->validate([
            'venture_id' => ['required', 'exists:ventures,id'],
            'title' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'activity_date' => ['required', 'date'],
        ]);

        // Make sure the mentor is actually assigned to this venture before logging an activity for it.
        abort_unless($mentor->ventures()->where('ventures.id', $data['venture_id'])->exists(), 403);

        MentorActivity::create([
            'mentor_id' => $mentor->id,
            'venture_id' => $data['venture_id'],
            'title' => $data['title'],
            'notes' => $data['notes'] ?? null,
            'activity_date' => $data['activity_date'],
        ]);

        return back()->with('status', 'Activity logged.');
    }
}
