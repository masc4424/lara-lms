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
            @if($isCompleted)
              <span class="btn btn-label-success btn-sm">
                <i class="bx bx-check-circle"></i> Completed
              </span>
            @elseif(!$isExpired)
              <span class="btn btn-label-primary btn-sm">
                <i class="bx bx-time"></i> {{ $expirationMessage }}
              </span>
            @else
              <span class="btn btn-label-secondary btn-sm">
                <i class="bx bx-time-5"></i> {{ $expirationMessage }}
              </span>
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
        @elseif($course_structure_content_session->code == 'image')
          @php $content_images = $content_images ?? collect(); @endphp
            @if($content_images->count() > 0)
            <div class="mt-4 card academy-content shadow-none border p-3">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold text-muted">Image Slideshow</span>

                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-label-primary fs-6" id="imgCounter">1 / {{ $content_images->count() }}</span>

                  <!-- 🔥 Fullscreen Button -->
                  <button id="imgFullscreenBtn" class="btn btn-sm btn-outline-dark" type="button">
                    <i class="ti ti-arrows-maximize"></i>
                  </button>
                </div>
              </div>
              <div class="position-relative text-center bg-light rounded" style="min-height:400px; display:flex; align-items:center; justify-content:center;">
                @foreach($content_images as $i => $img)
                  <img id="slide-{{ $i }}"
                      src="{{ \App\Helpers\ImageHelper::file_get_path($img->image_path) }}"
                      class="img-fluid rounded {{ $i === 0 ? '' : 'd-none' }}"
                      style="max-height:450px; object-fit:contain;">
                @endforeach
              </div>
              <div class="d-flex justify-content-center align-items-center gap-3 mt-3">
                <button class="btn btn-outline-primary btn-sm px-4" id="imgPrevBtn" onclick="changeSlide(-1)" disabled>
                  ← Previous
                </button>
                <span class="text-muted" id="imgCounterBottom">1 / {{ $content_images->count() }}</span>
                <button class="btn btn-outline-primary btn-sm px-4" id="imgNextBtn" onclick="changeSlide(1)" {{ $content_images->count() <= 1 ? 'disabled' : '' }}>
                  Next →
                </button>
              </div>
            </div>
            <!-- 🔥 Fullscreen Image Viewer -->
            <div id="imgFsWrapper" class="position-fixed top-0 start-0 w-100 h-100 bg-light d-none flex-column z-3">

              <div class="d-flex justify-content-between align-items-center p-2 bg-dark border-bottom">
                <span id="imgFsCounter" class="text-white">
                  1 / {{ $content_images->count() }}
                </span>

                <button id="imgExitFs" class="btn btn-sm btn-danger" type="button">
                  ✕ Exit
                </button>
              </div>

              <div class="flex-grow-1 d-flex align-items-center justify-content-center p-3 overflow-auto">
                <img id="imgFsImage" class="img-fluid rounded">
              </div>

              <div class="text-center p-2 bg-dark border-top">
                <button class="btn btn-sm btn-outline-light me-2" type="button" onclick="fsChangeSlide(-1)">
                  ← Previous
                </button>
                <button class="btn btn-sm btn-outline-light" type="button" onclick="fsChangeSlide(1)">
                  Next →
                </button>
              </div>

            </div>
            <script>
            (function() {
              const total = {{ $content_images->count() }};
              let current = 0;

              const images = [
                @foreach($content_images as $img)
                  "{{ \App\Helpers\ImageHelper::file_get_path($img->image_path) }}",
                @endforeach
              ];

              // NORMAL SLIDER
              window.changeSlide = function(dir) {
                document.getElementById('slide-' + current).classList.add('d-none');

                current = Math.min(Math.max(current + dir, 0), total - 1);

                document.getElementById('slide-' + current).classList.remove('d-none');

                updateCounter();
              };

              function updateCounter() {
                const label = (current + 1) + ' / ' + total;

                document.getElementById('imgCounter').innerText = label;
                document.getElementById('imgCounterBottom').innerText = label;

                document.getElementById('imgPrevBtn').disabled = (current === 0);
                document.getElementById('imgNextBtn').disabled = (current === total - 1);
              }

              // 🔥 FULLSCREEN
              const fsWrapper = document.getElementById('imgFsWrapper');
              const fsImage = document.getElementById('imgFsImage');
              const fsCounter = document.getElementById('imgFsCounter');

              document.addEventListener('fullscreenchange', function() {
                if (!document.fullscreenElement) {
                  fsWrapper.classList.add('d-none');
                  fsWrapper.classList.remove('d-flex');
                  document.body.style.overflow = '';
                }
              });

              document.getElementById('imgFullscreenBtn').addEventListener('click', function() {
                fsWrapper.classList.remove('d-none');
                fsWrapper.classList.add('d-flex');

                document.body.style.overflow = 'hidden';

                updateFs();

                if (fsWrapper.requestFullscreen) {
                  fsWrapper.requestFullscreen();
                } else if (fsWrapper.webkitRequestFullscreen) {
                  fsWrapper.webkitRequestFullscreen();
                } else if (fsWrapper.msRequestFullscreen) {
                  fsWrapper.msRequestFullscreen();
                }
              });

              document.getElementById('imgExitFs').addEventListener('click', exitFs);

              function exitFs() {
                fsWrapper.classList.add('d-none');
                fsWrapper.classList.remove('d-flex');
                document.body.style.overflow = '';

                if (document.fullscreenElement) {
                  document.exitFullscreen();
                } else if (document.webkitFullscreenElement) {
                  document.webkitExitFullscreen();
                } else if (document.msFullscreenElement) {
                  document.msExitFullscreen();
                }
              }

              window.fsChangeSlide = function(dir) {
                current = Math.min(Math.max(current + dir, 0), total - 1);
                updateFs();
                updateCounter();
              };

              function updateFs() {
                fsImage.src = images[current];
                fsCounter.innerText = (current + 1) + ' / ' + total;
              }

            })();
            </script>
            @else
              <p class="text-center text-muted mt-4">No images found.</p>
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
              <object data="{{ App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path) }}" type="application/{{$ext}}" width="100%" height="800px">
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
                <object data="{{ App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path) }}" type="text/plain" width="100%" height="800px">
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
            $filePath = App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path);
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

          @elseif(in_array($ext,['pptx']))
            @php
              $filePath = App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path);
            @endphp

            <div class="mt-4 card academy-content shadow-none border p-2">
              <div id="app" data-pptx-url="{{ $filePath }}" class="w-100">

                <header class="topbar d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
                  <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold">Presentation Viewer</span>
                    <button id="openFullscreenBtn" class="btn btn-sm btn-outline-secondary" type="button" title="Fullscreen">
                      <i class="ti ti-arrows-maximize"></i>
                    </button>
                  </div>

                  <div class="d-flex flex-wrap gap-2 align-items-center">
                    <label class="file-picker d-none">
                      <input type="file" id="pptxInput" accept=".pptx" />
                      <span>Choose .pptx</span>
                    </label>

                    <button id="openBundledBtn" class="btn ghost d-none" type="button">Open bundled</button>
                    <button id="toggleSidebarBtn" class="btn ghost btn-sm btn-outline-primary" type="button">Sidebar</button>
                    <button id="singleModeBtn" class="btn active btn-sm btn-primary" type="button">Slide view</button>
                    <button id="scrollModeBtn" class="btn btn-sm btn-outline-primary" type="button">Scroll view</button>
                    <button id="zoomOutBtn" class="btn ghost btn-sm btn-outline-secondary" type="button">−</button>
                    <div id="zoomLabel" class="pill badge bg-label-secondary text-dark">100%</div>
                    <button id="zoomInBtn" class="btn ghost btn-sm btn-outline-secondary" type="button">+</button>
                    <div id="counter" class="pill badge bg-label-primary">0 / 0</div>
                  </div>
                </header>

                <div class="progress mb-3">
                  <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>

                <main class="layout row g-3 align-items-start">
                  <aside id="sidebar"
                         class="sidebar col-12 col-lg-3 border rounded bg-light overflow-auto p-2"
                         style="height: 70vh;"></aside>

                  <section class="stage col-12 col-lg-12">

                    <div id="singleView" class="single-view hidden">
                      <div id="slideViewport" class="slide-viewport border rounded bg-light p-2">
                        <div id="slideHost"
                             class="slide-host w-100 bg-white rounded overflow-auto d-flex justify-content-center align-items-start p-2"
                             style="min-height: 65vh; max-height: 70vh;"></div>

                        <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                          <button id="prevBtn" class="nav-btn prev btn btn-sm btn-outline-primary" type="button">← Previous</button>
                          <button id="nextBtn" class="nav-btn next btn btn-sm btn-outline-primary" type="button">Next →</button>
                        </div>
                      </div>
                    </div>

                    <div id="scrollView"
                         class="scroll-view hidden border rounded bg-light p-2 overflow-auto"
                         style="max-height: 70vh;"></div>
                  </section>
                </main>
              </div>
            </div>

            <div id="pptxFsWrapper" style="display:none; position:fixed; inset:0; z-index:99999; background:#111; flex-direction:column;">
              <div id="pptxFsBar" style="display:flex; align-items:center; justify-content:space-between; padding:8px 16px; background:#1a1a2e; flex-shrink:0; border-bottom:1px solid #333;">
                <div style="display:flex; align-items:center; gap:8px;">
                  
                  <span id="fsCounter" style="color:#aaa; font-size:13px;">1 / 1</span>
                </div>
                <span style="color:#fff; font-weight:600; font-size:14px;">{{ $course_structure_content_session->media_title }}</span>
                <div style="display:flex; align-items:center; gap:8px;">
                  <button id="fsZoomOut" class="btn btn-sm btn-outline-light" type="button">−</button>
                  <span id="fsZoomLabel" style="color:#aaa; font-size:13px; min-width:40px; text-align:center;">100%</span>
                  <button id="fsZoomIn" class="btn btn-sm btn-outline-light" type="button">+</button>
                  <button id="closeFullscreenBtn" class="btn btn-sm btn-danger" type="button">✕ Exit</button>
                </div>
              </div>
              <div id="fsSlideHost" style="flex:1; overflow:auto; display:flex; justify-content:center; align-items:flex-start; padding:24px;"></div>
              <div style="text-align:center; padding:8px; flex-shrink:0; background:#1a1a2e; border-top:1px solid #333;">
                <button id="fsPrevBtn2" class="btn btn-sm btn-outline-light me-2" type="button">← Previous</button>
                <button id="fsNextBtn2" class="btn btn-sm btn-outline-light" type="button">Next →</button>
              </div>
            </div>

            <script src="{{ asset('js/pptx-viewer/zip-reader.js') }}"></script>
            <script src="{{ asset('js/pptx-viewer/pptx-parser.js') }}"></script>
            <script src="{{ asset('js/pptx-viewer/app.js') }}"></script>
            <script>
                (function () {
                  const openBtn = document.getElementById('openFullscreenBtn');
                  const fsHost  = document.getElementById('fsSlideHost');
                  const fsCtr   = document.getElementById('fsCounter');
                  const fsZoomL = document.getElementById('fsZoomLabel');
                  const fsWrap  = document.getElementById('pptxFsWrapper');

                  let fsCurrent = 0;
                  let fsZoom    = 1;
                  let isFs      = false;

                  const hideSelectors = [
                    '.navbar', '.layout-navbar', '.layout-menu', '.menu',
                    '.layout-footer', 'footer', '.content-header',
                    '.breadcrumb-wrapper', '.col-3', 'header.topbar'
                  ];

                  function getFsDeck() { return window._pptxAppState?.deck || null; }
                  function fsClamp(n, mn, mx) { return Math.min(Math.max(n, mn), mx); }

                  function fsComputeZoom(deck) {
                    const avail = fsHost.clientWidth - 48;
                    const raw   = avail / deck.slideWidth;
                    return Math.min(2, Math.max(0.2, Math.round(raw * 20) / 20));
                  }

                  function fsRender() {
                    const deck = getFsDeck(); if (!deck) return;
                    fsHost.innerHTML = '';
                    PptxPhase1.renderSlide(deck.slides[fsCurrent], fsHost, { scale: fsZoom });
                    fsCtr.textContent   = `${fsCurrent + 1} / ${deck.slides.length}`;
                    fsZoomL.textContent = `${Math.round(fsZoom * 100)}%`;
                  }

                  function enterFullscreen() {
                    const deck = getFsDeck();
                    if (!deck) { alert('Presentation not loaded yet.'); return; }
                    fsCurrent = window._pptxAppState?.current || 0;
                    isFs = true;

                    fsWrap.style.display = 'flex';
                    document.body.style.overflow = 'hidden';

                    // Request native browser fullscreen (same as F11)
                    const el = document.documentElement;
                    if (el.requestFullscreen) el.requestFullscreen();
                    else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
                    else if (el.mozRequestFullScreen) el.mozRequestFullScreen();
                    else if (el.msRequestFullscreen) el.msRequestFullscreen();

                    setTimeout(() => { fsZoom = fsComputeZoom(deck); fsRender(); }, 200);
                  }

                  function exitFullscreen() {
                    isFs = false;
                    fsWrap.style.display = 'none';
                    document.body.style.overflow = '';

                    // Exit native fullscreen
                    if (document.exitFullscreen) document.exitFullscreen();
                    else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
                    else if (document.mozCancelFullScreen) document.mozCancelFullScreen();
                    else if (document.msExitFullscreen) document.msExitFullscreen();
                  }
                  // Sync exit if user presses F11 or browser's own Esc
                  document.addEventListener('fullscreenchange', function() {
                    if (!document.fullscreenElement && isFs) {
                      isFs = false;
                      fsWrap.style.display = 'none';
                      document.body.style.overflow = '';
                    }
                  });

                  openBtn.addEventListener('click', enterFullscreen);
                  document.getElementById('closeFullscreenBtn').addEventListener('click', exitFullscreen);

                  document.addEventListener('keydown', function(e) {
                    if (!isFs) return;
                    if (e.key === 'Escape')      exitFullscreen();
                    if (e.key === 'ArrowRight')  { const d = getFsDeck(); if(d){ fsCurrent = fsClamp(fsCurrent+1,0,d.slides.length-1); fsRender(); } }
                    if (e.key === 'ArrowLeft')   { const d = getFsDeck(); if(d){ fsCurrent = fsClamp(fsCurrent-1,0,d.slides.length-1); fsRender(); } }
                  });

                  ['fsPrevBtn','fsPrevBtn2'].forEach(id => document.getElementById(id).addEventListener('click', () => { const d=getFsDeck(); if(d){ fsCurrent=fsClamp(fsCurrent-1,0,d.slides.length-1); fsRender(); } }));
                  ['fsNextBtn','fsNextBtn2'].forEach(id => document.getElementById(id).addEventListener('click', () => { const d=getFsDeck(); if(d){ fsCurrent=fsClamp(fsCurrent+1,0,d.slides.length-1); fsRender(); } }));

                  document.getElementById('fsZoomOut').addEventListener('click', () => { fsZoom = fsClamp(+(fsZoom-0.1).toFixed(2),0.2,3); fsRender(); });
                  document.getElementById('fsZoomIn').addEventListener('click',  () => { fsZoom = fsClamp(+(fsZoom+0.1).toFixed(2),0.2,3); fsRender(); });

                  window.addEventListener('resize', () => {
                    if (!isFs) return;
                    const deck = getFsDeck(); if (deck) { fsZoom = fsComputeZoom(deck); fsRender(); }
                  });
                })();
                </script>

          @elseif(in_array($ext,['xls','ppt','xlsm','doc','docx','xlsx']))
            @php        
            $filePath = App\Helpers\ImageHelper::file_get_path('course_content/'.$course_structure_content_session->media_path);
            //$filePath = public_path('lms_media'.$filePath);            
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
