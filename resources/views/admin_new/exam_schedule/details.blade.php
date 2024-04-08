@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('exam_schedule')}}">{{__('adminstaticword.Exam')}} {{__('adminstaticword.Schedule')}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
<style>
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #ffffff !important;
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
</style>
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

<div class="row">
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <div class="col-12">
          <div class="d-flex justify-content-between">
            <div><h6>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Information') }}</h6></div>
            <div><a href="javascript:;" class="btn btn-primary btn-xs waves-effect waves-light" data-bs-target="#editUser" data-bs-toggle="modal">Edit</a></div>
          </div>
          <hr class="mt-0" />
        </div>
        <div class="info-container">
          <ul class="list-unstyled">
            <li class="mb-2">
              <span class="fw-medium me-1">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Name') }}:</span>
              <span>{{$exam_schedule->examination_name}}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-1">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}:</span>
              <span>{{$exam_schedule->schedule_title}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">{{ __('adminstaticword.StartsOn') }}:</span>
              <span>{{date('d-M-Y',strtotime($exam_schedule->start_date))}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">{{ __('adminstaticword.EndsOn') }}:</span>
              <span>{{date('d-M-Y',strtotime($exam_schedule->end_date))}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">Term:</span>
              <span>{{$exam_schedule->term_name}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">Published On:</span>
              @if($exam_schedule->publish_date)
              <span>{{date('d-M-Y',strtotime($exam_schedule->publish_date))}}</span>
              @else
              <span class="badge bg-label-danger">Not Published</span>
              @endif
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">Status:</span>
              <span class="badge bg-label-success">Active</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <form id="validation-form-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <div class="d-flex justify-content-between">
              <h6>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Details') }}</h6>
              <div>
                <a href="javascript:void(0);" class="btn btn-primary btn-sm waves-effect waves-light form-open" data-action="" data-title="New Chapter">
                  <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.Degree_Type') }}
                </a>
              </div>
            </div>
            <hr class="mt-2" />
          </div>
          <div class="accordion" id="courseStructure0" data-course-id="175" data-template-id="0" data-struct-id="0">
            <div class="card accordion-item border">
              <h2 class="accordion-header d-flex align-items-center">
                <i class="ti ti-school-off ti-sm ms-2"></i>
                <button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse48" aria-expanded="false" data-id="courseStructure48" data-course-id="175" data-template-id="38" data-struct-id="48" data-structure-name="asdad"> BSC Math(Hons) </button>
                <button type="button" class="btn btn-label-primary btn-sm me-1 form-open w-20" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/structure/175" data-template-id="39" data-parent-structure="48" data-parent-template-id="38" data-course-structure="" data-type="" data-title="New Chapter">
                  <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Program') }} 
                </button>
                <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2 change-status" data-id="48" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/change-structure-status" data-inverse-status="y" data-parent-structure="48" data-parent-template-id="38">
                  <i class="ti ti-trash"></i>
                </button>
              </h2>
              <div id="collapse48" class="accordion-collapse collapse" style="">
                <div class="accordion-body px-2">
                  <div class="accordion mt-2 " id="courseStructure48">
                    <div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-stack-2 ti-sm ms-3"></i>
                        <button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse49" aria-expanded="true" data-id="courseStructure49" data-course-id="175" data-template-id="39" data-struct-id="49" data-structure-name="asdasdd"> Program 1 </button>
                        <button type="button" class="btn btn-label-primary btn-sm me-1 form-open w-20" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/structure/175" data-template-id="39" data-parent-structure="48" data-parent-template-id="38" data-course-structure="" data-type="" data-title="New Chapter">
                          <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Course') }} 
                        </button>
                        <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2 change-status" data-id="49" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/change-structure-status" data-inverse-status="y" data-parent-structure="49" data-parent-template-id="39">
                          <i class="ti ti-trash"></i>
                        </button>
                      </h2>
                      <div id="collapse49" class="accordion-collapse collapse">
                        <div class="accordion-body">
                          <div class="accordion mt-3 accordion-without-arrow" id="courseStructure49"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="accordion mt-2 " id="courseStructure48">
                    <div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-stack-2 ti-sm ms-3"></i>
                        <button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse50" aria-expanded="true" data-id="courseStructure49" data-course-id="175" data-template-id="39" data-struct-id="49" data-structure-name="asdasdd"> Program 2 </button>
                        <button type="button" class="btn btn-label-primary btn-sm me-1 form-open w-20" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/structure/175" data-template-id="39" data-parent-structure="48" data-parent-template-id="38" data-course-structure="" data-type="" data-title="New Chapter">
                          <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Course') }} 
                        </button>
                        <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2 change-status" data-id="49" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/change-structure-status" data-inverse-status="y" data-parent-structure="49" data-parent-template-id="39">
                          <i class="ti ti-trash"></i>
                        </button>
                      </h2>
                      <div id="collapse50" class="accordion-collapse collapse">
                        <div class="accordion-body">
                          <div class="accordion mt-3 accordion-without-arrow" id="courseStructure49"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card accordion-item border">
              <h2 class="accordion-header d-flex align-items-center">
                <i class="ti ti-school-off ti-sm ms-2"></i>
                <button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse66" aria-expanded="false" data-id="courseStructure48" data-course-id="175" data-template-id="38" data-struct-id="48" data-structure-name="asdad"> BSC Phys(Hons) </button>
                <button type="button" class="btn btn-label-primary btn-sm me-1 form-open w-20" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/structure/175" data-template-id="39" data-parent-structure="48" data-parent-template-id="38" data-course-structure="" data-type="" data-title="New Chapter">
                  <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Program') }} 
                </button>
                <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2 change-status" data-id="48" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/change-structure-status" data-inverse-status="y" data-parent-structure="48" data-parent-template-id="38">
                  <i class="ti ti-trash"></i>
                </button>
              </h2>
              <div id="collapse66" class="accordion-collapse collapse" style="">
                <div class="accordion-body px-2">
                  <div class="accordion mt-2 " id="courseStructure48">
                    <div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-stack-2 ti-sm ms-3"></i>
                        <button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse49" aria-expanded="true" data-id="courseStructure49" data-course-id="175" data-template-id="39" data-struct-id="49" data-structure-name="asdasdd"> Program 1 </button>
                        <button type="button" class="btn btn-label-primary btn-sm me-1 form-open w-20" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/structure/175" data-template-id="39" data-parent-structure="48" data-parent-template-id="38" data-course-structure="" data-type="" data-title="New Chapter">
                          <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Course') }} 
                        </button>
                        <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2 change-status" data-id="49" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/change-structure-status" data-inverse-status="y" data-parent-structure="49" data-parent-template-id="39">
                          <i class="ti ti-trash"></i>
                        </button>
                      </h2>
                      <div id="collapse49" class="accordion-collapse collapse">
                        <div class="accordion-body">
                          <div class="accordion mt-3 accordion-without-arrow" id="courseStructure49"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="accordion mt-2 " id="courseStructure48">
                    <div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-stack-2 ti-sm ms-3"></i>
                        <button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse50" aria-expanded="true" data-id="courseStructure49" data-course-id="175" data-template-id="39" data-struct-id="49" data-structure-name="asdasdd"> Program 2 </button>
                        <button type="button" class="btn btn-label-primary btn-sm me-1 form-open w-20" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/structure/175" data-template-id="39" data-parent-structure="48" data-parent-template-id="38" data-course-structure="" data-type="" data-title="New Chapter">
                          <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Course') }} 
                        </button>
                        <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2 change-status" data-id="49" data-action="http://arivoo-local.adamastech.in/course-mgt/contents/change-structure-status" data-inverse-status="y" data-parent-structure="49" data-parent-template-id="39">
                          <i class="ti ti-trash"></i>
                        </button>
                      </h2>
                      <div id="collapse50" class="accordion-collapse collapse">
                        <div class="accordion-body">
                          <div class="accordion mt-3 accordion-without-arrow" id="courseStructure49"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          Save
        </button>
        <a href="{{route('exam_schedule')}}" class="btn btn-label-secondary me-2 mt-3 waves-effect float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>


@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/exam_schedule.js?v=".time())}}'></script>
@endsection