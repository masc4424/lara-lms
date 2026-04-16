@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('course.index')}}">Active Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('course.content',$row->id)}}">{{$row->title}}</a>
</li>
@endsection
@section('hasCollapsedMenu', 'layout-menu-collapsed')
@section('title', $title)

<script>
    window.scormConfig = {
        courseStructureContentSessionId: {{ $course_structure_content_session_id }},
        userId: {{ $user_id }},
        itemId: '{{ $item_id }}',
        scormUrl: '{{ \App\Helpers\ImageHelper::scorm_file_get_path("scorm_packages/" . $course_structure_content_session->media_path . "/" . $launch_url) }}',
        scormVersion: '{{ $scorm_version }}'
    };

    let apiInitialized = false;
    let scormData = {};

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
        const o = document.getElementById('loadingOverlay');
        if (o) o.style.display = 'none';
    }

    const SCORM12_API = {
        LMSInitialize: function() {
            console.log('[SCORM 1.2] LMSInitialize');
            apiInitialized = true;
            hideLoadingOverlay();
            return "true";
        },
        LMSSetValue: function(element, value) {
            console.log('[SCORM 1.2] SetValue:', element, '=', value);
            scormData[element] = value;
            saveScormProgress();
            return "true";
        },
        LMSGetValue: function(element) {
            return scormData[element] !== undefined ? String(scormData[element]) : "";
        },
        LMSCommit: function() {
            saveScormProgress();
            return "true";
        },
        LMSFinish: function() {
            console.log('[SCORM 1.2] LMSFinish');
            saveScormProgress();
            apiInitialized = false;
            return "true";
        },
        LMSGetLastError: () => "0",
        LMSGetErrorString: () => "No error",
        LMSGetDiagnostic: () => "No diagnostic available"
    };

    const SCORM2004_API = {
        Initialize: function() {
            console.log('[SCORM 2004] Initialize');
            apiInitialized = true;
            hideLoadingOverlay();
            return "true";
        },
        SetValue: function(element, value) {
            scormData[element] = value;
            saveScormProgress();
            return "true";
        },
        GetValue: function(element) {
            return scormData[element] !== undefined ? String(scormData[element]) : "";
        },
        Commit: function() {
            saveScormProgress();
            return "true";
        },
        Terminate: function() {
            console.log('[SCORM 2004] Terminate');
            saveScormProgress();
            apiInitialized = false;
            return "true";
        },
        GetLastError: () => "0",
        GetErrorString: () => "No error",
        GetDiagnostic: () => "No diagnostic available"
    };

    if (version === "1.2") {
        window.API = SCORM12_API;
    } else {
        window.API_1484_11 = SCORM2004_API;
    }

    function saveScormProgress() {
        if (!window.scormConfig.courseStructureContentSessionId) return;
        let status, location, suspendData, score, progress = null;
        if (version === "1.2") {
            status      = scormData['cmi.core.lesson_status'] || null;
            location    = scormData['cmi.core.lesson_location'] || null;
            suspendData = scormData['cmi.suspend_data'] || null;
            score       = parseFloat(scormData['cmi.core.score.raw']) || null;
        } else {
            status      = scormData['cmi.completion_status'] || null;
            location    = scormData['cmi.location'] || null;
            suspendData = scormData['cmi.suspend_data'] || null;
            score       = parseFloat(scormData['cmi.score.raw']) || null;
            const pm    = scormData['cmi.progress_measure'];
            progress    = (pm != null && pm !== '') ? parseInt(parseFloat(pm) * 100) : null;
        }
        fetch('/course-mgt/contents/course/save-scorm-progress', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                course_structure_content_session_id: window.scormConfig.courseStructureContentSessionId,
                item_id: window.scormConfig.itemId,
                data: JSON.stringify(scormData),
                status, score, progress,
                suspend_data: suspendData,
                location
            })
        })
        .then(r => r.json())
        .then(d => console.log('Progress saved:', d))
        .catch(e => console.error('Error saving:', e));
    }

    function loadScormProgress() {
        return fetch('/course-mgt/contents/course/get-scorm-progress', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                course_structure_content_session_id: window.scormConfig.courseStructureContentSessionId
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data && data.data) {
                try {
                    const savedData = JSON.parse(data.data);
                    const allowedKeys = [
                        'cmi.core.lesson_location', 'cmi.suspend_data',
                        'cmi.core.score.raw', 'cmi.core.score.max',
                        'cmi.core.score.min', 'cmi.core.total_time',
                        'cmi.location', 'cmi.score.raw', 'cmi.score.max',
                        'cmi.score.min', 'cmi.total_time', 'cmi.progress_measure'
                    ];
                    allowedKeys.forEach(key => {
                        if (savedData.hasOwnProperty(key) && savedData[key] !== '') {
                            scormData[key] = savedData[key];
                        }
                    });
                } catch(e) { console.warn('Could not parse saved data'); }
            }
            if (version === "1.2") {
                if (data && data.location)     scormData['cmi.core.lesson_location'] = data.location;
                if (data && data.suspend_data) scormData['cmi.suspend_data']          = data.suspend_data;
                scormData['cmi.core.lesson_status'] =
                    (data && (data.status === 'completed' || data.status === 'passed'))
                    ? data.status : 'not attempted';
                scormData['cmi.core.exit']         = '';
                scormData['cmi.core.session_time'] = '0000:00:00';
            } else {
                if (data && data.location)     scormData['cmi.location']     = data.location;
                if (data && data.suspend_data) scormData['cmi.suspend_data'] = data.suspend_data;
                scormData['cmi.completion_status'] =
                    (data && data.status === 'completed') ? 'completed' : 'incomplete';
                scormData['cmi.exit']         = '';
                scormData['cmi.session_time'] = 'PT0H0M0S';
            }
            console.log('SCORM data loaded:', scormData);
        })
        .catch(e => console.warn('Error loading progress:', e));
    }
