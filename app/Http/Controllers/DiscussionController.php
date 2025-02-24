<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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
use App\CommonModel;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;


class DiscussionController extends Controller
{
   
    // public function index(Request $request)
    // {
    //     $userId = Auth::id();
        
    //     $this->data['discussions'] = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name')
    //         ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
    //         ->where('adm_forum_post.client_id', '=', Auth::user()->client_id)
    //         ->orderBy('adm_forum_post.created_at', 'desc')
    //         ->get()
    //         ->map(function ($discussion) use ($userId) {
    //             // Check if current user has liked the post
    //             $userLike = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
    //                 ->where('created_by', $userId)
    //                 ->where('is_like', 'y')
    //                 ->first();
    
    //             // Count total likes
    //             $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
    //                 ->where('is_like', 'y')
    //                 ->count();
    
    //             // Format liked users text and get profile image
    //             $likedUsersText = '';
    //             $likerImage = null;
    //             $likerName = '';
    
    //             if ($totalLikes > 0) {
    //                 if ($userLike) {
    //                     // User has liked - show their name and image
    //                     $currentUser = Auth::user();
    //                     $otherLikesCount = $totalLikes - 1;
    //                     $likedUsersText = $currentUser->full_name;
    //                     $likerImage = $currentUser->user_img ?? null;
    //                     $likerName = $currentUser->full_name;
    //                     if ($otherLikesCount > 0) {
    //                         $likedUsersText .= " & {$otherLikesCount} others";
    //                     }
    //                 } else {
    //                     // User hasn't liked - show the latest liker
    //                     $latestLiker = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
    //                         ->where('is_like', 'y')
    //                         ->join('users', 'adm_forum_post_comment_like_details.created_by', '=', 'users.id')
    //                         ->select('users.*')
    //                         ->orderBy('adm_forum_post_comment_like_details.created_at', 'desc')
    //                         ->first();
                            
    //                     $otherLikesCount = $totalLikes - 1;
    //                     $likedUsersText = $latestLiker->full_name;
    //                     $likerImage = $latestLiker->user_img ?? null;
    //                     $likerName = $latestLiker->full_name;
    //                     if ($otherLikesCount > 0) {
    //                         $likedUsersText .= " & {$otherLikesCount} others";
    //                     }
    //                 }
    //             } else {
    //                 $likedUsersText = 'Be the first to like this post';
    //             }
    
    //             $discussion->likedUsersText = $likedUsersText;
    //             $discussion->likerImage = $likerImage;
    //             $discussion->likerName = $likerName;
    //             $discussion->totalLikes = $totalLikes;
    //             $discussion->hasLiked = !is_null($userLike);
    
    //             return $discussion;
    //         });
    
    //     if ($request->ajax()) {
    //         return response()->json([
    //             'discussions' => $this->data['discussions']
    //         ]);
    //     }
    
    //     return view(theme_admin . '.discussion_forum.index', $this->data);
    // }
    public function index(Request $request)
    {
        $userId = Auth::id();
        $clientId = Auth::user()->client_id;

        // Determine filter type
        $filter = $request->input('filter', 'All'); // Default is 'All'

        // Base query
        $query = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->where('adm_forum_post.client_id', $clientId)
            ->orderBy('adm_forum_post.created_at', 'desc');

        // Apply filter
        if ($filter === 'By You') {
            $query->where('adm_forum_post.created_by', $userId);
        }

        // Fetch discussions
        $discussions = $query->get()->map(function ($discussion) use ($userId) {
            // Check if the current user has liked the post
            $userLike = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
                ->where('created_by', $userId)
                ->where('is_like', 'y')
                ->first();

            // Count total likes
            $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
                ->where('is_like', 'y')
                ->count();

            // Format liked users text and get profile image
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
                        $likedUsersText .= " & {$otherLikesCount} others";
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
                        $likedUsersText .= " & {$otherLikesCount} others";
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

            return $discussion;
        });

        return view(theme_admin . '.discussion_forum.index', [
            'discussions' => $discussions,
            'selectedFilter' => $filter,
        ]);
    }

