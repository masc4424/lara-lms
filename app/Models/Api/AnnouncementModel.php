<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;

class AnnouncementModel extends Model
{
    protected $table = 'courses';

    public static function getAnnouncements($user_id, $courseId=NULL, $page, $limit)
    {
        $data = DB::table('adm_tran_announcements as a')
                    ->join('users as u','u.id','a.created_by');
                    
        if($courseId) 
        {
            $data = $data->join('courses as c', function($join)
            {
                $join->on('c.id', 'a.course_id');
                $join->on('c.term_id', 'a.term_id');
            })
            ->where('a.course_id', $courseId);
        }

        $data = $data->where('a.is_active', 'y')
                    ->select(['a.announcements_id', 'a.name', 'a.description', 'a.announcement_file'])
                    ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
        $result['total_record'] = $data->count();
        $data = $data->limit($limit)->offset(($page - 1) * $limit);
        $result['announcements'] = $data->get();
        return $result;
    }
}
