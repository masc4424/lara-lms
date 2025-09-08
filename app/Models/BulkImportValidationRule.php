<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkImportValidationRule extends Model
{
  protected $table = 'adm_mst_bulk_import_validation_rule';
  protected $primaryKey = 'rule_id';

  protected $fillable = [
        'rule_name',
        'validation_query',
        'err_msg'
    ];
}

