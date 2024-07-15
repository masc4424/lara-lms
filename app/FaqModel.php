<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class FaqModel extends Model
{
    protected $table = 'adm_tran_faq';

    protected $primaryKey = 'faq_id';

    protected $fillable = [
		'faq_id','question','answer','faq_categories_id','platforms_mobile','users_support_staff','users_support_teacher','users_support_students','platforms_website','platforms_mobile','client_id','created_by'
    ];


    
    
}
