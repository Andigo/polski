<?php

namespace App\Http\Controllers\Courses;

use App\Http\Controllers\Controller;
use App\Models\Words\Speechpart;
use App\Http\Requests\Words\StoreSpeechpartRequest;
use App\Http\Requests\Words\UpdateSpeechpartRequest;

class SpeechpartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $parts = Speechpart::all();
        return view('admin.slowa.parts.index', compact('parts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.slowa.parts.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSpeechpartRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSpeechpartRequest $request)
    {
        Speechpart::create($request->all());
        return redirect()->route('speechparts.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Http\Response
     */
    public function show(Speechpart $speechpart)
    {
        return view('admin.slowa.parts.single', compact('speechpart'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Http\Response
     */
    public function edit(Speechpart $speechpart)
    {
        return view('admin.slowa.parts.form', compact('speechpart'));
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
        $speechpart->update($request->all());
        return redirect()->route('speechparts.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Http\Response
     */
    public function destroy(Speechpart $speechpart)
    {
        if($speechpart->polWords()->count() == 0 && $speechpart->rusWords()->count() == 0){
            $speechpart->delete();
            return redirect()->route('speechparts.index');
        }else{
            return redirect()->route('speechparts.index')->with('denied', 'Часть речи имеет привязанные слова');
        }
    }
}
