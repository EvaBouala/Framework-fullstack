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
        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $request->user()->apiKeys()->latest()->get(),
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

        $request->user()->apiKeys()->create([
            'uuid' => (string) Str::uuid(),
            'name' => $validated['name'],
            'key' => Str::random(64),
        ]);

        return redirect()->route('api-keys.index');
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
