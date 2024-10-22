@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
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
      <a href="#" class="show-listView"><i class="fas fa-arrow-left" data-bs-toggle="modal" data-bs-target="#warningModal"></i></a>
      <div>
        <h5 class="mb-1">New Assessment</h5>
        <h6>Type - PI (Personal Interview)</h6>
      </div>
      <a href="" class="btn btn-success waves-effect waves-light ms-auto" data-title="" data-action="" data-bs-toggle="" data-bs-target=""> 
        <i class="ti ti-check me-1"></i>Generate Exam
      </a>
    </div>
  </div>
</div>

<form id="validation-form" method="post" action="{{ route('testGuard.create') }}">
	{{csrf_field()}} 	
	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step " data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="false">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">Exam Settings</span>
					</span>
				</button>
			</div>
			<div class="line">
				<i class="ti ti-chevron-right"></i>
			</div>
			<div class="step active" data-target="#personal-info-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">2</span>
					<span class="bs-stepper-label">
						<span class="bs-stepper-title">Add Rubrics</span>
					</span>
				</button>
			</div>
		</div>
		<div class="bs-stepper-content">
      <div class="text-center mb-3">
        <div class="card-body">
          <div class="d-flex flex-column align-items-center justify-content-center vh-50">
            <img src="{{ asset('images/default/no_slot.png') }}" alt="No rubric" class="img-fluid w-20 mb-4">
          </div>
          <h5 class="card-text">Add your first rubric by clicking on the button below !</h5>

          <a href="" class="btn btn-primary waves-effect waves-light" data-title="New {{__('adminstaticword.assessment')}}" data-action="{{route('testGuard.exam_series.assessment.create')}}" data-bs-toggle="modal" data-bs-target="#typeModal"> 
            <i class="ti ti-plus me-1"></i>Rubric
          </a>
        </div>
      </div>
			<div class="row">
				<div class="col-md-12 col-xs-12">
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
            <h4>Rubrics</h4>
						<a href="" class="btn btn-primary waves-effect waves-light" data-title="New {{__('adminstaticword.assessment')}}" data-action="{{route('testGuard.exam_series.assessment.create')}}" data-bs-toggle="modal" data-bs-target="#typeModal"> 
              <i class="ti ti-plus me-1"></i>Rubric
            </a>
          </div>
					<div class="card mb-1 mt-2">
            <div class="card-header d-flex align-items-center">
              <h6>Idea <i class="text-light ti ti-point-filled ti-sm"></i> 5 Points</h6>
              <div class="ms-auto">
                <a href="#" class=" btn-sm ">
                  <i class="text-dark ti ti-trash"></i>
                </a>
                <a href="#" class=" btn-sm  me-2">
                    <i class="text-dark ti ti-pencil"></i>
                </a>
              </div>
            </div>
						<div class="card-body">
              <span>Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder. Bear claw dragée pastry topping soufflé. Wafer gummi bears marshmallow pastry pie.</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="exam_configuration"></div>
</form>

<!-- modal -->
<div class="modal fade" id="typeModal" tabindex="-1" aria-labelledby="typeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header justify-content-center">
        <h5 class="modal-title" id="typeModalLabel">Add Rubric</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <label for="name">Criterion Name</label>
            <input type="text" name="name" class="form-control" data-allow-clear="true" placeholder="Enter here">
          </div>

          <div class="col-md-6">
            <label for="points">Points</label>
            <input type="number" name="points" class="form-control" data-allow-clear="true">
          </div>

          <div class="col-md-12">
            <label for="description">Description</label>
            <input type="textarea" name="description" class="form-control" data-allow-clear="true" placeholder="Start writing here...">
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="submit" class="btn btn-primary waves-effect waves-light" onclick="window.location='{{ route('testGuard.personal_interview.create_rubrics') }}'">Save</button>
        <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
          Cancel
        </button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="warningModal" tabindex="-1" aria-labelledby="warningModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header justify-content-center">
        <h4 class="modal-title text-danger mb-3" id="warningModalLabel">Important</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center align-items-center">
        <p>All the information provided will be lost.</p>
        <p>Are you sure you want to exit without generating the exam?</p>
    </div>
      <div class="modal-footer justify-content-center">
        <button type="submit" class="btn btn-primary waves-effect waves-light" onclick="window.location='{{ route('testGuard.personal_interview.create_rubrics') }}'">Generate & Exit</button>
        <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
          Exit
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')


</script>
<script src='{{asset(theme."assets/page/testguard_exam_configuration.js?v=".time())}}'></script>
@endsection  
