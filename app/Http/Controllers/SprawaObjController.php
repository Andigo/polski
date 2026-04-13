<?php

namespace App\Http\Controllers;

use App\Models\SprawaObj;
use App\Http\Requests\StoreSprawaObjRequest;
use App\Http\Requests\UpdateSprawaObjRequest;
use Illuminate\Support\Facades\DB;

class SprawaObjController extends Controller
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
        $orders = DB::table('sprawa_objs')->pluck('order');
        $numbers =array_diff(range(1,10), $orders->toArray());
        return view('admin.sprawy.form-obj', compact('numbers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSprawaObjRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSprawaObjRequest $request)
    {
        SprawaObj::create($request->all());
        return redirect()->route('sprawy.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SprawaObj  $sprawaObj
     * @return \Illuminate\Http\Response
     */
    public function show(SprawaObj $sprawaObj)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SprawaObj  $sprawaObj
     * @return \Illuminate\Http\Response
     */
    public function edit(SprawaObj $object)
    {
        /** Формирование списка нлмеров по порядку с длбавлением собственного  */
        $orders = DB::table('sprawa_objs')->pluck('order');
        $numbers =array_diff(range(1,10), $orders->toArray());
        $numbers[] = $object->order;
        return view('admin.sprawy.form-obj', compact('numbers', 'object'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSprawaObjRequest  $request
     * @param  \App\Models\SprawaObj  $sprawaObj
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSprawaObjRequest $request, SprawaObj $object)
    {
        $object->update($request->all());
        return redirect()->route('sprawy.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SprawaObj  $sprawaObj
     * @return \Illuminate\Http\Response
     */
    public function destroy(SprawaObj $object)
    {
        $object->delete();
        return redirect()->route('sprawy.index');
    }
}
