<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class MarkingScheme extends Model
{
    protected $table = 'adm_tran_gc_marking_scheme';
    protected $primaryKey = 'tran_gc_marking_scheme_id';

    protected $fillable = [
        'gc_marking_scheme_header_id',
        'nevigate_type',
        'examination_name_id',
        'custom_name',
        'category_calender_activity_id',
        'custom_nevigate_id',
        'weightage',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public static function getMarschemeDetails($msh_id = null, $course_id = null){
        $client_id = Auth::user()->client_id;
        
        $query = MarkingScheme::join('adm_mst_gc_marking_scheme_header as msh','msh.gc_marking_scheme_header_id', 'adm_tran_gc_marking_scheme.gc_marking_scheme_header_id')
        ->leftJoin('adm_mst_examination_name as en','en.examination_name_id','adm_tran_gc_marking_scheme.examination_name_id')
        ->select('msh.name','adm_tran_gc_marking_scheme.custom_name','adm_tran_gc_marking_scheme.nevigate_type','adm_tran_gc_marking_scheme.weightage','en.name as exam_type_mame','adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id'
        
        );
        
        $query = $query->where('msh.client_id', $client_id)->where('adm_tran_gc_marking_scheme.gc_marking_scheme_header_id',$msh_id);        
        $result = $query->get();

        //dd($result);

        if($course_id != null){
            //$marking_scheme_header = DB::select('call active_course_grade_book_info('.$course_id.',0,0)'); //commented to fix sp bug
            $marking_scheme_header = DB::select('call active_course_grade_book_info('.$course_id.',0)'); // Commented temporarly 
            //dd($marking_scheme_header);
        }
        $assesment = 0; $examCount = 0; $quiz = 0; $rubric = 0;
        if(isset($marking_scheme_header) && !empty($marking_scheme_header)){
            $marking_scheme = collect($marking_scheme_header);
            foreach($result as $key => $val){
                if($val->nevigate_type == "e"){
                    $examCount = $marking_scheme->where('nevigate_type', 'e')->count();
                    $result[$key]->total_exam = $examCount;
                }
                if($val->nevigate_type == "a"){
                    $assesment = $marking_scheme->where('nevigate_type', 'a')->count();
                    $result[$key]->total_assesment = $assesment;
                }
                if($val->nevigate_type == "q"){
                    $quiz = $marking_scheme->where('nevigate_type', 'q')->count();
                    $result[$key]->total_quiz = $quiz;
                }

                if($val->nevigate_type == "c"){
                    $rubric = DB::table('adm_tran_rubric')->where('tran_gc_marking_scheme_id', $val->tran_gc_marking_scheme_id)->where('is_active', 'y')->count();($val->tran_gc_marking_scheme_id);
                    $result[$key]->total_rubric = $rubric;
                }
                
            }
        }

        // Split collection into two groups
        [$nevigateTypeC, $nevigateTypeNotC] = $result->partition(function ($item) {
            return $item->nevigate_type === 'c';
        });

        // Convert to plain arrays (optional)
        $data_set['custom'] = $nevigateTypeC->values()->toArray();
        $data_set['non_custom'] = $nevigateTypeNotC->values()->toArray();  
        
        //dd($data_set);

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