</script>

@section('body')
<div class="row invoice-preview mt-3 scorm-container">
  <div class="col-9 mb-md-0 p-0">
    <div class="scorm">
      <div class="card">
        <div class="card-header pb-1">
          <div class="d-flex justify-content-between">
            <div class="d-flex">
              <a href="{{route('course.content',$row->id)}}">
                <i class="ti ti-arrow-left ti-sm me-2"></i>
              </a>
              <h5>{{$course_structure_content_session->media_title}}</h5>
            </div>
            <div>{!!$content_navigation!!}</div>
          </div>
        </div>
        <div class="card-body p-2">
          <div class="mt-4 mb-2 float-end">
            <a class="btn btn-label-primary"
               href="{{route('scorm.preview', [$encrypted_url])}}"
               target="_blank">
              <i class="ti ti-arrows-maximize"></i> Full-Screen
            </a>
          </div>
          <div class="clearfix"></div>
          <div class="card academy-content shadow-none">
            <div id="scormContainer" style="display:none;" class="mb-n2">
            </div>
          </div>
        </div>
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
<script>
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            window.location.reload(true);
        }
    });

    window.addEventListener('unload', function() {});

    document.addEventListener('DOMContentLoaded', function() {
        console.log('[SCORM] DOM ready, version:', version);

        loadScormProgress().then(function() {
            createScormIframe();
        });

        setInterval(function() {
            if (apiInitialized) saveScormProgress();
        }, 30000);

        window.addEventListener('beforeunload', function() {
            if (apiInitialized) saveScormProgress();
        });
    });

    function createScormIframe() {
        console.log('[SCORM] Creating iframe...');
        const container = document.getElementById('scormContainer');
        if (!container) return;

        const existing = document.getElementById('scormFrame');
        if (existing) {
            existing.src = 'about:blank';
            existing.remove();
        }

        const iframe = document.createElement('iframe');
        iframe.id            = 'scormFrame';
        iframe.width         = '100%';
        iframe.height        = '600px';
        iframe.style.border  = 'none';
        iframe.style.display = 'block';

        const base = window.scormConfig.scormUrl;
        iframe.src = base.includes('?')
            ? base + '&_nocache=' + Date.now()
            : base + '?_nocache=' + Date.now();

        iframe.addEventListener('load', function() {
            console.log('[SCORM] iframe loaded');
            const overlay = document.getElementById('loadingOverlay');
            if (overlay) overlay.style.display = 'none';
            container.style.display = 'block';
        });

        container.appendChild(iframe);
        console.log('[SCORM] iframe src:', iframe.src);
    }
</script>
@endsection