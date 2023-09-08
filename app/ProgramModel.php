<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ProgramModel extends Model
{

    protected $table = 'adm_mst_program';
    protected $primaryKey = 'program_id';
    protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 



    public Static function getClientProgram()
    {
        $client_id = Auth::User()->client_id;

        $result = ProgramModel::where('client_id',$client_id)->where('is_active','y')->get();

        return $result;

    }
}