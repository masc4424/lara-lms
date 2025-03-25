<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\Course;
use App\common\Utils;
use DateTime;
use DataTables;


class CourseDiscussionController extends Controller
{
    public function discussions(Request $request, $id)
    {
        $userId = Auth::User()->id;
        $course = Course::find($id);

     
        $this->data['custom_js'] = 'course_discussions.js';
        $this->data['row'] = $course;
        $this->data['title'] = __('adminstaticword.Discussions');
    
        if ($request->ajax()) {
         
            return \Response::json(['html' => 'Your HTML content here']);
        } else {
        
            $this->data['tab_content'] = view(view_teacher.'.course.tabs.discussion', $this->data)->render();
            return view(view_teacher.'.course.form', $this->data);
        }
    }

    public function create_discussion(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(),[
                'name' => 'required',
                'topic' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()->all()
                ], 422);
            }

            DB::beginTransaction();

            try {
                $file = $request->file('img');
                $filename = null;

                if ($file) { 
                    $filename = ImageHelper::file_upload($file, 'forum_posts');
                }


                $insertId = ForumPost::insertGetId([
                    'name' => $request->name,
                    'description' => $request->description,
                    'img' => $filename,
                    'slug' => $request->topic,
                    'created_by' => Auth::id(),
                    'client_id' => Auth::user()->client_id
                ]);
                ForumHead::create([
                    'forum_post_id' => $insertId,
                    'client_id' => Auth::user()->client_id,
                    'program_id' => $request->program_id ?? null,
                    'course_id' => $id,
                    'term_id' => $request->term_id ?? null,
                    'academic_group_id' => $request->academic_group_id ?? null,
                    'academic_struct_id' => $request->academic_struct_id ?? null,
                    'section_id' => $request->section_id ?? null,
                    'publish_on' => $request->publish_on ?? null,
                    'expires_on' => $request->expires_on ?? null,
                    'is_active' => $request->is_active ?? 1,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                    'university_program_id' => $request->university_program_id ?? null
                ]);

                ActivityLog::create_activity_log('create', 'discussion forum', $insertId);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Post created successfully!',
                    'redirect' => Route('teacher.course.discussions')
                ]);
            } catch (\Throwable $e) {
                DB::rollBack();
    
                return response()->json([
                    'errors' => ['An error occurred while creating the img.', $e->getMessage(), $e->getTraceAsString()]
                ], 500);
            }
            }else{
                return view(view_teacher.'.course.create_discussion');
            }
                
            
    }

}

  