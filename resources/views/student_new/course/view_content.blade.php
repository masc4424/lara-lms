@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('student.course.index')}}">{{__('adminstaticword.Course')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('student.course.content',$row->id)}}">{{$row->title}}</a>
</li>
@endsection
@section('hasCollapsedMenu', 'layout-menu-collapsed')
@section('title', $title)
@section('body')
@if($course_structure_content_session->code == 'scorm')

@endif

<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex">
            <div class="w-px-30"><a href="{{route('student.course.content',$row->id)}}"><i class="ti ti-arrow-left ti-sm me-2"></i></a></div>
            <div><h5>{{$course_structure_content_session->media_title}}
             
            </h5></div>
          </div>
          <div style="width:160px; text-align:right">{!!$content_navigation!!}</div>
        </div>
        @if($course_structure_content_session->media_content)
          @if($course_structure_content_session->code=='video')
            @php $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($course_structure_content_session->media_content); @endphp
            <div class="mt-4 card academy-content shadow-none border p-2">
              <iframe width="100%" height="380px" src="{{$embeddedURL}}"></iframe>
            </div>
          @elseif($course_structure_content_session->code=='quiz'||$course_structure_content_session->code=='assignment')
          <div class="d-flex">
            @if(!$isExpired)
                <span class="btn btn-label-primary btn-sm">{{ $expirationMessage }}</span>
            @else
              <span class="btn btn-label-secondary btn-sm">Expired</span>
            @endif
          </div>  
          <div class="d-flex mt-5 justify-content-center">
            @php
            //dd($course_structure_content_session_id);
              $exam_status = getexaminationStateForStudent($course_structure_content_session->media_content,Auth::User()->id,$course_structure_content_session_id);
              //dd($exam_status);
            @endphp
            @if($exam_status->exam_scheduled_status == 'yet_to_start')
            <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $course_structure_content_session_id]) }}">
              {{ csrf_field() }}
              <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Start Exam') }}</button>
            </form>
            @elseif($exam_status->exam_scheduled_status == 'resume_exam')
            <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.resume_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id, 'custom_param' => $course_structure_content_session_id]) }}">
              {{ csrf_field() }}
              <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Resume Exam') }}</button>
            </form>
            @elseif($exam_status->exam_scheduled_status == 'expired')
            <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-danger">{{ __('Expired') }}</button>
            @elseif($exam_status->exam_scheduled_status == 'upcoming')
            <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-info">{{ __('Upcoming') }}</button>
            @elseif($exam_status->exam_scheduled_status == 'completed')
              @if ($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c')
                @if ($exam_status->exam_review_by_student == 'y')
                  <a href="{{ route("myexams.view_exam_paper", $exam_status->assign_exam_student_id) }}" class="btn btn-sm me-1 btn-label-success" title="{{ __('View Solution') }}">
                    <i class="fa fa-id-card-o"></i> {{ __('View Exam Paper') }}
                  </a>
                @endif
                <a href="{{ route("myexams.result", $exam_status->assign_exam_student_id) }}" class="btn btn-sm me-1 btn-label-success" title="{{ __('Show Result') }}">
                  <i class="fa fa-id-card-o"></i> {{ __('Show Result') }}
                </a>
                {{-- <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.reattempt_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id]) }}">
                  {{ csrf_field() }}
                  <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Reattempt Exam') }}</button>
                </form> --}}
              @else
              <button type="button" class="btn btn-sm me-1 btn-label-warning">{{ __('Result Not Yet Published') }}</button>
              @endif
            @else
              <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id, 'custom_param' => $course_structure_content_session_id]) }}">
                {{ csrf_field() }}
                <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Start Exam') }}</button>
              </form>
            @endif
          </div>
          @elseif($course_structure_content_session->code=='link')
            @php $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($course_structure_content_session->media_content); @endphp
            <div class="mt-4 mb-2 float-end">
              <a class="btn btn-label-primary" href="{!!$course_structure_content_session->media_content!!}" target="_blank">Open URL <i class="ti ti-arrow-up-right"></i></a>
            </div>
            <div class="clearfix"></div>
            <div class="card academy-content shadow-none border p-1">
              @if($embeddedURL)
              <iframe width="100%" height="380px" src="{{$embeddedURL}}"></iframe>
              @else
              <iframe width="100%" height="480px" src="{!!$course_structure_content_session->media_content!!}"></iframe>
              @endif
            </div>
          @endif
        @elseif(isset($course_structure_content_session->media_path) && $course_structure_content_session->media_path)
          @php
            $media_path = basename($course_structure_content_session->media_path); // To get file name
            $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
            $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
          @endphp
          @if(in_array($ext,['jpg','png','jpeg','jfif']))
            <div class="mt-4 card academy-content shadow-none border p-2">
              <img src="{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}" style="width:100%; height:auto;">
            </div>
          @elseif(in_array($ext,['pdf']))
            @if(!empty($course_structure_content_session->media_path) && App\Helpers\ImageHelper::file_exists_check('course_content/'.$course_structure_content_session->media_path))
            <div class="mt-4 mb-2 float-end">
              <a class="btn btn-label-primary" href="#" onclick="window.open('{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
            </div>
            <div class="clearfix"></div>
            <div class="card academy-content shadow-none border p-1">
              <object data="{{ AWS_PATH_SHOW }}/course_content/{{ $course_structure_content_session->media_path }}" type="application/{{$ext}}" width="100%" height="800px">
                <p class="fs-5 mt-3 text-center"> 
                  Your browser does not support this content viewer. 
                  <br/>
                  <a class="btn btn-label-primary mt-3" href="#" onclick="window.open('{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
                </p>
              </object>
            </div>
            @else
              <img src="{{ asset('images/errors/obj404error.png') }}" alt="Login Limit Reached Illustration" class="d-block m-auto"><br>
              <p class="text-center fs-4">File not found</p>
            @endif
          @elseif(in_array($ext,['txt']))
            @if(!empty($course_structure_content_session->media_path) && App\Helpers\ImageHelper::file_exists_check('course_content/'.$course_structure_content_session->media_path))
              <div class="mt-4 mb-2 float-end">
                <a class="btn btn-label-primary" href="#" onclick="window.open('{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
              </div>
              <div class="clearfix"></div>
              <div class="card academy-content shadow-none border p-1">
                <object data="{{ AWS_PATH_SHOW }}/course_content/{{ $course_structure_content_session->media_path }}" type="text/plain" width="100%" height="800px">
                  <p class="fs-5 mt-3 text-center"> 
                    Your browser does not support this content viewer. 
                    <br/>
                    <a class="btn btn-label-primary mt-3" href="#" onclick="window.open('{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
                  </p>
                </object>
              </div>
            @else
              <img src="{{ asset('images/errors/obj404error.png') }}" alt="Login Limit Reached Illustration" class="d-block m-auto"><br>
              <p class="text-center fs-4">File not found</p>
            @endif
          @elseif(in_array($ext,['mp3']))
            <audio class="w-100 mt-4" id="plyr-audio-player" controls>
              <source src="{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}" type="audio/mp3">
              Your browser does not support the video tag.
            </audio>
          @elseif(in_array($ext,['csv']))
            @php        
            $filePath = App\Helpers\ImageHelper::file_get_content('course_content',$course_structure_content_session->media_path);
            $data = [];
            if (($handle = fopen($filePath, 'r')) !== false) {
                while (($row = fgetcsv($handle)) !== false) {
                    $data[] = $row;
                }
                fclose($handle);
            }
            @endphp
            <div class="d-flex flex-column flex-md-row gap-4 justify-content-md-between justify-content-start mb-0 mt-2">
              <h5 class="card-header"></h5>                   
              <a href="{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}" class="btn btn-primary waves-light d-flex"><i class="ti ti-file-download"></i>Donwload as csv</a>
            </div>
            <div class="table-responsive text-nowrap mt-4">
              <table cellpadding="0" cellspacing="0" border="0" class="table table-bordered">
              @foreach ($data as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
              @endforeach
              </table>
            </div>
          @elseif(in_array($ext,['xls','ppt','xlsm','doc','docx','xlsx']))
            @php        
            $filePath = AWS_PATH_SHOW.'/course_content/' . $course_structure_content_session->media_path;
            //$filePath = public_path('lms_media'.$filePath);            
            @endphp
            <div class="light-style">
              <div class="light-style custom-option d-flex flex-column flex-md-row justify-content-md-between justify-content-start mb-0 mt-2 p-5">
                <a href="{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}" class="form-control btn waves-effect btn  waves-light d-flex"><i class="ti ti-file-download"></i>Download as {{$ext}}</a>
              </div>
            </div>
          @elseif(in_array($ext,['mp4']))
            <div class="mt-4 card academy-content shadow-none border p-2">
            <video
              class="w-100"
              id="plyr-video-player"
              playsinline
              controls>
              <source
                src="{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}"
                type="video/mp4" />
                Your browser does not support the video tag.
            </video>
            </div>
            @elseif(empty($ext))
              <div class="mt-4 mb-2 float-end">
                <a class="btn btn-label-primary" href="{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}/{{ $launch_url }}" target="_blank"><i class="ti ti-arrows-maximize"></i> Full-Screen</a>
              </div>
              <div class="clearfix"></div>
              <div class="card academy-content shadow-none border p-2">
              <iframe width="100%" height="480px" src="{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}/{{ $launch_url }}"></iframe>
              </div>
            @endif
          
        @else
          <div class="mt-4 card academy-content shadow-none border p-2">
            {!!$course_structure_content_session->media_content!!}
          </div>
        @endif
      </div>
    </div>
  </div>
  <div class="col-3">
    <div class="accordion stick-top accordion-bordered course-content-fixed" id="collapse0">
      {!!$structure_hierarchy!!}      
    </div>
  </div>
</div>
@endsection
