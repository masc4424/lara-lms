@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('course.index')}}">Active Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('course.content',$row->id)}}">{{$row->title}} ({{$row->course_code}})</a>
</li>
@endsection
@section('hasCollapsedMenu', 'layout-menu-collapsed')
@section('title', $title)
@section('body')

<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex">
            <div class="w-px-30"><a href="{{route('course.content',$row->id)}}"><i class="ti ti-arrow-left ti-sm me-2"></i></a></div>
            <div><h5>{{$course_structure_content_session->media_title}}</h5></div>
          </div>
          <div style="width:160px; text-align:right">{!!$content_navigation!!}</div>
        </div>
        @if($course_structure_content_session->media_content)
          @if($course_structure_content_session->code=='video')
            @php $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($course_structure_content_session->media_content); @endphp
            <div class="mt-4 card academy-content shadow-none border p-2">
              <iframe width="100%" height="380px" src="{{$embeddedURL}}"></iframe>
            </div>
       {{--  @elseif($course_structure_content_session->code=='quiz' || $course_structure_content_session->code=='assignment')
           <div class="d-flex">
            @if(!$isExpired)
                <span class="btn btn-label-primary btn-sm">{{ $expirationMessage }}</span>
              @else
               <span class="btn btn-label-secondary btn-sm">Expired for students</span>
              @endif
          </div>  
          <div class="d-flex mt-4 justify-content-center">
            @php 
            //dd($course_structure_content_session->media_content);
            $exam_status = getexaminationState($course_structure_content_session->media_content,Auth::User()->id,$course_structure_content_session_id); 
            //dd($exam_status);
            @endphp
            @if(isset($exam_status) && $exam_status)
              @if($exam_status->exam_scheduled_status=='completed')

                @if($exam_status->result_publish_type=='i' || $exam_status->result_process_status == 'c')
                <button type="button" class="btn btn-sm me-1 btn-label-success">Result already Published</button>
                @else
                <button type="button" class="btn btn-sm me-1 btn-label-warning">{{ __('Result Not Yet Published') }}</button>
                @endif

              @elseif($exam_status->exam_scheduled_status=='expired')
                <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-danger">{{ __('Expired') }}</button>

              @elseif($exam_status->exam_scheduled_status=='upcoming')
                <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-info">{{ __('Upcoming') }}</button>

              @elseif($exam_status->exam_scheduled_status=='yet_to_start')
                <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{route('myexams.preprocessing',['slug' => str_slug($course_structure_content_session->media_title), 'id' => $course_structure_content_session->media_content])}}">{{csrf_field()}}<button type="submit" name="processed_examination" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-arrow-right ti-sm me-1"></i> Start {{ucfirst($course_structure_content_session->code)}}</button></form>

              @endif
            @endif
            </div> --}}

          @elseif($course_structure_content_session->code=='quiz' || $course_structure_content_session->code=='assignment')
            <div class="d-flex mt-4 justify-content-center">

                <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{route('myexams.preprocessing',['slug' => str_slug($course_structure_content_session->media_title), 'id' => $course_structure_content_session->media_content])}}">{{csrf_field()}}<button type="submit" name="processed_examination" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-arrow-right ti-sm me-1"></i> View {{ucfirst($course_structure_content_session->code)}}</button></form>


            </div> 
           

          @elseif($course_structure_content_session->code=='survey')
              <div class="d-flex mt-5 justify-content-center">
                <a href="{{ route('survey.survey_view_response', ['id' => $course_structure_content_session->media_content, 'cid' => $course, 'sid' => $course_structure_content_session->course_structure_id]) }}" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect">
                  <i class="ti ti-hand-move ti-sm me-1"></i> View response
                </a>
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
          @elseif($course_structure_content_session->code=='page')
            <div class="mt-4 card academy-content shadow-none border p-2">
              {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($course_structure_content_session->media_content) !!}
            </div>
          @else
            <div class="mt-4 card academy-content shadow-none border p-2">
              {!!$course_structure_content_session->media_content!!}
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
            <img src="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}" style="width:100%; height:auto;">
          </div>
          @elseif(in_array($ext,['pdf']))
            @if(!empty($course_structure_content_session->media_path) && App\Helpers\ImageHelper::file_exists_check('course_content/'.$course_structure_content_session->media_path))
            <div class="mt-4 mb-2 float-end">
              <a class="btn btn-label-primary" href="#" onclick="window.open('{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
            </div>
            <div class="clearfix"></div>
            <div class="card academy-content shadow-none border p-1">
              <object data="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}" type="application/{{$ext}}" width="100%" height="800px">
                <p class="fs-5 mt-3 text-center"> 
                  Your browser does not support this content viewer. 
                  <br/>
                  <a class="btn btn-label-primary mt-3" href="#" onclick="window.open('{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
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
                <a class="btn btn-label-primary" href="#" onclick="window.open('{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
              </div>
              <div class="clearfix"></div>
              <div class="card academy-content shadow-none border p-1">
                <object data="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}" type="text/plain" width="100%" height="800px">
                  <p class="fs-5 mt-3 text-center"> 
                    Your browser does not support this content viewer. 
                    <br/>
                    <a class="btn btn-label-primary mt-3" href="#" onclick="window.open('{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>
                  </p>
                </object>
              </div>
            @else
              <img src="{{ asset('images/errors/obj404error.png') }}" alt="Login Limit Reached Illustration" class="d-block m-auto"><br>
              <p class="text-center fs-4">File not found</p>
            @endif
          @elseif(in_array($ext,['mp3']))
            <audio class="w-100 mt-4" id="plyr-audio-player" controls>
              <source src="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}" type="audio/mp3">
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
              <a href="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}" class="btn btn-primary waves-light d-flex"><i class="ti ti-file-download"></i>Donwload as csv</a>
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
          {{-- @elseif(in_array($ext,['xls','ppt','xlsm','doc','docx','xlsx']))
            @php        
            $filePath = App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path);
            @endphp
            <div class="light-style">
              <div class="light-style custom-option d-flex flex-column flex-md-row justify-content-md-between justify-content-start mb-0 mt-2 p-5">
                <a href="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}" class="form-control btn waves-effect btn  waves-light d-flex"><i class="ti ti-file-download"></i>Download as {{$ext}}</a>
              </div>
            </div> --}}
            @elseif(in_array($ext,['ppt','pptx']))

              @php        
                  $fileUrl = App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path);
              @endphp

              {{-- Download button --}}
              <div class="mt-4 mb-2 float-end">
                  <a class="btn btn-label-primary" href="{{$fileUrl}}" target="_blank">
                      Download PPT <i class="ti ti-file-download"></i>
                  </a>
              </div>

              <div class="clearfix"></div>

              {{-- PPT Viewer --}}
              <div class="card academy-content shadow-none border p-2">
                  <iframe 
                      src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($fileUrl) }}" 
                      width="100%" 
                      height="600px" 
                      frameborder="0">
                  </iframe>
              </div>
          @elseif(in_array($ext,['xls','xlsm','doc','docx','xlsx']))
            @php        
            $filePath = App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path);
            @endphp
            <div class="light-style">
              <div class="light-style custom-option d-flex flex-column flex-md-row justify-content-md-between justify-content-start mb-0 mt-2 p-5">
                <a href="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}" class="form-control btn waves-effect btn  waves-light d-flex"><i class="ti ti-file-download"></i>Download as {{$ext}}</a>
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
                  src="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}"
                  type="video/mp4" />
                  <!-- <track src="{{AWS_PATH_SHOW}}/course_content/sample.vtt" kind="subtitles" srclang="en" label="English" default> -->
                  Your browser does not support the video tag.
              </video>
            </div>
             {{-- @elseif(empty($ext))
              <div class="mt-4 mb-2 float-end">
                <a class="btn btn-label-primary" href="{{route('scorm.preview', [$encrypted_url])}}" target="_blank"><i class="ti ti-arrows-maximize"></i> Full-Screen</a>
              </div>
              <div class="clearfix"></div>
              <div class="card academy-content shadow-none border p-2">
                <div id="scormContainer" style="display: none;">
                  <!-- Iframe will be inserted here dynamically -->
                </div>
              </div>
            @endif --}}
          @elseif(empty($ext))
            <div class="mt-4 mb-2 float-end">
              <a class="btn btn-label-primary" href="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}/story.html" target="_blank"><i class="ti ti-arrows-maximize"></i> Full-Screen</a>
            </div>
            <div class="clearfix"></div>
            <div class="card academy-content shadow-none border p-2">
            <iframe width="100%" height="480px" src="{{App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path)}}/story.html"></iframe>
            </div>
          @endif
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
