<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use DB;

class APIImportHeader extends Model
{
  protected $table = 'adm_tran_api_import_header';
  protected $primaryKey = 'api_import_header_id';


  public static function createHeader($data = array()){
    $headerID = APIImportHeader::insertGetId($data);
    return $headerID;
  }
  
  
}
