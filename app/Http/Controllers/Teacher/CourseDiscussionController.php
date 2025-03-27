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
use App\ProgramModel;

use App\ProgramCourseModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Setting;
use App\UniversityProgramModel;
use App\Models\UniversityProgramCourseModel;
use App\Models\ForumPost;
use App\Models\ForumPostComment;
use App\Models\ForumPostCommentLikeDetails;
use App\Models\ForumPostFollowDetails;
use App\Models\ForumCommentPin;
use App\Models\ForumHead;

use App\CommonModel;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;


class CourseDiscussionController extends Controller
{
    public function discussions(Request $request, $id)
    {
        $userId = Auth::User()->id;
        $course = Course::find($id);
 
        $filter = $request->input('filter', 'All');
        $selectedCreator = $request->input('creator', '');
        $startDate = $request->input('start_on', '');
        $endDate = $request->input('end_at', '');
        $topics = $request->input('topics', ''); 
    
        $query = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name', 'users.user_img')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->join('adm_tran_forum_head','adm_tran_forum_head.forum_post_id','=','adm_forum_post.forum_post_id')
            ->where('adm_tran_forum_head.course_id',$id)
            ->orderBy('adm_forum_post.created_at', 'desc');

    
        if ($filter === 'By You') {
            $query->where('adm_forum_post.created_by', $userId);
        } elseif ($filter === 'Following') {
            // Get IDs of posts the user is following
            $followedPostIds = ForumPostFollowDetails::where('created_by', $userId)
                ->where('is_active', 'y')
                ->pluck('forum_post_id');
            
            // Filter query to only include followed posts
            $query->whereIn('adm_forum_post.forum_post_id', $followedPostIds);
        }
        if (!empty($selectedCreator)) {
            $query->where('adm_forum_post.created_by', $selectedCreator);
        }
        if (!empty($startDate)) {
            $formattedStartDate = \Carbon\Carbon::createFromFormat('d-m-Y', $startDate)->startOfDay()->format('Y-m-d H:i:s');
            $query->where('adm_forum_post.created_at', '>=', $formattedStartDate);
        }
        
        if (!empty($endDate)) {
            $formattedEndDate = \Carbon\Carbon::createFromFormat('d-m-Y', $endDate)->endOfDay()->format('Y-m-d H:i:s');
            $query->where('adm_forum_post.created_at', '<=', $formattedEndDate);
        }
        if (!empty($topics)) {
            $topicsArray = json_decode($topics, true);
            if ($topicsArray && is_array($topicsArray)) {
                $query->where(function($q) use ($topicsArray) {
                    foreach ($topicsArray as $topic) {

                        $q->orWhere('adm_forum_post.slug', 'LIKE', '%' . $topic['value'] . '%');
                    }
                });
            }
        }


        $discussions = $query->get()->map(function ($discussion) use ($userId) {
            $discussion->original_name = $discussion->created_by_name;

            if ($discussion->created_by == $userId) {
                $discussion->created_by_name = 'You';
            }
          
            $userLike = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
                ->where('created_by', $userId)
                ->where('is_like', 'y')
                ->first();

        
            $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
                ->where('is_like', 'y')
                ->count();

           
            $likedUsersText = '';
            $likerImage = null;
            $likerName = '';

            if ($totalLikes > 0) {
                if ($userLike) {
                    $currentUser = Auth::user();
                    $otherLikesCount = $totalLikes - 1;
                    $likedUsersText = $currentUser->full_name;
                    $likerImage = $currentUser->user_img ?? null;
                    $likerName = $currentUser->full_name;
                    if ($otherLikesCount > 0) {
                        $likedUsersText .= " & {$otherLikesCount} others liked";
                    }
                } else {
                    $latestLiker = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
                        ->where('is_like', 'y')
                        ->join('users', 'adm_forum_post_comment_like_details.created_by', '=', 'users.id')
                        ->select('users.*')
                        ->orderBy('adm_forum_post_comment_like_details.created_at', 'desc')
                        ->first();

                    $otherLikesCount = $totalLikes - 1;
                    $likedUsersText = $latestLiker->full_name ?? 'Unknown';
                    $likerImage = $latestLiker->user_img ?? null;
                    $likerName = $latestLiker->full_name ?? 'Unknown';
                    if ($otherLikesCount > 0) {
                        $likedUsersText .= " & {$otherLikesCount} others liked";
                    }
                }
            } else {
                $likedUsersText = 'Be the first to like this post';
            }
            $userHasFollowed = ForumPostFollowDetails::where('forum_post_id', $discussion->forum_post_id)
                ->where('created_by', $userId)
                ->where('is_active', 'y')
                ->exists();

            $discussion->likedUsersText = $likedUsersText;
            $discussion->likerImage = $likerImage;
            $discussion->likerName = $likerName;
            $discussion->totalLikes = $totalLikes;
            $discussion->hasLiked = !is_null($userLike);
            $discussion->user_has_liked = !is_null($userLike);
            $discussion->user_has_followed = $userHasFollowed;
            $discussion->user_img = $discussion->user_img;

            return $discussion;
        });

        $creators = \DB::table('adm_forum_post as fp')
            ->join('users as u', 'fp.created_by', '=', 'u.id')
            ->select('u.id', 'u.full_name')
            ->where('fp.is_active', 1)
            ->groupBy('u.id', 'u.full_name')
            ->get();
        if ($request->ajax() || $request->has('ajax')) {
            return view(view_teacher . '.discussion_forum.index', [
                'discussions' => $discussions,
                'selectedFilter' => $filter,
                'creators' => $creators,
                'selectedCreator' => $selectedCreator,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'topics' => $topics
            ])->render();
        }

        $this->data['discussions'] = $discussions; 
        $this->data['custom_js'] = 'course_discussions.js';
        $this->data['row'] = $course;
        $this->data['id'] = $id; 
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
                    'redirect' => Route('teacher.course.discussions',$id)
                ]);
            } catch (\Throwable $e) {
                DB::rollBack();
    
                return response()->json([
                    'errors' => ['An error occurred while creating the img.', $e->getMessage(), $e->getTraceAsString()]
                ], 500);
            }
            }else{
                $this->data['id'] = $id;
                return view(view_teacher.'.course.create_discussion', $this->data);
            }
                
            
    }

}

  