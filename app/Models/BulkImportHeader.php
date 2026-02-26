<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkImportHeader extends Model
{
  protected $table = 'adm_tran_bulk_import_header';
  protected $primaryKey = 'bulk_import_header_id';

  protected $fillable = [
        'module_name',
        'file_name',
        'status',
        'process_status',
        'academic_group_id',
        'academic_struct_id',
        'course_id',
        'section_id',
        'created_by',
        'updated_by',
        'is_active',
        'client_id',
        'erp_id',
    ];
}