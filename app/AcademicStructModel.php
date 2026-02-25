<?php

namespace App;
use DB;
use Auth;

use Illuminate\Database\Eloquent\Model;
use App\CommonModel;

class AcademicStructModel extends Model
{
    protected $table = 'adm_tran_academic_struct';
    protected $fillable = ['academic_group_id','academic_type_id','parent_academic_struct_id','depth','client_id','erp_id','code', 'name','details', 'latitude', 'longitude', 'distance', 'is_active', 'created_by','updated_by'];
    protected $primaryKey = 'academic_struct_id';
    
    public Static function get_structures($client_id,$group_id=NULL,$depth=1)
    {
        $maximum_depth = AcademicStructModel::where('client_id',$client_id)->where('academic_struct_id',Auth::User()->last_login_auth_struct)->max('depth');

        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

        $maximum_depth = AcademicStructModel::where('client_id',$client_id);
        if(!empty($childAccount))
        {

            $maximum_depth =$maximum_depth->whereIn('academic_struct_id',$childAccount);
        }

        $maximum_depth =$maximum_depth->max('depth');



        $sql_obj = "SELECT as1.*, ag.name as group_name, concat( ";

        for($i=$maximum_depth; $i>$maximum_depth; $i--)
        {
            $sql_obj .= "if(as".$i.".name is not null,concat(as".$i.".name,' / '),''), ";
        }

        $sql_obj .= "as1.name,' (',at.type_name,')') as struct_name ";

        $sql_obj .= "FROM `adm_tran_academic_struct` AS as1 ";

        for($i=$maximum_depth+1; $i<=$maximum_depth; $i++)
        {
            $sql_obj .= "LEFT JOIN adm_tran_academic_struct AS as".$i." ON (as".$i.".`academic_struct_id` = as".($i-1).".`parent_academic_struct_id`) ";
        }

        $sql_obj .= "LEFT JOIN adm_tran_academic_group AS ag ON (as1.`academic_group_id` = ag.`academic_group_id`) ";

        $sql_obj .= "LEFT JOIN adm_mst_academic_type AS at ON (as1.`academic_type_id` = at.`academic_type_id`) ";

        $sql_obj .= "WHERE as1.`client_id` = '".$client_id."' AND ag.`client_id` = '".$client_id."' ";

        if(!empty($childAccount))
        {
            $sql_obj .= " AND as1.academic_struct_id in (".implode(',', $childAccount).")"; 

        }

        if($group_id)
        {
            $sql_obj .= "AND ag.`academic_group_id` = '".$group_id."' ";
        }

        if($depth)
        {
            $sql_obj .= "AND as1.`depth` >= '".$depth."' ";
        }

    


        $sql_obj .= "ORDER BY struct_name, as1.parent_academic_struct_id";


        //dd($sql_obj);

        return  DB::select($sql_obj);
        
    }

    public Static function get_structure_hierarchy($client_id)
    {
    // Get the maximum depth for the client
    $maximumDepth = AcademicStructModel::where('client_id', $client_id)->max('depth');
    // Start building the query
    $query = AcademicStructModel::from('adm_tran_academic_struct as as1')
        ->selectRaw('as1.*, CONCAT(' . buildConcatPart($maximumDepth) . ') as struct_name')
        ->leftJoin('adm_tran_academic_struct as acs', 'acs.parent_academic_struct_id', '=', 'as1.academic_struct_id')
        ->leftJoin('adm_mst_academic_type as at', 'at.academic_type_id', '=', 'as1.academic_type_id')
        ->groupBy('as1.academic_struct_id')
        ->orderBy('as1.academic_struct_id')
        ->where('as1.client_id', $client_id)
        ->addSelect(DB::raw('COUNT(acs.academic_struct_id) as total_sub_account'))
        ->addSelect('at.type_name');
    // Add dynamic joins based on the depth
    for($i=2; $i<=$maximumDepth; $i++) {
        $query->leftJoin("adm_tran_academic_struct as as{$i}", "as{$i}.academic_struct_id", "=", "as" . ($i - 1) . ".parent_academic_struct_id");
    }
    // Fetch the results
    return $query->get();
    }

    public static function generate_unique_code()
    {
        $code = '';
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersNumber = strlen($characters);
        $codeLength = 2;

        while (strlen($code) < $codeLength) {
            $position = rand(0, $charactersNumber - 1);
            $character = $characters[$position];
            $code = $code.$character;
        }

        $characters = '0123456789';
        $charactersNumber = strlen($characters);
        $codeLength = 5;

        while (strlen($code) < $codeLength) {
            $position = rand(0, $charactersNumber - 1);
            $character = $characters[$position];
            $code = $code.$character;
        }

        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersNumber = strlen($characters);
        $codeLength = 6;

        while (strlen($code) < $codeLength) {
            $position = rand(0, $charactersNumber - 1);
            $character = $characters[$position];
            $code = $code.$character;
        }
        
        if (AcademicStructModel::where('code', $code)->exists()) {
            AcademicStructModel::generate_unique_code();
        }
        
        return $code;
    }

