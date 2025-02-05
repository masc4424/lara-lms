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
use App\CommonModel;
use App\Models\UniversityProgramCourseSemesterModel;

class DiscussionController extends Controller
{
    /**
     * Show the discussion forum page.
     */
    public function index(Request $request)
    {
        $activeTab = $request->input('tab', 'tab2'); // Changed default from null to 'tab2'
        
        if ($request->ajax()) {
            return response()->json([
                'tab' => $activeTab
            ]);
        }
        return view(theme_admin . '.discussion_forum.index', compact('activeTab'));
    }
    public function showPostForm()
    {
        return view(theme_admin . '.discussion_forum.post');
    }
    public function create(Request $request)
	{
		
        $formHtml = view(theme_admin.'.discussion_forum.tag')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('discussion_forum.index')]);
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


