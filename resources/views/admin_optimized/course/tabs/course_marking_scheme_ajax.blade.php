  <p style="font-size: 11px;">ASSESSMENT TYPES</p>
<div class="d-flex gap-1 fs-tiny">
  <i class="tf-icons ti ti-clipboard-list fs-6"></i> Exam
  <i class="tf-icons ti ti-clock fs-6"></i> Quiz
  <i class="tf-icons ti ti-writing-sign fs-6"></i> Assignment
</div>
<div class="row gx-2">
  @foreach($marking_scheme['non_custom'] as $scheme)
  @if($scheme['nevigate_type'] == 'e')
  <div class="col-md-4">
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button text-start">
        <div>
        <i class="tf-icons ti ti-clipboard-list"></i> {{ $scheme['exam_type_mame'] }}
        @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
          <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}%</button>
        @else
          <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}</button>
        @endif
        <a aria-controls="offcanvasEnd" class="side_modal_open"  data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $scheme['tran_gc_marking_scheme_id'])}}?nevigate_type={{$scheme['nevigate_type']}}">
          <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
        </a>
        </div>
        <div class="ms-1 mt-1">
          <a href="{{route('exam_setup')}}">{{$scheme['total_exam'] ?? 0 }}<i class="ti ti-chevron-right mt-xxl-n1"></i></a>
        </div>
      </div>
    </div>
  </div>
  @elseif($scheme['nevigate_type'] == 'a')
  <div class="col-md-4">
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button text-start">
        <div>
          <i class="tf-icons ti ti-writing-sign"></i> Assignments
          @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
            <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}%</button>
          @else
            <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}</button>
          @endif
          <a aria-controls="offcanvasEnd" class="side_modal_open"  data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $scheme['tran_gc_marking_scheme_id'])}}?nevigate_type={{$scheme['nevigate_type']}}">
            <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
          </a>
        </div>
        <div class="ms-1 mt-1">
          <a href="{{route('course.assignment', $course_id)}}">{{$scheme['total_assesment'] ?? 0 }}<i class="ti ti-chevron-right mt-xxl-n1"></i></a>
        </div>
      </div>
    </div>
  </div>
  @elseif($scheme['nevigate_type'] == 'q')
  <div class="col-md-4">
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button text-start">
        <div>
          <i class="tf-icons ti ti-clock"></i> Quizzes
          @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
            <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}%</button>
          @else
            <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}</button>
          @endif
          <a aria-controls="offcanvasEnd" class="side_modal_open"  data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $scheme['tran_gc_marking_scheme_id'])}}?nevigate_type={{$scheme['nevigate_type']}}">
            <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
          </a>
        </div>
        <div class="ms-1 mt-1">
          <a href="{{route('course.quizzes', $course_id)}}">{{$scheme['total_quiz'] ?? 0 }}<i class="ti ti-chevron-right mt-xxl-n1"></i></a>
        </div>
      </div>
    </div>
  </div>
  @endif
  @endforeach
</div>
<div class="d-flex gap-1 fs-tiny mt-2">
  <i class="tf-icons ti ti-settings fs-6"></i> Custom
</div>
<div class="row gx-2">
  @foreach($marking_scheme['custom'] as $custom)
  <div class="col-md-4">
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button text-start">
        <i class="tf-icons ti ti-settings"></i> {{ $custom['custom_name'] }}
        @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
          <button class="btn btn-sm btn-label-success mx-2"> {{ $custom['weightage'] }}%</button>
        @else
          <button class="btn btn-sm btn-label-success mx-2">{{ $custom['weightage'] }}</button>
        @endif
        @if(permissionCheck(['marking_scheme_view_rubrics','All Permission']))             
          <a class="side_modal_open" data-action="{{route('grading-certificate.marking-scheme.scheme-rubric-details-info', $custom['tran_gc_marking_scheme_id'])}}?nevigate_type={{$custom['nevigate_type']}}&course_id={{$course_id}}">
            <span class="badge badge-center rounded-pill bg-label-primary bg-glow"><i class="ti ti-eye"></i></span>
          </a>
        @endif
        {{-- @if(permissionCheck(['marking_scheme_add_rubrics','All Permission']))    --}}  
        @if(permissionCheck(['marking_scheme_rubrics_create_or_edit','All Permission']))       
          <a href="{{ route('course.marking_scheme.create_rubric', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id ?? 0, 'tran_gc_marking_scheme_id' => $custom['tran_gc_marking_scheme_id']]) }}" 
            data-title="{{ ($custom['is_custom_marks_exist'] ?? false) ? 'Edit Rubric' : 'Add Rubric' }}">
              <span class="badge badge-center rounded-pill bg-primary bg-glow">
                  <i class="ti {{ ($custom['is_custom_marks_exist'] ?? false) ? 'ti-pencil' : 'ti-plus' }}"></i>
              </span>
          </a>
        @endif
        <a class="side_modal_open" data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $custom['tran_gc_marking_scheme_id'])}}?nevigate_type={{$custom['nevigate_type']}}">
          <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
        </a>
      </div>
    </div>
  </div>
  @endforeach
</div>