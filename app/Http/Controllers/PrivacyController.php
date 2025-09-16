<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Gate;

// use App\Terms;
// use App\AcademicGroupModel;
// use App\AcademicStructModel;

// use DataTables;
// use DB;
// use Auth;
// use Validator;
// use App\common\Utils;

// use App\QuestionModel;
// use App\QuestionOptionModel;
// use App\ParagraphContainModel;
// use App\SemesterTypeModel;

class PrivacyController extends Controller
{
	public function privacy_policy()
	{
		$this->data['htmlContent'] = view('privacy_new_content')->render();
		return view('privacy_new', $this->data);
	}
	public function terms_of_use()
	{
		return view('terms_of_use');
	}
	public function about_us()
	{
		return view('about_us');
	}
}
