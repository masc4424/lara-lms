<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class ParagraphContainModel extends Model
{
	protected $table = 'adm_tran_paragraph_contain';
	protected $primaryKey = 'paragraph_contain_id';





	protected $fillable = [
	'contain'
	]; 


   
}