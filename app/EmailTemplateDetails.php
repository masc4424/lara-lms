<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;
use DB;
use App\CommonModel;

class EmailTemplateDetails extends Model
{
  protected $table = 'adm_tran_email_template_details';
  protected $primaryKey = 'email_template_details_id';
  protected $fillable = [
        'email_template_header_id',
        'code',
        'client_id',
        'subject',
        'body',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
    ];
    
 

}
