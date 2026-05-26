<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

use App\Helpers\CourseStructureHelper;

use DB;
use Auth;

use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\Models\CourseSurveyHeaderModel;
use App\Models\SurveyExam;
use App\AssignExamStudentModel;
use App\StudentExaminationModel;
use App\CourseStructureContentSessionModel;
use App\CourseStudentPerformanceModel;
use App\MediaTypeModel;
use App\CourseStudentModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use Carbon\Carbon;
use Validator;
use App\Models\ActivityLog;
use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\Models\ExamLessonPlanSchedule;
use App\CourseContentModel;
use App\Models\ScormItems;
use App\Models\ScormTrackingData;
use App\ClientSettingsValueModel;
use App\Helpers\ImageHelper;
use App\Models\StudentCertification;
use App\Models\CourseStudentCertification;
use App\Models\CourseContentImageModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CourseContentController extends Controller
{
  public function content(Request $request, $id)
  {

    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
     
    // $course = Course::find($id);
    $course = Course::select('courses.*', 'elps.start_time', 'elps.end_time')
      ->leftJoin('adm_tran_course_survey_header as chs', 'chs.course_id', 'courses.id')
      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id', 'chs.course_survey_header_id')
      ->where('courses.id', $id)
      ->first();
    // dd($course);
    $section_id = NULL;
    if($course->contain_seperation == 'n' && CourseStudentModel::where('course_id', $id)->where('user_id', $userId)->exists())
    {
      $section_id = CourseStudentModel::where('course_id', $id)->where('user_id', $userId)->first()->section_id;
    }
    $this->data['show_exit_survey'] = false;
    $this->data['days_remaining'] = 0;
    
    if (!empty($course->end_time)) {
        $endDate = Carbon::parse($course->end_time);
        $now = Carbon::now();
        
        if ($now->lt($endDate)) {
            $this->data['show_exit_survey'] = true;
            $this->data['days_remaining'] = $now->diffInDays($endDate);
        }
    }
    $startTime = null;
    if (!empty($course->start_time)) {
        $startTime = Carbon::parse($course->start_time)->timezone(config('app.timezone'))->format('Y-m-d H:i:s');
    }
    $this->data['course_start_time'] = $startTime;

    $courseStudent = CourseStudentModel::where('course_id', $id)->where('user_id', $userId)->first();
    $this->data['certificate'] = null;

    $certificate = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
      ->join('courses as c', 'c.id', '=', 'cs.course_id')
      ->join('adm_tran_marksheet_course_student as mcs', function($join) {
          $join->on('mcs.mst_course_id', '=', 'c.mst_courses_id')
              ->on('mcs.student_id', '=', 'cs.user_id');
      })
      ->where('mcs.marksheet_type', 'f')
      ->where('isc.is_publish', 'y')
      ->where('mcs.client_id', Auth::user()->client_id)
      ->where('mcs.student_id', Auth::user()->id)
      ->first();
      
    if ($certificate) {
      $this->data['certificate'] = $certificate;
    }

    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

    $per_formance = DB::select('call test_student_course_performance_course_without_quiz(' . $id . ',' . $userId . ')');
    $this->data['course_completion_percentage'] = round($per_formance[0]->total_read_performance_percentage ?? 0);

    
    $this->data['row'] = $course;
    $this->data['title'] = __('adminstaticword.Contents');

    //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
    $structures = CourseStructureModel::getCourseStructures('s', $id, $section_id);
    
    //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
    $contents = CourseStructureContentSessionModel::getCourseContents('s', $id, $section_id, $userId);
    
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_hierarchy($id, $course->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), 's', 0);
    //dd($this->data['structure_hierarchy']);
    $templates = CourseTemplateModel::where('course_template_header_id',$this->data['row']->course_template_header_id)->orderBy("parent_course_template_id");
    $this->data['template_names'] = '';
    if($templates->count()>0)
    {
      $template_names = $templates->pluck('name')->toArray();
      $this->data['template_names'] = implode(', ',$template_names);
    }
    $this->data['templates'] = $templates->get();
    $this->data['custom_js'] = 'course_contents.js';
    $this->data['tab_content'] = view(view_student.'.course.tabs.contents', $this->data)->render();
    return view(view_student.'.course.form', $this->data);
  }

  public function content_bkp(Request $request, $id)
  {
    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
    if ($request->ajax()) {

      $course = Course::find($id);
      $section_id = NULL;
      if($course->contain_seperation == 'n')
      {
        if(CourseStudentModel::where('course_id', $id)->where('user_id', $userId)->exists())
        {
          $section_id = CourseStudentModel::where('course_id', $id)->where('user_id', $userId)->first()->section_id;
        }
      }
      $course_template_id = $request->input('template_id');
      $course_structure_id = $request->input('struct_id');

      $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                     ->where('course_template_id', '=' ,$course_template_id)->first();

      $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                            ->where('parent_course_template_id', '=' ,$course_template_id)->first();

      if($template && $template->is_leaf_node == 'y')
      {
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                      ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                      ->leftJoin('adm_tran_course_student_performance',function($join) use($userId) {
                                                        $join->on('adm_tran_course_student_performance.course_structure_content_session_id','adm_tran_course_structure_content_session.course_structure_content_session_id')
                                                        ->where('student_id', $userId);
                                                      })
                                                      ->where('course_structure_id', '=' ,$course_structure_id)
                                                      ->where('term_id', '=', $course->term_id)
                                                      ->where('adm_tran_course_structure_content_session.is_active', '=', 'y');
        if($contents->count() == 0) {
          $html = '<h6 class="text-center">No data found</h6>';
        } else {
          $html  = '';
          $contents = $contents->get([
            'adm_tran_course_structure_content_session.course_structure_content_session_id',
            'adm_mst_media_type.media_type_id',
            'adm_mst_media_type.code',
            'adm_mst_media_type.icon',
            'adm_tran_course_content.media_title',
            'adm_tran_course_content.media_content',
            'adm_tran_course_student_performance.course_student_performance_id'
          ]);
          foreach ($contents as $key => $content) 
          {
            $media_type = MediaTypeModel::where('media_type_id', '=', $content->media_type_id)->first();
            $target = '';
            if($content->code =='quiz' || $content->code =='assignment')
            {
              //$content_route =route("myexams.preprocessing",["slug" => str_slug($content->media_title),"id" => $content->media_content]);
              $content_route = "#";
            }
            else
            {
              if($content->code =='link') $target = 'target="_blank"';
              $content_route = route('student.course.view_content',[$id,$content->course_structure_content_session_id]);
            }
            $html .= '<div class="card accordion-item border">
                          <h2 class="accordion-header d-flex align-items-center">
                            <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                            <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'" '.$target.'>
                            <i class="ti ti-'.$content->icon.' ti-sm me-1"></i>
                            '.$content->media_title.'
                            </a>';


            if($content->code =='quiz' || $content->code =='assignment')
            {

              $exam_status = getexaminationStateForStudent($content->media_content);
              // dd($exam_status);

          

              //$content_route =route("myexams.preprocessing",["slug" => str_slug($content->media_title),"id" => $content->media_content]);

                if($exam_status->exam_scheduled_status == 'yet_to_start'){
                    $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Start Exam</button></form></div>';
                }
                else if($exam_status->exam_scheduled_status == 'resume_exam'){
                    $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Resume Exam</button></form></div>';
                }
                else if($exam_status->exam_scheduled_status == 'expired'){
                    $html .= '<div class="text-md-end w-100 pb-1"><button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-danger">Expired</button></div>';
                }
                else if($exam_status->exam_scheduled_status == 'upcoming'){
                    $html .= '<div class="text-md-end w-100 pb-1"><button type="button" name="processed_examination" class="btn-sm me-1 btn btn-label-info">Upcoming</button></div>';
                }
                else if($exam_status->exam_scheduled_status == 'completed'){
                  $html .= '<div class="d-flex">';
                    if($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c'){


                        if($exam_status->exam_review_by_student=='y')
                        {

                        $html .= '
                          <div class="text-md-end w-100 pb-1"><a href="'.route("myexams.view_exam_paper",$exam_status->assign_exam_student_id).'" class="btn btn-sm me-1 btn-label-success" title="View Solution"><i class="fa fa-id-card-o"></i>View Exam Paper</a></div>';

                        }



                        $html .= '
                        <div class="text-md-end w-100 pb-1"><a href="'.route("myexams.result",$exam_status->assign_exam_student_id).'" class="btn btn-sm me-1 btn-label-success" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a></div>
                        <div class="text-md-end w-px-250 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.reattempt_exam",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Reattempt Exam</button></form></div>';
                    } else {
                        $html .= '
                        <div class="text-md-end w-100 pb-1"><button type="button" class="btn btn-sm me-1 btn-label-warning">Not yet published</button></div>';
                    }
                    $html .= '</div>';
                } else {
                  $html .= '<div class="text-md-end w-100 pb-1"><form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($exam_status->name),"id" => $exam_status->examination_id]).'")">'.csrf_field().'<button type="submit" name="processed_examination" class="btn-sm me-1 btn btn-label-primary">Start Exam</button></form></div>';
                }



              
              //$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" ><i class="ti ti-check"></i></button>';
            }


            if($content->course_student_performance_id) {
              $html .= '<div class="badge p-1 bg-label-success rounded-circle me-3">
                  <i class="ti ti-check ti-md"></i>
                </div>';
            } else {
              $html .= '<div style="margin-right:3.2rem"></div>';
            }              
              $html .= '</h2>
              </div>';
          }
        }
      }
      else
      {



        $child_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                             ->where('parent_course_template_id', '=' ,$parent_template->course_template_id)->first();
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')

        ->where('course_id', '=' ,$course->id)
        ->where('parent_course_structure_id', '=' , $course_structure_id)
        ->where('adm_tran_course_structure.is_active', '=' , 'y');
        if($section_id) {
          $structures = $structures->where('section_id', '=' , $section_id);
        }
        if($structures->count() == 0) {
          $html = '<h6 class="text-center">No data found</h6>';
        } else {
          $html = '';
          $structures = $structures->get();
          foreach ($structures as $key => $structure) 
          {
            $per_formance = DB::select('call test_student_course_performance('.$structure->course_structure_id.','.$userId.')');
            if(!empty($per_formance)) {
              $total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage;
            } else {
              $total_red_performance_percentage = 0;
            }
            // Determine the data-color attribute based on the percentage
            if ($total_red_performance_percentage <= 30) {
              $data_color = 'danger'; // Red
            } elseif ($total_red_performance_percentage <= 75) {
                $data_color = 'warning'; // Yellow
            } else {
                $data_color = 'success'; // Green
            }
            if($total_red_performance_percentage) {
              $html .= '<div class="card accordion-item border">
              <h2 class="accordion-header d-flex align-items-center">
              <i class="ti ti-grip-vertical ti-sm ms-3"></i>
              <button
                type="button"
                class="accordion-button px-2 radio-course-structure collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#collapse'.$structure->course_structure_id.'"
                aria-expanded="true" 
                data-id="courseStructure'.$structure->course_structure_id.'"
                data-course-id="'.$id.'"
                data-template-id="'.$structure->course_template_id.'" 
                data-struct-id="'.$structure->course_structure_id.'" 
                data-structure-name="'.$structure->title.'">
                '.$structure->title.'
              </button>
              <div class="align-items-center d-flex gap-2 px-3">
              <div class="align-items-center gap-2 user-progress w-px-100">
                <h6 class="mb-0">'.round($total_red_performance_percentage).'% done</h6>
              </div>
              <div class="chart-progress" data-color="'.$data_color.'" data-series="'.round($total_red_performance_percentage).'"></div>
              </div>';      

            } else {
              $html .= '<div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                        <button
                          type="button"
                          class="accordion-button px-2 radio-course-structure collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#collapse'.$structure->course_structure_id.'"
                          aria-expanded="true" 
                          data-id="courseStructure'.$structure->course_structure_id.'"
                          data-course-id="'.$id.'"
                          data-template-id="'.$structure->course_template_id.'" 
                          data-struct-id="'.$structure->course_structure_id.'" 
                          data-structure-name="'.$structure->title.'">
                          '.$structure->title.'
                        </button>
                        <div class="align-items-center d-flex gap-2 px-3">
                        
                      </div>';
            }
            $html .= '</h2>
              <div id="collapse'.$structure->course_structure_id.'" class="accordion-collapse collapse">
                <div class="accordion-body">
                  <div class="accordion mt-3 '.(empty($child_template->course_template_id) ? 'accordion-without-arrow' : '') .'" id="courseStructure'.$structure->course_structure_id.'"></div>
                </div>
              </div>
            </div>';
          }
        }
      }
      return \Response::json(['html'=>$html]);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Contents');
      $templates = CourseTemplateModel::where('course_template_header_id',$this->data['row']->course_template_header_id)->orderBy("parent_course_template_id");
      $this->data['template_names'] = '';
      if($templates->count()>0)
      {
        $template_names = $templates->pluck('name')->toArray();
        $this->data['template_names'] = implode(', ',$template_names);
      }
      $this->data['templates'] = $templates->get();
      $this->data['custom_js'] = 'course_contents.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.contents', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    }
  }

  public function view_content(Request $request, $id, $cid)
  {
    $userId = Auth::user()->id;
    $clientId = Auth::user()->client_id;
    $course = Course::where('id', $id)->where('client_id', $clientId)->firstOrFail();
    $section_id = NULL;
    $enableFeedbackSurvey = false;

    $course_structure_content_session_id = $cid;
    $this->data['course_structure_content_session_id'] = $cid;
    if($course->contain_seperation == 'n' && CourseStudentModel::where('course_id', $id)->where('user_id', $userId)->exists())
    {
      $section_id = CourseStudentModel::where('course_id', $id)->where('user_id', $userId)->first()->section_id;
    }
    
    //dd($this->data['course_structure_content_session_id']);
    $get_media_title = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                        ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                        ->where('course_structure_content_session_id', '=' ,$course_structure_content_session_id)
                        ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
   
    //Add Performance Data to CourseStudentPerformance Table
    if ($get_media_title->code !== 'scorm') {
        CourseStudentPerformanceModel::addCourseContentPerformanceData($id, $cid);
    } else {
        $alreadyExists = DB::table('adm_tran_course_student_performance')
            ->where('course_structure_content_session_id', $cid)
            ->where('student_id', $userId)
            ->where('course_id', $id)
            ->exists();

        if (!$alreadyExists) {
            DB::table('adm_tran_course_student_performance')->insert([
                'course_structure_content_session_id' => $cid,
                'student_id'             => $userId,
                'course_id'              => $id,
                'performance_percentage' => 0,
                'created_at'             => now(),
                'updated_at'             => now(),
            ]);
        }
    }

    $performance = DB::select(
        'call test_student_course_performance_course_id('.$id.','.Auth::user()->id.')'
    );

    $percentage = round($performance[0]->total_red_performance_percentage ?? 0);

    if ($percentage >= 100) {

        $certificateHeaderId = DB::table('adm_mst_certificate_course_map')
        ->where('course_id', $id)
        ->value('certificate_header_id');

        $alreadyCertified = DB::table('adm_mst_ind_course_student_certification')
            ->where('course_id', $id)
            ->where('student_id', Auth::user()->id)
            ->exists();

      if (!$alreadyCertified) {

          $certId = DB::table('adm_mst_ind_course_student_certification')->insertGetId([
              'certificate_header_id' => $certificateHeaderId,
              'course_id'             => $id,
              'student_id'            => Auth::user()->id,
              'is_publish'            => 'y',
              'publish_date'          => now(),
              'client_id'             => Auth::user()->client_id,
              'created_by'            => Auth::user()->id,
              'created_at'            => now()
          ]);

          // Load the model to generate URLs based on the new cert ID
          $certRecord  = CourseStudentCertification::find($certId);
          $viewUrl     = $certRecord->getViewUrl();
          $downloadUrl = $certRecord->getDownloadUrl();

          // Save URLs back to the record
          DB::table('adm_mst_ind_course_student_certification')
              ->where('ind_course_student_certification_id', $certId)
              ->update([
                  'view_url'     => $viewUrl,
                  'download_url' => $downloadUrl,
              ]);

          // Re-fetch from DB to use stored URLs in payload
          $certRecord  = DB::table('adm_mst_ind_course_student_certification')
                          ->where('ind_course_student_certification_id', $certId)
                          ->first();

          $user       = Auth::user();
          $courseCode = $course->course_code ?? '';
          $courseName = $course->title ?? '';

          $payload = [
              "username" => $user->identification_number,
              "tenantId" => "64246d491b70b07241d37aa1",
              "lmsDetails" => [
                  "total_courses" => 1,
                  "courses" => [
                      [
                          "course_id"              => (string) $courseCode,
                          "course_name"            => $courseName,
                          "course_completion_date" => now()->format('m/d/Y'),
                          "certificate_details"    => [
                              "grade"        => "1.0",
                              "view_url"     => $certRecord->view_url,
                              "download_url" => $certRecord->download_url,
                          ],
                          "_course_completed" => true
                      ]
                  ]
              ]
          ];

          /* HMAC Signature */
          $secret    = "Qx9sU62hS5fbzRJ2hIsNwRlsDYoaP9Gv";
          $rawBody   = json_encode($payload, JSON_UNESCAPED_SLASHES);
          $signature = hash_hmac('sha256', $rawBody, $secret);

          try {

              $response = Http::withHeaders([
                  'accept'              => '*/*',
                  'Content-Type'        => 'application/json',
                  'X-Webhook-Signature' => $signature,
              ])->timeout(10)->post(
                  'https://rest.indocaribe.com/application-management-service/lms/webhook/course-completion',
                  $payload
              );

              Log::info('Webhook sent', [
                  'user'      => $user->id,
                  'course_id' => $id,
                  'status'    => $response->status(),
                  'response'  => $response->body()
              ]);

          } catch (\Exception $e) {

              Log::error('Webhook failed', [
                  'error' => $e->getMessage()
              ]);
          }

            // ── INSERT REACTIVATION RECORD ────────────────────────────────
            try {
                // Get mst_courses_id and reactivate_course_yr
                $mstCourse = DB::table('adm_mst_courses as mc')
                    ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
                    ->where('c.id', $id)
                    ->select('mc.mst_courses_id', 'mc.reactivate_course_yr')
                    ->first();

                if ($mstCourse && $mstCourse->reactivate_course_yr > 0) {

                    // Get course_student_id
                    $courseStudent = DB::table('adm_tran_course_student')
                        ->where('course_id', $id)
                        ->where('user_id', Auth::user()->id)
                        ->first();

                    if ($courseStudent) {
                        $completionDate     = now()->toDateString();
                        $reactivateDate     = now()
                            ->addMonths((int) ($mstCourse->reactivate_course_yr * 12))
                            ->toDateString();

                        // Use updateOrInsert to avoid duplicates
                        DB::table('adm_tran_course_student_reactive')->updateOrInsert(
                            [
                                'course_student_id' => $courseStudent->course_student_id,
                                'mst_course_id'     => $mstCourse->mst_courses_id,
                                'student_id'        => Auth::user()->id,
                            ],
                            [
                                'calculated_reactivate_date' => $reactivateDate,
                                'completion_date'            => $completionDate,
                                'reactivate_course_yr'       => $mstCourse->reactivate_course_yr,
                                'is_reactivated'             => 'n',
                                'reactivated_at'             => null,
                                'client_id'                  => Auth::user()->client_id,
                                'created_by'                 => Auth::user()->id,
                                'created_at'                 => now(),
                                'updated_at'                 => now(),
                            ]
                        );

                        Log::info('[Reactivation] Record saved', [
                            'student_id'          => Auth::user()->id,
                            'course_id'           => $id,
                            'mst_course_id'       => $mstCourse->mst_courses_id,
                            'reactivate_date'     => $reactivateDate,
                            'reactivate_course_yr'=> $mstCourse->reactivate_course_yr,
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::error('[Reactivation] Failed to save record', [
                    'error'      => $e->getMessage(),
                    'student_id' => Auth::user()->id,
                    'course_id'  => $id,
                ]);
            }
      }
    }

    //View Content
    $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
    ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
    ->where('course_structure_content_session_id', '=' ,$cid)
    ->first(['course_structure_content_session_id','course_structure_id','adm_tran_course_content.course_content_id','media_title','media_content','media_path','code']);
    
    if(($course_structure_content_session->code=='quiz' || $course_structure_content_session->code=='assignment') && !getexaminationStateForStudent($course_structure_content_session->media_content,Auth::User()->id, $course_structure_content_session_id)) {
      return redirect()->route('admin.index')->withErrors(trans('flash.NoPermission'));
    }
    // dd($course_structure_content_session_id);

    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);

    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->course_structure_id;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->course_structure_id;
    }

    //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
    $structures = CourseStructureModel::getCourseStructures('s', $id, $section_id);

    //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
    $contents = CourseStructureContentSessionModel::getCourseContents('s', $id, $section_id, $userId);   
    $this->data['row'] = $course;
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['course'] = Course::find($structure->course_id);
    $this->data['course_structure_content_session'] = $course_structure_content_session;
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid, 's');
    $navigation_contents = CourseStructureContentSessionModel::getCourseContentsByParentChildStructure('s', $id, $section_id);
    $this->data['content_navigation'] = CourseStructureHelper::get_content_navigation($id, $navigation_contents, $cid, 's');
    if($course_structure_content_session->code == 'image') {
        $this->data['content_images'] = CourseContentImageModel::where('course_content_id', $course_structure_content_session->course_content_id)
            ->where('is_active', 'y')
            ->orderBy('ordering', 'asc')
            ->get();
        return view(view_student.'.course.view_content', $this->data);
    }
    $scormContent = CourseContentModel::where('course_content_id', $course_structure_content_session->course_content_id)
              ->first();

    $scormVersion = $scormContent ? ($scormContent->scorm_version ?: '1.2') : '1.2';
    $this->data['scorm_version'] = $scormVersion; 
    if($course_structure_content_session->code == 'scorm') 
    {
        $scormItem = ScormItems::where('course_content_id', $course_structure_content_session->course_content_id) 
            ->whereNotNull('launch_url')
            ->orderBy('scorm_items_id', 'asc')
            ->first();

        $itemId = $scormItem ? ($scormItem->item_id ?: 'item_1') : 'item_1';
        
        $scormTracking = ScormTrackingData::where('course_structure_content_session_id', $cid)
            ->where('user_id', $userId)
            ->first();

        if (!$scormTracking) {
            $defaultData = json_encode([
                'cmi.core.lesson_status' => 'not attempted',
                'cmi.core.lesson_location' => '',
                'cmi.suspend_data' => '',
                'cmi.core.score.raw' => '',
                'cmi.core.score.max' => '100',
                'cmi.core.score.min' => '0',
                'cmi.core.exit' => '',
                'cmi.core.session_time' => '0000:00:00',
                'cmi.core.total_time' => '0000:00:00'
            ]);

            ScormTrackingData::create([
                'course_structure_content_session_id' => $cid,
                'user_id' => $userId,
                'item_id' => $itemId,
                'data' => $defaultData,
                'status' => 'not attempted',
                'progress' => '0',
                'suspend_data' => '',
                'location' => '',
                'created_by' => $userId,
                'created_at' => now(),
                'updated_by' => $userId,
                'updated_at' => now(),
                'last_accessed' => now()
            ]);

            
            $scormTracking = ScormTrackingData::where('course_structure_content_session_id', $cid)
                ->where('user_id', $userId)
                ->first();
        }

        $this->data['scorm_tracking'] = $scormTracking ? (array) $scormTracking : null;
        $this->data['scorm_item'] = $scormItem ? (array) $scormItem : null;
        $this->data['user_id'] = $userId;
        $this->data['item_id'] = $itemId;
        $folder = $course_structure_content_session->media_path;  
        $launch_url = $scormItem ? ($scormItem->launch_url ? $scormItem->launch_url : 'index_lms.html') : 'index_lms.html';
        $filepath = 'scorm_packages/' . $folder . '/' . $launch_url;

        $client_id = Auth::user()->client_id;

        $scormUrl = ImageHelper::file_get_path($filepath);
        $this->data['launch_url'] = $launch_url; 
        $this->data['scorm_file_url'] = $scormUrl; 
        //$this->data['launch_url'] = $scormItem ? ($scormItem->launch_url ?: 'index_lms.html') : 'index_lms.html';
        $this->data['encrypted_url'] = Crypt::encryptString($id.'/'.$cid.'/'.$userId);

        
       
        
        return view(view_student.'.course.view_scorm', $this->data);
    }
     else if($course_structure_content_session->code == 'survey') 
    {
      if(permissionCheck(['student_course_content_survey','All Permission'])) {
        $course_survey_header = \App\Models\CourseSurveyHeaderModel::where('course_survey_header_id', $course_structure_content_session->media_content)
          ->first();
        
        if ($course_survey_header) {
          $survey_exam = \App\Models\SurveyExam::where('course_survey_id', $course_survey_header->course_survey_id)->first();
          
          if ($survey_exam) {
            $examination_id = $survey_exam->examination_id;
            
            $assign_exam_student = \App\AssignExamStudentModel::where('examination_id', $examination_id)
              ->where('student_id', Auth::user()->id)
              ->first();
            
            if (!$assign_exam_student) {
              $assign_exam_student = new \App\AssignExamStudentModel();
              $assign_exam_student->examination_id = $examination_id;
              $assign_exam_student->student_id = Auth::user()->id;
              $assign_exam_student->course_survey_header_id = $course_survey_header->course_survey_header_id;
              $assign_exam_student->save();
            }
            
            \App\StudentExaminationModel::init_student_exam(Auth::user()->id, $examination_id);

            $assign_exam_student_id = $assign_exam_student->assign_exam_student_id;
            
            $is_completed = isset($assign_exam_student->end_at);
            
            // Get questions with selected answers
            $questions = \App\AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
              ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
              ->leftJoin('adm_tran_course_survey_question as csq', 'csq.course_survey_question_id', '=', 'q.course_survey_question_id')              ->leftJoin('adm_tran_question_option as qo', 'qo.question_option_id', '=', 'eq.ans1')
              ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
              ->select(
                'eq.student_examination_id',
                'q.question_txt',
                'eq.ans1',
                'qo.course_survey_answer_id',
                'csq.is_option',
                'csq.is_comment'
              )
              ->get();
            // dd($questions);
            // Get all available options
            $options = \App\AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
              ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
              ->leftJoin('adm_tran_question_option as qo', 'qo.question_id', '=', 'q.question_id')
              ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
              ->select(
                'qo.course_survey_answer_id',
                'qo.option_value',
                'qo.option_sequence',
                'qo.question_option_id'
              )
              ->groupBy('qo.course_survey_answer_id')
              ->get();
            
            // Get exam schedule data
            $examData = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
              ->leftJoin('adm_tran_course_survey_header as csh', 'csh.course_survey_header_id', '=', 'aes.course_survey_header_id')
              ->leftJoin('courses', 'courses.id', '=', 'csh.course_id')
              ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id', '=', 'csh.course_survey_header_id')
              ->where('aes.assign_exam_student_id', $assign_exam_student_id)
              ->select('csh.course_id', 'courses.title as course_title', 'elps.start_time', 'elps.end_time', 'aes.end_at')
              ->first();
            
            $is_expired = false;
            $is_upcoming = false;
            
            if ($examData && $examData->end_time) {
              $is_expired = \Carbon\Carbon::parse($examData->end_time)->lessThanOrEqualTo(\Carbon\Carbon::now());
            }
            
            if ($examData && $examData->start_time) {
              $is_upcoming = \Carbon\Carbon::parse($examData->start_time)->greaterThan(\Carbon\Carbon::now());
            }
            $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
                ->first();

            $enableFeedbackSurvey = $clientSettings && $clientSettings->enable_survey_feedback === 'y';

            $this->data['enableFeedbackSurvey'] = $enableFeedbackSurvey;
            $this->data['assign_exam_student'] = $assign_exam_student;
            $this->data['assign_exam_student_id'] = $assign_exam_student_id;
            $this->data['is_completed'] = $is_completed;
            $this->data['questions'] = $questions;
            $this->data['options'] = $options;
            $this->data['examData'] = $examData;
            $this->data['is_expired'] = $is_expired;
            $this->data['is_upcoming'] = $is_upcoming;
            
          } else {
            $this->data['survey_error'] = 'Survey exam not found.';
          }
        } else {
          $this->data['survey_error'] = 'Survey header not found.';
        }
      } else {
        $this->data['survey_error'] = 'No permission to access survey.';
      }
      
      if ($enableFeedbackSurvey) {
          return view(view_student.'.course.view_content_survey_feedback', $this->data);
      } else {
          return view(view_student.'.course.view_content_survey', $this->data);
      }
    }
    else if($get_media_title->code == 'poll')
    {
      $this->data['total_students_by_course'] = CourseStudentModel::where('client_id',$clientId)->where('course_id',$id)->count();
      $pollSettings = PollSettingsModel::where('poll_settings_id',$course_structure_content_session->media_content)->first();
      $this->data['pollQuestions'] = PollContentModel::getPollVoting($course_structure_content_session->media_content,$userId);
      //dd($this->data['pollQuestions']);
      $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
      $this->data['peer_response'] = $pollSettings->peer_response;
      $this->data['custom_js'] = 'poll_response.js';

      $expirationDate = Carbon::parse($pollSettings->expires_at);
      $isPollExpired = Carbon::parse($pollSettings->expires_at)->lessThanOrEqualTo(Carbon::now());
      $this->data['isPollExpired'] = $isPollExpired;

      if (!$isPollExpired) {
        $remainingTime = $expirationDate->diff(Carbon::now());
    
        if ($remainingTime->y > 0) {
            $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->y . " year(s)";
        } elseif ($remainingTime->m > 0) {
            $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->m . " month(s)";
        } elseif ($remainingTime->d > 0) {
            $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->d . " day(s)";
        } elseif ($remainingTime->h > 0) {
            $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->h . " hour(s)";
        } elseif ($remainingTime->i > 0) {
            $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->i . " minute(s)";
        } else {
            $this->data['pollExpirationMessage'] = "Expiring soon!";
        }
      }
      elseif ($get_media_title->code == 'survey'){
        $this->data['custom_js'] = 'survey_complete.js';
      }
       else {
        $this->data['pollExpirationMessage'] = "Expired";
      }

      return view(view_student.'.course.view_poll', $this->data);
    }
    else if($get_media_title->code == 'quiz' || $get_media_title->code == 'assignment')
    {
      
      //dd($course_structure_content_session_id);
      $examination_id = (int) $get_media_title->media_content;
      $exam_config_id = ExaminationModel::where('examination_id', $examination_id)
                                  ->value('exam_configuration_id'); 

      //dd($exam_config_id);

      $this->data['exam_config'] = ExaminationConfigurationModel::where('examination_configuration_id',$exam_config_id)->first();
      //$expirationDate = Carbon::parse($this->data['exam_config']->end_date);

      $content_exam_details = ExamLessonPlanSchedule::where(['course_structure_content_session_id' => $course_structure_content_session_id, 'client_id' => Auth::user()->client_id])->first();
      // $expirationDate = Carbon::parse($content_exam_details->end_time);
      $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();

      $useDueDate = false;

      if ($course_structure_content_session->code == 'quiz' && 
          $clientSettings && $clientSettings->due_date_enable_for_quiz == 'y') {
          $useDueDate = true;
      }

      if ($course_structure_content_session->code == 'assignment' && 
          $clientSettings && $clientSettings->due_date_enable_for_assignment == 'y') {
          $useDueDate = true;
      }

      if ($useDueDate && $content_exam_details->due_date) {
          $expirationDate = Carbon::parse($content_exam_details->due_date);
      } else {
          $expirationDate = Carbon::parse($content_exam_details->end_time);
      }

      // dd($content_exam_details);

      // $isExpired = Carbon::parse($content_exam_details->end_time)->lessThanOrEqualTo(Carbon::now());
      // dd($isExpired);
      // $this->data['isExpired'] = $isExpired;

      $assign_exam_student = AssignExamStudentModel::where([
        'examination_id' => $examination_id,
        'student_id' => Auth::user()->id
      ])->first();

      $isExpired = Carbon::parse($content_exam_details->end_time)->lessThanOrEqualTo(Carbon::now());
      $isCompleted = false;
      $isResultPublished = false;

      if ($assign_exam_student && 
        $assign_exam_student->start_time !== null && 
        $assign_exam_student->is_result_publish === 'y') {
        
        $isCompleted = true;
        $isResultPublished = true;
        $isExpired = false;
      }

      $this->data['isExpired'] = $isExpired;
      $this->data['isCompleted'] = $isCompleted;
      $this->data['isResultPublished'] = $isResultPublished;

      if (!$isExpired) {
        $remainingTime = $expirationDate->diff(Carbon::now());
    
        if ($remainingTime->y > 0) {
            $this->data['expirationMessage'] = "Expiring in " . $remainingTime->y . " year(s)";
        } elseif ($remainingTime->m > 0) {
            $this->data['expirationMessage'] = "Expiring in " . $remainingTime->m . " month(s)";
        } elseif ($remainingTime->d > 0) {
            $this->data['expirationMessage'] = "Expiring in " . $remainingTime->d . " day(s)";
        } elseif ($remainingTime->h > 0) {
            $this->data['expirationMessage'] = "Expiring in " . $remainingTime->h . " hour(s)";
        } elseif ($remainingTime->i > 0) {
            $this->data['expirationMessage'] = "Expiring in " . $remainingTime->i . " minute(s)";
        } else {
            $this->data['expirationMessage'] = "Expiring soon!";
        }
      } else {
        $this->data['expirationMessage'] = "Expired";
      }

      return view(view_student.'.course.view_content', $this->data);
    }
    else
    {
      return view(view_student.'.course.view_content', $this->data);
    }
  }

    public function getScormProgress(Request $request)
  {
      try {
          $userId = Auth::user()->id;
          $courseStructureContentSessionId = $request->input('course_structure_content_session_id');

          if (!$courseStructureContentSessionId) {
              return response()->json(['success' => false, 'message' => 'Missing course structure content session ID'], 400);
          }

          $tracking = ScormTrackingData::where('course_structure_content_session_id', $courseStructureContentSessionId)
              ->where('user_id', $userId)
              ->first();
          

          return response()->json($tracking ?: []);
      } catch (\Exception $e) {
          \Log::error('SCORM Progress Retrieve Error:', [
              'error' => $e->getMessage(),
              'trace' => $e->getTraceAsString()
          ]);
          
          return response()->json([
              'success' => false, 
              'message' => 'Failed to retrieve progress: ' . $e->getMessage()
          ], 500);
      }
  }
  

    public function saveScormProgress(Request $request)
    {
        try {
            $userId        = Auth::user()->id;
            $cid           = $request->input('course_structure_content_session_id');
            $itemId        = $request->input('item_id');
            $data          = $request->input('data', '{}');
            $status        = $request->input('status', 'incomplete');
            $score         = $request->input('score');
            $progress      = $request->input('progress', '0');
            $suspendData   = $request->input('suspend_data', '');
            $location      = $request->input('location', '');
            $now           = now();

            // ── 1. Save to SCORM tracking table ──────────────────────────────
            $exists = ScormTrackingData::where('course_structure_content_session_id', $cid)
                ->where('user_id', $userId)
                ->exists();

            if ($exists) {
                ScormTrackingData::where('course_structure_content_session_id', $cid)
                    ->where('user_id', $userId)
                    ->update([
                        'data'          => $data,
                        'status'        => $status,
                        'score'         => $score,
                        'progress'      => $progress,
                        'suspend_data'  => $suspendData,
                        'location'      => $location,
                        'updated_by'    => $userId,
                        'updated_at'    => $now,
                        'last_accessed' => $now,
                    ]);
            } else {
                ScormTrackingData::create([
                    'course_structure_content_session_id' => $cid,
                    'user_id'       => $userId,
                    'item_id'       => $itemId,
                    'data'          => $data,
                    'status'        => $status,
                    'score'         => $score,
                    'progress'      => $progress,
                    'suspend_data'  => $suspendData,
                    'location'      => $location,
                    'created_by'    => $userId,
                    'created_at'    => $now,
                    'updated_by'    => $userId,
                    'updated_at'    => $now,
                    'last_accessed' => $now,
                ]);
            }

            // ── 2. Get course_id from session ─────────────────────────────────
            $sessionInfo = DB::table('adm_tran_course_structure_content_session as scs')
                ->join('adm_tran_course_structure as cs', 'cs.course_structure_id', '=', 'scs.course_structure_id')
                ->where('scs.course_structure_content_session_id', $cid)
                ->select('cs.course_id', 'scs.course_content_id')
                ->first();

            if (!$sessionInfo) {
                return response()->json(['success' => false, 'message' => 'Session not found'], 404);
            }

            $courseId = $sessionInfo->course_id;

            // ── 3. Only update performance % when SCORM is completed/passed ──
            $completedStatuses = ['passed', 'completed', 'complete'];
            $isCompleted       = in_array(strtolower($status), $completedStatuses);

            if ($isCompleted) {
                $performancePercentage = 100;

                $performanceExists = DB::table('adm_tran_course_student_performance')
                    ->where('course_structure_content_session_id', $cid)
                    ->where('student_id', $userId)
                    ->where('course_id', $courseId)
                    ->exists();

                if ($performanceExists) {
                    DB::table('adm_tran_course_student_performance')
                        ->where('course_structure_content_session_id', $cid)
                        ->where('student_id', $userId)
                        ->where('course_id', $courseId)
                        ->update([
                            'performance_percentage' => $performancePercentage,
                            'updated_at'             => $now,
                        ]);
                } else {
                    DB::table('adm_tran_course_student_performance')->insert([
                        'course_structure_content_session_id' => $cid,
                        'student_id'             => $userId,
                        'course_id'              => $courseId,
                        'performance_percentage' => $performancePercentage,
                        'created_at'             => $now,
                        'updated_at'             => $now,
                    ]);
                }

            } else {
                $performancePercentage = DB::table('adm_tran_course_student_performance')
                    ->where('course_structure_content_session_id', $cid)
                    ->where('student_id', $userId)
                    ->where('course_id', $courseId)
                    ->value('performance_percentage') ?? 0;
            }

            return response()->json([
                'success'    => true,
                'message'    => 'Progress saved successfully',
                'percentage' => $performancePercentage,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save progress: ' . $e->getMessage(),
            ], 500);
        }
    }

  public function survey(Request $request, $assign_exam_student_id)
  {
      if (AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
          ->whereNotNull('end_at')
          ->count())
      {
          return $request->ajax()
              ? response()->json(['error' => 'Survey already completed'], 400)
              : redirect()->back()->with('error', 'Survey already completed');
      }
  
      // $rule = ['answers' => 'required'];
      // $validator = Validator::make($request->all(), $rule);
  
      // if($validator->fails()) {
      //     return $request->ajax()
      //         ? response()->json(['errors' => $validator->errors()], 422)
      //         : redirect()->back()->withErrors($validator)->withInput();
      // }
  
      DB::beginTransaction();
      try {

          $answers = $request->answers ?? [];
          $comment = $request->comment ?? [];
          foreach($answers as $key => $value) {
              DB::statement("
                  UPDATE adm_tran_student_examination AS se
                  JOIN adm_tran_question_option AS qo 
                    ON qo.question_id = se.question_id 
                   AND qo.course_survey_answer_id = ?
                  SET se.ans1 = qo.question_option_id,
                  se.desc_ans1 = ?
                  WHERE se.student_examination_id = ?
              ", [$value,$comment[$key] ?? null, $key]);
          }
          foreach($comment as $key => $value) {
            if(!isset($answers[$key]))
            {
                DB::statement("
                  UPDATE adm_tran_student_examination AS se
                  
                  SET 
                  se.desc_ans1 = ?
                  WHERE se.student_examination_id = ?
              ", [$value, $key]);
            }
              
          }
  
          $currentTime = now();
  
          AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
              ->update(['end_at' => $currentTime]);
  
          ActivityLog::create_activity_log('submit', 'Survey', $assign_exam_student_id);
          DB::commit();
  
          // Fetch questions with answers
          $questions = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
              ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
              ->leftJoin('adm_tran_course_survey_question as csq', 'csq.course_survey_question_id', '=', 'q.course_survey_question_id')
              ->leftJoin('adm_tran_question_option as qo', 'qo.question_option_id', '=', 'eq.ans1')
              ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
              ->select('eq.student_examination_id', 'q.question_txt', 'qo.course_survey_answer_id','csq.is_option',
                'csq.is_comment')
              ->get();
  
          // Fetch answer options
          $options = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
              ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
              ->leftJoin('adm_tran_question_option as qo', 'qo.question_id', '=', 'q.question_id')
              ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
              ->select('qo.course_survey_answer_id', 'qo.option_value', 'qo.option_sequence')
              ->groupBy('qo.course_survey_answer_id')
              ->get();
  
          $response = [
              'success' => true,
              'message' => trans('flash.Added', ['module' => __('adminstaticword.Survey')]),
              'questions' => $questions,
              'options' => $options,
              'end_at' => $currentTime->toISOString(),
              'assign_exam_student_id' => $assign_exam_student_id
          ];
  
          return $request->ajax()
              ? response()->json($response)
              : redirect()->back()->with('success', __('adminstaticword.Survey') . ' submitted successfully.');
  
      } catch(Exception $e) {
          DB::rollback();
          return $request->ajax()
              ? response()->json(['error' => $e->getMessage()], 500)
              : redirect()->back()->with('error', $e->getMessage());
      }
  }
  

  public function exit_survey(Request $request, $assign_exam_student_id)
  {
      if(!permissionCheck(['student_exit_survey','All Permission'])){
          return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }

      if (AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
          ->whereNotNull('end_at')
          ->count())
      {
      return redirect()->route('student.course.index');
      }
      
      $examData = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
          ->leftJoin('adm_tran_course_survey_header as csh', 'csh.course_survey_header_id', '=', 'aes.course_survey_header_id')
          ->leftJoin('courses', 'courses.id', '=', 'csh.course_id')
          ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id', '=', 'csh.course_survey_header_id')
          ->where('aes.assign_exam_student_id', $assign_exam_student_id)
          ->select('csh.course_id', 'courses.title as course_title', 'elps.start_time', 'elps.end_time')
          ->first();
      
      if ($examData) {
          $this->data['course_id'] = $examData->course_id;
          $this->data['course_title'] = $examData->course_title;
          $this->data['start_time'] = $examData->start_time;
          $this->data['end_time'] = $examData->end_time;
      }

      // Check if survey is expired
      $this->data['is_expired'] = false;
      if (!empty($this->data['end_time'])) {
          $endDate = Carbon::parse($this->data['end_time']);
          $now = Carbon::now();
          
          if ($now->gt($endDate)) {
              $this->data['is_expired'] = true;
          }
      }

      if($request->isMethod('post')) {
          // Prevent submission if survey is expired
          if ($this->data['is_expired']) {
              return redirect()->back()->with('error', 'This survey has expired and cannot be submitted.');
          }

          $rule = array(
              'answers' => 'required',
          );
          
          $validator = Validator::make($request->all(), $rule);
          
          if($validator->fails()) {
              return \Response::json(['errors' => $validator->errors()]);
          } else {
              DB::beginTransaction();
              try {
                  $answers = $request->answers;
                  
                  foreach($answers as $key => $value) {
                      DB::select("update  
                      `adm_tran_student_examination` as se
                      join adm_tran_question_option as qo on qo.question_id = se.question_id and qo.course_survey_answer_id = ".$value."
                      set se.ans1 = qo.question_option_id
                      where se.student_examination_id = ".$key);
                  }

                  AssignExamStudentModel::where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
                  ->update(['end_at' => now()]);
                  ActivityLog::create_activity_log('submit', 'Exit Survey', $assign_exam_student_id);

                  DB::commit();

                  $questions = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
                      ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                      ->where('adm_tran_assign_exam_student.assign_exam_student_id', 
                      $assign_exam_student_id)
                      ->select(
                          'eq.student_examination_id',
                          'q.question_txt'
                      )
                      ->get();
                              
                  $options = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
                      ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                      ->leftJoin('adm_tran_question_option as qo', 'qo.question_id', '=', 'q.question_id')
                      ->where('adm_tran_assign_exam_student.assign_exam_student_id', 
                      $assign_exam_student_id)
                      ->select(
                          'qo.course_survey_answer_id',
                          'qo.option_value',
                          'qo.option_sequence'
                      )
                      ->groupBy('qo.course_survey_answer_id')
                      ->get();
                              
                  $this->data['options'] = $options;
                  $this->data['questions'] = $questions;
                  $this->data['assign_exam_student_id'] = $assign_exam_student_id;
                  
                  return redirect()->route('student.course.exit_survey_complete', $assign_exam_student_id)->with('success', trans('flash.Added', ['module' => __('adminstaticword.ExitSurvey')]));
              }
              catch(Exception $e) {
                  DB::rollback();
                  return back()->with('error', $e->getMessage());
              }
          }
      } else {
          $answered = StudentExaminationModel::where('assign_exam_student_id', $assign_exam_student_id)
              ->whereNotNull('ans1')
              ->count();
          
          $questions = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
              ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
              ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
              ->select(
                  'eq.student_examination_id',
                  'q.question_txt'
              )
              ->get();

          $this->data['show_exit_survey'] = false;
          $this->data['days_remaining'] = 0;
          
          if (!empty($this->data['end_time'])) {
              $endDate = Carbon::parse($this->data['end_time']);
              $now = Carbon::now();
              
              if ($now->lt($endDate)) {
                  $this->data['show_exit_survey'] = true;
                  $this->data['days_remaining'] = $now->diffInDays($endDate);
              }
          }
          
          $this->data['questions'] = $questions;
          $this->data['assign_exam_student_id'] = $assign_exam_student_id;
          
          $options = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
              ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
              ->leftJoin('adm_tran_question_option as qo', 'qo.question_id', '=', 'q.question_id')
              ->where('adm_tran_assign_exam_student.assign_exam_student_id', 
              $assign_exam_student_id)
              ->select(
                  'qo.course_survey_answer_id',
                  'qo.option_value',
                  'qo.option_sequence'
              )
              ->groupBy('qo.course_survey_answer_id')
              ->get();

          $this->data['options'] = $options;
          
          return view(view_student.'.course.exit_survey', $this->data);
      }
  }


  public function exit_survey_complete(Request $request, $assign_exam_student_id)
  {
      if(!permissionCheck(['student_exit_survey','All Permission'])){
          return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
    $questions = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
          ->leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
          ->leftJoin('adm_tran_question as q','q.question_id','eq.question_id')
          ->leftJoin('adm_tran_question_option as qo', 'qo.question_option_id', 'eq.ans1')
          ->where('aes.assign_exam_student_id', $assign_exam_student_id)
          ->select(
              'eq.student_examination_id',
              'q.question_txt',
              'qo.course_survey_answer_id'
          
          )
          ->get();
          
    $options =AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
        ->leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
        ->leftJoin('adm_tran_question as q','q.question_id','eq.question_id')
        ->leftJoin('adm_tran_question_option as qo','qo.question_id','q.question_id')
        ->where('aes.assign_exam_student_id', $assign_exam_student_id)
        ->select(
        'qo.course_survey_answer_id',
        'qo.option_value',
        'qo.option_sequence'
    )
    ->groupBy('qo.course_survey_answer_id')
    ->get();

    $examData = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
          ->leftJoin('adm_tran_course_survey_header as csh', 'csh.course_survey_header_id', '=', 'aes.course_survey_header_id')
          ->leftJoin('courses', 'courses.id', '=', 'csh.course_id')
          ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id', '=', 'csh.course_survey_header_id')
          ->where('aes.assign_exam_student_id', $assign_exam_student_id)
          ->select('csh.course_id', 'courses.title as course_title', 'elps.start_time', 'elps.end_time','aes.end_at')
          ->first();
      
      if ($examData) {
          $this->data['course_id'] = $examData->course_id;
          $this->data['course_title'] = $examData->course_title;
          $this->data['start_time'] = $examData->start_time;
          $this->data['end_time'] = $examData->end_time;
          $this->data['end_at'] = $examData->end_at;
      }

      $this->data['options'] = $options;
      $this->data['questions'] = $questions;
      $this->data['assign_exam_student_id'] = $assign_exam_student_id;
    return view(view_student.'.course.exit_survey_completed',$this->data);
  }

public function survey_exam(Request $request, $course_id)
{

    if(!permissionCheck(['student_exit_survey','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    try {
        $student_id = Auth::user()->id;

        $cours_survey_header=CourseSurveyHeaderModel::where('course_id', $course_id)->first();

        if (!$cours_survey_header) {
            return back()->with('error', 'Survey not found or inactive');
        }


        $survey_exam = SurveyExam::where('course_survey_id', $cours_survey_header->course_survey_id)->first();

        if (!$survey_exam) {
            return back()->with('error', 'Survey not found or inactive');
        }

        $examination_id = $survey_exam->examination_id;
            
        $assign_exam_student = AssignExamStudentModel::where('examination_id', $examination_id)
        ->where('student_id', $student_id)
        ->first();

        $assign_exam_student_id = $assign_exam_student->assign_exam_student_id;
            
        if (!$assign_exam_student_id) {
            return back()->with('error', 'You are not assigned to this examination');
        }
        

        AssignExamStudentModel::where('examination_id', $examination_id)
          ->where('student_id', $student_id)
          ->update(['start_time' => now()]);


        if($assign_exam_student->end_at)
        {

          return redirect()->route('student.course.exit_survey_complete', $assign_exam_student_id);

        }
        else
        {

           StudentExaminationModel::init_student_exam($student_id,$examination_id);  

           return redirect()->route('student.course.exit_survey', $assign_exam_student_id);

         }
        
    } catch(Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

  // public function view_content(Request $request, $id, $cid)
  // {
  //   $userId = Auth::user()->id;
  //   $clientId = Auth::user()->client_id;
  //   $course = Course::where('id', $id)->where('client_id', $clientId)->firstOrFail();
  //   $section_id = NULL;
  //   $course_structure_content_session_id = $cid;
  //   $this->data['course_structure_content_session_id'] = $cid;
  //   if($course->contain_seperation == 'n' && DB::table('adm_tran_course_student')->where('course_id', $id)->where('user_id', $userId)->exists())
  //   {
  //     $section_id = DB::table('adm_tran_course_student')->where('course_id', $id)->where('user_id', $userId)->first()->section_id;
  //   }
    
  //   //dd($this->data['course_structure_content_session_id']);
  //   $get_media_title = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
  //                       ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
  //                       ->where('course_structure_content_session_id', '=' ,$course_structure_content_session_id)
  //                       ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
   
  //   //Add Performance Data to CourseStudentPerformance Table
  //   CourseStudentPerformanceModel::addCourseContentPerformanceData($id, $cid);

  //   //View Content
  //   $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
  //   ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
  //   ->where('course_structure_content_session_id', '=' ,$cid)
  //   ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
    
  //   if(($course_structure_content_session->code=='quiz' || $course_structure_content_session->code=='assignment') && !getexaminationStateForStudent($course_structure_content_session->media_content,Auth::User()->id, $course_structure_content_session_id)) {
  //     return redirect()->route('admin.index')->withErrors(trans('flash.NoPermission'));
  //   }
  //   //dd($course_structure_content_session_id);

  //   $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);

  //   $parent_course_structure_id = $structure->parent_course_structure_id;
  //   $structure_hierarchy[] = $structure->course_structure_id;
  //   while($parent_course_structure_id>0) {
  //     $temp_structure = CourseStructureModel::find($parent_course_structure_id);
  //     $parent_course_structure_id = $temp_structure->parent_course_structure_id;
  //     $structure_hierarchy[] = $temp_structure->course_structure_id;
  //   }

  //   //Get All Course Structure By Course ID and Section ID (When course.contain_seperation = 'n')
  //   $structures = CourseStructureModel::getCourseStructures('s', $id, $section_id);

  //   //Get All Course Content By Course ID and Section ID (When course.contain_seperation = 'n')
  //   $contents = CourseStructureContentSessionModel::getCourseContents('s', $id, $section_id, $userId);   
  //   $this->data['row'] = $course;
  //   $this->data['title'] = __('adminstaticword.Contents');
  //   $this->data['course'] = Course::find($structure->course_id);
  //   $this->data['course_structure_content_session'] = $course_structure_content_session;
  //   $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid, 's');
  //   $navigation_contents = CourseStructureContentSessionModel::getCourseContentsByParentChildStructure('s', $id, $section_id);
  //   $this->data['content_navigation'] = CourseStructureHelper::get_content_navigation($id, $navigation_contents, $cid, 's');
  //   if($get_media_title->code == 'poll')
  //   {
  //     $this->data['total_students_by_course'] = CourseStudentModel::where('client_id',$clientId)->where('course_id',$id)->count();
  //     $pollSettings = PollSettingsModel::where('poll_settings_id',$course_structure_content_session->media_content)->first();
  //     $this->data['pollQuestions'] = PollContentModel::getPollVoting($course_structure_content_session->media_content,$userId);
  //     //dd($this->data['pollQuestions']);
  //     $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
  //     $this->data['peer_response'] = $pollSettings->peer_response;
  //     $this->data['custom_js'] = 'poll_response.js';

  //     $expirationDate = Carbon::parse($pollSettings->expires_at);
  //     $isPollExpired = Carbon::parse($pollSettings->expires_at)->lessThanOrEqualTo(Carbon::now());
  //     $this->data['isPollExpired'] = $isPollExpired;

  //     if (!$isPollExpired) {
  //       $remainingTime = $expirationDate->diff(Carbon::now());
    
  //       if ($remainingTime->y > 0) {
  //           $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->y . " year(s)";
  //       } elseif ($remainingTime->m > 0) {
  //           $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->m . " month(s)";
  //       } elseif ($remainingTime->d > 0) {
  //           $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->d . " day(s)";
  //       } elseif ($remainingTime->h > 0) {
  //           $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->h . " hour(s)";
  //       } elseif ($remainingTime->i > 0) {
  //           $this->data['pollExpirationMessage'] = "Expiring in " . $remainingTime->i . " minute(s)";
  //       } else {
  //           $this->data['pollExpirationMessage'] = "Expiring soon!";
  //       }
  //     } else {
  //       $this->data['pollExpirationMessage'] = "Expired";
  //     }

  //     return view(view_student.'.course.view_poll', $this->data);
  //   }
  //   else if($get_media_title->code == 'quiz' || $get_media_title->code == 'assignment')
  //   {
      
  //     //dd($course_structure_content_session_id);
  //     $examination_id = (int) $get_media_title->media_content;
  //     $exam_config_id = ExaminationModel::where('examination_id', $examination_id)
  //                                 ->value('exam_configuration_id'); 

  //     //dd($exam_config_id);

  //     $this->data['exam_config'] = ExaminationConfigurationModel::where('examination_configuration_id',$exam_config_id)->first();
  //     //$expirationDate = Carbon::parse($this->data['exam_config']->end_date);

  //     $content_exam_details = ExamLessonPlanSchedule::where(['course_structure_content_session_id' => $course_structure_content_session_id, 'client_id' => Auth::user()->client_id])->first();
  //     $expirationDate = Carbon::parse($content_exam_details->end_time);

  //     //dd($content_exam_details);

  //     $isExpired = Carbon::parse($content_exam_details->end_time)->lessThanOrEqualTo(Carbon::now());
  //     //dd($isExpired);
  //     $this->data['isExpired'] = $isExpired;

  //     if (!$isExpired) {
  //       $remainingTime = $expirationDate->diff(Carbon::now());
    
  //       if ($remainingTime->y > 0) {
  //           $this->data['expirationMessage'] = "Expiring in " . $remainingTime->y . " year(s)";
  //       } elseif ($remainingTime->m > 0) {
  //           $this->data['expirationMessage'] = "Expiring in " . $remainingTime->m . " month(s)";
  //       } elseif ($remainingTime->d > 0) {
  //           $this->data['expirationMessage'] = "Expiring in " . $remainingTime->d . " day(s)";
  //       } elseif ($remainingTime->h > 0) {
  //           $this->data['expirationMessage'] = "Expiring in " . $remainingTime->h . " hour(s)";
  //       } elseif ($remainingTime->i > 0) {
  //           $this->data['expirationMessage'] = "Expiring in " . $remainingTime->i . " minute(s)";
  //       } else {
  //           $this->data['expirationMessage'] = "Expiring soon!";
  //       }
  //     } else {
  //       $this->data['expirationMessage'] = "Expired";
  //     }

  //     return view(view_student.'.course.view_content', $this->data);
  //   }
  //   else
  //   {
  //     return view(view_student.'.course.view_content', $this->data);
  //   }
  // }
}