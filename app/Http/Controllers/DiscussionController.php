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
use App\CommonModel;
use App\Models\UniversityProgramCourseSemesterModel;

class DiscussionController extends Controller
{
    /**
     * Show the discussion forum page.
     */
    public function index(Request $request)
    {
        $this->data['activeTab'] = $request->input('tab', 'tab2');
    
        // Fetch discussions
        $this->data['discussions'] = ForumPost::orderBy('created_at', 'desc')->get();
    
        if ($request->ajax()) {
            return response()->json([
                'tab' => $this->data['activeTab'],
                'discussions' => $this->data['discussions']
            ]);
        }
    
        return view(theme_admin . '.discussion_forum.index', $this->data);
    }
    
    // public function showPostForm($id)
    // {
    //     $discussion = ForumPost::findOrFail($id);
    //     return view(theme_admin . '.discussion_forum.post_comment', compact('discussion'));
    // }
    public function showPostForm($id)
    {
        $this->data['discussion'] = ForumPost::findOrFail($id);

        // Fetch comments manually and sort by latest first
        // $this->data['comments'] = ForumPostComment::where('forum_post_id', $id)
        //     ->orderBy('created_at', 'desc')
        //     ->get();

        return view(theme_admin . '.discussion_forum.post_comment', $this->data);
    }

    public function create(Request $request)
    {
        
        if ($request->isMethod('post')) {
           
            $request->validate([
                'name' => 'required',
                'description' => 'required',
            ]);
    
            try {
               
                ForumPost::create([
                    'name' => $request->name,
                    'description' => $request->description,
                    'created_by' => Auth::id(),
                    'client_id' => Auth::user()->client_id 
                ]);
    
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
    
        // If GET request or if validation fails, show the form
        return view(theme_admin . '.discussion_forum.index');
    }
    public function replyComment(Request $request){
        // Fetch the forum post to pass to the view
        $this->data['discussion'] = ForumPost::find($request->forum_post_id);
            
           
        $formHtml = view(theme_admin.'.discussion_forum.comment', $this->data)->render();
        return \Response::json(['html'=>$formHtml]);
    }
    public function storeComment(Request $request)
    {
        if ($request->isMethod('post')) {
            // Validate the comment input
            $request->validate([
                'comment' => 'required',
                'forum_post_id' => 'required'
            ]);
            
            try {
                // First check if the forum post exists and is active
                $forumPost = ForumPost::where('forum_post_id', $request->forum_post_id)
                    ->where('is_active', 'y')
                    ->first();
                    
                if (!$forumPost) {
                    return redirect()->back()->with('error', 'Forum post not found or inactive.');
                }
                
                // Check if the user has access to this client's forum post
                if ($forumPost->client_id != Auth::user()->client_id) {
                    return redirect()->back()->with('error', 'You do not have permission to comment on this post.');
                }
                
                // Create the comment
                ForumPostComment::create([
                    'forum_post_id' => $forumPost->forum_post_id, // Use the verified forum_post_id
                    'comment' => $request->comment,
                    'created_by' => Auth::id(),
                    'client_id' => Auth::user()->client_id,
                    'is_active' => 'y'
                ]);
        
                return redirect()->back()->with('success', 'Comment added successfully!');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Error saving comment: ' . $e->getMessage());
            }
        } 
    }
    
    



    public function reply(Request $request)
    {
        $html = view(theme_admin . '.discussion_forum.reply')->render();
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }
    public function rename_title(Request $request)
	{
		
        $formHtml = view(theme_admin.'.discussion_forum.rename')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('discussion_forum.index')]);
    }

}


