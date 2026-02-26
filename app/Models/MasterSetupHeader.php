<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSetupHeader extends Model
{
  protected $table = 'master_setup_header';
  protected $primaryKey = 'id';

  protected $fillable = [
      'code',
      'name',
      'empty_title',
      'empty_subtitle',
      'empty_image',
      'master_setup_group_code',
      'model_name',
      'has_add_option',
      'has_edit_option',
      'has_delete_option',
      'has_details',
      'ordering',
      'is_active',
  ];

 
}