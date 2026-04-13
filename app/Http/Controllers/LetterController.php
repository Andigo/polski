<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\Letters\Category;
use App\Http\Requests\Alfabet\StoreLetterRequest;
use App\Http\Requests\Alfabet\UpdateLetterRequest;
use Illuminate\Support\Facades\DB;


class LetterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $letters = Letter::orderBy('order')->get();
        $cats = Category::orderBy('order')->get();
        return view('admin.alfabet.index', compact('cats', 'letters'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /** Убирваем из простого ряда чисел уже задействованные порядковые номера */
        $orders = DB::table('letters')->pluck('order');
        $numbers =array_diff(range(1,60), $orders->toArray());
        $classes = Category::orderBy('order')->get();
        return view('admin.alfabet.letter.form', compact('numbers', 'classes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreLetterRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreLetterRequest $request)
    {
        $params = $request->all();
        $path = $request->slug;
        if($request->has('sound')){
            $params['sound'] = $request->file('sound') -> store('sounds/letters/' . $path, 'public');
        }
        if($request->has('exsound')){
            $params['exsound'] = $request->file('exsound') -> store('sounds/examples/' . $path, 'public');
        }
        Letter::create($params);
        return redirect()->route('letters.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Letter  $letter
     * @return \Illuminate\Http\Response
     */
    public function show(Letter $letter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Letter  $letter
     * @return \Illuminate\Http\Response
     */
    public function edit(Letter $letter)
    {
        $orders = DB::table('letters')->pluck('order');
        $numbers = array_diff(range(1,60), $orders->toArray());
        $numbers[] = $letter->order;
        $classes = Category::orderBy('order')->get();
        return view('admin.alfabet.letter.form', compact('letter', 'numbers', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateLetterRequest  $request
     * @param  \App\Models\Letter  $letter
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateLetterRequest $request, Letter $letter)
    {        
        $params = $request->all();        
        $path = $request->slug;
        if($request->has('sound')){
            if($letter->sound){
                if(file_exists(storage_path('app/public/'.$letter->sound))){
                    unlink(storage_path('app/public/'.$letter->sound));
                }
                unset($params['sound']);
            }          
            $params['sound'] = $request->file('sound') -> store('sounds/letters/' . $path, 'public');
        }else{
            if(isset($params['chb_sound'])){
                if($letter->sound){
                    if(storage_path('app/public/'.$letter->sound)){
                        unlink(storage_path('app/public/'.$letter->sound));
                    }
                    $params['sound'] = null;
                }                
            }
        }
        if($request->has('exsound')){
            if($letter->exsound){
                unset($params['exsound']);
                if(storage_path('app/public/'.$letter->exsound)){
                    unlink(storage_path('app/public/'.$letter->exsound));
                }
                
            }            
            $params['exsound'] = $request->file('exsound') -> store('sounds/examples/' . $path, 'public');
        }else{
            if(isset($params['chb_exsound'])){
                if($letter->exsound){
                    if(storage_path('app/public/'.$letter->exsound)){
                        unlink(storage_path('app/public/'.$letter->exsound));
                    }
                    $params['exsound'] = null;
                }                
            }
        }
        if(isset($params['chb_sound'])){
            unset($params['chb_sound']);
        }
        if(isset($params['chb_exsound'])){
            unset($params['chb_exsound']);
        }
        $letter->update($params);
        return redirect() -> route('letters.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Letter  $letter
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $letter = Letter::findOrFail($id);
        if(isset($letter->sound)){
            unlink(storage_path('app/public/'.$letter->sound)); 
        }
        if(isset($letter->exsound)){
            unlink(storage_path('app/public/'.$letter->exsound));
        }        
        $letter->delete();
        return redirect()->route('letters.index');
    }
}
