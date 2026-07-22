<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Farm;
use App\Models\Governorate;
use App\Models\City;
use App\Models\CountFarm;
use App\Models\Village;
use App\Models\Animal;


class FarmController extends Controller
{
    public function index( $farm_id=null ){
       $farm_id= $farm_id;

        $activities = Activity::all();
        $governorates = Governorate::all();
        if(is_null($governorates->first())){
            return view('farm-form', ['activities' => $activities,'governorates' => [], 'cities' => [],
                                    'villages' => []]);
    }
        $cities = City::all()->where('gov_id',$governorates->first()->id );
        if(is_null($cities->first())){
            return view('farm-form', ['activities' => $activities,'governorates' => $governorates, 'cities' => [],
                                    'villages' => []]);
        }
        $villages = Village::all()->where('city_id',$cities->first()->id);
        return view('farm-form', ['activities' => $activities,'governorates' => $governorates, 'cities' => $cities,
                                    'villages' => $villages,'farm_id' => $farm_id]);
    }

    public function store(){
        $request=request();
        $village_id= $request->post('village') ;
        $max_vi=(string)village::max('num_in_city');
        $max_city=(string)City::max('num_in_gov');
        $max_gov=(string)Governorate::max('id');
        $city_id=(string)village::find($village_id)->city_id ;

        $gov_id=(string)City::find($city_id)->gov_id ;
        $village_id=Village::find($village_id)->num_in_city;
        $city_id=City::find($city_id)->num_in_gov;
        $farm_id='';
        $farm_id=$farm_id.'0'*(strlen((string)$max_gov)-strlen((string)$gov_id)).(string)$gov_id  ;

        $farm_id=$farm_id.'0'*(strlen((string)$max_city)-strlen((string)$city_id) ).(string)$city_id ;

        $farm_id=$farm_id.'0'* (strlen((string)($max_vi))-strlen((string)$village_id) ).(string)$village_id;
        if(CountFarm::max('id')==null){
            CountFarm::create(['id'=>1]);
            $farm_id=$farm_id.'1';
        }
        else{
                $record=CountFarm::all()->first() ;
                $farm_id=$farm_id.(string)(1+$record->id);
                $record->id=$record->id+1;
                $record->save();
        }

        Farm::create([
            'enworkers'=>(int)request()->enworkers,
            'outworkers'=>(int)request()->outworkers,
            'name' => request()->name,
            'owner_ssn' => request()->owner_ssn,
            'sector_type' => request()->sector_type,
            'commercial_register' => request()->commertial_reg,
            'governorate' => request()->governorate,
            'city' => request()->city,
            'village' => request()->village,
            'url' => request()->url,
            'num_fields' => request()->num_fields,
            'capacity_fields' => request()->capacity_fields,
            'num_isolation_wards' => request()->num_iso,
            'cultivated_area' => request()->cultivated_area,
            'activity1' => request()->حلاب,
            'activity2' => request()->تسمين,
            'farm_code' => $farm_id,
        ]);

        return  $this->index($farm_id);
    }

    //list owner's farms
    public function owner_farms_index(){
        $farms = Farm::where('owner_ssn', '=', session('ssn'))->get();

        return view('owner-farms',['farms'=>$farms]);
    }

    //owner's farm info
    public function owner_farm_details($id){
        $singleFarm = Farm::where('farm_code', '=', $id)->first();
        $governorate = Governorate::where('id', '=', $singleFarm->governorate)->first();
        $city = City::where('id', '=', $singleFarm->city)->first();
        $village = Village::where('id', '=', $singleFarm->village)->first();
        $activity1 = Activity::where('id' , '=', $singleFarm->activity1)->first();
        $activity2 = Activity::where('id' , '=', $singleFarm->activity2)->first();
        $animals = Animal::where('farm_code', '=', $id)->first();

        return view('owner-farm-details', [
            'singleFarm' => $singleFarm,
            'governorate' => $governorate->name,
            'city' => $city->name,
            'village' => $village->name,
            'activity1' => $activity1,
            'activity2' => $activity2,
            'animals' => $animals,
    ]);
    }

}
