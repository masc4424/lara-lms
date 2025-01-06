<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class MarkingSchemeHeader extends Model
{
  protected $table = 'adm_mst_gc_marking_scheme_header';
  protected $primaryKey = 'gc_marking_scheme_header_id';
  protected $fillable = [
      'name',
      'client_id',
      'is_active',
      'created_by',
      'updated_by',
  ];

  public static function getMarkingScheme(){
    $client_id = Auth::user()->client_id;
    $query = MarkingSchemeHeader::join('adm_tran_gc_marking_scheme as ms','ms.gc_marking_scheme_header_id', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id');
    $query = $query->leftJoin('adm_gc_marking_scheme_course as msc', 'msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id');

    // $query = $query->select(
    //     'adm_mst_gc_marking_scheme_header.*',
    //     DB::raw('COUNT(msc.course_id) as total_course'),
    //     DB::raw('SUM(ms.weightage) as total_weightage')
    // );
    $query = $query->select('adm_mst_gc_marking_scheme_header.*');
    $query = $query->selectRaw('COUNT(DISTINCT msc.course_id) as total_course');
    $query = $query->selectRaw('SUM(ms.weightage) as total_weightage');

    $result = $query->where('adm_mst_gc_marking_scheme_header.client_id', $client_id)
    ->groupBy('ms.gc_marking_scheme_header_id')
    ->get();
    return $result;   
    

  }




}
