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
<script>
    window.scormConfig = {
        courseStructureContentSessionId: {{ $course_structure_content_session_id }},
        userId: {{ $user_id }},
        itemId: '{{ $item_id }}',
        //scormUrl: '{{AWS_PATH_SHOW}}/course_content/{{$course_structure_content_session->media_path}}/{{ $launch_url }}',
        // scormUrl: '{{ \App\Helpers\ImageHelper::file_get_path("scorm_packages/" . $course_structure_content_session->media_path . "/" . $launch_url) }}',
        // scormUrl: '{{ URL::to("lms_media") }}/scorm_packages/{{$course_structure_content_session->media_path}}/{{ $launch_url }}',
        scormUrl: '{{ \App\Helpers\ImageHelper::scorm_file_get_path("scorm_packages/" . $course_structure_content_session->media_path . "/" . $launch_url) ?? \App\Helpers\ImageHelper::file_get_path("scorm_packages/" . $course_structure_content_session->media_path . "/" . $launch_url) }}',
        scormVersion: '{{ $scorm_version }}'
    };

    let apiInitialized   = false;
    let scormData        = {};
    let failedPopupShown = false;

    // ── Default data structures ───────────────────────────────────────────
    const scorm12Default = {
        'cmi.core.lesson_status':   'not attempted',
        'cmi.core.lesson_location': '',
        'cmi.suspend_data':         '',
        'cmi.core.score.raw':       '',
        'cmi.core.score.max':       '100',
        'cmi.core.score.min':       '0',
        'cmi.core.exit':            '',
        'cmi.core.session_time':    '0000:00:00',
        'cmi.core.total_time':      '0000:00:00'
    };
    const scorm2004Default = {
        'cmi.completion_status': 'incomplete',
        'cmi.success_status':   'unknown',
        'cmi.location':         '',
        'cmi.suspend_data':     '',
        'cmi.score.raw':        '',
        'cmi.score.max':        '100',
        'cmi.score.min':        '0',
        'cmi.exit':             '',
        'cmi.session_time':     'PT0H0M0S',
        'cmi.total_time':       'PT0H0M0S'
    };

    function detectScormVersion() {
        if (window.scormConfig.scormVersion.includes("2004")) {
            scormData = {...scorm2004Default};
            return "2004";
        }
        scormData = {...scorm12Default};
        return "1.2";
    }
    const version = detectScormVersion();

    // ── Overlay helper ────────────────────────────────────────────────────
    function hideLoadingOverlay() {
        const el = document.getElementById('scormLoadingOverlay');
        if (el) el.style.display = 'none';
    }

    // ── SCORM 1.2 API ─────────────────────────────────────────────────────
    const SCORM12_API = {
        LMSInitialize: function() {
            console.log('SCORM 1.2 Initialize called');
            apiInitialized = true;
            hideLoadingOverlay();
            return "true";
        },
        LMSSetValue: function(element, value) {
            scormData[element] = value;
            saveScormProgress();
            return "true";
        },
        LMSGetValue:  function(element) { return scormData[element] || ""; },
        LMSCommit:    function() { saveScormProgress(); return "true"; },
        LMSFinish:    function() {
            saveScormProgress();
            apiInitialized = false;
            return "true";
        },
        LMSGetLastError:   () => "0",
        LMSGetErrorString: () => "No error",
        LMSGetDiagnostic:  () => "No diagnostic available"
    };

    // ── SCORM 2004 API ────────────────────────────────────────────────────
    const SCORM2004_API = {
        Initialize: function() {
            console.log('SCORM 2004 Initialize called');
            apiInitialized = true;
            hideLoadingOverlay();
            return "true";
        },
        SetValue: function(element, value) {
            scormData[element] = value;
            saveScormProgress();
            return "true";
        },
        GetValue:  function(element) { return scormData[element] || ""; },
        Commit:    function() { saveScormProgress(); return "true"; },
        Terminate: function() {
            saveScormProgress();
            apiInitialized = false;
            return "true";
        },
        GetLastError:   () => "0",
        GetErrorString: () => "No error",
        GetDiagnostic:  () => "No diagnostic available"
    };

    if (version === "1.2") {
        window.API = SCORM12_API;
    } else {
        window.API_1484_11 = SCORM2004_API;
    }

    // ── Save progress (debounced 300ms to avoid rapid-fire calls) ─────────
    let saveTimer = null;
    function saveScormProgress() {
        if (!window.scormConfig.courseStructureContentSessionId || !window.scormConfig.userId) return;
        clearTimeout(saveTimer);
        saveTimer = setTimeout(_doSave, 300);
    }
    function _doSave() {
        let status = null, location = null, suspendData = null, score = null, progress = null;

        if (version === "1.2") {
            status      = scormData.hasOwnProperty('cmi.core.lesson_status')   ? scormData['cmi.core.lesson_status']   : null;
            location    = scormData.hasOwnProperty('cmi.core.lesson_location')  ? scormData['cmi.core.lesson_location'] : null;
            suspendData = scormData.hasOwnProperty('cmi.suspend_data')          ? scormData['cmi.suspend_data']         : null;
            score       = scormData.hasOwnProperty('cmi.core.score.raw')        ? parseFloat(scormData['cmi.core.score.raw']) : null;
        } else {
            status      = scormData.hasOwnProperty('cmi.completion_status') ? scormData['cmi.completion_status'] : null;
            location    = scormData.hasOwnProperty('cmi.location')          ? scormData['cmi.location']          : null;
            suspendData = scormData.hasOwnProperty('cmi.suspend_data')      ? scormData['cmi.suspend_data']      : null;
            score       = scormData.hasOwnProperty('cmi.score.raw')         ? parseFloat(scormData['cmi.score.raw']) : null;
            const pm    = scormData['cmi.progress_measure'];
            progress    = (pm != null && pm !== '') ? parseInt(parseFloat(pm) * 100) : null;
        }

        fetch('/student/course/contents/save-scorm-progress', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                course_structure_content_session_id: window.scormConfig.courseStructureContentSessionId,
                item_id:      window.scormConfig.itemId,
                data:         JSON.stringify(scormData),
                status,
                score,
                progress,
                suspend_data: suspendData,
                location
            })
        })
        .then(r => r.json())
        .then(d => console.log('Progress saved:', d))
        .catch(e => console.error('Save error:', e));
    }

    // ── Load progress — returns a Promise ─────────────────────────────────
    function loadScormProgress() {
        return fetch('/student/course/contents/get-scorm-progress', {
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
                try { Object.assign(scormData, JSON.parse(data.data)); } catch(e) {}
            }
            if (version === "1.2") {
                if (data && data.location)     scormData['cmi.core.lesson_location'] = data.location;
                if (data && data.suspend_data) scormData['cmi.suspend_data']         = data.suspend_data;
                if (data && data.status)       scormData['cmi.core.lesson_status']   = data.status;
            } else {
                if (data && data.location)     scormData['cmi.location']          = data.location;
                if (data && data.suspend_data) scormData['cmi.suspend_data']      = data.suspend_data;
                if (data && data.status)       scormData['cmi.completion_status'] = data.status;
            }
        })
        .catch(e => console.warn('Load progress error (non-fatal):', e));
    }

    console.log('SCORM API loaded for version:', version);
