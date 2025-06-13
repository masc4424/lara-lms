@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.index')}}">{{__('adminstaticword.Course')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.content',$row->id)}}">{{$row->title}}</a>
</li>
@endsection
@section('hasCollapsedMenu', 'layout-menu-collapsed')
@section('title', $title)
@section('body')

@if($course_structure_content_session->code == 'scorm')
<script>
    window.scormConfig = {
        courseStructureContentSessionId: {{ $course_structure_content_session_id }},
        userId: {{ $user_id }},
        itemId: '{{ $item_id }}',
        scormUrl: '{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}/{{ $launch_url }}',
        scormVersion: '{{ $scorm_version }}'  
    };

    let apiInitialized = false;
    let scormData = {};

    // Default SCORM 1.2 data structure
    const scorm12Default = {
        'cmi.core.lesson_status': 'not attempted',
        'cmi.core.lesson_location': '',
        'cmi.suspend_data': '',
        'cmi.core.score.raw': '',
        'cmi.core.score.max': '100',
        'cmi.core.score.min': '0',
        'cmi.core.exit': '',
        'cmi.core.session_time': '0000:00:00',
        'cmi.core.total_time': '0000:00:00'
    };

    // Default SCORM 2004 data structure
    const scorm2004Default = {
        'cmi.completion_status': 'incomplete',
        'cmi.success_status': 'unknown',
        'cmi.location': '',
        'cmi.suspend_data': '',
        'cmi.score.raw': '',
        'cmi.score.max': '100',
        'cmi.score.min': '0',
        'cmi.exit': '',
        'cmi.session_time': 'PT0H0M0S',
        'cmi.total_time': 'PT0H0M0S'
    };

    function detectScormVersion() {
        if (window.scormConfig.scormVersion.includes("2004")) {
            scormData = {...scorm2004Default};
            return "2004";
        } else {
            scormData = {...scorm12Default};
            return "1.2";
        }
    }

    const version = detectScormVersion();

    function hideLoadingOverlay() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
    }

    // -------- SCORM 1.2 API --------
    const SCORM12_API = {
        LMSInitialize: function() {
            console.log('SCORM 1.2 Initialize called');
            apiInitialized = true;
            hideLoadingOverlay();
            return "true";
        },
        LMSSetValue: function(element, value) {
            console.log('SCORM 1.2 SetValue:', element, '=', value);
            scormData[element] = value;
            saveScormProgress();
            return "true";
        },
        LMSGetValue: function(element) {
            console.log('SCORM 1.2 GetValue:', element);
            return scormData[element] || "";
        },
        LMSCommit: function() {
            console.log('SCORM 1.2 Commit called');
            saveScormProgress();
            return "true";
        },
        LMSFinish: function() {
            console.log('SCORM 1.2 Terminate called');
            saveScormProgress();
            apiInitialized = false;
            return "true";
        },
        LMSGetLastError: () => "0",
        LMSGetErrorString: () => "No error",
        LMSGetDiagnostic: () => "No diagnostic available"
    };

    // -------- SCORM 2004 API --------
    const SCORM2004_API = {
        Initialize: function() {
            console.log('SCORM 2004 Initialize called');
            apiInitialized = true;
            hideLoadingOverlay();
            return "true";
        },
        SetValue: function(element, value) {
            console.log('SCORM 2004 SetValue:', element, '=', value);
            scormData[element] = value;
            saveScormProgress();
            return "true";
        },
        GetValue: function(element) {
            console.log('SCORM 2004 GetValue:', element);
            return scormData[element] || "";
        },
        Commit: function() {
            console.log('SCORM 2004 Commit called');
            saveScormProgress();
            return "true";
        },
        Terminate: function() {
            console.log('SCORM 2004 Terminate called');
            saveScormProgress();
            apiInitialized = false;
            return "true";
        },
        GetLastError: () => "0",
        GetErrorString: () => "No error",
        GetDiagnostic: () => "No diagnostic available"
    };

    // -------- API Assignment --------
    if (version === "1.2") {
        window.API = SCORM12_API;
    } else {
        window.API_1484_11 = SCORM2004_API;
    }

    function saveScormProgress() {
      if (!window.scormConfig.courseStructureContentSessionId || !window.scormConfig.userId) {
          console.warn('Missing configuration for saving SCORM progress');
          return;
      }

      let status = null;
      let location = null;
      let suspendData = null;
      let score = null;
      let progress = null;

      if (version === "1.2") {
          status = scormData.hasOwnProperty('cmi.core.lesson_status') ? scormData['cmi.core.lesson_status'] : null;
          location = scormData.hasOwnProperty('cmi.core.lesson_location') ? scormData['cmi.core.lesson_location'] : null;
          suspendData = scormData.hasOwnProperty('cmi.suspend_data') ? scormData['cmi.suspend_data'] : null;
          score = scormData.hasOwnProperty('cmi.core.score.raw') ? parseFloat(scormData['cmi.core.score.raw']) : null;
      } else {
          status = scormData.hasOwnProperty('cmi.completion_status') ? scormData['cmi.completion_status'] : null;
          location = scormData.hasOwnProperty('cmi.location') ? scormData['cmi.location'] : null;
          suspendData = scormData.hasOwnProperty('cmi.suspend_data') ? scormData['cmi.suspend_data'] : null;
          score = scormData.hasOwnProperty('cmi.score.raw') ? parseFloat(scormData['cmi.score.raw']) : null;

          let progressMeasure = scormData['cmi.progress_measure'];
          progress = (progressMeasure != null && progressMeasure !== '') 
              ? parseInt(parseFloat(progressMeasure) * 100)
              : null;
      }

      fetch('/teacher/course-mgt/contents/course/save-scorm-progress', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
              course_structure_content_session_id: window.scormConfig.courseStructureContentSessionId,
              item_id: window.scormConfig.itemId,
              data: JSON.stringify(scormData),
              status: status,
              score: score,
              progress: progress,
              suspend_data: suspendData,
              location: location
          })
      })
      .then(response => response.json())
      .then(data => {
          console.log('Progress saved:', data);
      })
      .catch(error => {
          console.error('Error saving progress:', error);
      });
  }


    // Load previous saved data:
    function loadScormProgress() {
        fetch('/teacher/course-mgt/contents/course/get-scorm-progress', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                course_structure_content_session_id: window.scormConfig.courseStructureContentSessionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.data) {
                try {
                    const savedData = JSON.parse(data.data);
                    Object.assign(scormData, savedData);
                } catch (e) {
                    console.log('No valid saved data found');
                }
            }

            if (version === "1.2") {
                if (data && data.location) scormData['cmi.core.lesson_location'] = data.location;
                if (data && data.suspend_data) scormData['cmi.suspend_data'] = data.suspend_data;
                if (data && data.status) scormData['cmi.core.lesson_status'] = data.status;
            } else {
                if (data && data.location) scormData['cmi.location'] = data.location;
                if (data && data.suspend_data) scormData['cmi.suspend_data'] = data.suspend_data;
                if (data && data.status) scormData['cmi.completion_status'] = data.status;
            }
        })
        .catch(error => console.log('Error loading progress:', error));
    }

    console.log('SCORM API loaded for version:', version);
