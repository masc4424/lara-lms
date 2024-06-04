<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Auth;
use DB;

use App\Course;

class BulkImportDetailsModel extends Model
{

    protected $table = 'adm_tran_bulk_import_details';
    protected $primaryKey = 'bulk_import_details_id';
    protected $fillable = ['bulk_import_header_id'];

    public static function isUniqueCheck($slug=null,$rand_number=null)
    {

        if($slug!=null && $rand_number != null)
        {

            /* fined is unique recode */
            $set_is_unique_validation =BulkImportDetailsModel::select('adm_tran_bulk_import_details.*','bivis.field_name')
            ->join('adm_trn_bulk_import_validation_ind_status as bivis', 'adm_tran_bulk_import_details.bulk_import_details_id', '=', 'bivis.bulk_import_details_id')
            ->join('adm_trn_bulk_import_validation as biv', function ($join) {
            $join->on('biv.fieldvalidation_id', '=', 'bivis.fieldvalidation_id')
            ->where('biv.rule_id', '=', 5);
            })
            ->where('rand_upload_lock', '=', $rand_number)
            ->get();

            $ch_val = 0;
         
            if($slug == 'staff')
            {
                $columns = Schema::getColumnListing('users');
            }
            else if($slug == 'student')
            {
                
                $columns = Schema::getColumnListing('users');
            }  
            else if($slug == 'teacher')
            {
                $columns = Schema::getColumnListing('users');
            }  
            else if($slug == 'program')
            {
                $columns = Schema::getColumnListing('adm_mst_university_program');
            } 
            else if($slug=='course_master')
            {
                $columns = Schema::getColumnListing('adm_mst_courses');
            } 

            else
            {
               
                return false;
            }
            
            foreach($set_is_unique_validation as $qu_key=>$qu_val)
            {

                $field_name = $qu_val->field_name;

            
 


                foreach($columns as $key=>$value)
                {
                    if($key != 0)
                    {
                      $sql = $sql."  OR ".$value." LIKE '".$qu_val->$field_name."'";  
                    } 
                    else
                    {
                        
                        if($slug == 'staff')
                        {
                            
                            $sql= "SELECT count(".$columns[0].") as match_row  FROM `users` WHERE ".$columns[0]." LIKE '".$qu_val->$field_name."'";

                        }
                        else if($slug == 'student')
                        {
                    
                            $sql= "SELECT count(".$columns[0].") as match_row  FROM `users` WHERE ".$columns[0]." LIKE '".$qu_val->$field_name."'";

                        }  
                        else if($slug == 'teacher')
                        {
                            
                            $sql= "SELECT count(".$columns[0].") as match_row  FROM `users` WHERE ".$columns[0]." LIKE '".$qu_val->$field_name."'";

                        }  
                        else if($slug == 'program')
                        {
                            
                            $sql= "SELECT count(".$columns[0].") as match_row  FROM `adm_mst_university_program` WHERE ".$columns[0]." LIKE '".$qu_val->$field_name."'";

                        } 
                        else if($slug=='course_master')
                        {
                        
                            $sql= "SELECT count(".$columns[0].") as match_row  FROM `adm_mst_courses` WHERE ".$columns[0]." LIKE '".$qu_val->$field_name."'";

                        }
                    }
                    
                }
            
                $result_sql = DB::select($sql);
                dd($sql);
                
                if($result_sql[0]->match_row > 0)
                {

                    $ch_val = 1;

                    BulkImportDetailsModel::where('bulk_import_details_id',$qu_val->bulk_import_details_id)->update(['record_status'=>'n']); 
                }
                
            }
           
            if($ch_val > 0)
            {
                //dd($ch_val);
                return true;
            }
            else
            {
                return false;
            }

        }
        else
        {
            return false;
        }
        
    } 



    
}