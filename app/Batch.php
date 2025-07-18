<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Batch extends Model
{
    use HasTranslations;
    
    public $translatable = ['title'];

    protected $table = 'batch';
    protected $primayKey = 'id';

    /**
     * Convert the model instance to an array.
     *
     * @return array
     */
    public function toArray()
    {
      $attributes = parent::toArray();
      
      foreach ($this->getTranslatableAttributes() as $name) {
          $attributes[$name] = $this->getTranslation($name, app()->getLocale());
      }
      
      return $attributes;
    }



    protected $fillable = ['client_id', 'title', 'detail', 'academic_group_id', 'academic_struct_id', 'start_datetime', 'end_datetime', 'term_type_id', 'duration', 'price', 'type', 'slug', 'status', 'featured', 'preview_image', 'allowed_users', 'allowed_courses', 'allowed_bundles','created_by','updated_by'];

    protected $casts = [
    	'allowed_users' => 'array',
    	'allowed_courses' => 'array',
    	'allowed_bundles' => 'array'
    ];


    public static function getClientBatch($client_id=null)
    {
      $sql = new Batch();
      if($client_id)
      {
        $sql = $sql->where('client_id',$client_id);
      } 
      $sql = $sql->where('status',1);
      return $sql->get();
      
    }


    public function User()
    {
    	return $this->belongsTo('App\User','user_id','id');
    }

    public function courses()
    {
        return $this->belongsTo('App\Course', 'course_id', 'id');
    }


    
}
