<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;
use App\Models\Farm;


class AnimalController extends Controller
{
    public function index(){
        return view('animal-form');
    }

    public function store(){
        $object = Animal::where('farm_code', '=', request()->farm_code)->first();
        
        if($object != NULL){
            $id = $object->id;
            $data = Animal::find($id);
            $data->cows = request()->cows;
            $data->buffalos = request()->buffalos;
            $data->sheep = request()->sheep;
            $data->goats = request()->goats;
            $data->farm_code = request()->farm_code;
            $data->save();
            session()->flash('message', 'تم تحديث البيانات');
            return redirect('/');
        }else{
            Animal::create([
                'cows' => request()->cows,
                'buffalos' => request()->buffalos,
                'sheep' => request()->sheep,
                'goats' => request()->goats,
                'farm_code' => request()->farm_code,
            ]);
            session()->flash('message', 'تم تسجيل جميع البيانات');
            return redirect('/');
        }
    }
}  

