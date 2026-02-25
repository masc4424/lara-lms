<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class EmailSmsEvents extends Model
{
    protected $table = 't_rel_email_sms_events';
    protected $primaryKey = 't_rel_email_sms_event_id';

    protected $fillable = [
        'event_name','is_email','email_text_html'
    ];

    
}
