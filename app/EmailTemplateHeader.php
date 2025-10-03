<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;
use DB;
use App\CommonModel;

class EmailTemplateHeader extends Model
{
  protected $table = 'adm_mst_email_template_header';
  protected $primaryKey = 'email_template_header_id';
  protected $fillable = [
        'email_template_header_id',
        'name',
        'code',
        'client_id',
        'is_active',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];
    
 

}
