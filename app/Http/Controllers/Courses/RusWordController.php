<?php

namespace App\Http\Controllers\Courses;

use App\Http\Controllers\Controller;
use App\Models\Words\PolWord;
use App\Models\Words\RusWord;
use App\Models\Words\Speechpart;
use App\Http\Requests\Words\StoreRusWordRequest;
use App\Http\Requests\Words\UpdateRusWordRequest;

class RusWordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()    
    {
        $parts = Speechpart::all();
        $polwords = PolWord::orderByDesc('id')->get();
        $ruswords = RusWord::orderByDesc('id')->get();
        return view('admin.slowa.index', compact('parts', 'polwords', 'ruswords'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {        
        $parts=Speechpart::all();
        return view('admin.slowa.forms.rus', compact('parts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreRusWordRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRusWordRequest $request)
    {
        $params = $request->all();
        $path = $request->name;
        if($request->has('sound')){
            $params['sound'] = $request->file('sound') -> store('sounds/words/rus' . $path, 'public');
        }
        RusWord::create($params);
        return redirect()->route('ruswords.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RusWord  $rusWord
     * @return \Illuminate\Http\Response
     */
    public function show(RusWord $rusWord)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RusWord  $rusWord
     * @return \Illuminate\Http\Response
     */
    public function edit(RusWord $rusWord)
    {
        $parts=Speechpart::all();
        return view('admin.slowa.forms.rus', compact('parts', 'rusWord'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateRusWordRequest  $request
     * @param  \App\Models\RusWord  $rusWord
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRusWordRequest $request, RusWord $rusWord)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RusWord  $rusWord
     * @return \Illuminate\Http\Response
     */
    public function destroy(RusWord $rusWord)
    {
        //
    }
}
