<?php

namespace App\Http\Controllers\Courses;

use App\Http\Controllers\Controller;
use App\Models\KoniugInf;
use Illuminate\Http\Request;
use App\Http\Requests\KoniugInfRequest;
use App\Models\Koniugacja;
use App\Models\Time;

class KoniugInfController extends Controller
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
        $kons = Koniugacja::orderBy('id')->get();
        $times = Time::orderBy('order')->get();
        return view('admin.koniugacja.form-inf', compact('kons', 'times'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(KoniugInfRequest $request)
    {
        KoniugInf::create($request->all());
        return redirect()->route('koniugacja.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\KoniugInf  $koniugInf
     * @return \Illuminate\Http\Response
     */
    public function show(KoniugInf $koniugInf)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\KoniugInf  $koniugInf
     * @return \Illuminate\Http\Response
     */
    public function edit(KoniugInf $info)
    {
        $kons = Koniugacja::orderBy('id')->get();
        return view('admin.koniugacja.form-inf', compact('info', 'kons'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\KoniugInf  $koniugInf
     * @return \Illuminate\Http\Response
     */
    public function update(KoniugInfRequest $request, KoniugInf $koniugInf)
    {
        $koniugInf->update($request->all());
        return redirect()->route('koniugacja.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\KoniugInf  $koniugInf
     * @return \Illuminate\Http\Response
     */
    public function destroy(KoniugInf $koniugInf)
    {
        //
    }
}
