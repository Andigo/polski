<?php

namespace App\Http\Controllers;

use App\Models\Speechpart;
use App\Http\Requests\StoreSpeechpartRequest;
use App\Http\Requests\UpdateSpeechpartRequest;

class SpeechpartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSpeechpartRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSpeechpartRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Http\Response
     */
    public function show(Speechpart $speechpart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Http\Response
     */
    public function edit(Speechpart $speechpart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSpeechpartRequest  $request
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSpeechpartRequest $request, Speechpart $speechpart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Http\Response
     */
    public function destroy(Speechpart $speechpart)
    {
        //
    }
}
