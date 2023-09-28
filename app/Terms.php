<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Terms extends Model
{
  protected $table = 'adm_trn_term';
  protected $primaryKey = 'term_id';
  protected $fillable = [ 'client_id', 'academic_group_id', 'academic_struct_id', 'term_serial_id', 'term_name', 'start_date', 'end_date', 'is_active' ];
  protected $appends = ['expires_on'];



  public static function getClientTerms($client_id=null)
  {
    $sql = new Terms();
    if($client_id)
    {
      $sql = $sql->where('client_id',$client_id);
    } 
    $sql = $sql->where('is_active','y');
    return $sql->get();
      
  }


  public function getExpiresOnAttribute()
  {
    return \Carbon\Carbon::createFromFormat('Y-m-d', $this->end_date)->format('d-M-Y');
  }

}
