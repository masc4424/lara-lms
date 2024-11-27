@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('teacher.myclass.completed.index') }}" class="text-black">{{ __('adminstaticword.myclass')}}</a>
</li>
@endsection
@section('title', 'Class Recording')
@section('body')
@php
use Carbon\Carbon;
@endphp

<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="d-flex justify-content-between">
      <h5><a href="{{ route('teacher.myclass.completed.index') }}"><i class="fas fa-arrow-left"></i></a> {{$title}}</h5>
    </div>
    <div class="d-flex justify-content-between">
      <h6>{{$date}} &bull; {{$time}} mins
    </div>
    <div class="card academy-content shadow-none">
      

        

        <video
          class="w-100"
          id="plyr-video-player"
          playsinline
          controls>
          <source
            src="{{$media_path}}"
            type="video/mp4" />
            Your browser does not support the video tag.
        </video>


    </div>
    <!-- <div class="card academy-content shadow-none border p-2 mt-2">
      <p>Routine Description here (if any).</p>
    </div> -->
  </div>
  {{-- <div class="col-3">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <span class="h5 mb-1">Other Classes</span>
            <p class="text-muted mb-0">Concrete & Other Raw Materials</p>
        </div>
        <i class="fas fa-plus"></i>
      </div>
      <div class="">
        <div class=" border-top py-0" >

          @if(isset($recordings) && !empty($recordings))
          @foreach($recordings as $val)

          @php 

          // Parse the datetime strings into Carbon instances
          $startTime = Carbon::parse($val->recording_start);
          $endTime = Carbon::parse($val->recording_end);

          // Calculate the difference
          $diffInSeconds = $startTime->diffInSeconds($endTime); // Difference in seconds
          $diffInMinutes = $startTime->diffInMinutes($endTime); // Difference in minutes
          $diffInHours = $startTime->diffInHours($endTime);     // Difference in hours

          // Optional: Get difference as a human-readable string
          $diffHumanReadable = $startTime->diff($endTime)->format('%H:%I:%S'); // e.g., "00:00:36"


          @endphp

          <div class="position-absolute content-navigation-border" style="height:90px; color:#007bff"></div>


          <div class="d-flex align-items-center paddd-left py-3 ms-2 px-4" style="background-color:#F8F6FF;">  
            <span class="ti ti-video me-2 text-primary"></span>
            <a href="{{route('teacher.myclass.completed.play_recording', ['routine_id' => $val->routine_id, 'omp_transaction_id' => $val->omp_transaction_id])}}">
              <div class="mb-0 h6 text-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="" style="width: 100%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> {{date('d M , Y', strtotime($val->recording_start))}}
                <br>
                <p class="text-muted">{{$diffHumanReadable}}</p>
              </div>
            </a>

          </div>

          @endforeach
          @endif

        </div>

      </div>    
    </div>
  </div> --}}
  <div class="col-3">
    <div class="accordion stick-top accordion-bordered course-content-fixed" id="collapse0">
        <div class="accordion">
            <div class="accordion-item mb-0 active">
                <div class="accordion-header" id="headingOne">
                    <button type="button" class="accordion-button bg-lighter rounded-0" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                        <span class="d-flex flex-column padd-left" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 90%;">
                            <span class="h5 mb-1">Other Classes</span>
                            <span class="fw-normal">{{$title}}</span>
                        </span>
                    </button>
                </div>
                <div id="collapse9" class="accordion-collapse collapse show" data-bs-parent="#collapse0">
                  <div class="accordion-body1 border-top py-0" id="course_structure9">
                    @if(isset($recordings) && !empty($recordings))
                        @foreach($recordings as $val)
                            @php
                                $startTime = Carbon::parse($val->recording_start);
                                $endTime = Carbon::parse($val->recording_end);
                
                                $diffHumanReadable = $startTime->diff($endTime)->format('%H:%I:%S');
                            @endphp
                            <a href="{{ route('teacher.myclass.completed.play_recording', ['routine_id' => $val->routine_id, 'omp_transaction_id' => $val->omp_transaction_id]) }}" 
                               class="recording-link" 
                               data-id="{{ $val->routine_id }}">
                                <div class="d-flex align-items-center paddd-left py-3 recording-container" data-id="{{ $val->routine_id }}">
                                    <span class="ti ti-video me-2 text-black"></span>
                                    <div class="mb-0 h6 text-black" data-bs-toggle="tooltip" data-bs-placement="top" style="width: 99%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ date('d M , Y', strtotime($val->recording_start)) }}
                                        <br>
                                        <p class="text-muted">{{ $diffHumanReadable }}</p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="text-muted py-3">No recordings available.</div>
                    @endif
                  </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        const links = document.querySelectorAll('.recording-link');
        const currentUrl = window.location.href; 

        links.forEach(link => {
            if (link.href === currentUrl) {
                const container = link.querySelector('.recording-container');

                highlightContainer(container);
            }
        });

        function highlightContainer(container) {
            container.classList.add('active');
            container.style.backgroundColor = '#F8F6FF';

            const borderDiv = document.createElement('div');
            borderDiv.className = 'position-absolute content-navigation-border';
            borderDiv.style.height = '87px';
            borderDiv.style.marginLeft = '-14px';
            container.prepend(borderDiv);
        }
    });
  </script>
@endsection