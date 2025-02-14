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
use Illuminate\Support\Facades\Http;

class DiscussionController extends Controller
{
   
    public function index(Request $request)
    {
        $this->data['activeTab'] = $request->input('tab', 'tab2');
    
        $this->data['discussions'] = ForumPost::select('adm_forum_post.*', 'users.full_name as created_by_name')
            ->join('users', 'users.id', '=', 'adm_forum_post.created_by')
            ->where('adm_forum_post.client_id', '=', Auth::user()->client_id)
            ->orderBy('adm_forum_post.created_at', 'desc')
            ->get();   
         
        if ($request->ajax()) {
            return response()->json([
                'tab' => $this->data['activeTab'],
                'discussions' => $this->data['discussions']
            ]);
        }
    
        return view(theme_admin . '.discussion_forum.index', $this->data);
    }

    // public function create(Request $request)
    // {
        
    //     if ($request->isMethod('post')) {
           
    //         $request->validate([
    //             'name' => 'required',
    //             'description' => 'required',
    //         ]);
    
    //         try {
               
    //             ForumPost::create([
    //                 'name' => $request->name,
    //                 'description' => $request->description,
    //                 'created_by' => Auth::id(),
    //                 'client_id' => Auth::user()->client_id 
    //             ]);
    
    //             return redirect()
    //                 ->route('discussion_forum.index')
    //                 ->with('success', 'Discussion posted successfully!');
    
    //         } catch (\Exception $e) {
    //             return redirect()
    //                 ->back()
    //                 ->withInput()
    //                 ->with('error', 'Error creating discussion: ' . $e->getMessage());
    //         }
    //     }
    
