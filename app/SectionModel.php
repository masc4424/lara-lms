<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SectionModel extends Model
{

    protected $table = 'adm_mst_section';
    protected $primaryKey = 'section_id';
    protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 



    public Static function getClientSection()
    {
        $client_id = Auth::User()->client_id;

        $result = SectionModel::where('client_id',$client_id)->where('is_active','y')->get();

        return $result;

    }
}