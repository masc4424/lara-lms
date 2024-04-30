@extends(view_admin.'/layouts.master')


@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#'))


@section('title', __('adminstaticword.Present'). ' '.__('adminstaticword.student') )
@section('body')

@if(Session::has('success') || Session::has('error'))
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
	@else
		<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
		<span class="alert-icon alert-icon-lg text-danger me-2">

			<i class="fa-solid fa-xmark"></i>
			</span>
			<div class="d-flex flex-column ps-1">
				<h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
				@if(Session::has('error_details'))
				<p class="mb-0 text-black-50">
				{{Session::get('error_details')}}
				</p>
				@php Session::forget('error_details'); @endphp
				@endif
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
	@endif
	
    
</div>
@php Session::forget('success');  Session::forget('error'); @endphp
@endif

<div class="nav-align-top mb-2">
	<div class="tab-content px-0 bg-transparent shadow-none">
		<div class="tab-pane fade show active" id="examination_list" role="tabpanel">
			<div class="row">
				<div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
						<div class="col-md-6">
						
						</div>
						
					</div>
				</div>
			</div>


			<div class="row g-2 mb-2">
				<div class="accordion mt-2" id="accordionExample">
					<div class="card accordion-item">
						<h2 class="accordion-header" id="headingTwo">
						<button
							type="button"
							class="accordion-button collapsed"
							data-bs-toggle="collapse"
							data-bs-target="#accordionTwo"
							aria-expanded="true"
							aria-controls="accordionTwo">
							{{ __('adminstaticword.view') }} Details
						</button>
						</h2>
						<div
						id="accordionTwo"
						class="accordion-collapse collapse"
						aria-labelledby="headingTwo"
						data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<div class="row justify-content-center1">
									@if(isset($present_student) && !empty($present_student))						
									<div class="demo-inline-spacing mt-3">
										<ul class="list-group">
										<li class="list-group-item d-flex align-items-center">
											<i class="menu-icon fa-regular fa-clock"></i>
											<strong>Schedule:</strong> &nbsp;{{$present_student[0]->schedule_title}}
										</li>
										<li class="list-group-item d-flex align-items-center">
											<i class="menu-icon fa-regular fa-file"></i>
											<strong>Course:</strong> &nbsp;{{$present_student[0]->course_name}}
										</li>
										<li class="list-group-item d-flex align-items-center">
											<i class="menu-icon fa-solid fa-envelope"></i>
											<strong>Foil No.:</strong> &nbsp;{{$present_student[0]->foil_number}}
										</li>
										<li class="list-group-item d-flex align-items-center">
											<i class="menu-icon fa-solid fa-book"></i>
											<strong>Exam Paper:</strong> &nbsp;{{$present_student[0]->exam_paper}}
										</li>
										<li class="list-group-item d-flex align-items-center">
											<i class="menu-icon fa-solid fa-location-dot"></i>
											<strong>Venue:</strong> &nbsp;{{$present_student[0]->venue_name}}
										</li>
										</ul>
									</div>
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<form name="MarksFrm" id="MarksFrm" method="post" enctype="multipart/form-data" action="{{route('schedule_exam_marks.scheduleExamMarksEntry')}}">
			<input type="hidden" name="_token" value="{{ csrf_token() }}" />
				<div class="card">
					
					<h5 class="card-header">{{ __('adminstaticword.Student') }}</h5>
						<div class="table-responsive text-nowrap">
							<table class="table">
								<thead>
								<tr class="text-nowrap">
									<th>Sl.No</th>
									<th>Reg.No</th>										
									<th>Exam Paper</th>

									@if($present_student)
										@if($present_student[0]->have_theory_marks == 'y')
										<th>Theory Marks</th>
										@endif
										@if($present_student[0]->have_practical_marks == 'y')
										<th>Practical Marks</th>
										@endif
										@if($present_student[0]->have_viva_marks == 'y')
										<th>Viva Marks</th>
										@endif
										@if($present_student[0]->have_internal_marks == 'y')
										<th>Internal Marks</th>
										@endif
									@endif


								</tr>
								</thead>
								<tbody>
								@if($present_student)
								@php $i = 1; @endphp
								@foreach($present_student as $student)	
								<input type="hidden" name="tab2_id[]" value="{{$student->tab2_id}}" >
								<tr>
									<th scope="row">{{$i}}</th>
									<td>{{$student->registration_no}}</td>
									<td>{{$student->paper_set}}</td>

									@if($student->have_theory_marks == 'y')
									<td>
										<div class="input-group">
											<input type="text" class="form-control" placeholder="Enter Marks" aria-label="Enter Marks" aria-describedby="basic-addon{{$student->tab2_id}}" name="marks[{{$student->examination_schedule_details_id}}][{{$student->registration_no}}][t]" value="{{$student->theory_marks}}">
											<span class="input-group-text" id="basic-addon{{$student->tab2_id}}">{{$student->theory_marks_max}}</span>
											<span class="input-group-text" id="basic-addont{{$student->tab2_id}}"><a href="{{route('examination.evaluation_marking', $student->assign_exam_student_id)}}"><i class="fa-solid fa-arrow-right"></i></a></span>
										</div>
									</td>
									@endif

									@if($student->have_practical_marks == 'y')
									<td>
										<div class="input-group">
											<input type="text" class="form-control" placeholder="Enter Marks" aria-label="Enter Marks" aria-describedby="basic-addon{{$student->tab2_id}}" name="marks[{{$student->examination_schedule_details_id}}][{{$student->registration_no}}][p]" value="{{$student->practical_marks}}">
											<span class="input-group-text" id="basic-addon{{$student->tab2_id}}">{{$student->practical_marks_max}}</span>
											<span class="input-group-text" id="basic-addonp{{$student->tab2_id}}">
											<a href="{{route('manual_result_entry.manual_entry', ['examination_schedule_details_id' => $student->examination_schedule_details_id,'type' => 'p', 'schedule_st_id' => $student->exam_schedule_student_id] )}}"><i class="fa-solid fa-arrow-right"></i></a></span>
										</div>
									</td>
									@endif
									
									@if($student->have_viva_marks == 'y')
									<td>
										<div class="input-group">
											<input type="text" class="form-control" placeholder="Enter Marks" aria-label="Enter Marks" aria-describedby="basic-addon{{$student->tab2_id}}" name="marks[{{$student->examination_schedule_details_id}}][{{$student->registration_no}}][v]" value="{{$student->viva_marks}}">
											<span class="input-group-text" id="basic-addon{{$student->tab2_id}}">{{$student->viva_marks_max}}</span>
											<span class="input-group-text" id="basic-addonv{{$student->tab2_id}}"><a href="{{route('manual_result_entry.manual_entry', ['examination_schedule_details_id' => $student->examination_schedule_details_id,'type' => 'v', 'schedule_st_id' => $student->exam_schedule_student_id] )}}"><i class="fa-solid fa-arrow-right"></i></a></span>
										</div>
									</td>
									@endif

									@if($student->have_internal_marks == 'y')
									<td>
										<div class="input-group">
											<input type="text" class="form-control" placeholder="Enter Marks" aria-label="Enter Marks" aria-describedby="basic-addon{{$student->tab2_id}}" name="marks[{{$student->examination_schedule_details_id}}][{{$student->registration_no}}][i]" value="{{$student->internal_marks}}">
											<span class="input-group-text" id="basic-addon{{$student->tab2_id}}">{{$student->internal_marks_max}}</span>
											<span class="input-group-text" id="basic-addoni{{$student->tab2_id}}"><a href="{{route('manual_result_entry.manual_entry', ['examination_schedule_details_id' => $student->examination_schedule_details_id,'type' => 'i', 'schedule_st_id' => $student->exam_schedule_student_id] )}}"><i class="fa-solid fa-arrow-right"></i></a></span>
										</div>
									</td>
									@endif

								</tr>
								@php $i++; @endphp
								@endforeach
								@endif
								</tbody>
							</table>
						</div>
						@if($present_student)
						<div class="float-end mt-3 mb-3 m-lg-3">
                          <a href="" class="btn btn-outline-primary waves-effect">Reset</a>&nbsp;
                          <button type="submit" name="submit" value="submit" class="btn btn-primary waves-effect waves-light" title="">Save</button>
                        </div>
						@endif

				</div>
			</form>


			
		</div>
	</div>
</div>


@endsection
@section('scripts')

@endsection  



  

