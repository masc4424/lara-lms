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
      'is_show_in_details',
      'is_rcc_top_concept',
      'name',
      'client_id',
      'course_category_id',
      'erp_id',
      'is_active',
      'created_by',
      'updated_by',
  ];


  public static function getMarkingScheme(){
    $client_id = Auth::user()->client_id;
    /*$sql = 'SELECT
    `adm_mst_gc_marking_scheme_header`.*,
    `ms`.`tran_gc_marking_scheme_id`,
    COUNT(DISTINCT msc.course_id) AS total_course,
    t1.total_weightage 
    FROM
        `adm_mst_gc_marking_scheme_header`
    INNER JOIN `adm_tran_gc_marking_scheme` AS `ms`
    ON
        `ms`.`gc_marking_scheme_header_id` = `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`
    JOIN(
        SELECT sum(ms.weightage) as total_weightage,
        adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id
        FROM
            `adm_mst_gc_marking_scheme_header`
    INNER JOIN `adm_tran_gc_marking_scheme` AS `ms`
    ON
        `ms`.`gc_marking_scheme_header_id` = `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`        
        WHERE
        `adm_mst_gc_marking_scheme_header`.`client_id` = '.$client_id.'
    GROUP BY
        `ms`.`gc_marking_scheme_header_id`
    ) as t1 on 1=1   
    LEFT JOIN `adm_gc_marking_scheme_course` AS `msc`
    ON
        `msc`.`gc_marking_scheme_header_id` = `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`
    WHERE
        `adm_mst_gc_marking_scheme_header`.`client_id` = '.$client_id.'
    GROUP BY
        `ms`.`gc_marking_scheme_header_id`;';*/

    $sql = 'SELECT
        `adm_mst_gc_marking_scheme_header`.*,
        `ms`.`tran_gc_marking_scheme_id`,
        COUNT(DISTINCT msc.mst_course_id) AS total_course,
        t1.total_weightage
    FROM
        `adm_mst_gc_marking_scheme_header`
    INNER JOIN `adm_tran_gc_marking_scheme` AS `ms`
        ON `ms`.`gc_marking_scheme_header_id` = `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`
    JOIN (
        SELECT 
            SUM(ms.weightage) AS total_weightage,
            `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`
        FROM
            `adm_mst_gc_marking_scheme_header`
        INNER JOIN `adm_tran_gc_marking_scheme` AS `ms`
            ON `ms`.`gc_marking_scheme_header_id` = `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`
        WHERE
            `adm_mst_gc_marking_scheme_header`.`client_id` = '.$client_id.'
        GROUP BY
            `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`
    ) AS t1 
        ON t1.gc_marking_scheme_header_id = adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id
    LEFT JOIN `adm_gc_marking_scheme_mst_course` AS `msc`
        ON `msc`.`gc_marking_scheme_header_id` = `adm_mst_gc_marking_scheme_header`.`gc_marking_scheme_header_id`
    WHERE
        `adm_mst_gc_marking_scheme_header`.`client_id` = '.$client_id.'
    GROUP BY
        `ms`.`gc_marking_scheme_header_id`;';

    return DB::select($sql);   
    

  }




}
