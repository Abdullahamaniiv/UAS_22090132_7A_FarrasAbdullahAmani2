<?php

namespace App\Http\Controllers;

use App\Models\Lyric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LyricController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tools.lyrics', [
            'lyrics' => Lyric::where('user_id', Auth::id())->latest()->get()
        ]);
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
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $data['user_id'] = Auth::id();

        Lyric::create($data);

        return back()->with('success', 'Lirik berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lyric $lyric)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lyric $lyric)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lyric $lyric)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lyric $lyric)
    {
        abort_if($lyric->user_id !== Auth::id(), 403);
        $lyric->delete();
        return back()->with('success', 'Lirik dihapus');
    }
}
