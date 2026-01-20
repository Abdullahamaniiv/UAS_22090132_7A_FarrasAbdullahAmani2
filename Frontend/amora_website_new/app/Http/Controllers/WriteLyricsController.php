<?php

namespace App\Http\Controllers;

use App\Models\WriteLyrics;
use Illuminate\Http\Request;

class WriteLyricsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tools.write-lyrics');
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
    public function show(WriteLyrics $writeLyrics)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WriteLyrics $writeLyrics)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WriteLyrics $writeLyrics)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WriteLyrics $writeLyrics)
    {
        //
    }
}
