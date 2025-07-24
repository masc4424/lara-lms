@extends('admin/layouts.master')
@section('title', 'Create '.ucfirst($exam_type).' - Admin')
@section('stylesheets')
<link rel="stylesheet" href="{{ url('admin/css/jquery.datetimepicker.css') }}">
@endsection
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Examination') }}
    <small>{{ __('adminstaticword.create') }} {{$exam_type_text}}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> {{ __('adminstaticword.Home') }}</a></li>
    <li><a href="#">{{ __('adminstaticword.Examination') }}</a></li>
    <li class="active">{{ __('adminstaticword.create') }} {{$exam_type_text}}</li>
  </ol>
</section>

<section class="content teacher-dashboard teacher-assessment">
	<!-- Main row -->
	<div class="row">
		<div class="col-sm-12">
			@include('admin.message')
			<div class="box box-solid">
				<div class="box-body">
					<div class="vertical-tabs">
						<ul class="nav nav-tabs mb-2 text-center" role="tablist">
							<li class="nav-item active">
								<a class="nav-link"  href="{{ route('exam_setup.edit',$per_info->examination_id) }}" role="tab" aria-controls="Exam Configuration">{{ __('adminstaticword.exam_configuration') }}</a>
							</li>
							<li class="nav-item">
								<a class="nav-link"  href="{{route('exam_setup.assignQuestionSelection',$per_info->examination_id)}}" aria-controls="quiz_list">{{ __('adminstaticword.question_selection') }}</a>
							</li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane active" id="exam_configuration_tab" role="tabpanel">
								<div class="sv-tab-panel">
									<form id="exam_configuration_form" method="post" action="{{ route('exam_setup.edit',$per_info->examination_id) }}">
										{{csrf_field()}}
										
										<div class="row">
											
											<div class="col-sm-12">
												<p>it will working</p>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('scripts')

<script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>
<script type="text/javascript">







</script>

@endsection  
