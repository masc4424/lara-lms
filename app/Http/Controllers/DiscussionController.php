<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\ProgramModel;
use App\Course;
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
use App\Models\User;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;


class DiscussionController extends Controller
{

    public function index(Request $request)
    {
        $userId = Auth::id();
        $clientId = Auth::user()->client_id;
 
        $filter = $request->input('filter', 'All');
        $selectedCreator = $request->input('creator', '');
        $startDate = $request->input('start_on', '');
        $endDate = $request->input('end_at', '');
        $topics = $request->input('topics', ''); 
        $isAdvancedSearch = !empty($request->input('creator')) || 
                   !empty($request->input('start_on')) || 
                   !empty($request->input('end_at')) || 
                   !empty($request->input('topics'));

    
        $query = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name', 'users.user_img')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->join('adm_tran_forum_head','adm_tran_forum_head.forum_post_id','=','adm_forum_post.forum_post_id')
            ->where('adm_forum_post.client_id', $clientId)
            ->where('adm_tran_forum_head.course_id',null)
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
            $formattedStartDate = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $startDate)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where('adm_forum_post.created_at', '>=', $formattedStartDate);
        }

        if (!empty($endDate)) {
            $formattedEndDate = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $endDate)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where('adm_forum_post.created_at', '<=', $formattedEndDate);
        }
        if (!empty($topics)) {
            $topicsArray = json_decode($topics, true);
            if ($topicsArray && is_array($topicsArray)) {
                $query->where(function($q) use ($topicsArray) {
                    foreach ($topicsArray as $topic) {
                        // Use LIKE to match partial topic names in the comma-separated slug field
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
                    $likerImage = ImageHelper::file_get_path('profile_img/'.$currentUser->user_img) ?? null;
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
                    $likerImage = ImageHelper::file_get_path('profile_img/'.$latestLiker->user_img) ?? null;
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
        $creators = ForumPost::join('users as u', 'adm_forum_post.created_by', '=', 'u.id')
            ->select('u.id', 'u.full_name')
            ->where('adm_forum_post.is_active', 1)
            ->where('adm_forum_post.client_id', $clientId)
            ->groupBy('u.id', 'u.full_name')
            ->get();
        if ($request->ajax() || $request->has('ajax')) {
            return view(theme_admin . '.discussion_forum.index', [
                'discussions' => $discussions,
                'selectedFilter' => $filter,
                'creators' => $creators,
                'selectedCreator' => $selectedCreator,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'topics' => $topics,
                'isAdvancedSearch' => $isAdvancedSearch
            ])->render();
        }
        return view(theme_admin . '.discussion_forum.index', [
            'discussions' => $discussions,
            'selectedFilter' => $filter,
            'creators' => $creators,
            'selectedCreator' => $selectedCreator,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'topics' => $topics,
            'isAdvancedSearch' => $isAdvancedSearch
    
    
        ]);
    }

    public function commentpage(Request $request, $id)
    {
        $userId = Auth::id(); 
        
        $discussion = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name', 'users.user_img')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->where('adm_forum_post.forum_post_id', $id)
            ->first();

        if (!$discussion) {
            return redirect()->route('discussion_forum.index');
            // return redirect()->route('discussion_forum.index')->with('error', 'Discussion not found');
        }
        $discussion->original_name = $discussion->created_by_name;

        if ($discussion->created_by == $userId) {
            $discussion->created_by_name = 'You';
        }
        $userHasFollowed = ForumPostFollowDetails::where('forum_post_id', $discussion->forum_post_id)
            ->where('created_by', $userId)
            ->where('is_active', 'y')
            ->exists();
        $discussion->user_has_followed = $userHasFollowed;

        $allDiscussions = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->where('adm_forum_post.client_id','=',Auth::user()->client_id)
            ->get();
        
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

        $discussion->likedUsersText = $likedUsersText;
        $discussion->likerImage = $likerImage;
        $discussion->likerName = $likerName;
        $discussion->totalLikes = $totalLikes;
        $discussion->hasLiked = !is_null($userLike);
        $discussion->user_has_liked = !is_null($userLike);
        $discussion->user_img = $discussion->user_img;

        $pinnedCommentIds = ForumCommentPin::where('forum_post_id', $id)
            ->where('is_active', 'y')
            ->join('users', 'users.id', '=', 'adm_forum_pin_details.created_by')
            ->select('adm_forum_pin_details.forum_post_comment_id', 'users.full_name as pinned_by_name')
            ->get();

        $pinnedCommentData = $pinnedCommentIds->keyBy('forum_post_comment_id')->toArray();


        $comments = ForumPostComment::getHierarchyOfForumComments(Auth::user()->client_id, $id);
        $processedComments = collect($comments)->map(function ($comment) use ($id, $userId, $pinnedCommentIds, $pinnedCommentData) {
            $comment = (array) $comment; 
        
            $comment['forum_post_id'] = $id;
            $comment['number_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_like') ?? 0;
            $comment['number_dis_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_dis_like') ?? 0;
            $comment['audio_blob'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('audio_blob') ?? null;
            $comment['user_img'] = $comment['user_img'] ?? null;

            $userHasLiked = ForumPostCommentLikeDetails::where([
                'forum_post_comment_id' => $comment['forum_post_comment_id'],
                'created_by' => $userId,
                'is_like' => 'y'
            ])->exists();
        
            $comment['user_has_liked'] = $userHasLiked;

        
            $isPinned = $pinnedCommentIds->where('forum_post_comment_id', $comment['forum_post_comment_id'])->first();
            $comment['is_pinned'] = !is_null($isPinned);
            
          
            if ($comment['is_pinned']) {
                $comment['pinned_by_name'] = strtoupper($isPinned['pinned_by_name']);
            } else {
                $comment['pinned_by_name'] = null;
            }
            $comment['original_name'] = $comment['full_name'];
            $comment['user_img'] = $comment['user_img'];
            if ($comment['created_by'] == $userId) {
                $comment['full_name'] = 'You';
            }
            // dd($comment);

        
            return (object) $comment; 
        });
        
    

        // $sortedComments = $processedComments->sortBy(function($comment) {
           
        //     if ($comment->depth == 0) {
               
        //         return [$comment->is_pinned ? 0 : 1, $comment->created_at];
        //     }
          
        //     return [2, $comment->created_at];
        // });
        $sortedComments = $processedComments->sortBy(function($comment) {
            if ($comment->depth == 0) {
                return $comment->is_pinned ? 0 : 1;
            }
            
            return [
                $comment->is_pinned ? 0 : 1,
                $comment->parent_forum_post_comment,
                $comment->created_at 
            ];
        });
    

        // $comments = collect($comments)->map(function ($comment) use ($id) {
        //     $comment = (array) $comment; 

        //     $comment['forum_post_id'] = $id;
        //     $comment['number_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_like') ?? 0;
        //     $comment['number_dis_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_dis_like') ?? 0;
        //     $comment['audio_blob'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('audio_blob') ?? null;

        //     return (object) $comment; 
        // });

        $this->data['discussion'] = $discussion;
        $this->data['comments'] = $sortedComments; 

        return view(theme_admin . '.discussion_forum.comment_reply', $this->data);
    }
    public function pinComment(Request $request)
    {
        $commentId = $request->input('forum_post_comment_id');
        $comment = ForumPostComment::find($commentId);

        if (!$comment) {
            return response()->json(['status' => false, 'message' => 'Comment not found']);
        }

       
        $existingPin = ForumCommentPin::where('forum_post_comment_id', $commentId)
            ->where('forum_post_id', $comment->forum_post_id)
            ->first();

        if ($existingPin) {
          
            $existingPin->delete();
            return response()->json([
                'status' => true,
                'isPinned' => false,
                'message' => 'Comment unpinned successfully'
            ]);
        } else {
           
            ForumCommentPin::where('forum_post_id', $comment->forum_post_id)->delete();

           
            ForumCommentPin::create([
                'forum_post_comment_id' => $commentId,
                'forum_post_id' => $comment->forum_post_id,
                'created_by' => Auth::id(),
                'client_id' => Auth::user()->client_id,
                'is_active' => 'y',
                'updated_by' => Auth::id()
            ]);

            return response()->json([
                'status' => true,
                'isPinned' => true,
                'message' => 'Comment pinned successfully'
            ]);
        }
    }


    // public function create(Request $request)
    // {
    //     if ($request->isMethod('post')) {
    //         $request->validate([
    //             'name' => 'required',
    //             'description' => 'required',
    //             'topic' => 'required'
    //         ]);
    
    //         DB::beginTransaction(); 
    
    //         try {
    //             $insertId = ForumPost::insertGetId([
    //                 'name' => $request->name,
    //                 'description' => $request->description,
    //                 'slug' => $request->topic,
    //                 'created_by' => Auth::id(),
    //                 'client_id' => Auth::user()->client_id
    //             ]);
    
    //             ActivityLog::create_activity_log('create', 'discussion forum', $insertId);
    
    //             DB::commit(); 
    
    //             return redirect()
    //                 ->route('discussion_forum.index')
    //                 ->with('success', 'Discussion posted successfully!');

    //             // return \Response::json([
    //             //     'status' => 'true',
    //             //     'redirect_url' => route('discussion_forum.index'),
    //             //     'success' => trans('flash.Added', ['module' => __('adminstaticword.Discussion')]),
    //             //     'success_details' => trans('flash.AddedSuccessfully', ['title' => $request->name])
    //             // ]);
    
    //         } catch (\Exception $e) {
    //             DB::rollBack();
    
    //             return redirect()
    //                 ->back()
    //                 ->withInput()
    //                 ->with('error', 'Error creating discussion: ' . $e->getMessage());
    //         }
    //     }
    
    //     return view(theme_admin . '.discussion_forum.create_post');
    // }
    
    public function create(Request $request)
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

                if ($file) { // Only upload if file exists
                    $filename = ImageHelper::file_upload($file, 'forum_posts');
                }

                $slug = $request->topic;

                if (is_string($slug)) {
                    $slugArray = json_decode($slug, true); 
                    $slug = implode(',', array_column($slugArray, 'value')); 
                }
                $insertId = ForumPost::insertGetId([
                    'name' => $request->name,
                    'description' => $request->description,
                    'img' => $filename,
                    'slug' => $slug,
                    'created_by' => Auth::id(),
                    'client_id' => Auth::user()->client_id
                ]);
                ForumHead::create([
                    'forum_post_id' => $insertId,
                    'client_id' => Auth::user()->client_id,
                    'program_id' => $request->program_id ?? null,
                    'course_id' => $request->course_id ?? null,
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
                // return \Response::json([
                //     'status' => 'true',
                //     'redirect_url' => route('discussion_forum.index'),
                //     'success' => trans('flash.Added', ['module' => __('adminstaticword.Discussion')]),
                //     'success_details' => trans('flash.AddedSuccessfully', ['title' => $request->name])
                // ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Post created successfully!',
                    'redirect' => Route('discussion_forum.index')
                ]);
            } catch (\Throwable $e) {
                DB::rollBack();
    
                return response()->json([
                    'errors' => ['An error occurred while creating the img.', $e->getMessage(), $e->getTraceAsString()]
                ], 500);
            }
            }else{
                return view(theme_admin . '.discussion_forum.create_post');
            }
                
            
    }


    public function replyComment(Request $request)
    {
        $forumPostId = $request->query('forum_post_id'); 
        $parentCommentId = $request->query('parent_forum_post_comment', 0);

        if (!$forumPostId) {
            return response()->json(['error' => 'Forum post ID is missing.'], 400);
        }
        $discussion = ForumPost::find($forumPostId);

        if (!$discussion) {
            return response()->json(['error' => 'Forum post not found.'], 404);
        }

        
        $formHtml = view(theme_admin . '.discussion_forum.comment', [
            'discussion' => $discussion,
            'parentCommentId' => $parentCommentId
        ])->render();

        return response()->json(['html' => $formHtml]);
    }
   
    public function editCommentPage(Request $request)
    {
        $forumPostId = $request->query('forum_post_id'); 
        $commentId = $request->query('parent_forum_post_comment', 0);
    
        if (!$forumPostId) {
            return response()->json(['error' => 'Forum post ID is missing.'], 400);
        }
        
        $discussion = ForumPost::find($forumPostId);
      
        $comment = ForumPostComment::find($commentId);
    
        if (!$discussion) {
            return response()->json(['error' => 'Forum post not found.'], 404);
        }
    
      
        $audioUrl = null;
        if ($comment && $comment->audio_blob) {
            $use_s3 = checkMailConfiguration('enable_s3_configuration');
            $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
        
            if ($use_s3 == 'y') {
                $audioUrl = Storage::disk('s3')->url($aws_sub_bucket . '/comment_audio/' . $comment->audio_blob);
            } else {
                $audioUrl = asset('lms_media/comment_audio/' . $comment->audio_blob);
            }
        }
    
        $formHtml = view(theme_admin . '.discussion_forum.edit_comment', [
            'discussion' => $discussion,
            'parentCommentId' => $commentId,
            'comment' => $comment,
            'audioUrl' => $audioUrl
        ])->render();
    
        return response()->json(['html' => $formHtml]);
    }

    public function reply(Request $request)
    {
        $html = view(theme_admin . '.discussion_forum.reply')->render();
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }
    public function edit(Request $request, $id)
    {
        $this->data['discussion'] = ForumPost::where('client_id', Auth::user()->client_id)
            ->where('forum_post_id', $id)
            ->firstOrFail();
    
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
                $filename = $this->data['discussion']->img;
    
                if ($file) {
                  
                    $filename = ImageHelper::file_upload($file, 'forum_posts');
                }
    
                $this->data['discussion']->update([
                    'name' => $request->name,
                    'description' => $request->description,
                    'slug' => $request->topic,
                    'img' => $filename,
                    'updated_by' => Auth::id(),
                ]);
    
                ActivityLog::create_activity_log('update', 'discussion forum', $id);
    
                DB::commit();
    
                return response()->json([
                    'success' => true,
                    'message' => 'Discussion updated successfully!',
                    'redirect' => Route('discussion_forum.index')
                ]);
    
            } catch (\Throwable $e) {
                DB::rollBack();
    
                return response()->json([
                    'errors' => ['An error occurred while updating the discussion.', $e->getMessage(), $e->getTraceAsString()]
                ], 500);
            }
        }
    
        return view(theme_admin . '.discussion_forum.edit', $this->data);
    }
    // public function edit(Request $request, $id)
    // {

    //     // dd($id);
        
    //     $this->data['discussion'] = ForumPost::where('client_id', Auth::user()->client_id)
    //         ->where('forum_post_id', $id)
    //         ->firstOrFail();

    //         // dd($this->data['discussion']);


    //     if ($request->isMethod('post')) {
    //         try {
               
    //             $this->data['discussion']->update([
    //                 'name' => $request->name,
    //                 'description' => $request->description,
    //                 'slug' => $request->topic,
    //                 'img' => $request->img,
    //                 'updated_by' => Auth::id(),
    //             ]);

    //             ActivityLog::create_activity_log('update', 'discussion forum', $id);

    //             DB::commit();

    //             return redirect()
    //                 ->route('discussion_forum.index')
    //                 ->with('success', 'Discussion updated successfully!');

    //         } catch (\Exception $e) {
    //             DB::rollBack();

    //             return redirect()
    //                 ->back()
    //                 ->withInput()
    //                 ->with('error', 'Error updating discussion: ' . $e->getMessage());
    //         }
    //     }

    //     return view(theme_admin . '.discussion_forum.edit', $this->data);
    // }
    public function editComment(Request $request, $id)
    {
        $this->data['comment'] = ForumPostComment::where('client_id', Auth::user()->client_id)
            ->where('forum_post_comment_id', $id)
            ->firstOrFail();

        if ($request->isMethod('post')) {
            DB::beginTransaction();
            try {
                $audioFileName = $this->data['comment']->audio_blob;

             
                if ($request->input('delete_audio') == '1' && empty($request->input('audio_blob'))) {
                    $audioFileName = null;
                    if (!empty($this->data['comment']->audio_blob)) {
                        $use_s3 = checkMailConfiguration('enable_s3_configuration');
                        $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

                        if ($use_s3 == 'y') {
                            Storage::disk('s3')->delete($aws_sub_bucket . '/comment_audio/' . $this->data['comment']->audio_blob);
                        } else {
                            $path = public_path('lms_media/comment_audio/' . $this->data['comment']->audio_blob);
                            if (file_exists($path)) {
                                unlink($path);
                            }
                        }
                    }
                }
                
                if ($request->filled('audio_blob')) {
                   
                    if (!empty($this->data['comment']->audio_blob)) {
                        $use_s3 = checkMailConfiguration('enable_s3_configuration');
                        $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

                        if ($use_s3 == 'y') {
                            Storage::disk('s3')->delete($aws_sub_bucket . '/comment_audio/' . $this->data['comment']->audio_blob);
                        } else {
                            $path = public_path('lms_media/comment_audio/' . $this->data['comment']->audio_blob);
                            if (file_exists($path)) {
                                unlink($path);
                            }
                        }
                    }

              
                    $base64Audio = $request->input('audio_blob');
                    $audioData = base64_decode(preg_replace('#^data:audio/\w+;base64,#i', '', $base64Audio));
                    $fileName = uniqid() . '_' . time() . '.mp3';
                    
                    if (checkMailConfiguration('enable_s3_configuration') == 'y') {
                        Storage::disk('s3')->put($aws_sub_bucket . '/comment_audio/' . $fileName, $audioData);
                    } else {
                        file_put_contents(public_path('lms_media/comment_audio/' . $fileName), $audioData);
                    }
                    
                    $audioFileName = $fileName;
                }

                $this->data['comment']->update([
                    'comment' => $request->comment,
                    'audio_blob' => $audioFileName,
                    'updated_by' => Auth::id()
                ]);

                ActivityLog::create_activity_log('update', 'comment', $id);

                DB::commit();

                return redirect()
                    ->route('discussion_forum.comment_reply')
                    ->with('success', 'Discussion updated successfully!');

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Error updating discussion: ' . $e->getMessage());
            }
        }

        return view(theme_admin . '.discussion_forum.comment_reply', $this->data);
    }
    
    public function showPostForm($id)
    {
        $this->data['discussion'] = ForumPost::findOrFail($id);

        
        $comments = ForumPostComment::getHierarchyOfForumComments(Auth::user()->client_id, $id);

        
        $comments = collect($comments)->map(function ($comment) use ($id) {
            $comment = (array) $comment; 

            
            $comment['forum_post_id'] = $id;

            
            $comment['number_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_like') ?? 0;
            $comment['number_dis_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_dis_like') ?? 0;
            $comment['audio_blob'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('audio_blob') ?? null;


            return (object) $comment; 
        });

        $this->data['comments'] = $comments;

        return view(theme_admin . '.discussion_forum.post_comment', $this->data);
    }

    public function storeComment(Request $request)
    {
        $request->validate([
            'forum_post_id' => 'required|integer',
            'comment' => 'nullable|string',
            'audio_blob' => 'nullable|string',
        ]);
    
        // if (!$request->filled('comment') && !$request->filled('audio_blob')) {
        //     return response()->json(['error' => 'Either a comment or an audio file is required.'], 400);
        // }
        if (!$request->filled('comment') && !$request->filled('audio_blob')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Either a comment or an audio file is required.'], 400);
            }
            
            return redirect()->back()->with('error', 'Either a comment or an audio file is required.');
        }
    
        try {
            DB::beginTransaction();
            
            $audioFilePath = null;
    
            if ($request->filled('audio_blob')) {  // Ensure audio_blob is not empty
                $audioData = $request->input('audio_blob');
                $audioData = preg_replace('/^data:audio\/\w+;base64,/', '', $audioData);
                $audioData = base64_decode($audioData);
    
                if ($audioData === false) {
                    return response()->json(['error' => 'Invalid audio data'], 400);
                }
    
                $tmpFilePath = tempnam(sys_get_temp_dir(), 'audio_');
                file_put_contents($tmpFilePath, $audioData);
    
                $file = new \Illuminate\Http\UploadedFile(
                    $tmpFilePath,
                    'comment_audio_' . time() . '.mp3',
                    'audio/mpeg',
                    null,
                    true
                );
    
                $audioFilePath = ImageHelper::file_upload($file, 'comment_audio');
            }
    
            $comment = ForumPostComment::create([
                'forum_post_id' => $request->input('forum_post_id'),
                'comment' => $request->input('comment'),
                'parent_forum_post_comment' => $request->input('parent_forum_post_comment', 0),
                'created_by' => auth()->id(),
                'client_id' => auth()->user()->client_id ?? 1,
                'is_active' => 'y',
                'audio_blob' => $audioFilePath ?: null, // Store null only if an audio file is not uploaded
            ]);
            
           
            $totalComments = ForumPostComment::where('forum_post_id', $request->input('forum_post_id'))->count();
            ForumPost::where('forum_post_id', $request->input('forum_post_id'))->update(['total_command' => $totalComments]);
    
            ActivityLog::create_activity_log('create', 'comment', $comment->id);
    
            DB::commit();
    
            return redirect()->back()->with('success', 'Comment added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error storing comment: ' . $e->getMessage());
            return response()->json(['error' => 'Something went wrong.'], 500);
        }
    }

    
    public function likePost(Request $request)
    {
        $request->validate([
            'forum_post_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            $forumPostId = $request->forum_post_id;
            $userId = Auth::id();
            $clientId = Auth::user()->client_id;
            $currentUser = Auth::user();

            $existingLike = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                ->where('created_by', $userId)
                ->first();

            if ($existingLike) {
                $existingLike->delete();
                $userHasLiked = false;
            } else {
                ForumPostCommentLikeDetails::create([
                    'forum_post_id' => $forumPostId,
                    'created_by' => $userId,
                    'client_id' => $clientId,
                    'is_like' => 'y',
                    'is_dislike' => 'n',
                    'is_active' => 'y'
                ]);

                ActivityLog::create_activity_log('like', 'post');
                $userHasLiked = true;
            }

            $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                ->where('is_like', 'y')
                ->count();

            ForumPost::where('forum_post_id', $forumPostId)->update(['total_like' => $totalLikes]);

            DB::commit();

            $responseData = [
                'success' => true,
                'total_likes' => $totalLikes,
                'liked' => !$existingLike,
                'user_has_liked' => $userHasLiked,
                'redirect_url' => route('discussion_forum.index')
            ];

            if (!$existingLike) {
            
                $otherLikesCount = $totalLikes - 1;
                $responseData['liked_users_text'] = $currentUser->full_name;
                $responseData['liker_image'] = ImageHelper::file_get_path('profile_img/'.$currentUser->user_img);
                $responseData['liker_name'] = $currentUser->full_name;
                if ($otherLikesCount > 0) {
                    $responseData['liked_users_text'] .= " & {$otherLikesCount} others liked";
                }
            } else {
                
                if ($totalLikes > 0) {
                    $latestLiker = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                        ->where('is_like', 'y')
                        ->join('users', 'adm_forum_post_comment_like_details.created_by', '=', 'users.id')
                        ->select('users.*')
                        ->orderBy('adm_forum_post_comment_like_details.created_at', 'desc')
                        ->first();

                    $otherLikesCount = $totalLikes - 1;
                    $responseData['liked_users_text'] = $latestLiker->full_name;
                    $responseData['liker_image'] = ImageHelper::file_get_path('profile_img/'.$latestLiker->user_img) ;
                    $responseData['liker_name'] = $latestLiker->full_name;
                    if ($otherLikesCount > 0) {
                        $responseData['liked_users_text'] .= " & {$otherLikesCount} others liked";
                    }
                } else {
                    $responseData['liked_users_text'] = 'Be the first to like this post';
                    $responseData['liker_image'] = null;
                    $responseData['liker_name'] = '';
                }
            }

            return response()->json($responseData);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error in likePost: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function likePostCommentPage(Request $request)
    {
        $request->validate([
            'forum_post_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            $forumPostId = $request->forum_post_id;
            $userId = Auth::id();
            $clientId = Auth::user()->client_id;
            $currentUser = Auth::user();

            $existingLike = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                ->where('created_by', $userId)
                ->first();

            if ($existingLike) {
                $existingLike->delete();
                $userHasLiked = false;
            } else {
                ForumPostCommentLikeDetails::create([
                    'forum_post_id' => $forumPostId,
                    'created_by' => $userId,
                    'client_id' => $clientId,
                    'is_like' => 'y',
                    'is_dislike' => 'n',
                    'is_active' => 'y'
                ]);

                ActivityLog::create_activity_log('like', 'post');
                $userHasLiked = true;
            }

            $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                ->where('is_like', 'y')
                ->count();

            ForumPost::where('forum_post_id', $forumPostId)->update(['total_like' => $totalLikes]);

            DB::commit();

            $responseData = [
                'success' => true,
                'total_likes' => $totalLikes,
                'liked' => !$existingLike,
                'user_has_liked' => $userHasLiked
                // 'redirect_url' => route('discussion_forum.commentpage')
            ];

            if (!$existingLike) {
            
                $otherLikesCount = $totalLikes - 1;
                $responseData['liked_users_text'] = $currentUser->full_name;
                $responseData['liker_image'] = ImageHelper::file_get_path('profile_img/'.$currentUser->user_img);
                $responseData['liker_name'] = $currentUser->full_name;
                if ($otherLikesCount > 0) {
                    $responseData['liked_users_text'] .= " & {$otherLikesCount} others liked";
                }
            } else {
                
                if ($totalLikes > 0) {
                    $latestLiker = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                        ->where('is_like', 'y')
                        ->join('users', 'adm_forum_post_comment_like_details.created_by', '=', 'users.id')
                        ->select('users.*')
                        ->orderBy('adm_forum_post_comment_like_details.created_at', 'desc')
                        ->first();

                    $otherLikesCount = $totalLikes - 1;
                    $responseData['liked_users_text'] = $latestLiker->full_name;
                    $responseData['liker_image'] = ImageHelper::file_get_path('profile_img/'.$latestLiker->user_img);
                    $responseData['liker_name'] = $latestLiker->full_name;
                    if ($otherLikesCount > 0) {
                        $responseData['liked_users_text'] .= " & {$otherLikesCount} others liked";
                    }
                } else {
                    $responseData['liked_users_text'] = 'Be the first to like this post';
                    $responseData['liker_image'] = null;
                    $responseData['liker_name'] = '';
                }
            }

            return response()->json($responseData);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error in likePost: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    public function followPost(Request $request)
    {
        $request->validate([
            'forum_post_id' => 'required',
        ]);
    
        try {
            DB::beginTransaction();
    
            $forumPostId = $request->forum_post_id;
            $userId = Auth::id();
            $clientId = Auth::user()->client_id;
            $currentUser = Auth::user();
    
            $existingFollow = ForumPostFollowDetails::where('forum_post_id', $forumPostId)
                ->where('created_by', $userId)
                ->first();
    
            if ($existingFollow) {
                $existingFollow->delete();
                $userHasFollowed = false;
            } else {
                ForumPostFollowDetails::create([
                    'forum_post_id' => $forumPostId,
                    'created_by' => $userId,
                    'client_id' => $clientId,
                    'is_follow' => 'y',
                    'is_unfollow' => 'n',
                    'is_active' => 'y'
                ]);
    
                ActivityLog::create_activity_log('follow', 'post');
                $userHasFollowed = true;
            }
    
            $responseData = [
                'success' => true,
                'followed' => !$existingFollow,
                'user_has_followed' => $userHasFollowed,
                'redirect_url' => route('discussion_forum.index')
            ];
    
            if ($userHasFollowed) {
                $responseData['followed_users_text'] = $currentUser->full_name;
                $responseData['follower_image'] = $currentUser->user_img;
                $responseData['follower_name'] = $currentUser->full_name;
            } else {
                $latestFollower = ForumPostFollowDetails::where('forum_post_id', $forumPostId)
                    ->join('users', 'adm_forum_post_follow_details.created_by', '=', 'users.id')
                    ->select('users.*')
                    ->orderBy('adm_forum_post_follow_details.created_at', 'desc')
                    ->first();
    
                if ($latestFollower) {
                    $responseData['followed_users_text'] = $latestFollower->full_name;
                    $responseData['follower_image'] = $latestFollower->user_img;
                    $responseData['follower_name'] = $latestFollower->full_name;
                } else {
                    $responseData['followed_users_text'] = 'Be the first to follow this post';
                    $responseData['follower_image'] = null;
                    $responseData['follower_name'] = '';
                }
            }
    
            DB::commit();
            return response()->json($responseData);
    
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error in followPost: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    


    public function deletePost(Request $request)
    {
        $request->validate([
            'forum_post_id' => 'required',
        ]);

        try {
            $forumPostId = $request->forum_post_id;
            DB::beginTransaction();

            ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)->delete();

            ForumPostComment::where('forum_post_id', $forumPostId)->delete();
            ForumHead::where('forum_post_id', $forumPostId)->delete();

            $forumPost = ForumPost::findOrFail($forumPostId);
            $forumPost->delete();

            ActivityLog::create_activity_log('delete', 'Discussion Forum Post', $forumPostId);

            DB::commit();

            return response()->json(['success' => trans('flash.Deleted',['module'=>__('Discussion')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=> $forumPost->name])]);            
           
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error deleting post: ' . $e->getMessage()]);
        }
    }
    public function likeComment(Request $request)
    {
        $request->validate([
            'forum_post_comment_id' => 'required|integer'
        ]);

        try {
            DB::beginTransaction();

            $commentId = $request->forum_post_comment_id;
            $userId = Auth::id();
            $clientId = Auth::user()->client_id;

            $comment = ForumPostComment::where('forum_post_comment_id', $commentId)
                ->where('client_id', $clientId)
                ->where('is_active', 'y')
                ->first();

            if (!$comment) {
                DB::rollBack();
                return response()->json(['error' => 'Comment not found'], 404);
            }

            $existingLike = ForumPostCommentLikeDetails::where([
                'forum_post_comment_id' => $commentId,
                'created_by' => $userId,
                'client_id' => $clientId
            ])->first();

            if ($existingLike) {
               
                $existingLike->delete();
                $comment->decrement('number_like');

                DB::commit(); 

                return response()->json(['status' => 'unliked', 'likes' => $comment->number_like]);
            }

            ForumPostCommentLikeDetails::create([
                'forum_post_comment_id' => $commentId,
                'forum_post_id' => $comment->forum_post_id,
                'created_by' => $userId,
                'is_like' => 1,
                'client_id' => $clientId,
                'is_active' => 'y'
            ]);

            $comment->increment('number_like');

            ActivityLog::create_activity_log('like', 'comment');

            DB::commit(); 

            return response()->json(['status' => 'liked', 'likes' => $comment->number_like]);

        } catch (\Exception $e) {
            DB::rollBack(); 

            \Log::error('Error liking comment: ' . $e->getMessage());

            return response()->json(['error' => 'Error liking comment: ' . $e->getMessage()], 500);
        }
    }

    public function deleteComment(Request $request)
    {
        $request->validate([
            'forum_post_comment_id' => 'required',
        ]);

        try {
            $forumCommentId = $request->forum_post_comment_id;
            DB::beginTransaction();

            function getAllChildComments($parentId) {
                $childComments = ForumPostComment::where('parent_forum_post_comment', $parentId)->pluck('forum_post_comment_id');
                foreach ($childComments as $childId) {
                    $childComments = $childComments->merge(getAllChildComments($childId));
                }
                return $childComments;
            }

            $allChildComments = getAllChildComments($forumCommentId);

            $forumPostId = ForumPostComment::where('forum_post_comment_id', $forumCommentId)->value('forum_post_id');

            ForumPostCommentLikeDetails::whereIn('forum_post_comment_id', $allChildComments->push($forumCommentId))->delete();

            ForumPostComment::whereIn('forum_post_comment_id', $allChildComments)->delete();

            ForumPostComment::where('forum_post_comment_id', $forumCommentId)->delete();

            $totalComments = ForumPostComment::where('forum_post_id', $forumPostId)->count();
            ForumPost::where('forum_post_id', $forumPostId)->update(['total_command' => $totalComments]);

            ActivityLog::create_activity_log('delete', 'Discussion Forum Comment', $forumCommentId);

            DB::commit();
            

            return response()->json(['success' => trans('flash.Deleted',['module'=>__('Comment')]), 'success_details' => trans('flash.DeletedSuccessfully', ['title'=>'comment'])]);            

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error deleting comment: ' . $e->getMessage()]);
        }
    }
}