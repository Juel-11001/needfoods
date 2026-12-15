<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Division;
use Response;
use DB;


class AreaController extends Controller {
    
    
    public function divisions(){
        
        $divisions=Division::all();
        return Response::json($divisions);
    }
    /* Dependent Table Start  */
    public function getDistrictsByDivision($division_id){
       
        $districts=DB::table('districts')
        ->where('districts.division_id','=',$division_id)
        ->select('id','name')
        ->get();
        return Response::json($districts);
    }

    public function getThanaByDistrict($district_id){
        
        $thana=DB::table('upazilas')
        ->where('upazilas.district_id','=',$district_id)
        ->select('id','name')
        ->get();
        return Response::json($thana);
    }
    /* Dependent Table End  */

}
