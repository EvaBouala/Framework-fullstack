<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request): Response
    {
        $isAdmin = (bool) $request->user()->admin;
        $apiKeys = ApiKey::query()->latest();

        if ($isAdmin) {
            $apiKeys->with('user:id,name');
        } else {
            $apiKeys->where('user_id', $request->user()->id);
        }

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys->get(),
            'isAdmin' => $isAdmin,
            'newApiKey' => $request->session()->pull('newApiKey'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $plainKey = Str::random(64);

        $request->user()->apiKeys()->create([
            'uuid' => (string) Str::uuid(),
            'name' => $validated['name'],
            'key' => 'sha256:'.hash('sha256', $plainKey),
        ]);

        return redirect()->route('api-keys.index')->with('newApiKey', $plainKey);
    }

    public function edit(Request $request, ApiKey $apiKey): Response
    {
        $apiKey = $this->ownedApiKey($request, $apiKey);

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    public function update(Request $request, ApiKey $apiKey)
    {
        $apiKey = $this->ownedApiKey($request, $apiKey);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->update([
            'name' => $validated['name'],
        ]);

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey)
    {
        $this->ownedApiKey($request, $apiKey)->delete();

        return redirect()->route('api-keys.index');
    }

    private function ownedApiKey(Request $request, ApiKey $apiKey): ApiKey
    {
        return $request->user()->apiKeys()->whereKey($apiKey->getKey())->firstOrFail();
    }
}
