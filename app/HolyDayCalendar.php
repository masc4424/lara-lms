<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class HolyDayCalendar extends Model
{
  protected $table = 'adm_tran_holy_day_calendar';
  protected $primaryKey = 'holy_day_calendar_id';
  protected $fillable = [
      'client_id',
      'erp_id',
      'name',
      'holy_type_id',
      'term_id',
      'is_multiple_days',
      'start_day',
      'end_day',
      'is_active',
      'created_by',
      'updated_by'
  ];
  protected $appends = ['expires_on'];

  public Static function getHolidaysForRoutine($client_id)
  {
    return DB::table('adm_tran_holy_day_calendar as t1')
                ->join('adm_incr as t2', function($join) {
                    $join->whereRaw('t2.id <= DATEDIFF(t1.end_day, t1.start_day) + 1');
                })
                ->where('t1.client_id', $client_id)
                ->where('t1.is_active', 'y')
                ->select(DB::raw('DATE_ADD(t1.start_day, INTERVAL (t2.id - 1) DAY) as hdate'), 't1.name as hname')
                ->get()->toArray();
  }

  public static function updateHolidayByErpId($update_data,$update_by) 
  {
    HolyDayCalendar::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'                => $update_data['name'],
      'start_day'           => $update_data['start_day'],
      'end_day'             => $update_data['end_day'],
      'holy_type_id'        => $update_data['holy_type_id'],
      'updated_by'          => $update_data['updated_by']
    ]
    );
  }

  public static function insertHolidayByErpId($insert_data) 
  {
    HolyDayCalendar::insert($insert_data);
  }
  public function getExpiresOnAttribute()
  {
    return \Carbon\Carbon::createFromFormat('Y-m-d', $this->end_day)->format('d-M-Y');
  }
}
