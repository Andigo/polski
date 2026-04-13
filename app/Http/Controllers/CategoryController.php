<?php

namespace App\Http\Controllers;

use App\Models\Letters\Category;
use App\Http\Requests\Alfabet\StoreCategoryRequest;
use App\Http\Requests\Alfabet\UpdateCategoryRequest;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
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
        $orders = DB::table('categories')->pluck('order');
        $bclasses = ['primary', 'secondary', 'success','danger', 'warning'];
        $numbers =array_diff(range(1,5), $orders->toArray());
        return view('admin.alfabet.class.form', compact('bclasses', 'numbers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCategoryRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->all());
        return redirect()->route('letters.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Letters\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Letters\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        $orders = DB::table('categories')->pluck('order');
        $bclasses = ['primary', 'secondary', 'success','danger', 'warning'];
        $numbers = array_diff(['1', '2', '3', '4', '5'], $orders->toArray());       
        $numbers[] = $category->order;
        return view('admin.alfabet.class.form', compact('category','bclasses', 'numbers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCategoryRequest  $request
     * @param  \App\Models\Letters\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->all());
        return redirect()->route('letters.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Letters\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('letters.index');
    }
}
