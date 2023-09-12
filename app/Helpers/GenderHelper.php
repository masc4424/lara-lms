<?php

namespace App\Helpers;

use Auth;

use App\GenderModel;

class GenderHelper
{ 

    public static function get(){
        try{
            return GenderModel::where('client_id', Auth::user()->client_id)
                                  ->where('is_active','y')->get();
        }catch(\Exception $e){

        }
    }

}
