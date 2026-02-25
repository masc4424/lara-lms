<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartialMarkRulesDetail extends Model
{
    protected $table = 'adm_mst_partial_mark_rules_details';
    protected $primaryKey = 'partial_mark_rules_details_id';

    protected $fillable = [
        'partial_mark_rules_id',
        'num_correct_op',
        'indi_current_given_ans',
        'indi_incurrent_given_ans',
        'weightage',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'
    ];
}
