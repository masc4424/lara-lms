<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ResulttemplateModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_result_template';
	protected $primaryKey = 'adm_result_template_id';
	protected $fillable = ['name', 'sample_ui', 'result_formate_header_id', 'description', 'client_id', 'is_active', 'created_by', 'updated_by'];

	
	



	





}