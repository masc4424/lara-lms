<style>
.menu-item-client {
  margin-right: 0px !important;
  padding-right: 0px !important;
  width: 38px !important;
  justify-content: center !important;
  --bs-nav-link-padding-x: 1.1rem;
}
</style>

<div class="card col-md-4 p-4 shadow-none">
  <ul class="nav nav-pills d-block me-4" role="tablist">     
    <li class="nav-item mb-1">     
      <a class="py-1 d-flex align-items-cente" href="{{ route('course.marking_scheme.create_rubric', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}" {{--  role="presentation"  role="tab" data-bs-toggle="tab" data-header="Client_information" data-bs-target="#Client_information" aria-controls="Client_information" aria-selected="true" --}} >
        <div class="avatar menu-item-client nav-link {{$active_tab == 1 ? 'active' : ''}}"><i class="ti ti-list-check me-3  "></i> </div>
        <div class="ms-2 mt-2"><span class="align-middle text-dark">{{ __('adminstaticword.EvaluationCriteria')}}</span></div>
      </a>  
    </li>
    <li class="nav-item mb-1" role="presentation">     
      <a class="py-1 d-flex align-items-cente" href="{{route('course.marking_scheme.performance_indicators', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id])}}" {{-- role="tab" data-bs-toggle="tab" data-header="Access_Credentials" data-bs-target="#Access_Credentials" aria-controls="Access_Credentials" tabindex="-1" --}}>
        <div class="avatar menu-item-client nav-link {{$active_tab == 2 ? 'active' : ''}}" ><i class="ti ti-gauge me-3 "></i></div>
        <div class="ms-2 mt-2"><span class="align-middle text-dark">{{__('adminstaticword.PerformanceIndicators')}}</span></div>
      </a>   
    </li>
    <li class="nav-item mb-1" role="presentation">     
      <a class="py-1 d-flex align-items-cente" href="{{ route('course.marking_scheme.score_mapping', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}" {{-- role="tab" data-bs-toggle="tab" data-header="Client_Permissions" data-bs-target="#Client_Permissions" aria-controls="Client_Permissions" tabindex="-1" --}}>
        <div class="avatar menu-item-client nav-link {{$active_tab == 3 ? 'active' : ''}}"><i class="ti ti-clipboard-list me-3"></i></div>
        <div class="ms-2 mt-2"><span class="align-middle text-dark">{{__('adminstaticword.ScoreMapping')}}</span></div>
      </a>   
    </li>
    <li class="nav-item mb-1" role="presentation">     
      <a class="py-1 d-flex align-items-cente" href="{{route('course.marking_scheme.review_save', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id])}}" {{-- role="tab" data-bs-toggle="tab" data-header="View_Summary" data-bs-target="#View_Summary" aria-controls="View_Summary" tabindex="-1" --}}>
        <div class="avatar menu-item-client nav-link {{$active_tab == 4 ? 'active' : ''}}" ><i class="ti ti-device-floppy me-3 "></i> </div>
        <div class="ms-2 mt-2"><span class="align-middle text-dark">{{__('adminstaticword.ReviewSave')}}</span></div>
      </a>   
    </li>
  </ul>
</div>