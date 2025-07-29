<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamSlotModel extends Model
{
  protected $table = 'adm_tran_exam_slot';
  protected $primaryKey = 'exam_slot_id';

  protected $fillable = [
    'name',
    'instruction_page_duration',
    'ans_sheet_upload_duration',
    'exam_start_at',
    'exam_end_at',
    'client_id',
    'is_active',
  ];

  public Static function getInfo($exam_slot_id =null)
	{
		$sqlobj = DB::table('adm_tran_exam_slot as qpm')
					->select('qpm.*');
		$sqlobj = $sqlobj->where('qpm.is_active','y');			
		if($exam_slot_id)
		{
			$sqlobj = $sqlobj->where('qpm.exam_slot_id',$exam_slot_id);
			$result =$sqlobj->first();
		}	
		else{
			$result =$sqlobj->orderBy('qpm.exam_slot_id','DESC')->get();
		}		
		
		return $result;			
	} 
}