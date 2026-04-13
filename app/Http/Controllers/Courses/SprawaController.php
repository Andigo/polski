<?php

namespace App\Http\Controllers\Courses;

use App\Http\Controllers\Controller;
use App\Models\Sprawa;
use App\Http\Requests\StoreSprawaRequest;
use App\Http\Requests\UpdateSprawaRequest;
use App\Models\SprawaObj;

class SprawaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sprawas = Sprawa::orderBy('id')->get();
        $objs = SprawaObj::orderBy('order')->get();
        return view('admin.sprawy.index', compact('sprawas',  'objs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.sprawy.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSprawaRequest $request)
    {
        /**Sprawa::create($request->all());
        return redirect()->route('sprawy.index');*/
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Sprawa  $sprawa
     * @return \Illuminate\Http\Response
     */
    public function show(Sprawa $sprawa)
    { 
        $sprawy = Sprawa::orderBy('id')->get(); 
        return view('course.sprawy.index', compact('sprawa', 'sprawy'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Sprawa  $sprawa
     * @return \Illuminate\Http\Response
     */
    public function edit(Sprawa $sprawy)
    {
        return view('admin.sprawy.form', compact('sprawy'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Sprawa  $sprawa
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSprawaRequest $request, Sprawa $sprawy)
    {
        $sprawy->update($request->all());
        return redirect()->route('sprawy.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sprawa  $sprawa
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sprawa $sprawa)
    {
        //
    }

    public function single(Sprawa $sprawa){
        
    }
}