</script>
@endif

<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex">
            <div class="w-px-30"><a href="{{route('teacher.course.content',$row->id)}}"><i class="ti ti-arrow-left ti-sm me-2"></i></a></div>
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
          @elseif($course_structure_content_session->code=='quiz' || $course_structure_content_session->code=='assignment')
            <div class="d-flex">
              @if(!$isExpired)
                <span class="btn btn-label-primary btn-sm">{{ $expirationMessage }}</span>
              @else
                <span class="btn btn-label-secondary btn-sm">Expired for students</span>
              @endif
            </div> 
            <div class="d-flex mt-5 justify-content-center">
            @php 

            $exam_status = getexaminationState($course_structure_content_session->media_content,Auth::User()->id,$course_structure_content_session_id);            

            
            @endphp
            @if($exam_status && $exam_status->exam_scheduled_status=='resume_exam')
            <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{route('myexams.resume_exam',['slug' => str_slug($course_structure_content_session->media_title), 'id' => $course_structure_content_session->media_content,'custom_param' => $course_structure_content_session_id])}}">{{csrf_field()}}<button type="submit" name="processed_examination" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-arrow-right ti-sm me-1"></i> Resume {{ucfirst($course_structure_content_session->code)}}</button></form>
            @else
            <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{route('myexams.preprocessing',['slug' => str_slug($course_structure_content_session->media_title), 'id' => $course_structure_content_session->media_content,'custom_param' => $course_structure_content_session_id])}}">{{csrf_field()}}<button type="submit" name="processed_examination" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-arrow-right ti-sm me-1"></i> Start {{ucfirst($course_structure_content_session->code)}}</button></form>
            @endif
            @if($exam_status && $exam_status->exam_scheduled_status=='completed' && $exam_status->exam_type=='a')
            <a href="{{route('teacher.examination.student_summary',$course_structure_content_session->media_content)}}" class="btn btn-label-success btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-eye ti-sm me-1"></i> Check Paper</a>
            @endif
            </div>
            @elseif($course_structure_content_session->code=='survey')
              <div class="d-flex mt-5 justify-content-center">
                <a href="{{ route('teacher.survey.survey_view_response', ['id' => $course_structure_content_session->media_content, 'cid' => $course, 'sid' => $course_structure_content_session->course_structure_id]) }}" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect">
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
                <h5 class="card-header"></h5>                   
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
                <a class="btn btn-label-primary" href="{{route('scorm.preview', [$course->id, $course_structure_content_session_id])}}" target="_blank"><i class="ti ti-arrows-maximize"></i> Full-Screen</a>
              </div>
              <div class="clearfix"></div>
              <div class="card academy-content shadow-none border p-2">
                <div id="scormContainer" style="display: none;">
                  <!-- Iframe will be inserted here dynamically -->
                </div>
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

