<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaylistRequest;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PlaylistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = (bool) $user->admin;
        $playlists = Playlist::query()->withCount('tracks');

        if ($isAdmin) {
            $playlists->with(['user:id,name', 'tracks:id,uuid,title,artist']);
        } else {
            $playlists->where('user_id', $user->id);
        }

        return Inertia::render('Playlists/Index', [
            'playlists' => $playlists->latest()->get(),
            'isAdmin' => $isAdmin,
            'currentUserId' => $user->id,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tracks = Track::where('display', true)->get();

        return Inertia::render('Playlists/Create', [
            'tracks' => $tracks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PlaylistRequest $request)
    {
        $tracks = Track::whereIn('uuid', $request->tracks)->where('display', true)->get();

        if ($tracks->count() !== count($request->tracks)) {
            throw ValidationException::withMessages(['tracks' => 'Musique invalide']);
        }

        $playlist = Playlist::create([
            'uuid' => 'ply-' . Str::uuid(),
            'user_id' => $request->user()->id,
            'title' => $request->title,
        ]);

        $playlist->tracks()->attach($tracks->pluck('id'));

        return redirect()->route('playlists.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Playlist $playlist)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Playlist $playlist)
    {
        $this->ensureOwner($request, $playlist);
        $tracks = Track::where('display', true)->get();

        return Inertia::render('Playlists/Edit', [
            'playlist' => $playlist->load('tracks'),
            'tracks' => $tracks,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PlaylistRequest $request, Playlist $playlist)
    {
        $this->ensureOwner($request, $playlist);
        $tracks = Track::whereIn('uuid', $request->tracks)->where('display', true)->get();

        if ($tracks->count() !== count($request->tracks)) {
            throw ValidationException::withMessages(['tracks' => 'Musique invalide']);
        }

        $playlist->title = $request->title;
        $playlist->save();

        $playlist->tracks()->sync($tracks->pluck('id'));

        return redirect()->route('playlists.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Playlist $playlist)
    {
        $this->ensureOwner($request, $playlist);
        $playlist->tracks()->detach();
        $playlist->delete();

        return redirect()->back();
    }

    private function ensureOwner(Request $request, Playlist $playlist): void
    {
        abort_unless((int) $playlist->getAttribute('user_id') === (int) $request->user()->id, 404);
    }
}
