<?php

namespace App\Http\Controllers;
use App\Models\Activity;
use App\Models\Farm;
use App\Models\Governorate;
use App\Models\City;
use App\Models\CountFarm;
use App\Models\Village;
use App\Models\Animal;
use DB;
use Illuminate\Http\Request;

class SupervisorController extends Controller
{
    public function index(Request $request){


        if(!session('supervisor') ){

        return view('supervisor-show-info', [   ]);
        }

        $error=array();
        $governorates = Governorate::all();
        if(is_null($governorates->first())){
            return view('fsupervisor-show-info', [ 'governorates' => [], 'cities' => [],
                                    'villages' => []]);
    }
        $cities = City::all()->where('gov_id',$governorates->first()->id );
        if(is_null($cities->first())){
            return view('supervisor-show-info', [ 'governorates' => $governorates, 'cities' => [],
                                    'villages' => []]);
        }
        $villages = Village::all()->where('city_id',$cities->first()->id);
        $enworkers=DB::table("farms") ->sum("enworkers") ;
            $outworkers=DB::table("farms") ->sum("outworkers");
            $farm_code=DB::table("farms") ->count("farm_code") ;
            $commercial_register=DB::table("farms") ->count("commercial_register");
            $cows=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code") ->sum("cows");
            $sheeps=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code") ->sum("sheep");
            $capacity_field=DB::table("farms")->sum("capacity_fields") ;
            $section_type=DB::table("farms")->selectRaw("sector_type,count(sector_type) as sector_count")->whereNotNull('sector_type')->groupby("sector_type")->orderBy("sector_count","desc")->get()->first() ;
            if( $section_type !=null){
                $section_type=$section_type->sector_type;
            }
            $num_field=DB::table("farms")->sum("num_fields")  ;
        return view('supervisor-show-info', [ 'governorates' => $governorates, 'cities' => $cities,
                                    'villages' => $villages ,"enworkers" => $enworkers,"outworkers" => $outworkers,"farm_code" => $farm_code+$commercial_register
                                    ,"cows" => $cows,"sheeps" => $sheeps,
                                    "capacity_field" => $capacity_field,
                                    "section_type" => $section_type,
                                    "num_field"=>$num_field ]);
    }
    public function statistics(Request $request){
        if(!session('supervisor')){
            return  ["message" => "error"];
        }
        if($request->post("name")=="village"){
            $villages = Village::all()->where('id', $request->post("id"))->first()->id;
        $enworkers=DB::table("farms")->where("village","=",$villages )->sum("enworkers") ;
        $outworkers=DB::table("farms")->where("village","=",$villages )->sum("outworkers");
        $farm_code=DB::table("farms")->where("village","=",$villages )->count("farm_code") ;
        $commercial_register=DB::table("farms")->where("village","=",$villages )->count("commercial_register");
        $cows=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code")->where("village","=",$villages )->sum("cows");
        $sheeps=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code")->where("village","=",$villages )->sum("sheep");
        $section_type=DB::table("farms")->selectRaw("sector_type,count(sector_type) as sector_count")->where("village","=",$villages )->whereNotNull('sector_type')->groupby("sector_type")->orderBy("sector_count","desc")->get()->first() ;
        if($section_type !=null){
            $section_type=$section_type->sector_type;
        }

        $capacity_field=DB::table("farms")->where("village","=",$villages )->sum("capacity_fields") ;
        $num_field=DB::table("farms")->where("village","=",$villages )->sum("num_fields")  ;
        }
        else if($request->post("name")=="city"){
            $villages = City::all()->where('id',"=", $request->post("id"))->first()->id;
            $enworkers=DB::table("farms")->where("city","=",$villages )->sum("enworkers") ;
            $outworkers=DB::table("farms")->where("city","=",$villages )->sum("outworkers");
            $farm_code=DB::table("farms")->where("city","=",$villages )->count("farm_code") ;
            $commercial_register=DB::table("farms")->where("city","=",$villages )->count("commercial_register");
            $section_type=DB::table("farms")->selectRaw("sector_type,count(sector_type) as sector_count")->where("city","=",$villages )->whereNotNull('sector_type')->groupby("sector_type")->orderBy("sector_count","desc")->get()->first() ;
            if($section_type!=null){
                $section_type=$section_type->sector_type;
            }

            $cows=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code")->where("city","=",$villages )->sum("cows");
            $sheeps=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code")->where("city","=",$villages )->sum("sheep");
            $capacity_field=DB::table("farms")->where("city","=",$villages )->sum("capacity_fields") ;
            $num_field=DB::table("farms")->where("city","=",$villages )->sum("num_fields")  ;
        }
        else if($request->post("name")=="governorate"){
            $villages = Governorate::all()->where('id',"=", $request->post("id"))->first()->id;
            $enworkers=DB::table("farms")->where("governorate","=",$villages )->sum("enworkers") ;
            $outworkers=DB::table("farms")->where("governorate","=",$villages )->sum("outworkers");
            $farm_code=DB::table("farms")->where("governorate","=",$villages )->count("farm_code") ;
            $commercial_register=DB::table("farms")->where("governorate","=",$villages )->count("commercial_register");
            $cows=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code")->where("governorate","=",$villages )->sum("cows");
            $sheeps=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code")->where("governorate","=",$villages )->sum("sheep");
            $capacity_field=DB::table("farms")->where("governorate","=",$villages )->sum("capacity_fields") ;
            $num_field=DB::table("farms")->where("governorate","=",$villages )->sum("num_fields")  ;
            $section_type=DB::table("farms")->selectRaw("sector_type,count(sector_type) as sector_count")->where("governorate","=",$villages )->whereNotNull('sector_type')->groupby("sector_type")->orderBy("sector_count","desc")->get()->first() ;
            if($section_type!=null){
                $section_type=$section_type->sector_type;
            }

        }
        else{
             $enworkers=DB::table("farms") ->sum("enworkers") ;
            $outworkers=DB::table("farms") ->sum("outworkers");
            $farm_code=DB::table("farms") ->count("farm_code") ;
            $commercial_register=DB::table("farms") ->count("commercial_register");
            $cows=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code") ->sum("cows");
            $sheeps=DB::table("animals")->join("farms", "farms.farm_code","=","animals.farm_code") ->sum("sheep");
            $capacity_field=DB::table("farms")->sum("capacity_fields") ;
            $section_type=DB::table("farms")->selectRaw("sector_type,count(sector_type) as sector_count")->whereNotNull('sector_type')->groupby("sector_type")->orderBy("sector_count","desc")->get()->first() ;
            $num_field=DB::table("farms")->sum("num_fields")  ;
            if( $section_type !=null){
                $section_type=$section_type->sector_type;
            }

        }

        return [  "enworkers" => $enworkers,"outworkers" => $outworkers,"farm_code" => $farm_code+$commercial_register,"cows" => $cows,"sheeps" => $sheeps,"capacity_field" => $capacity_field,"section_type"=>$section_type];
    }
        //dd();
     }

    //
