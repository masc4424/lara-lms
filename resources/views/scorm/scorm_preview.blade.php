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
        scormUrl: '{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}/{{ $launch_url }}'
    };

    let apiInitialized = false;
    let scormData = {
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

    // SCORM 1.2 API
    window.API = {
        Initialize: function(parameter) {
            console.log('SCORM Initialize called');
            apiInitialized = true;
            hideLoadingOverlay();
            return "true";
        },
        
        Terminate: function(parameter) {
            console.log('SCORM Terminate called');
            saveScormProgress();
            apiInitialized = false;
            return "true";
        },
        
        GetValue: function(element) {
            console.log('GetValue:', element);
            return scormData[element] || "";
        },
        
        SetValue: function(element, value) {
            console.log('SetValue:', element, '=', value);
            scormData[element] = value;
            
            if (element === 'cmi.core.lesson_status' || 
                element === 'cmi.core.lesson_location' || 
                element === 'cmi.suspend_data') {
                saveScormProgress();
            }
            return "true";
        },
        
        Commit: function(parameter) {
            console.log('SCORM Commit called');
            saveScormProgress();
            return "true";
        },
        
        GetLastError: function() {
            return "0";
        },
        
        GetErrorString: function(errorCode) {
            return "No error";
        },
        
        GetDiagnostic: function(errorCode) {
            return "No diagnostic available";
        }
    };

    // SCORM 2004 API (alias)
    window.API_1484_11 = window.API;

    function hideLoadingOverlay() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
    }

    function saveScormProgress() {
        if (!window.scormConfig.courseStructureContentSessionId || !window.scormConfig.userId) {
            console.warn('Missing required configuration for saving SCORM progress');
            return;
        }
        
        const status = scormData['cmi.core.lesson_status'] || 'incomplete';
        const location = scormData['cmi.core.lesson_location'] || '';
        const suspendData = scormData['cmi.suspend_data'] || '';
        const score = scormData['cmi.core.score.raw'] || null;
        
        let progress = '0';
        if (status === 'completed' || status === 'passed') {
            progress = '100';
        } else if (status === 'incomplete' || status === 'failed') {
            progress = '50';
        }

        fetch('/course/save-scorm-progress', {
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

    function loadScormProgress() {
        fetch('/course/get-scorm-progress', {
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
            
            if (data && data.location) {
                scormData['cmi.core.lesson_location'] = data.location;
            }
            if (data && data.suspend_data) {
                scormData['cmi.suspend_data'] = data.suspend_data;
            }
            if (data && data.status) {
                scormData['cmi.core.lesson_status'] = data.status;
            }
        })
        .catch(error => console.log('Error loading progress:', error));
    }

    console.log('SCORM API defined and ready');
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
        
        // Verify API is available
        if (typeof window.API === 'undefined') {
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
        }, 30000);
        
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