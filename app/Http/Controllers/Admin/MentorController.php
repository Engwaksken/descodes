<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\User;
use App\Models\Venture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = Mentor::withCount('ventures')->orderBy('name')->get();

        return view('admin.mentors.index', compact('mentors'));
    }

    public function create()
    {
        return view('admin.mentors.form', [
            'mentor' => new Mentor,
            'ventures' => Venture::orderBy('name')->get(),
            'assignedVentureIds' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $ventureIds = $request->input('venture_ids', []);

        $mentor = DB::transaction(function () use ($data, $request) {
            $mentor = Mentor::create($data);

            if ($request->boolean('create_login') && $mentor->email) {
                $this->provisionLogin($mentor, $request->input('password'));
            }

            return $mentor;
        });

        $mentor->ventures()->sync($ventureIds);

        return redirect()->route('admin.mentors.index')->with('status', 'Mentor added.');
    }

    public function edit(Mentor $mentor)
    {
        return view('admin.mentors.form', [
            'mentor' => $mentor,
            'ventures' => Venture::orderBy('name')->get(),
            'assignedVentureIds' => $mentor->ventures()->pluck('ventures.id')->all(),
        ]);
    }

    public function update(Request $request, Mentor $mentor)
    {
        $data = $this->validated($request, $mentor);
        $ventureIds = $request->input('venture_ids', []);

        $mentor->update($data);

        if ($request->boolean('create_login') && ! $mentor->user_id && $mentor->email) {
            $this->provisionLogin($mentor, $request->input('password'));
        } elseif ($mentor->user_id && $request->filled('password')) {
            $mentor->user->update(['password' => Hash::make($request->input('password'))]);
        }

        if ($request->boolean('revoke_login') && $mentor->user_id) {
            $userId = $mentor->user_id;
            $mentor->update(['user_id' => null]);
            User::where('id', $userId)->delete();
        }

        $mentor->ventures()->sync($ventureIds);

        return redirect()->route('admin.mentors.index')->with('status', 'Mentor updated.');
    }

    public function destroy(Mentor $mentor)
    {
        if ($mentor->user_id) {
            User::where('id', $mentor->user_id)->delete();
        }

        $mentor->delete();

        return redirect()->route('admin.mentors.index')->with('status', 'Mentor deleted.');
    }

    protected function provisionLogin(Mentor $mentor, ?string $password): void
    {
        $password = $password ?: str()->random(12);

        $user = User::create([
            'name' => $mentor->name,
            'email' => $mentor->email,
            'password' => Hash::make($password),
            'role' => 'mentor',
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $mentor->update(['user_id' => $user->id]);
    }

    protected function validated(Request $request, ?Mentor $mentor = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($mentor?->user_id),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'status' => ['required', Rule::in(array_keys(Mentor::statuses()))],
        ]);
    }
}