@section('scripts')
   @if($course_structure_content_session->code == 'scorm')
      <script>
          document.addEventListener('DOMContentLoaded', function() {
              console.log('DOM loaded, setting up SCORM...');
              
              if (typeof window.API === 'undefined' && typeof window.API_1484_11 === 'undefined') {
                    console.error('SCORM API not found!');
                    return;
              }
              
              console.log('SCORM API found, loading progress...');
              
              loadScormProgress();
              
              setTimeout(function() {
                  createScormIframe();
              }, 1000);
              
              setInterval(function() {
                  if (apiInitialized) {
                      saveScormProgress();
                  }
              }, 30000);
              
              window.addEventListener('beforeunload', function() {
                  if (apiInitialized) {
                      saveScormProgress();
                  }
              });
          });
          
          function createScormIframe() {
              console.log('Creating SCORM iframe...');
              
              const container = document.getElementById('scormContainer');
              const loadingOverlay = document.getElementById('loadingOverlay');
              
              if (!container) {
                  console.error('SCORM container not found');
                  return;
              }
              
              // Create iframe
              const iframe = document.createElement('iframe');
              iframe.id = 'scormFrame';
              iframe.width = '100%';
              iframe.height = '480px';
              iframe.src = window.scormConfig.scormUrl;
              iframe.style.border = 'none';
              
              iframe.addEventListener('load', function() {
                  console.log('SCORM iframe loaded successfully');
                  
                  if (loadingOverlay) {
                      loadingOverlay.style.display = 'none';
                  }
                  container.style.display = 'block';
                  
                  setTimeout(function() {
                      console.log('Testing SCORM API...');
                      console.log('API available:', typeof window.API !== 'undefined');
                      console.log('API methods:', Object.keys(window.API || {}));
                  }, 2000);
              });
              
              iframe.addEventListener('error', function(e) {
                  console.error('SCORM iframe error:', e);
                  if (loadingOverlay) {
                      loadingOverlay.innerHTML = '<p class="text-danger">Error loading SCORM content</p>';
                  }
              });
              
              container.appendChild(iframe);
              
              console.log('SCORM iframe created and inserted');
          }
      </script>
    @endif
@endsection