<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class PollContentModel extends Model
{
  protected $table = 'adm_mst_poll_content';
  protected $primaryKey = 'poll_content_id'; 
  
  public Static function getPollQuestions($poll_settings_id)
	{
		$poll_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option 
            FROM ( 
              SELECT atq.question_id, COUNT(tqo.question_id) AS num_option 
              FROM adm_mst_poll_content as pc 
              JOIN adm_tran_question AS atq on pc.content_ref_id=atq.question_id 
              JOIN adm_tran_question_option AS tqo ON atq.question_id = tqo.question_id 
              WHERE pc.poll_settings_id = ".$poll_settings_id."
              GROUP BY atq.question_id 
            ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;
    if(!$get_max_option) $get_max_option = 0;
		$sub_sql = 'SELECT pc.poll_content_id,pc.content_ref_id,pc.ref_nature as question_type,atq.question_txt,COUNT(tqo.question_id) as maxoption ';
    $option_number ='option_';
		$option_id ='option_id_';
		for($i=1; $i<=$get_max_option; $i++) 
		{
      $sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.question_option_id, NULL ) ) AS '.$option_id.$i;
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;
		}

		$details_sql = $sub_sql.' '." FROM `adm_mst_poll_content` AS pc 
                                  JOIN `adm_tran_question` AS atq on pc.content_ref_id = atq.question_id 
                                  LEFT JOIN `adm_tran_question_option` as tqo on pc.content_ref_id = tqo.question_id 
                                  WHERE pc.poll_settings_id=".$poll_settings_id."
                                  GROUP BY pc.content_ref_id 
                                  ORDER BY pc.sequence_number asc";
		$poll_questions = DB::select($details_sql);
		return $poll_questions;
	}
}