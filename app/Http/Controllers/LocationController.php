<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\GovernorateCollection;
use App\Models\Governorate;
use App\Http\Resources\CityCollection;
use App\Models\City;
use App\Http\Resources\VillageCollection;
use App\Models\Village;
class LocationController extends Controller
{
    public function governorate(Request $request){
        return new GovernorateCollection( Governorate::all());
    }
    public function city(Request $request){
        $gov_id=$request->post('filter');

        //dd();
        return new CityCollection( City::all()->where('gov_id',$gov_id));
    }
    public function village(Request $request){
        $gov_id=$request->post('filter');
        
       return new VillageCollection( Village::all()->where('city_id', $gov_id));
    }
}
