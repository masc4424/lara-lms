<?php
namespace App;
use DB;
use Illuminate\Database\Eloquent\Model;
class RoutineMappingModel extends Model
{
    protected $table = 'adm_tran_routine_mapping';

    protected $primaryKey = 'routine_mapping_id';

    protected $fillable = [
        'term_id',
        'program_id',
        'university_program_id',
        'routine_tamplate_header_id',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_at',
        'updated_by',
    ];
  
}