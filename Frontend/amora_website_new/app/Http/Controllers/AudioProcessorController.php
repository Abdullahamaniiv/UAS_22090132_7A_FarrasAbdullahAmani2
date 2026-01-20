<?php

namespace App\Http\Controllers;

use App\Models\AudioProcessor;
use Illuminate\Http\Request;

class AudioProcessorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function vocalRemover()
    {
        return view('tools.vocal-remover');
    }

    public function stemSeparator()
    {
        return view('tools.stem-separator');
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
    public function show(AudioProcessor $audioProcessor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AudioProcessor $audioProcessor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AudioProcessor $audioProcessor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AudioProcessor $audioProcessor)
    {
        //
    }
}
