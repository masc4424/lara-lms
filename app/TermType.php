<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class TermType extends Model
{
    protected $table = 'adm_mst_term_type';
    protected $fillable = ['name', 'created_by','updated_by'];
    
}
