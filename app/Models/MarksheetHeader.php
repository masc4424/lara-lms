<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksheetHeader extends Model
{
  protected $table = 'adm_tran_marksheet_header';
  protected $primaryKey = 'marksheet_header_id';

  protected $fillable = [
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}