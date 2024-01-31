<?php

    use Spatie\Permission\Models\Role;
    use App\RoleModel;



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
