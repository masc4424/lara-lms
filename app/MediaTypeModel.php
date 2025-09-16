<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MediaTypeModel extends Model
{

    protected $table = 'adm_mst_media_type';
    protected $primaryKey = 'media_type_id';

    protected $fillable = [
        'code',
        'name',
        'icon',
        'is_active',
        'ordering',
        'special_case',
    ];
}


