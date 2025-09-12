<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use DB;

class APIImportDetails extends Model
{
  protected $table = 'adm_tran_api_import_details';   
  protected $primaryKey = 'api_import_details_id';

  

  protected $fillable = [
      'api_import_details_id', 'api_import_header_id','c1','c2','c3','c4','c5','c6','c7','c8','c9','c10','c11','c12','c13','c14','c15','c16','c17','c18','c19','c20','c21','c22','c23','c24','c25','c26','c27','c28','c29','c30','c31','c32','c33','c34','c35','c36','c37','c38','c39','c40','c41','c42','c43','c44','c45','c46','c47','c48','c49','c50','c51','c52','c53','c54','c55','c56','c57','c58','c59','c60','c61','c62','c63','c64','c65','c66','c67','c68','c69','c70','c71','c72'
      ,'c73','c74','c75','c76','c77','c78','c79','c80','c81','c82','c83','c84','c85','c86','c87','c88','c89'
  ];


  public static function createAPIHeaderDetails($data = array()){
    $result = APIImportDetails::insert($data); // Batch Insert
    return $result;
  }


  public static function updateTransactionId($param = array()){
    $updateParent = APIImportDetails::where('api_import_header_id',$param['headerID'])
    ->update(['updated_by'=>$param['updated_by'],'parent_rand_upload_lock'=> $param['rand_no']]);

    $updateOnlyValid = APIImportDetails::where(['api_import_header_id' => $param['headerID'], 'record_status' => 'y', 'rand_upload_lock' => null])
    ->update(['updated_by'=>$param['updated_by'],'rand_upload_lock'=> $param['rand_no']]);

    return true;

  }



  public static function getSuccessDataSet($param = array()){
    $fetchData = APIImportDetails::where(['rand_upload_lock' => $param['rand_no'], 'record_status' => 'y'])->order_by('api_import_details_id','asc')->get();
    return $fetchData;
  }

  public static function responseSuccessFailure($transactionId,$customError=0)
  {
    $data['total_success'] = APIImportDetails::where(['rand_upload_lock' => $transactionId, 'record_status' => 'y','is_active' => 'n'])->count();
    $data['total_success'] = $data['total_success'] - $customError;
    // $data['total_failure'] = APIImportDetails::where(function($on) use($transactionId) {
    //   $on->where(['parent_rand_upload_lock' => $transactionId, 'record_status' => 'n'])->orWhere(['is_active' => 'n'])
    // })
    // ->count();

    $data['total_failure'] = APIImportDetails::where('parent_rand_upload_lock', $transactionId)
    ->where(function($query) {
        $query->where('record_status', 'n')
              ->orWhere('is_active', 'y');
    })
    ->count();
    
    $data['total_failure'] = $data['total_failure'] + $customError;
    return $data;
  }


  public static function updateTransactionIdWithOutAPI($param = array()){
    //$updateParent = APIImportDetails::where('api_import_header_id',$param['headerID'])
    //->update(['updated_by'=>$param['updated_by'],'parent_rand_upload_lock'=> $param['rand_no']]);

    $updateOnlyValid = APIImportDetails::where(['api_import_header_id' => $param['headerID'], 'record_status' => 'y', 'rand_upload_lock' => null])
    ->update(['updated_by'=>$param['updated_by'],'rand_upload_lock'=> $param['rand_no']]);

    return true;

  }


  
  
}