    public Static function get_acccount_structure()
    {
        $maximum_depth = AcademicStructModel::where('client_id',Auth::User()->client_id);
        if(Auth::User()->access_to_academic_struct_id) {
            $maximum_depth = $maximum_depth->whereIn('academic_struct_id',explode(',',Auth::User()->access_to_academic_struct_id));
        }
        $maximum_depth = $maximum_depth->max('depth');
        $sql_obj = "SELECT as1.*, concat( ";
        for($i=$maximum_depth; $i>1; $i--)
        {
            $sql_obj .= "if(as".$i.".name is not null,concat(as".$i.".name,' / '),''), ";
        }
        $sql_obj .= "as1.name) as struct_name ";
        $sql_obj .= "FROM `adm_tran_academic_struct` AS as1 ";
        for($i=2; $i<=$maximum_depth; $i++)
        {
            $sql_obj .= "LEFT JOIN adm_tran_academic_struct AS as".$i." ON (as".$i.".`academic_struct_id` = as".($i-1).".`parent_academic_struct_id`) ";
        }
        $sql_obj .= "WHERE as1.`client_id` = '".Auth::User()->client_id."' ";
        if(Auth::User()->access_to_academic_struct_id) {
            $sql_obj .= "AND as1.academic_struct_id IN(".Auth::User()->access_to_academic_struct_id.")";
        }
        $sql_obj .= "ORDER BY struct_name, as1.parent_academic_struct_id";
        return  DB::select($sql_obj);
    }

    public Static function get_course_acccount_structure()
    {
        $ParentAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $maximum_depth = AcademicStructModel::where('client_id',Auth::User()->client_id)->whereIn('academic_struct_id', $ParentAccount);
        
        return $maximum_depth->get();
    }

    // public static function getAccountIdByErpId($erp_id,$client_id)
    // {
    //   if(!empty($erp_id)) {
    //     if(AcademicStructModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
    //       return AcademicStructModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('academic_struct_id')->academic_struct_id;
    //     }
    //   }
    //   return NULL;
    // }

    public static function getAccountIdByErpId($erp_id, $client_id)
    {
        if (!empty($erp_id)) {
            $academicStruct = AcademicStructModel::where('client_id', $client_id)->where('erp_id', $erp_id)->first(['academic_struct_id']);
            if ($academicStruct) {
                return $academicStruct->academic_struct_id;
            }
            return null;
        } else {
            $parentStruct = AcademicStructModel::where('client_id', $client_id)->whereNotNull('parent_academic_struct_id')->first(['academic_struct_id']);
            if ($parentStruct) {
                return $parentStruct->academic_struct_id;
            }
            return null;
        }
    }

    public static function getCenterByErpId($erp_id, $client_id)
    {
        if (!empty($erp_id)) {
            $academicStruct = AcademicStructModel::where('academic_type_id', 1)->where('client_id', $client_id)->where('erp_id', $erp_id)->first(['academic_struct_id']);
            if ($academicStruct) {
                return $academicStruct->academic_struct_id;
            }
            return null;
        } else {
            $parentStruct = AcademicStructModel::where('client_id', $client_id)->whereNotNull('parent_academic_struct_id')->first(['academic_struct_id']);
            if ($parentStruct) {
                return $parentStruct->academic_struct_id;
            }
            return null;
        }
    }

    public static function getDepartmentIdByErpId($erp_id, $client_id)
    {
        if (!empty($erp_id)) {
            $academicStruct = AcademicStructModel::where('academic_type_id', 2)->where('client_id', $client_id)->where('erp_id', $erp_id)->first(['academic_struct_id']);
            if ($academicStruct) {
                return $academicStruct->academic_struct_id;
            }
            return null;
        } else {
            $parentStruct = AcademicStructModel::where('client_id', $client_id)->whereNotNull('parent_academic_struct_id')->first(['academic_struct_id']);
            if ($parentStruct) {
                return $parentStruct->academic_struct_id;
            }
            return null;
        }
    }

    public static function getAcademicGroupIdByErpId($erp_id)
    {
        if (!empty($erp_id)) {
            $record = AcademicStructModel::where('erp_id', $erp_id)->where('academic_type_id', 2)->first(['academic_group_id']);
            if ($record) {
                return $record->academic_group_id;
            }
        }

        return null;
    }

}
