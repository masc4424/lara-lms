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
    protected $fillable = [
        'bulk_import_header_id',
        'c1','c2','c3','c4','c5','c6','c7','c8','c9','c10',
        'c11','c12','c13','c14','c15','c16','c17','c18','c19','c20',
        'c21','c22','c23','c24','c25','c26','c27','c28','c29','c30',
        'c31','c32','c33','c34','c35','c36','c37','c38','c39','c40',
        'c41','c42','c43','c44','c45','c46','c47','c48','c49','c50',
        'c51','c52','c53','c54','c55','c56','c57','c58','c59','c60',
        'c61','c62','c63','c64','c65','c66','c67','c68','c69','c70',
        'c71','c72',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
        'is_active',
        'record_status',
        'rand_upload_lock',
    ];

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


           // dd($set_is_unique_validation);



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
            else if($slug=='gender')
            {
                $columns = Schema::getColumnListing('adm_mst_gender');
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
                            
                            $sql= "SELECT count(id) as match_row  FROM `users` WHERE id LIKE '".$qu_val->$field_name."'";

                        }
                        else if($slug == 'student')
                        {
                    
                            $sql= "SELECT count(id) as match_row  FROM `users` WHERE id LIKE '".$qu_val->$field_name."'";

                        }  
                        else if($slug == 'teacher')
                        {
                            
                            $sql= "SELECT count(id) as match_row  FROM `users` WHERE id LIKE '".$qu_val->$field_name."'";

                        }  
                        else if($slug == 'program')
                        {
                            
                            $sql= "SELECT count(university_program_id) as match_row  FROM `adm_mst_university_program` WHERE university_program_id LIKE '".$qu_val->$field_name."'";

                        } 
                        else if($slug=='course_master')
                        {
                        
                            $sql= "SELECT count(mst_courses_id) as match_row  FROM `adm_mst_courses` WHERE mst_courses_id LIKE '".$qu_val->$field_name."'";

                        }
                        else if($slug=='gender')
                        {
                        
                            $sql= "SELECT count(gender_id) as match_row  FROM `adm_mst_gender` WHERE gender_id LIKE '".$qu_val->$field_name."'";

                        }
                    }
                    
                }

           
            
                $result_sql = DB::select($sql);      
               
                
                if($result_sql[0]->match_row > 0)
                {

                    $ch_val = 1;

                    BulkImportDetailsModel::where('bulk_import_details_id',$qu_val->bulk_import_details_id)->update(['record_status'=>'n']); 
                }
                else
                {
                    DB::select("DELETE ivis.* FROM `adm_tran_bulk_import_details` as t1 JOIN adm_trn_bulk_import_validation_ind_status as ivis on ivis.bulk_import_details_id = t1.bulk_import_details_id JOIN adm_trn_bulk_import_validation as biv on biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 5 WHERE t1.`bulk_import_details_id` = $qu_val->bulk_import_details_id");

                    $have_other_error_data = DB::table('adm_trn_bulk_import_validation_ind_status as ivis')
                    ->join('adm_trn_bulk_import_validation as biv', function ($join) {         
                        $join->on('biv.fieldvalidation_id', '=', 'ivis.fieldvalidation_id')
                        ->where('biv.status', '=', 'y');
                        })
                    ->where('ivis.bulk_import_details_id', $qu_val->bulk_import_details_id)->count();
                    if($have_other_error_data == 0)
                    {
                       BulkImportDetailsModel::where('bulk_import_details_id',$qu_val->bulk_import_details_id)->update(['record_status'=>'y']); 
                    }
                    
                    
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


    public static function releventDataCheck($slug=null,$rand_number=null)
    {
        if($slug!=null && $rand_number != null)
        {
            /* fined is unique recode */
            $set_is_unique_validation =BulkImportDetailsModel::select('adm_tran_bulk_import_details.*','bivis.field_name')
            ->join('adm_trn_bulk_import_validation_ind_status as bivis', 'adm_tran_bulk_import_details.bulk_import_details_id', '=', 'bivis.bulk_import_details_id')
            ->join('adm_trn_bulk_import_validation as biv', function ($join) {
            $join->on('biv.fieldvalidation_id', '=', 'bivis.fieldvalidation_id')
            ->where('biv.status','y')
            ->where('biv.rule_id', '=', 6);
            })
            ->where('rand_upload_lock', '=', $rand_number)
            ->get();


           // dd($set_is_unique_validation);

            foreach($set_is_unique_validation as $qu_key=>$qu_val)
            {

                $field_name = $qu_val->field_name;

                $ch_val = 0;
             
                if($slug == 'staff')
                {
                    // for gender chaking
                    if($qu_val->$field_name == 'c4' &&
                        $is_correct_value_checked = DB::table('adm_mst_gender as t1')
                        ->select('t1.name')
                        ->where('t1.name',$qu_val->$field_name)
                        ->count() ==1)
                    {

                        DB::table('adm_trn_bulk_import_validation_ind_status')
                        ->where('field_name',$qu_val->$field_name)
                        ->where('bulk_import_details_id',$qu_val->bulk_import_details_id)
                        ->delete();


                    }
                    

                }
                else if($slug == 'student')
                {
                    
                    //add your code
                }
                else
                {
                   
                    return false;
                }


                $have_other_error_data = DB::table('adm_trn_bulk_import_validation_ind_status as ivis')
                ->join('adm_trn_bulk_import_validation as biv', function ($join) {         
                    $join->on('biv.fieldvalidation_id', '=', 'ivis.fieldvalidation_id')
                    ->where('biv.status', '=', 'y');
                    })
                ->where('ivis.bulk_import_details_id', $qu_val->bulk_import_details_id)->count();
                if($have_other_error_data == 0)
                {
                   BulkImportDetailsModel::where('bulk_import_details_id',$qu_val->bulk_import_details_id)->update(['record_status'=>'y']); 
                }

            }
            return false;
        }
        else
        {
            return false;
        }
    } 

    


    
}