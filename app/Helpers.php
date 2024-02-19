<?php

    use Spatie\Permission\Models\Role;
    use App\RoleModel;
    use App\ExaminationModel;



    function permissionCheck($array_value=[])
    {
    
        $role = Role::findByName(Auth::User()->last_login_role);

        //dd(Auth::User()->last_login_role);

        if($role->hasAnyPermission($array_value))
        {
            return true;
        }
        else
        {

            return false;

        }


    }



    function getUserRolll(){

        $user_id = Auth::User()->id;


        $programs = RoleModel::join('model_has_roles',function($join) use($user_id){
            $join->on('model_has_roles.role_id','roles.id')
            ->where('model_has_roles.model_id',$user_id);
        })
        ->select('roles.*');
        



        return $programs->count()  > 1 ? $programs->get() : [] ;
    }



    function getexaminationState($examination_id)
	{

		$current_datetime = date('Y-m-d H:i:s');

		$sql_obj = 	ExaminationModel::join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "adm_tran_examination.examination_id")
								->join("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "adm_tran_examination.examination_name_id")
								->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "adm_tran_examination.exam_configuration_id")
								 ->where('adm_tran_examination.examination_id', '=', $examination_id);		


		$sql_obj = $sql_obj->selectRaw("adm_tran_examination.examination_id, adm_tran_examination.exam_configuration_id, adm_tran_examination.name as exam_name, adm_tran_examination.start_time, adm_tran_examination.have_grace_time, adm_tran_examination.grace_time, adm_tran_examination.end_at, adm_tran_examination.is_fixed_end_time, adm_tran_examination.instruction, adm_tran_examination.result_publish_type, adm_tran_examination.publish_time, asgn_exm.assign_exam_student_id,asgn_exm.start_time as exam_start_time, asgn_exm.is_paused, COALESCE(asgn_exm.time_elapsed,0), asgn_exm.end_at as exam_end_at,
		IFNULL(adm_tran_examination.duration,TIMESTAMPDIFF(minute, adm_tran_examination.start_time, adm_tran_examination.end_at)) as duration,
		IF(adm_tran_examination.duration, least((adm_tran_examination.duration-COALESCE(asgn_exm.total_time_elapsed,0)), TIMESTAMPDIFF(minute, '".$current_datetime."', adm_tran_examination.end_at)), (TIMESTAMPDIFF(minute, '".$current_datetime."', adm_tran_examination.end_at) - COALESCE(asgn_exm.total_time_elapsed,0))) as duration_pending,
		adm_mst_examination_name.name,adm_tran_examination.exam_type,exm_config.total_marks,adm_tran_examination.result_process_status");

		$sql_obj = $sql_obj->selectRaw("CASE WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN adm_tran_examination.start_time AND adm_tran_examination.end_at) THEN 'yet_to_start'
		WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN adm_tran_examination.start_time AND adm_tran_examination.end_at) THEN 'resume_exam'
				WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN adm_tran_examination.start_time AND DATE_ADD(adm_tran_examination.start_time,INTERVAL adm_tran_examination.grace_time MINUTE)) THEN 'yet_to_start' 
				WHEN(adm_tran_examination.start_time > '".$current_datetime."') THEN 'upcoming' 
				WHEN(adm_tran_examination.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
				WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NULL AND adm_tran_examination.end_at < '".$current_datetime."') THEN 'expired' 
				WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND DATE_ADD(adm_tran_examination.start_time,INTERVAL adm_tran_examination.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
		END AS exam_scheduled_status");
		
		//$sql_obj->where('exam_scheduled_status',1);

		$sql_obj = $sql_obj->orderBy('adm_tran_examination.start_time', 'ASC');

		
		return  $sql_obj->first();
	}