<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiIntegration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class AiIntegrationController extends Controller
{
    public function index()
    {
        $integrations = AiIntegration::orderByDesc('is_active')->orderBy('name')->get();
        $presets = AiIntegration::providerPresets();

        return view('admin.ai.index', compact('integrations', 'presets'));
    }

    public function create()
    {
        $presets = AiIntegration::providerPresets();

        return view('admin.ai.form', ['integration' => new AiIntegration, 'presets' => $presets]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->boolean('is_active')) {
            AiIntegration::query()->update(['is_active' => false]);
        }
        $data['is_active'] = $request->boolean('is_active');

        AiIntegration::create($data);

        return redirect()->route('admin.ai.index')->with('status', "Integration '{$data['name']}' added.");
    }

    public function edit(AiIntegration $integration)
    {
        $presets = AiIntegration::providerPresets();

        return view('admin.ai.form', compact('integration', 'presets'));
    }

    public function update(Request $request, AiIntegration $integration)
    {
        $data = $this->validated($request, $integration);

        if ($request->boolean('is_active')) {
            AiIntegration::where('id', '!=', $integration->id)->update(['is_active' => false]);
        }
        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['api_key'])) {
            unset($data['api_key']);
        }

        $integration->update($data);

        return redirect()->route('admin.ai.index')->with('status', 'Integration updated.');
    }

    public function destroy(AiIntegration $integration)
    {
        $integration->delete();

        return redirect()->route('admin.ai.index')->with('status', 'Integration deleted.');
    }

    /**
     * Make a lightweight "list models" call to the provider to confirm the
     * stored API key / endpoint actually works, without spending many tokens.
     */
    public function test(AiIntegration $integration)
    {
        [$ok, $message] = $this->pingProvider($integration);

        $integration->update([
            'last_tested_at' => now(),
            'last_test_result' => $ok ? 'success' : 'failed',
        ]);

        return back()->with($ok ? 'status' : 'test_error', $message);
    }

    protected function pingProvider(AiIntegration $integration): array
    {
        try {
            $endpoint = rtrim($integration->api_endpoint ?: (AiIntegration::providerPresets()[$integration->provider]['default_endpoint'] ?? ''), '/');

            $response = match ($integration->provider) {
                'openai', 'custom' => Http::withToken($integration->api_key)
                    ->timeout(10)
                    ->get($endpoint.'/models'),

                'anthropic' => Http::withHeaders([
                    'x-api-key' => $integration->api_key,
                    'anthropic-version' => '2023-06-01',
                ])->timeout(10)->get($endpoint.'/models'),

                'gemini' => Http::timeout(10)->get($endpoint.'/models', [
                    'key' => $integration->api_key,
                ]),

                default => null,
            };

            if (! $response) {
                return [false, 'Unknown provider type — cannot test automatically.'];
            }

            if ($response->successful()) {
                return [true, 'Connection successful — the API key and endpoint are working.'];
            }

            return [false, 'Provider responded with HTTP '.$response->status().': '.\Illuminate\Support\Str::limit($response->body(), 200)];
        } catch (\Throwable $e) {
            return [false, 'Connection failed: '.$e->getMessage()];
        }
    }

    protected function validated(Request $request, ?AiIntegration $integration = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'provider' => ['required', Rule::in(array_keys(AiIntegration::providerPresets()))],
            'api_key' => [$integration ? 'nullable' : 'required', 'string'],
            'api_endpoint' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
