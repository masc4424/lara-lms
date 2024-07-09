<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CameraModel extends Model
{

  protected $table = 'adm_mst_camera';
  protected $primaryKey = 'camera_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by'];  
}