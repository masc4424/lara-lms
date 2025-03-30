<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class CustomLinkModel extends Model
{
  protected $table = 'adm_mst_custom_link';
  protected $primaryKey = 'custom_link_id';
  protected $fillable = [ 'display_text','custom_link','is_admin','is_teacher','is_student','set_color','client_id', 'name', 'is_active', 'created_by', 'updated_by' ];

  

}