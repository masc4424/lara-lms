@section('title', 'Exam Result')
@include('theme.head')
@if($examination_result)
<section class="exam-instruction pb-3" id="exam_instruction">
	<div class="bg-white">
		<div class="card" id="result_card">
			<div class="card-header bg-white">
				<div class="row">
					<div class="col-md-3">
						<div class="logo">
							@php
							$setting = App\Setting::first();
							@endphp
							@if(Auth::user()->role=='admin')
							<a href="{{ route('exam_setup') }}">
							@else
							<a href="{{ route('myexams.show') }}">
							@endif
							<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
							</a>
						</div>
					</div>
					<div class="col-md-6 mt-3 mt-md-0">
						<div class="exam-information text-center">
							<p><strong>{{$examination_result->name}} Result</strong></p>
							<p><strong class="mr-2">Exam Time : </strong>{{ date('d-m-Y h:i A', strtotime($examination_result->start_time)) }}</p>
						</div>
					</div>
					<div class="col-md-3 mt-3 mt-md-0 text-md-left text-sm-center">

					</div>
				</div>
			</div>
			<div class="card-header bg-primary text-white text-center">Result Card</div>
			@php
			$percentage = ($examination_result->total_correct_ans/$examination_result->total_question)*100
			@endphp
			<div class="card-body">
				<div class="exam_instruction_container card-text">
					<div class="result-icon text-center mb-2">
						@if($percentage>=30)
						<i class="fa fa-thumbs-o-up pass-icon" aria-hidden="true"></i>
						@else
						<i class="fa fa-thumbs-o-down fail-icon" aria-hidden="true"></i>
						@endif
					</div>
					<table class="table_exam_result" cellpadding="10" cellspacing="20">
						<tr>
							<td colspan="4" class="instruction-heading text-center">Student Name : {{Auth::user()->fname}} {{Auth::user()->lname}}</td>
						</tr>
						<tr>
							<td class="column-left w-25 border-right-none"><b>Score : </b></td>
							<td class="column-right w-25 border-left-none">{{(int)$examination_result->total_correct_ans}} / {{$examination_result->total_question}}</td>

							<td class="column-left w-25 border-right-none"><b>Result Status : </b></td>
							<td class="column-right w-25 border-left-none">
								@if($percentage>=30)
								<span class="badge badge-success">Pass</span>
								@else
								<span class="badge badge-danger">Fail</span>
								@endif
							</td>
						</tr>
						<tr>
							<td class="column-left w-25 border-right-none"><b>Percentage : </b></td>
							<td class="column-right w-25 border-left-none">
								@php
								$percentage = ($examination_result->total_correct_ans/$examination_result->total_question)*100
								@endphp
								{{$percentage}}%
							</td>

							<td class="column-left w-25 border-right-none"><b>Result Declaration Date : </b></td>
							<td class="column-right w-25 border-left-none">{{ date('d-m-Y h:i A', strtotime($examination_result->created_at)) }}</td>
						</tr>
						<!-- <tr>
							<td colspan="2" class="column-left w-50 text-center"><b>Subjects</b></td>
							<td colspan="2" class="column-left w-50">
								<table class="table mb-0" cellpadding="10" cellspacing="20">
									<tr>
										<td class="column-left w-25 border-right-none"><b>English : </b></td>
										<td class="column-right w-25 border-left-none">15 / 25</td>
									</tr>
									<tr>
										<td class="column-left w-25 border-right-none"><b>Mathematics : </b></td>
										<td class="column-right w-25 border-left-none">15 / 25</td>
									</tr>
									<tr>
										<td class="column-left w-25 border-right-none"><b>General Knowledge : </b></td>
										<td class="column-right w-25 border-left-none">15 / 25</td>
									</tr>
									<tr>
										<td class="column-left w-25 border-right-none"><b>Computer : </b></td>
										<td class="column-right w-25 border-left-none">15 / 25</td>
									</tr>
								</table>
							</td>
						</tr> -->
					</table>
					<!-- <div class="myexam-btn mt-3 text-center">
						<a href="javascript:void(0);" class="btn btn-primary" id="result_card_print" title="Download Result Card"><i class="fa fa-print mr-2"></i> Download Result Card</a>
						<a href="javascript:void(0);" class="btn btn-primary" title="Download Full Result"><i class="fa fa-file-pdf-o mr-2"></i> Download Full Result</a>
					</div> -->
				</div>
			</div>
		</div>
	</div>
</section>
@endif

<div class="clearfix"></div>
@include('theme.scripts')