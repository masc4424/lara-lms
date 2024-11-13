@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', $schedule_detaisl->type_name)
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

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{route('testGuard.exam_series.assessment', $schedule_detaisl->rapa_schedule_id)}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">{{$schedule_detaisl->schedule_name}}</h5>
        <h6>Type - {{$schedule_detaisl->type_name}}, {{strtoupper($schedule_detaisl->rpa_ra_type)}}</h6>
      </div>
      <div class="ms-auto">
        <form id="validation-form" method="post" action="">
          {{ csrf_field() }}
          <input type="hidden" name="examination_id" value="">
          <!-- <button type="submit" name="submit" value="submit" 
                  class="btn {{ $rubrics->isEmpty() ? 'btn-secondary' : 'btn-success' }}">
            <i class="fa fa-info-circle me-2"></i> Generate Exam
          </button> -->
        </form>
      </div>
    </div>
  </div>
</div>

<form id="validation-form" method="post" action="{{ route('testGuard.gd.rubric.create' , ['rapa_schedule_details_id' => $rapa_schedule_details_id])}}">
	{{csrf_field()}}
	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step" data-target="#account-details-validation">
        <a href="javascript:void(0);">
          <button type="button" class="step-trigger" aria-selected="true">
            <span class="bs-stepper-circle">1</span>
            <span class="bs-stepper-label mt-1">
              <span class="bs-stepper-title">{{ __('adminstaticword.exam_configuration') }}</span>
            </span>
          </button>
        </a>
			</div>
			<div class="line">
				<i class="ti ti-chevron-right"></i>
			</div>
			<div class="step active" data-target="#personal-info-validation">
				<a href="javascript:void(0);">
          <button type="button" class="step-trigger" aria-selected="false">
              <span class="bs-stepper-circle">2</span>
              <span class="bs-stepper-label">
                <span class="bs-stepper-title">Add Rubrics</span>
              </span>
          </button>
				</a>
			</div>
		</div>

    <div class="bs-stepper-content">
      @if ($rubrics->isEmpty())
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="text-center mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center justify-content-center vh-50">
                            <img src="{{ asset('images/default/no_slot.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
                            <h5 class="card-text">Add your first rubric by clicking on the button below!</h5>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open mt-3" data-title="Add {{ __('adminstaticword.rubric') }}" data-action="{{ route('testGuard.gd.rubric.create', ['rapa_schedule_details_id' => $rapa_schedule_details_id]) }}" data-bs-toggle="modal">
                            <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.rubric') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
      @else
        <div class="row">
          <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                  <h4 class="card-header">Rubrics</h4>
                  <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{ route('testGuard.gd.rubric.create', ['rapa_schedule_details_id' => $rapa_schedule_details_id]) }}" data-bs-toggle="modal" data-title="Add Rubric">
                    <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.rubric") }}
                  </a>
              </div>
          </div>
        </div>
        @foreach ($rubrics as $rubric)
          <div class="card mb-4 mt-2 p-4">
            <div class="d-flex align-items-center gap-1">
              <h5 class="mb-0">{{ $rubric->name }}</h5>
              <i class="text-light ti ti-point-filled ti-sm"></i>
              <h5 class="mb-0">{{ $rubric->points }} Points</h5>
              <div class="ms-auto d-flex gap-1">
                  <i class="text-black ti ti-trash ti-sm form-delete" 
                    data-title="{{ $rubric->name }}" 
                    data-action="{{ route('testGuard.gd.rubric.delete', $rubric->rubric_id) }}" 
                    style="cursor: pointer;">
                  </i>
                  <a href="javascript:void(0);" class="waves-effect waves-light form-open" 
                    data-action="{{ route('testGuard.gd.rubric.update', ['id' => $rubric->rubric_id]) }}" 
                    data-bs-toggle="modal" data-title="Edit Rubric">
                      <i class="text-black ti ti-pencil ti-sm"></i>
                  </a>
              </div>
            </div>
            <p class="mt-2">{{ $rubric->description }}</p>
          </div>
        @endforeach
      @endif
    </div>
	</div>
</form>
<!-- 
<div class="modal fade" id="typeModal" tabindex="-1" aria-labelledby="typeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header justify-content-center">
        <h5 class="modal-title text-danger" id="typeModalLabel">Important</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12 text-center">
            <p>All the information provided will be lost.<br><br>Are you sure you want to exit without generating the exam ?</p>
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="submit" class="btn btn-primary waves-effect waves-light">Generate & Exit</button>
        <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
          Exit
        </button>
      </div>
    </div>
  </div>
</div> -->

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/gd_rubric.js?v=".time())}}'></script>
@endsection
