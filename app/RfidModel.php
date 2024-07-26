<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class RfidModel extends Model
{

  protected $table = 'adm_mst_rfid';
  protected $primaryKey = 'rfid_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by'];  
}