<?php

namespace App\Http\Controllers;

use App\Models\SprawaInf;
use App\Models\Sprawa;
use App\Http\Requests\StoreSprawaInfRequest;
use App\Http\Requests\UpdateSprawaInfRequest;
use App\Models\SprawaObj;

class SprawaInfController extends Controller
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
        $sprawy = Sprawa::orderBy('id')->get();
        return view('admin.sprawy.form-inf', compact('sprawy'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSprawaInfRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSprawaInfRequest $request)
    {
        SprawaInf::create($request->all());
        return redirect()->route('sprawy.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SprawaInf  $sprawaInf
     * @return \Illuminate\Http\Response
     */
    public function show(SprawaInf $sprawaInf)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SprawaInf  $sprawaInf
     * @return \Illuminate\Http\Response
     */
    public function edit(SprawaInf $info)
    {
        return view('admin.sprawy.form-inf', compact('info'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSprawaInfRequest  $request
     * @param  \App\Models\SprawaInf  $sprawaInf
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSprawaInfRequest $request, SprawaInf $info)
    {
        $info->update($request->all());
        return redirect()->route('sprawy.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SprawaInf  $sprawaInf
     * @return \Illuminate\Http\Response
     */
    public function destroy(SprawaInf $sprawaInf)
    {
        //
    }
}