    public function commentpage(Request $request, $id)
    {
        $discussion = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->where('adm_forum_post.forum_post_id', $id)
            ->first();

        if (!$discussion) {
            return redirect()->route('discussion_forum.index')->with('error', 'Discussion not found');
        }

        $allDiscussions = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->where('adm_forum_post.client_id','=',Auth::user()->client_id)
            ->get();
        // Count total likes
        $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $discussion->forum_post_id)
        ->where('is_like', 'y')
        ->count();

        $likedUsersText = '';
        $likerImage = null;
        $likerName = '';

        if ($totalLikes > 0) {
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
            $likedUsersText .= " & {$otherLikesCount} others";
        }
        } else {
        $likedUsersText = 'Be the first to like this post';
        }

        $discussion->likedUsersText = $likedUsersText;
        $discussion->likerImage = $likerImage;
        $discussion->likerName = $likerName;
        $discussion->totalLikes = $totalLikes;

        // dd($allDiscussions);
        // Fetch comments similar to `showPostForm`
        $comments = ForumPostComment::getHierarchyOfForumComments(Auth::user()->client_id, $id);

        $comments = collect($comments)->map(function ($comment) use ($id) {
            $comment = (array) $comment; 

            $comment['forum_post_id'] = $id;
            $comment['number_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_like') ?? 0;
            $comment['number_dis_like'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('number_dis_like') ?? 0;
            $comment['audio_blob'] = ForumPostComment::where('forum_post_comment_id', $comment['forum_post_comment_id'])->value('audio_blob') ?? null;

            return (object) $comment; 
        });

        $this->data['discussion'] = $discussion;
        $this->data['comments'] = $comments; // Pass comments to view

        return view(theme_admin . '.discussion_forum.comment_reply', $this->data);
    }

    public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'description' => 'required',
            ]);
    
            DB::beginTransaction(); 
    
            try {
                $insertId = ForumPost::insertGetId([
                    'name' => $request->name,
                    'description' => $request->description,
                    'created_by' => Auth::id(),
                    'client_id' => Auth::user()->client_id
                ]);
    
                ActivityLog::create_activity_log('create', 'discussion forum', $insertId);
    
                DB::commit(); 
    
                return redirect()
                    ->route('discussion_forum.index')
                    ->with('success', 'Discussion posted successfully!');

                // return \Response::json([
                //     'status' => 'true',
                //     'redirect_url' => route('discussion_forum.index'),
                //     'success' => trans('flash.Added', ['module' => __('adminstaticword.Discussion')]),
                //     'success_details' => trans('flash.AddedSuccessfully', ['title' => $request->name])
                // ]);
    
            } catch (\Exception $e) {
                DB::rollBack();
    
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Error creating discussion: ' . $e->getMessage());
            }
        }
    
        return view(theme_admin . '.discussion_forum.create_post');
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
        // Get the comment with both text and audio data
        $comment = ForumPostComment::find($commentId);
    
        if (!$discussion) {
            return response()->json(['error' => 'Forum post not found.'], 404);
        }
    
        // Get the audio file URL if it exists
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
  

    // public function edit(Request $request, $id)
    // {
    //     try {
           
    //         $this->data['discussion'] = ForumPost::where('client_id', Auth::user()->client_id)
    //             ->findOrFail($id);

    //         if ($request->isMethod('post')) {
    //             $request->validate([
    //                 'name' => 'required',
    //                 'description' => 'required',
    //             ]);

    //             DB::beginTransaction(); 

    //             $this->data['discussion']->update([
    //                 'name' => $request->name,
    //                 'description' => $request->description,
    //             ]);

    //             ActivityLog::create_activity_log('update', 'discussion forum', $id);

    //             DB::commit();

    //             return redirect()
    //                 ->route('discussion_forum.index')
    //                 ->with('success', 'Discussion updated successfully!');
    //         }

    //         $formHtml = view(theme_admin.'.discussion_forum.edit', $this->data)->render();
    //         return \Response::json([
    //             'html' => $formHtml, 
    //             'action' => route('discussion_forum.index')
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack(); 

    //         \Log::error('Error updating discussion: ' . $e->getMessage());

    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->with('error', 'Error updating discussion: ' . $e->getMessage());
    //     }
    //     return view(theme_admin . '.discussion_forum.edit',$id);

    // }

    public function edit(Request $request, $id)
    {

        // dd($id);
        
        $this->data['discussion'] = ForumPost::where('client_id', Auth::user()->client_id)
            ->where('forum_post_id', $id)
            ->firstOrFail();

            // dd($this->data['discussion']);


        if ($request->isMethod('post')) {
            try {
                // Update the existing discussion
                $this->data['discussion']->update([
                    'name' => $request->name,
                    'description' => $request->description,
                    'updated_by' => Auth::id(),
                ]);

                ActivityLog::create_activity_log('update', 'discussion forum', $id);

                DB::commit();

                return redirect()
                    ->route('discussion_forum.index')
                    ->with('success', 'Discussion updated successfully!');

            } catch (\Exception $e) {
                DB::rollBack();

                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Error updating discussion: ' . $e->getMessage());
            }
        }

        return view(theme_admin . '.discussion_forum.edit', $this->data);
    }
    public function editComment(Request $request, $id)
    {
        $this->data['comment'] = ForumPostComment::where('client_id', Auth::user()->client_id)
            ->where('forum_post_comment_id', $id)
            ->firstOrFail();

        if ($request->isMethod('post')) {
            DB::beginTransaction();
            try {
                $audioFileName = $this->data['comment']->audio_blob;

                // Handle audio deletion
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
                
                // Handle new recording
                if ($request->filled('audio_blob')) {
                    // Delete old audio file if exists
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

                    // Save new audio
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
    // public function editComment(Request $request, $id)
    // {
    //     try {
            
    //         $this->data['comment'] = ForumPostComment::where('client_id', Auth::user()->client_id)
    //             ->findOrFail($id);
    
    //         if ($request->isMethod('post')) {
    //             $request->validate([
    //                 'comment' => 'required',
    //             ]);
    
    //             DB::beginTransaction(); 
    
    //             $this->data['comment']->update([
    //                 'comment' => $request->comment,
    //             ]);
    
    //             ActivityLog::create_activity_log('update', 'comment', $id);
    
    //             DB::commit(); 
    
    //             return redirect()
    //                 ->route('discussion_forum.post_comment', ['id' => $this->data['comment']->forum_post_id])
    //                 ->with('success', 'Comment updated successfully!');
    //         }
    
    //         // $formHtml = view(theme_admin.'.discussion_forum.editComment', $this->data)->render();
    //         return \Response::json([
    //             'html' => $formHtml, 
    //             'action' => route('discussion_forum.editComment', $id)
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    
    //         \Log::error('Error updating comment: ' . $e->getMessage());
    
    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->with('error', 'Error updating comment: ' . $e->getMessage());
    //     }
    // }
 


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


    // public function storeComment(Request $request)
    // {
    //     $request->validate([
    //         'comment' => 'required',
    //         'forum_post_id' => 'required|integer',
    //         'parent_forum_post_comment' => 'nullable|integer'
    //     ]);

    //     try {
    //         DB::beginTransaction();

    //         $forumPostId = $request->forum_post_id;
    //         $userId = Auth::id();
    //         $clientId = Auth::user()->client_id;

    //         $comment = ForumPostComment::create([
    //             'forum_post_id' => $forumPostId,
    //             'comment' => $request->comment,
    //             'parent_forum_post_comment' => $request->parent_forum_post_comment ?? 0, 
    //             'created_by' => $userId,
    //             'client_id' => $clientId,
    //             'is_active' => 'y'
    //         ]);

    //         $totalComments = ForumPostComment::where('forum_post_id', $forumPostId)->count();
    //         ForumPost::where('forum_post_id', $forumPostId)->update(['total_command' => $totalComments]);

    //         ActivityLog::create_activity_log('create', 'comment', $comment->id);

    //         DB::commit(); 

    //         return redirect()->back()->with('success', 'Comment added successfully!');
    //     } catch (\Exception $e) {
    //         DB::rollBack(); 

    //         \Log::error('Error adding comment: ' . $e->getMessage());

    //         return redirect()->back()->with('error', 'Error adding comment: ' . $e->getMessage());
    //     }
    // }
    public function storeComment(Request $request)
    {
        $request->validate([
            'forum_post_id' => 'required|integer',
            'comment' => 'nullable|string',
            'audio_blob' => 'nullable|string',
        ]);
    
        if (!$request->filled('comment') && !$request->filled('audio_blob')) {
            return response()->json(['error' => 'Either a comment or an audio file is required.'], 400);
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

    // public function likePost(Request $request)
    // {
    //     $request->validate([
    //         'forum_post_id' => 'required|integer',
    //     ]);
    
    //     try {
    //         DB::beginTransaction(); 
    
    //         $forumPostId = $request->forum_post_id;
    //         $userId = Auth::id();
    //         $clientId = Auth::user()->client_id;
    
           
    //         $existingLike = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
    //             ->where('created_by', $userId)
    //             ->first();
    
    //         if ($existingLike) {
               
    //             $existingLike->delete();
    //         } else {
              
    //             ForumPostCommentLikeDetails::create([
    //                 'forum_post_id' => $forumPostId,
    //                 'created_by' => $userId,
    //                 'client_id' => $clientId,
    //                 'is_like' => 'y',
    //                 'is_dislike' => 'n',
    //                 'is_active' => 'y'
    //             ]);
    
             
    //             ActivityLog::create_activity_log('like', 'post');
    //         }
    
    //         $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
    //             ->where('is_like', 'y')
    //             ->count();
    
    //         ForumPost::where('forum_post_id', $forumPostId)->update(['total_like' => $totalLikes]);
    
    //         DB::commit(); 
    
    //         return response()->json(['success' => true, 'total_likes' => $totalLikes, 'liked' => !$existingLike]);
    //     } catch (\Exception $e) {
    //         DB::rollBack(); 
    
    //         \Log::error('Error in likePost: ' . $e->getMessage());
    
    //         return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    //     }
    // }
    // Controller method
    // Controller method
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
            }

            $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                ->where('is_like', 'y')
                ->count();

            ForumPost::where('forum_post_id', $forumPostId)->update(['total_like' => $totalLikes]);

            DB::commit();

            // Prepare response data
            $responseData = [
                'success' => true,
                'total_likes' => $totalLikes,
                'liked' => !$existingLike,
                'redirect_url' => route('discussion_forum.index')
            ];

            if (!$existingLike) {
                // User just liked the post
                $otherLikesCount = $totalLikes - 1;
                $responseData['liked_users_text'] = $currentUser->full_name;
                $responseData['liker_image'] = $currentUser->user_img;
                $responseData['liker_name'] = $currentUser->full_name;
                if ($otherLikesCount > 0) {
                    $responseData['liked_users_text'] .= " & {$otherLikesCount} others";
                }
            } else {
                // User just unliked
                if ($totalLikes > 0) {
                    $latestLiker = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                        ->where('is_like', 'y')
                        ->join('users', 'adm_forum_post_comment_like_details.created_by', '=', 'users.id')
                        ->select('users.*')
                        ->orderBy('adm_forum_post_comment_like_details.created_at', 'desc')
                        ->first();

                    $otherLikesCount = $totalLikes - 1;
                    $responseData['liked_users_text'] = $latestLiker->full_name;
                    $responseData['liker_image'] = $latestLiker->user_img;
                    $responseData['liker_name'] = $latestLiker->full_name;
                    if ($otherLikesCount > 0) {
                        $responseData['liked_users_text'] .= " & {$otherLikesCount} others";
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

            $forumPost = ForumPost::findOrFail($forumPostId);
            $forumPost->delete();

            ActivityLog::create_activity_log('delete', 'discussion forum');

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
            DB::commit();

            ActivityLog::create_activity_log('delete', 'comment');

            return response()->json(['success' => trans('flash.Deleted',['module'=>__('Comment')]), 'success_details' => trans('flash.DeletedSuccessfully')]);            

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error deleting comment: ' . $e->getMessage()]);
        }
    }


}


