<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class CommonModel extends Model
{

	//$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    //$childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

    //$parentAccount = CommonModel::parentAccountStructure(Auth::User()->last_login_auth_struct);


	public static function parentChildAccountStructure($academic_struct_id=NULL)
	{
		$uniqueValues = [];
		if($academic_struct_id)
		{
			$parent_id = DB::select('call parent_to_child_account_structure_by_id('.$academic_struct_id.')');
			$child_id = DB::select('call child_to_parent_account_structure_by_id('.$academic_struct_id.')');
			if(isset($parent_id[0]) && isset($child_id[0]))
			{
				// Extract the parent_child values
				$values1 = explode(',', $parent_id[0]->parent_child);
				$values2 = explode(',', $child_id[0]->parent_child);

				// Merge the values
				$mergedValues = array_merge($values1, $values2);

				// Remove duplicates
				$uniqueValues = array_unique($mergedValues);
			}
		}

		if(isset($uniqueValues[0]) && $uniqueValues[0]) {
			return $uniqueValues;
		} else {
			return [];
		}
	}

	public static function parentChildAccountStructureWithNull($academic_struct_id=NULL)
	{
		$uniqueValues = [];
		if($academic_struct_id)
		{
			$parent_id = DB::select('call parent_to_child_account_structure_by_id('.$academic_struct_id.')');
			$child_id = DB::select('call child_to_parent_account_structure_by_id('.$academic_struct_id.')');
			if(isset($parent_id[0]) && isset($child_id[0]))
			{
				// Extract the parent_child values
				$values1 = explode(',', $parent_id[0]->parent_child);
				$values2 = explode(',', $child_id[0]->parent_child);
				$nullArray = array(0);

				// Merge the values
				$mergedValues = array_merge($values1, $values2);

				$mergedValues = array_merge($mergedValues, $nullArray);



				// Remove duplicates
				$uniqueValues = array_unique($mergedValues);
			}
		}

		if(isset($uniqueValues[0]) && $uniqueValues[0]) {
			return $uniqueValues;
		} else {
			return [];
		}
	}

	public static function parentAccountStructure($academic_struct_id=NULL)
	{
		$uniqueValues = [];
		if($academic_struct_id)
		{
			$child_id = DB::select('call child_to_parent_account_structure_by_id('.$academic_struct_id.')');
			if(isset($child_id[0]))
			{
				$values2 = explode(',', $child_id[0]->parent_child);
				// Remove duplicates
				$uniqueValues = array_unique($values2);
			}
		}

		if(isset($uniqueValues[0]) && $uniqueValues[0]) {
			return $uniqueValues;
		} else {
			return [];
		}
	}

	public static function childAccountStructure($academic_struct_id=NULL)
	{
		$uniqueValues = [];
		
		if($academic_struct_id)
		{
			$child_id = DB::select('call parent_to_child_account_structure_by_id('.$academic_struct_id.')');
			if(isset($child_id[0]))
			{
				$values2 = explode(',', $child_id[0]->parent_child);
				// Remove duplicates
				$uniqueValues = array_unique($values2);
			}
		}


		if(isset($uniqueValues[0]) && $uniqueValues[0]) {
			return $uniqueValues;
		} else {
			return [];
		}
	}


	public static function childAccountStructureWithName($academic_struct_id=null)
	{		
		$uniqueValues = [];
		if($academic_struct_id)
		{
			$child_account = DB::select('call parent_to_child_account_structure_name_by_id('.$academic_struct_id.')');			
		}

		if(isset($child_account) && !empty($child_account)) {
			return $child_account;
		} else {
			return [];
		}
	}



}