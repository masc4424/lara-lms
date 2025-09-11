@extends('scorm/layouts.master')
<!-- @section('title', __('adminstaticword.Examination') .' '.__('adminstaticword.Center')) -->

@section('stylesheets')

@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


<script>
    window.scormConfig = {
        courseStructureContentSessionId: {{ $course_structure_content_session_id }},
        userId: {{ $user_id }},
        itemId: '{{ $item_id }}',
        //scormUrl: '{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}/{{ $launch_url }}',
        //scormUrl: '{{ \App\Helpers\ImageHelper::file_get_path("scorm_packages/" . $course_structure_content_session->media_path . "/" . $launch_url) }}',
        //scormUrl: '{{ URL::to("lms_media") }}/scorm_packages/{{$course_structure_content_session->media_path}}/{{ $launch_url }}',
        //scormUrl: '{{ \App\Helpers\ImageHelper::scorm_file_get_path("scorm_packages/" . $course_structure_content_session->media_path . "/" . $launch_url) }}',
        scormUrl: '{{ $scorm_file_url }}',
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

      fetch('/course/save-scorm-progress', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
              course_structure_content_session_id: window.scormConfig.courseStructureContentSessionId,
              user_id:window.scormConfig.userId,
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
        fetch('/course/get-scorm-progress', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
              course_structure_content_session_id: window.scormConfig.courseStructureContentSessionId,
              user_id:window.scormConfig.userId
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

<div class=" py-3">
  <div class="card shadow-sm border-0" style="height: calc(100vh - 80px);">
    <div class="card-body p-0 h-100">
      <div id="scormContainer" class="w-100 h-100 d-flex justify-content-center align-items-center">
        <!-- iframe will be inserted dynamically -->
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, setting up SCORM...');
        const sidebar = document.querySelector('.layout-menu');
        if (sidebar) {
            sidebar.classList.add('collapsed'); 
        }
        
        if (typeof window.API === 'undefined' && typeof window.API_1484_11 === 'undefined') {
            console.error('SCORM API not found!');
            return;
        }
        console.log('SCORM API found, loading progress...');
        
        // Load existing progress
        loadScormProgress();
        
        // Wait a bit, then create the iframe
        setTimeout(function() {
            createScormIframe();
        }, 1000);
        
        // Auto-save progress periodically
        setInterval(function() {
            if (apiInitialized) {
                saveScormProgress();
            }
        }, 10000);
        
        // Save progress when user leaves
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
    
        const iframe = document.createElement('iframe');
        iframe.id = 'scormFrame';
        iframe.src = window.scormConfig.scormUrl;
        iframe.className = 'w-100 h-100 border-0';
        iframe.setAttribute('allowfullscreen', true);
        // iframe.style.background = "#fff"; // optional
        container.appendChild(iframe);
        container.style.display = 'block';
        // Create iframe
        // const iframe = document.createElement('iframe');
        // iframe.id = 'scormFrame';
        // iframe.width = '100%';
        // iframe.height = '480px';
        // iframe.src = window.scormConfig.scormUrl;
        // iframe.style.border = 'none';
        
        // Add load event listener
        iframe.addEventListener('load', function() {
            console.log('SCORM iframe loaded successfully');
            
            // Hide loading, show iframe
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
            container.style.display = 'block';
            
            // Test API connectivity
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
        
        // Insert iframe
        container.appendChild(iframe);
        
        console.log('SCORM iframe created and inserted');
    }
</script>
@endsection