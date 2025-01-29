<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;

class MarkingScheme extends Model
{
    protected $table = 'adm_tran_gc_marking_scheme';
    protected $primaryKey = 'tran_gc_marking_scheme_id';

    protected $fillable = [
        'gc_marking_scheme_header_id',
        'nevigate_type',
        'examination_name_id',
        'custom_name',
        'custom_nevigate_id',
        'weightage',
        'client_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public static function getMarschemeDetails($msh_id = null){
        $client_id = Auth::user()->client_id;
        
        $query = MarkingScheme::join('adm_mst_gc_marking_scheme_header as msh','msh.gc_marking_scheme_header_id', 'adm_tran_gc_marking_scheme.gc_marking_scheme_header_id')
        ->leftJoin('adm_mst_examination_name as en','en.examination_name_id','adm_tran_gc_marking_scheme.examination_name_id')
        ->select('msh.name','adm_tran_gc_marking_scheme.custom_name','adm_tran_gc_marking_scheme.nevigate_type','adm_tran_gc_marking_scheme.weightage','en.name as exam_type_mame','adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id'
        
        );
        
        $query = $query->where('msh.client_id', $client_id)->where('adm_tran_gc_marking_scheme.gc_marking_scheme_header_id',$msh_id);        
        $result = $query->get();

        // Split collection into two groups
        [$nevigateTypeC, $nevigateTypeNotC] = $result->partition(function ($item) {
            return $item->nevigate_type === 'c';
        });

        // Convert to plain arrays (optional)
        $data_set['custom'] = $nevigateTypeC->toArray();
        $data_set['non_custom'] = $nevigateTypeNotC->toArray();

        
        

        return $data_set;        
    }


    public static function singleMscDetails($msc_id = null, $nevigate_type = null){
        $client_id = Auth::user()->client_id;
        $query = MarkingScheme::join('adm_mst_gc_marking_scheme_header as msh','msh.gc_marking_scheme_header_id', 'adm_tran_gc_marking_scheme.gc_marking_scheme_header_id')
        ->leftJoin('adm_mst_examination_name as en','en.examination_name_id','adm_tran_gc_marking_scheme.examination_name_id')
        ->select('msh.name','adm_tran_gc_marking_scheme.custom_name','adm_tran_gc_marking_scheme.nevigate_type','adm_tran_gc_marking_scheme.weightage','en.name as exam_type_mame','adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id'
        
        );
        
        $query = $query->where('msh.client_id', $client_id)->where('adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id',$msc_id);        
        $result = $query->first();       

        return $result;        
    }



}
