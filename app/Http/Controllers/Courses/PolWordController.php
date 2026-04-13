<?php

namespace App\Http\Controllers\Courses;

use App\Models\Words\PolWord;
use App\Models\Words\RusWord;
use App\Models\Words\Speechpart;
use App\Http\Requests\Words\StorePolWordRequest;
use App\Http\Requests\Words\UpdatePolWordRequest;
use App\Http\Controllers\Controller;

class PolWordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $parts = Speechpart::all();
        $words = PolWord::orderByDesc('id')->get();
        return view('admin.slowa.index', compact('parts', 'words'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parts = Speechpart::all();
        return view('admin.slowa.forms.pol', compact('parts'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePolWordRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePolWordRequest $request)
    {
        $params = $request->all();           
        if($request->has('sound')){
            $path = $request->name;   
            $params['sound'] = $request->file('sound') -> store('sounds/words/pol' . $path, 'public');
        }        
        $isset = RusWord::all()->pluck('name', 'id')->search($params['translate']);
        $translate = $params['translate'];
        unset($params['translate']);
        $newPol = PolWord::create($params);
        if($isset != false){
            $newPol->translates()->attach($isset);
        }else{
            $array = array( 'name' => $translate, 
                            'speechpart_id' => $params['speechpart_id'], 
                            'sound'=> null,
                            'note' => null);
            $newRus = RusWord::create($array);
            $newPol->translates()->attach($newRus);
        }
        return redirect()->route('polwords.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PolWord  $polWord
     * @return \Illuminate\Http\Response
     */
    public function show(PolWord $polword)
    {
        $translates = $polword->translates()->withPivot('rus_word_id')->get();
        return view('admin.slowa.single', compact('polword', 'translates'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PolWord  $polWord
     * @return \Illuminate\Http\Response
     */
    public function edit(PolWord $polword)    
    {
        $parts=Speechpart::all();
        $translates = $polword->translates()->withPivot('rus_word_id')->get();
        return view('admin.slowa.forms.pol', compact('parts', 'polword', 'translates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePolWordRequest  $request
     * @param  \App\Models\PolWord  $polWord
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePolWordRequest $request, PolWord $polWord)
    {
        $params = $request->all(); 
        // Действия со звуковыми файлами
        if($request->has('sound')){
            if($polWord->sound){
                if(file_exists(storage_path('app/public/'.$polWord->sound))){
                    unlink(storage_path('app/public/'.$polWord->sound));
                }
                unset($params['sound']);
            }          
            $path = $request->name;   
            $params['sound'] = $request->file('sound') -> store('sounds/words/pol' . $path, 'public');
        }else{
            if(isset($params['chb_sound'])){
                if($polWord->sound){
                    if(storage_path('app/public/'.$polWord->sound)){
                        unlink(storage_path('app/public/'.$polWord->sound));
                    }
                    $params['sound'] = null;
                }                
            }
        }
        //TODO Отработать обновление русского слова
        $polWord->sync($params);
        return redirect()->route('polwords.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PolWord  $polWord
     * @return \Illuminate\Http\Response
     */
    public function destroy(PolWord $polWord)
    {
        $polWord->translates()->detach();
        $polWord->delete();   
        return redirect()->route('polwords.index');     
    }
}
