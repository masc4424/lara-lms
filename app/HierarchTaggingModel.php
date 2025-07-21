<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HierarchTaggingModel extends Model
{

    use HasTranslations;
    public $translatable = ['c_title', 'short_detail', 'detail', 'requirement'];

    protected $table = 'adm_mst_hierarch_tagging';

    protected $primaryKey = 'hierarch_tagging_id';

    public function toArray()
    {
      $attributes = parent::toArray();
      
      foreach ($this->getTranslatableAttributes() as $name) {
          $attributes[$name] = $this->getTranslation($name, app()->getLocale());
      }
      
      return $attributes;
    }



    public Static function getInfo($courses_id=null,$subject_id = null,$module_id = null,$chapter_id = null, $topic_id = null)
    {
    	$sql = new HierarchTaggingModel();
        $sql = $sql->leftJoin('courses as c','c.id','adm_mst_hierarch_tagging.courses_id');

		$sql = $sql->leftJoin('adm_mst_subject as sub','adm_mst_hierarch_tagging.subject_id','sub.subject_id');
		$sql = $sql->leftJoin('adm_mst_module as mod','mod.module_id','adm_mst_hierarch_tagging.module_id');
		$sql = $sql->leftJoin('adm_mst_chapter as cha','cha.chapter_id','adm_mst_hierarch_tagging.chapter_id');
		$sql = $sql->leftJoin('adm_mst_topic as top','top.topic_id','adm_mst_hierarch_tagging.topic_id');
        if($courses_id)
        {
           $sql = $sql->where('adm_mst_hierarch_tagging.courses_id',$courses_id); 
        }
        if($subject_id)
        {
            $sql = $sql->where('adm_mst_hierarch_tagging.subject_id',$subject_id);
        }
        if($module_id)
        {
            $sql = $sql->where('mod.module_id',$module_id);
        } 
        if($chapter_id)
        {
            $sql = $sql->where('cha.chapter_id',$chapter_id);
        } 


    	$sql = $sql->select('adm_mst_hierarch_tagging.*','sub.name as sub_name','mod.name as mod_name','cha.name as cha_name','top.name as top_name','c.title as c_title');
        $sql = $sql->orderBy('c.id')->orderBy('adm_mst_hierarch_tagging.subject_id')->orderBy('adm_mst_hierarch_tagging.module_id')->orderBy('adm_mst_hierarch_tagging.chapter_id')->orderBy('adm_mst_hierarch_tagging.topic_id');


    	return $sql->get();
    }

    public Static function getInfoCount($sub_name = null,$mod_name = null,$cha_name = null, $top_name = null)
    {
    	
    	$sql = new HierarchTaggingModel();
    	$count_result = $sql->count();
    	return $count_result;

    }


    public Static function getHierarchTagging()
    {
        
    }

    public function language()
    {
        return $this->belongsTo('App\CourseLanguage','language_id','id');
    }

    public function courses()
    {
        return $this->belongsTo('App\Course', 'course_id', 'id');
    }


}
