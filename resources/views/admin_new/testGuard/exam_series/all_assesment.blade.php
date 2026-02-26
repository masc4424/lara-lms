
@if (isset($all_assesment) && !empty($all_assesment))
@foreach ($all_assesment as $value)

@php
if($value->examination_configuration_id){
	
		$exam_url = route('testGuard.exam_series.assessment.assessment_edit',['rapa_sc_id' => $value->rapa_schedule_id, 'rapa_scdetails_id' => $value->ra_pa_schedule_details_id, 'exam_config_id' => $value->examination_configuration_id, 'type' => $type]);

		$pi_url = route('testGuard.personal_interview.pi_edit',['rapa_sc_id' => $value->rapa_schedule_id, 'rapa_scdetails_id' => $value->ra_pa_schedule_details_id, 'exam_config_id' => $value->examination_configuration_id, 'type' => $type]);

		$gd_url = route('testGuard.gd.edit',['rapa_sc_id' => $value->rapa_schedule_id, 'rapa_scdetails_id' => $value->ra_pa_schedule_details_id, 'exam_config_id' => $value->examination_configuration_id, 'type' => $type]);

		$slot_url = route('testGuard.exam_series.slots',$value->ra_pa_schedule_details_id);
		$paper_url = route('testGuard.exam_series.paper',$value->ra_pa_schedule_details_id);
		$invigilator_url = route('testGuard.exam_series.invigilator',$value->examination_configuration_id);
		$assignstudent_url = route('testGuard.exam_series.assignStudentlist', $value->ra_pa_schedule_details_id);
		$class = "btn btn-primary";
		$assignment_text = "Edit";
		$pi_panel_url = route('testGuard.personal_interview.panel', $value->ra_pa_schedule_details_id);
		$gd_panel_url = route('testGuard.gd.panel', $value->ra_pa_schedule_details_id);
		$assesment_generate_url = route('testGuard.exam_series.assessment.rapa-assessment-generate', $value->ra_pa_schedule_details_id);
		

	} else {

		$exam_url = route('testGuard.exam_series.assessment.create',['rapa_sc_id' => $value->rapa_schedule_id, 'rapa_scdetails_id' => $value->ra_pa_schedule_details_id, 'type' => $type]);

		$pi_url = route('testGuard.personal_interview.create',['rapa_sc_id' => $value->rapa_schedule_id, 'rapa_scdetails_id' => $value->ra_pa_schedule_details_id, 'type' => $type]);

		$gd_url = route('testGuard.gd.create',['rapa_sc_id' => $value->rapa_schedule_id, 'rapa_scdetails_id' => $value->ra_pa_schedule_details_id, 'type' => $type]);


		$slot_url = "javascript:void(0);";
		$paper_url = "javascript:void(0);";
		$class = "btn btn-secondary";
		$assignstudent_url = "javascript:void(0);";
		$invigilator_url = "javascript:void(0);";
		$assignment_text = "Add";
		$pi_panel_url = "javascript:void(0);";
		$gd_panel_url = "javascript:void(0);";
		$assesment_generate_url  = "javascript:void(0);";
	}
  
@endphp


@if($value->schedule_status == 'g')
		@php
		$schedule_status = "Generated";
		$btn_class = "btn-label-success";
		@endphp
		@elseif($value->schedule_status == 'p')
		@php
		$schedule_status = "Pending";
		$btn_class = "btn-label-warning";
		@endphp
		@else
		@php
		$schedule_status = "Cancelled";
		$btn_class = "btn-label-danger";
		@endphp
@endif




@if($value->rapa_exam_type_id == 1) {{-- 1 = Exam --}}



<div class="card border mb-3">
	<div class="card-body">
			<div class="d-flex align-items-center">
				<button class="btn btn-label-primary waves-effect waves-light mb-2 m-1">EXAM</button>
				<button class="btn btn-label-primary waves-effect waves-light mb-2 m-1">{{$value->proctoring_type == "auo" ? "Auto Proctored" : "Center Proctored"}}</button>
				<div class="dropdown ms-auto">
					<i class="ti ti-dots" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;"></i>

					<!-- Dropdown Menu -->
					<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
						<li><a class="dropdown-item" href="{{$exam_url}}">{{$assignment_text}}</a></li>						
						<li><a class="dropdown-item" href="{{$assesment_generate_url}}">Generate</a></li>
						<li><a class="dropdown-item" href="">View Report</a></li>
					</ul>
				</div>
			</div>

			<h5>{{$value->configuration_name}}</h5>

			<table class="datatables-ajax-e table display nowrap">
				<thead>
					<tr>
						<th>Students</th>
						<th>Slots</th>
						<th>Paper</th>
						<th>Invigilator</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<td><a href="{{$assignstudent_url}}" data-title=""> <i class="text-success ti ti-point-filled ti-sm"></i>{{$value->num_student}}</a></td>
					<td><a href="{{$slot_url}}" class="{{ ($value->num_panel_solt > 0 ? '' : $class) }} waves-effect waves-light" data-title="Add">{{($value->num_panel_solt > 0 ? $value->num_panel_solt : "Add")}}</a></td>
					<td><a href="{{$paper_url}}" class="btn {{$class}} waves-effect waves-light" data-title="Add">Add</a></td>
					<td><a href="{{$invigilator_url}}" class="btn btn-secondary waves-effect waves-light" data-title="Add"> Add </a></td>
					<td><button class="btn {{$btn_class}} waves-effect waves-light" data-title="Add">						
						{{$schedule_status}} 
					</button></td>
				</tbody>
			</table>
		</div>
