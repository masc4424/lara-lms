<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSetupHeaderGroup extends Model
{
  protected $table = 'master_setup_header_group';
  protected $primaryKey = 'id';

  protected $fillable = [
      'name',
      'group_code',
      'ordering',
      'is_active',
  ];


}