<?php

namespace App\Http\Controllers;

use App\Models\MusicCollection;
use App\Models\Playlist;
use App\Models\Auth;
use Illuminate\Http\Request;

class MusicCollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $collections = Playlist::where('user_id', Auth::id())->get();
        return view('music.collection', compact('collections'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MusicCollection $musicCollection)
    {
        $collection = Playlist::findOrFail($musicCollection->id);
        return view('user.music-detail', compact('collection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MusicCollection $musicCollection)
    {
        return view('users.collection');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MusicCollection $musicCollection)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MusicCollection $musicCollection)
    {
        Playlist::findOrFail($musicCollection->id)->delete();
        return back()->with('success', 'Music removed from collection');
    }
}