</div>

@elseif($value->rapa_exam_type_id == 2) {{-- 2 PI --}}

<div class="card border mb-3">
	<div class="card-body">
		<div class="d-flex align-items-center">
			<button class="btn btn-label-primary waves-effect waves-light mb-2 m-1">PI</button>
			<button class="btn btn-label-primary waves-effect waves-light mb-2 m-1">{{$value->exam_method == "on" ? "Online" : "Offline"}}</button>
			<div class="dropdown ms-auto">
				<i class="ti ti-dots" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;"></i>

				<!-- Dropdown Menu -->
				<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
					<li><a class="dropdown-item" href="{{$pi_url}}">{{$assignment_text}}</a></li>
					<li><a class="dropdown-item" href="{{$assesment_generate_url}}">Generate</a></li>
					<li><a class="dropdown-item" href="">View Report</a></li>
				</ul>
			</div>
		</div>

		<h5>{{$value->configuration_name}}</h5>

		<table class="datatables-ajax-e table display nowrap">
			<thead>
				<tr>
					<th>Students</th> 
					<th></th>
					<th>Panels</th>
					<th></th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody>
				<td><a href="{{$assignstudent_url}}" data-title=""> <i class="text-success ti ti-point-filled ti-sm"></i>{{$value->num_student}}</a></td>
				<td></td>
				

				<td><a href="{{$pi_panel_url}}" class="{{($value->num_panel_solt > 0 ? '' : $class)}} waves-effect waves-light" data-title="Add">{{($value->num_panel_solt > 0 ? $value->num_panel_solt : "Add")}}</a></td>


				<td></td>
				<td>
					<button class="btn {{$btn_class}} waves-effect waves-light" data-title="Add">						
						{{$schedule_status}} 
					</button>
				</td>
			</tbody>
		</table>
	</div>
</div>

@else {{-- 2 GD --}}

<div class="card border mb-3">
	<div class="card-body">
		<div class="d-flex align-items-center">
			<button class="btn btn-label-primary waves-effect waves-light mb-2 m-1">GD</button>
			<button class="btn btn-label-primary waves-effect waves-light mb-2 m-1">{{$value->exam_method == "on" ? "Online" : "Offline"}}</button>
			<div class="dropdown ms-auto">
				<i class="ti ti-dots" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;"></i>

				<!-- Dropdown Menu -->
				<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
					<li><a class="dropdown-item" href="{{$gd_url}}">{{$assignment_text}}</a></li>
					<li><a class="dropdown-item" href="{{$assesment_generate_url}}">Generate</a></li>
						<li><a class="dropdown-item" href="">View Report</a></li>
				</ul>
			</div>
		</div>

		<h5>{{$value->configuration_name}}</h5>

		<table class="datatables-ajax-e table display nowrap">
			<thead>
				<tr>
					<th>Students</th> 
					<th></th>
					<th>Panels</th>
					<th></th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody>
				<td><a href="{{$assignstudent_url}}" data-title=""> <i class="text-success ti ti-point-filled ti-sm"></i>{{$value->num_student}}</a></td>
				<td></td>
				<td><a href="{{$gd_panel_url}}" class="{{($value->num_panel_solt > 0 ? '' : $class)}} waves-effect waves-light" data-title="Add">{{($value->num_panel_solt > 0 ? $value->num_panel_solt : "Add")}}</a></td>                    
				<td></td>
				
				<td>
					<button class="btn {{$btn_class}} waves-effect waves-light" data-title="Add">						
						{{$schedule_status}} 
					</button>
				</td>

			</tbody>
		</table>
	</div>
</div>

@endif
@endforeach
@endif

