<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamSlotInvigilatorModel extends Model
{
  protected $table = 'adm_tran_exam_slot_invigilator';
  protected $primaryKey = 'exam_slot_invigilator_id';
  protected $fillable = [
    'exam_slot_id',
    'user_id',
    'client_id',
    'is_active',
  ];

  public static function getExamTeacherStudentCount($exam_slot_id, $user_id=null)
  {
    $sql = ExamSlotInvigilatorModel::join('adm_tran_exam_slot as es','es.exam_slot_id','adm_tran_exam_slot_invigilator.exam_slot_id')
    ->join('users as u','u.id','adm_tran_exam_slot_invigilator.user_id')
    ->leftJoin('adm_tran_exam_slot_invigilator_student as esis','esis.exam_slot_invigilator_id','adm_tran_exam_slot_invigilator.exam_slot_invigilator_id')
    ->where('es.exam_slot_id',$exam_slot_id);
      
    if($user_id)
    {
      $sql = $sql->where('esis.exam_slot_invigilator_id',$user_id);
    }

    $sql =$sql->groupBy('adm_tran_exam_slot_invigilator.exam_slot_invigilator_id')
    ->select('adm_tran_exam_slot_invigilator.exam_slot_invigilator_id','u.fname','u.lname','u.email','u.id','esis.exam_slot_invigilator_student_id',DB::raw('sum(IF(esis.exam_slot_invigilator_student_id,1,0)) as student_count'));

    if($user_id)
    {
      $sql = $sql->first();
    }
    else
    {
      $sql =$sql->get();  
    }
    
    return $sql;
  }

  public static function deleteAssignTeacherData($exam_slot_invigilator_id)
  {
    //dd($exam_slot_invigilator_id);
    $sql = "delete t1.*,t2.*
            FROM adm_tran_exam_slot_invigilator AS t1 
            left join adm_tran_exam_slot_invigilator_student as t2 on t1.exam_slot_invigilator_id  = t2.exam_slot_invigilator_id
            
            WHERE t1.exam_slot_invigilator_id  = ".$exam_slot_invigilator_id;
    //dd($sql);
    $is_delete = DB::select($sql);

    return true;
  }
}