    //     return view(theme_admin . '.discussion_forum.index');
    // }
    public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'description' => 'required',
            ]);

            try {
                $post = ForumPost::create([
                    'name' => $request->name,
                    'description' => $request->description,
                    'created_by' => Auth::id(),
                    'client_id' => Auth::user()->client_id
                ]);

             
                $this->create_activity_log('create', 'discussion forum');

                return redirect()
                    ->route('discussion_forum.index')
                    ->with('success', 'Discussion posted successfully!');

            } catch (\Exception $e) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Error creating discussion: ' . $e->getMessage());
            }
        }

        return view(theme_admin . '.discussion_forum.index');
    }


    private function getPublicIp()
    {
        try {
           
            $services = [
                'https://api.ipify.org?format=json',
                
            ];

            foreach ($services as $service) {
                $response = Http::timeout(5)->get($service);
                
                if ($response->successful()) {
                    if (str_contains($service, 'ipify.org')) {
                        $data = $response->json();
                        return $data['ip'];
                    } elseif (str_contains($service, 'ip.sb')) {
                        return trim($response->body());
                    } elseif (str_contains($service, 'myip.com')) {
                        $data = $response->json();
                        return $data['ip'];
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('IP detection failed: ' . $e->getMessage());
        }

        return request()->ip();
    }

    private function create_activity_log($action, $category)
    {
        $request = request();
        
       
        //$ip = $this->getPublicIp();
        $ip = $request->ip();
        $userAgent = $request->header('User-Agent');

        
        $location = 'Unknown';
        try {
            $response = Http::get("http://ip-api.com/json/{$ip}");
            if ($response->successful()) {
                $data = $response->json();
                if ($data['status'] === 'success') {
                    $location = $data['city'] . ', ' . $data['country'];
                }
            }
        } catch (\Exception $e) {
            \Log::error('Location detection failed: ' . $e->getMessage());
        }

        ActivityLog::create([
            'action_taken' => $action,
            'category' => $category,
            'ip_address' => $ip,
            'location' => $location,
            'user_agent' => $userAgent,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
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
            ->findOrFail($id);

        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'description' => 'required',
            ]);

            try {
                $this->data['discussion']->update([
                    'name' => $request->name,
                    'description' => $request->description,
                ]);

                $this->create_activity_log('update', 'discussion forum');

                return redirect()
                    ->route('discussion_forum.index')
                    ->with('success', 'Discussion updated successfully!');
            } catch (\Exception $e) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Error updating discussion: ' . $e->getMessage());
            }
        }

        $formHtml = view(theme_admin.'.discussion_forum.edit', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('discussion_forum.edit',$id)]);
    }

    public function editComment(Request $request, $id)
    {
        $this->data['comment'] = ForumPostComment::where('client_id', Auth::user()->client_id)
            ->findOrFail($id);

        if ($request->isMethod('post')) {
            $request->validate([
                'comment' => 'required',
            ]);

            try {
                $this->data['comment']->update([
                    'comment' => $request->comment,
                  
                ]);

                $this->create_activity_log('update', 'comment');

                return redirect()
                    ->route('discussion_forum.post_comment', ['id' => $this->data['comment']->forum_post_id])
                    ->with('success', 'Comment updated successfully!');
            } catch (\Exception $e) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Error updating discussion: ' . $e->getMessage());
            }
        }

        $formHtml = view(theme_admin.'.discussion_forum.editComment', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('discussion_forum.editComment',$id)]);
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

            return (object) $comment; 
        });

        $this->data['comments'] = $comments;

        return view(theme_admin . '.discussion_forum.post_comment', $this->data);
    }


    public function storeComment(Request $request)
    {
        $request->validate([
            'comment' => 'required',
            'forum_post_id' => 'required',
            'parent_forum_post_comment' => 'nullable|integer'
        ]);

        try {
            $forumPostId = $request->forum_post_id;
            $userId = Auth::id();
            $clientId = Auth::user()->client_id;

            ForumPostComment::create([
                'forum_post_id' => $request->forum_post_id,
                'comment' => $request->comment,
                'parent_forum_post_comment' => $request->parent_forum_post_comment ?? 0, // Default to 0 if it's a top-level comment
                'created_by' => Auth::id(),
                'client_id' => Auth::user()->client_id,
                'is_active' => 'y'
            ]);

            $totalComments = ForumPostComment::where('forum_post_id', $forumPostId)
                    ->count();

                ForumPost::where('forum_post_id', $forumPostId)->update(['total_command' => $totalComments]);

            $this->create_activity_log('create', 'comment');

            return redirect()->back()->with('success', 'Comment added successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error adding comment: ' . $e->getMessage());
        }
    }

    public function likePost(Request $request)
    {
        $request->validate([
            'forum_post_id' => 'required',
        ]);

        try {
            $forumPostId = $request->forum_post_id;
            $userId = Auth::id();
            $clientId = Auth::user()->client_id;

            
            $existingLike = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                ->where('created_by', $userId)
                ->first();

            if ($existingLike) {
              
                $existingLike->delete();

               
                $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                    ->where('is_like', 'y')
                    ->count();

                ForumPost::where('forum_post_id', $forumPostId)->update(['total_like' => $totalLikes]);

                return response()->json(['success' => true, 'total_likes' => $totalLikes, 'liked' => false]);
            }

           
            ForumPostCommentLikeDetails::create([
                'forum_post_id' => $forumPostId,
                'created_by' => $userId,
                'client_id' => $clientId,
                'is_like' => 'y',
                'is_dislike' => 'n',
                'is_active' => 'y'
            ]);

        
            $totalLikes = ForumPostCommentLikeDetails::where('forum_post_id', $forumPostId)
                ->where('is_like', 'y')
                ->count();

            ForumPost::where('forum_post_id', $forumPostId)->update(['total_like' => $totalLikes]);

            $this->create_activity_log('like', 'post');

            return response()->json(['success' => true, 'total_likes' => $totalLikes, 'liked' => true]);
        } catch (\Exception $e) {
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

            $this->create_activity_log('delete', 'discussion forum');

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

        $commentId = $request->forum_post_comment_id;
        $userId = auth()->id();
        $clientId = auth()->user()->client_id;

        
        $comment = ForumPostComment::where('forum_post_comment_id', $commentId)
            ->where('client_id', $clientId)
            ->where('is_active', 'y')
            ->first();

        if (!$comment) {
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
        $this->create_activity_log('like', 'comment');

        return response()->json(['status' => 'liked', 'likes' => $comment->number_like]);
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

            $this->create_activity_log('delete', 'comment');

            return response()->json(['success' => trans('flash.Deleted',['module'=>__('Comment')]), 'success_details' => trans('flash.DeletedSuccessfully')]);            

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error deleting comment: ' . $e->getMessage()]);
        }
    }


}


