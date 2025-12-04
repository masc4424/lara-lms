<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkImportValidation extends Model
{
  public $timestamps = false;
  protected $table = 'adm_trn_bulk_import_validation';
  protected $primaryKey = 'fieldvalidation_id';

  protected $fillable = [
        'rule_id',
        'module_name',
        'field_name',
        'status',
        'client_id',
        'erp_id',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
    ];
}
