<?php

namespace App;

use Auth;
use Illuminate\Database\Eloquent\Model;

use DB;

class QuestionTaggingModel extends Model
{

  protected $table = 'adm_tran_question_tagging'; 
  
  public Static function getQuestionCoTagging()
  {
    return DB::table('adm_tran_question_co_tagging as qct')
      ->join('adm_mst_co as co','co.co_id', 'qct.co_id')
      ->join('courses as c','c.id','qct.courses_id')
      ->where('c.client_id', Auth::User()->client_id)
      ->groupBy('qct.co_id')
      ->selectRaw("co.co_id, CONCAT('CO',co.co_order) as co_name")
      ->get();
  }

  public Static function getQuestionBtlTagging()
  {
    return DB::table('adm_tran_question_btl_tagging as btlt')
      ->join('adm_mst_blooms_taxonomy_level as btl','btl.blooms_taxonomy_level_id', 'btlt.blooms_taxonomy_level_id')
      ->join('courses as c','c.id','btlt.courses_id')
      ->where('c.client_id', Auth::User()->client_id)
      ->groupBy('btlt.blooms_taxonomy_level_id')
      ->selectRaw("btl.blooms_taxonomy_level_id, btl.name as btl_name")
      ->get();
  }
}
