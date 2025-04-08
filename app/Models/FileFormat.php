<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileFormat extends Model
{
  protected $table = 'adm_file_format';
  protected $primaryKey = 'file_format_id';

  protected $fillable = [
    'name',
    'client_id',
    'description',
    'is_active',
    'created_by',
    'updated_by',
  ];
}
