<?php

    use Spatie\Permission\Models\Role;

    function permissionCheck($array_value=[])
    {


           
        
        $role = Role::findByName(Auth::User()->last_login_role);



        if($role->hasAnyPermission($array_value))
        {
            return true;
        }
        else
        {

            return false;

        }


    }
