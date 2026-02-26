<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OfflineQuestionLebel extends Model
{
    protected $table = 'adm_off_line_question_lebel'; 
    protected $primaryKey ='off_line_question_lebel_id';



     protected $fillable = [
        'lebel_order_no'
    ]; 
}
