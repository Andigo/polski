<?php

namespace App\Http\Controllers\Courses;

use App\Http\Controllers\Controller;
use App\Models\Koniugacja;
use App\Models\Time;
use App\Http\Requests\UpdateKoniugacjaRequest;

class KoniugacjaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kons = Koniugacja::orderBy('id')->get();
        $time = Time::orderBy('order')->get();
        return view('admin.koniugacja.index', compact('kons','time'));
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
     * @param  \App\Http\Requests\StoreKoniugacjaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UpdateKoniugacjaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Koniugacja  $koniugacja
     * @return \Illuminate\Http\Response
     */
    public function show(Koniugacja $koniugacja)
    {
        $kons = Koniugacja::orderBy('id')->get(); 
        return view('course.koniugacja.index', compact('koniugacja', 'kons'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Koniugacja  $koniugacja
     * @return \Illuminate\Http\Response
     */
    public function edit(Koniugacja $koniug)
    {
        return view('admin.koniugacja.form', compact('koniug'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateKoniugacjaRequest  $request
     * @param  \App\Models\Koniugacja  $koniugacja
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateKoniugacjaRequest $request, Koniugacja $koniugacja)
    {
        $koniugacja->update($request->all());
        return redirect()->route('koniug.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Koniugacja  $koniugacja
     * @return \Illuminate\Http\Response
     */
    public function destroy(Koniugacja $koniugacja)
    {
        //
    }
}
