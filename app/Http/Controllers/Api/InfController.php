<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SprawaInf;
use App\Models\SprawaObj;
use App\Models\Sprawa;
use App\Models\KoniugInf;
use App\Models\Koniugacja;
use App\Models\Time;

class InfController extends Controller
{
    public function index(Request $request)
    {
        $spr_id = $request->spr;
        $obj_id = $request->obj;
        if($spr_id == 'null'){
            $infos = SprawaInf::where('object_id', $obj_id)->get();            
        }elseif($obj_id == 'null'){
            $infos = SprawaInf::where('sprawa_id', $spr_id)->get();  
        }else{
            $infos = SprawaInf::where('sprawa_id', $spr_id)->where('object_id', $obj_id)->get();
        } 

        if($infos->count() > 0){
            return view('admin.sprawy.inf.info', compact('infos'));
        }else{
            return view('admin.sprawy.inf.empty');
        }
        
    } 
    
    public function showObjects(Request $request){
        $ids = Sprawa::findOrFail($request->spr)->sprawaInfs->pluck('czas_id');
        $results = SprawaObj::all()->diff(SprawaObj::whereIn('id', $ids)->get());
        return view('admin.sprawy.inf.select', compact('results'));
    }

    public function showTimes(Request $request){
        $ids = Koniugacja::findOrFail($request->kon)->koniugInfs->pluck('object_id');
        $results = Time::all()->diff(Time::whereIn('id', $ids)->get());
        return view('admin.koniugacja.info.select', compact('results'));
    }


    public function czas(Request $request)
    {        
        $kon_id = $request->koniug;
        $czas_id = $request->time;
        if($kon_id == 'null'){
            $infos = KoniugInf::where('czas_id', $czas_id)->get();            
        }elseif($czas_id == 'null'){
            $infos = KoniugInf::where('koniugacja_id', $kon_id)->get();  
        }else{
            $infos = KoniugInf::where('koniugacja_id', $kon_id)->where('czas_id', $czas_id)->get();
        } 

        if($infos->count() > 0){
            return view('admin.koniugacja.info.info', compact('infos'));
        }else{
            return view('admin.koniugacja.info.empty');
        }
        
    } 
}