</script>

<div class="row invoice-preview mt-3 scorm-container">
  <div class="col-9 mb-md-0 p-0">
    <div class="scorm">
      <div class="card">
        <div class="card-header pb-1">
          <div class="d-flex justify-content-between">
            <div class="d-flex">
              <a href="{{ route('student.course.content', $row->id) }}"><i class="ti ti-arrow-left ti-sm me-2"></i></a>
              <h5>{{$course_structure_content_session->media_title}}</h5>
            </div>
            <div>
              {!!$content_navigation!!}
            </div>
          </div>
        </div>
        <div class="card-body p-2">
          <div class="mt-4 mb-2 float-end">
            <a class="btn btn-label-primary" href="{{route('scorm.preview', [$encrypted_url])}}" target="_blank">
              <i class="ti ti-arrows-maximize"></i> Full-Screen
            </a>
          </div>
          <div class="clearfix"></div>
          <div class="card academy-content shadow-none">

            {{-- Spinner shown immediately, hidden when SCORM initialises --}}
            <div id="scormLoadingOverlay"
                 style="display:flex; flex-direction:column; align-items:center;
                        justify-content:center; min-height:480px; gap:16px;">
              <div class="spinner-border text-primary" style="width:3rem; height:3rem;" role="status"></div>
              <p class="text-muted mb-0">Loading SCORM content…</p>
            </div>

            <div id="scormContainer" style="display:none;" class="mb-n2">
              <!-- Iframe will be inserted here dynamically -->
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
document.addEventListener('DOMContentLoaded', function () {

    if (typeof window.API === 'undefined' && typeof window.API_1484_11 === 'undefined') {
        console.error('SCORM API not found!');
        document.getElementById('scormLoadingOverlay').innerHTML =
            '<p class="text-danger p-4">SCORM API failed to initialise. Please refresh the page.</p>';
        return;
    }

    // ── KEY OPTIMISATION: run progress load and iframe creation in PARALLEL ──
    // Old: loadScormProgress() → wait 1000ms → createScormIframe()  (~1.2s wasted)
    // New: both start at the same time — no artificial delay
    Promise.all([
        loadScormProgress(),
        createScormIframe()
    ]).catch(e => console.warn('Startup error (non-fatal):', e));

    // Auto-save every 30s while active
    setInterval(function () {
        if (apiInitialized) saveScormProgress();
    }, 30000);

    // Save on page leave (bypass debounce)
    window.addEventListener('beforeunload', function () {
        if (apiInitialized) _doSave();
    });

    // Don't reload iframe on tab switch — crashes SCORM packages (CPProjInit error)
    document.addEventListener('visibilitychange', function () {
        if (document.hidden && apiInitialized) saveScormProgress();
    });
});

function createScormIframe() {
    return new Promise(function (resolve) {
        const container = document.getElementById('scormContainer');
        if (!container) { resolve(); return; }

        const iframe        = document.createElement('iframe');
        iframe.id           = 'scormFrame';
        iframe.width        = '100%';
        iframe.height       = '600px';
        iframe.src          = window.scormConfig.scormUrl;
        iframe.style.border = 'none';
        iframe.allow        = 'fullscreen';

        iframe.addEventListener('load', function () {
            console.log('SCORM iframe loaded successfully');
            const overlay = document.getElementById('scormLoadingOverlay');
            if (overlay) overlay.style.display = 'none';
            container.style.display = 'block';
            resolve();
        });

        iframe.addEventListener('error', function () {
            const overlay = document.getElementById('scormLoadingOverlay');
            if (overlay) overlay.innerHTML =
                '<p class="text-danger p-4">Failed to load SCORM content. Please try refreshing the page.</p>';
            resolve();
        });

        container.appendChild(iframe);
        console.log('SCORM iframe created and inserted');
    });
}
</script>
@endsection