<?php

namespace App\Http\Controllers;

use App\Models\AIGenerator;
use Illuminate\Http\Request;

class AIGeneratorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

        public function lyrics()
    {
        return view('creators.lyrics-generator');
    }

    public function music()
    {
        return view('creators.music-generator');
    }

    public function album()
    {
        return view('creators.album-gen');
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
    public function show(AIGenerator $aIGenerator)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AIGenerator $aIGenerator)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AIGenerator $aIGenerator)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AIGenerator $aIGenerator)
    {
        //
    }
}
