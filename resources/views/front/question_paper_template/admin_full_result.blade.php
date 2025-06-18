<!DOCTYPE html>
<head>
<meta name="csrf-token" content="{{csrf_token()}}">
<title>@yield('title') | {{ $project_title ?? '' }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
@if(isset($gsetting))
<link rel="icon" type="image/icon" href="{{ url('images/favicon/'.$gsetting->favicon) }}"> <!-- favicon-icon -->
@endif
<link href="{{ url('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"/> <!-- bootstrap css -->
<link href="https://fonts.googleapis.com/css?family=Great+Vibes|Poppins:300,400,500,700" rel="stylesheet"> <!--  google fonts -->
<link href="https://fonts.googleapis.com/css?family=Muli&display=swap:400,500,600,700" rel="stylesheet"><!-- google fonts -->
<link href="{{ url('css/question-paper.css') }}" rel="stylesheet" type="text/css"/> <!-- bootstrap css -->
<link rel="stylesheet" href="{{ url('vendor/fontawesome/css/all.css') }}" />
<link href="{{ url('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
<style>


body {
  font-family: Verdana, Geneva, Tahoma, sans-serif;
  margin: 0;
}

.logo img{
  width: 200px;
}

.exam-instruction p{
  line-height: 16px;
}

.question-wrapper { page-break-inside:auto }
.question-container { page-break-inside:avoid; page-break-after:auto }
#print_button{
	margin-bottom: 10px;
}

.container {
    max-width: 1250px;
}

.table td p {
	margin-bottom:0px !important;
}

</style>



</head>
<body>

<div class="container">
	<div class="d-flex mt-4">
		<div class="col-md-3">
			<div class="exam-details">
				{{--<div>No. of printed Q/Paper : 2 pgs</div> !--}}
				{{-- <div>Q/Pattern : Answer Sheet</div> !--}}
				<div>{{$examination_info->examinamtion_name}}</div>
				@if($examination_info->duration)
				<div>Writing Time : {{$examination_info->duration}}</div>
				@endif
			</div>
		</div>
		<div class="col-md-7 mx-auto">
			<div class="text-center">
				<div class="logo" style="text-align: center !important;">
					@php
					$setting = App\Setting::first();
					@endphp
					@if(Auth::user()->role=='admin')
					<a href="{{ route('exam_setup') }}">
					@else
					<a href="{{ route('myexams.show') }}">
					@endif
				{{--	<img src="{{ asset('images/logo/rice_education.png') }}" class="img-fluid" alt="logo"> &nbsp; --}}

					<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
					
					</a>
				</div>
				<div class="my-1"><strong>{{$examination_info->name}}</strong></div>
				
			</div>
		</div>
		<div class="col-md-3">
			<div class="my-1">
					Date : {{$scheduleDetail && $scheduleDetail->start_time ? date('d-m-Y',strtotime($scheduleDetail->start_time)) : date('d-m-Y',strtotime($examination_info->start_time))}}
			</div>
			<h6 class="my-1">Full Marks : {{round($examination_info->total_marks)}}</h6>
		</div>
	</div>


	<div class="row mt-3">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">

					@foreach($result_details as $key1=>$value1)

					

						<div class="d-flex mt-4">
							<div class="col-md-4">
								<div class="exam-details">
									
									<div>
										<strong>Name : {{$value1['result_samary']->full_name}}</strong>
										<div class="my-1">DOB : {{date('d-m-Y',strtotime($value1['result_samary']->dob))}}</div>
									</div>
								
								</div>
							</div>
							<div class="col-md-6 mx-auto">
								<div class="text-center">
								
									<div class="my-1"><strong>Email : {{$value1['result_samary']->email}}</strong></div>
									
								</div>
							</div>
							<div class="col-md-2">
								<div class="my-1">Rank : {{$value1['result_samary']->rank_}} </div>
								<div class="my-1">Score : {{$value1['result_samary']->actual_total_get_marks}} </div>
								
							</div>
						</div>


					
						<div class="table-responsive text-nowrap mb-4">
					    <table class="table border">
					      <thead>
					        <tr>
					          
					          <th>{{ __('adminstaticword.Section') }}</th>
					          <th>{{ __('adminstaticword.YourScore') }}</th>
					          <th>{{ __('adminstaticword.Correct') }}</th>
					          <th>Incorrect</th>
					          <th>{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Attempted') }}</th>
					         
					        </tr>
					      </thead>
					      <tbody>
		              @foreach($value1['result_details'] as $key=>$value)
		              <tr>
		              <td>{!!$value->group_name ? $value->group_name : $value->configuration_name!!}</td>
		              <td><b>{{$value->get_marks}}/</b>{{$value->total_marks}}</td>
		              <td><b>{{$value->get_correct}}/</b>{{$value->total_question}}</td>
		              <td><b>{{$value->get_incorrect}}/</b>{{$value->total_question}}</td>
		              <td><b>{{$value->not_attempted}}/</b>{{$value->total_question}}</td>
		            
		              </tr>
		              @endforeach
			              
			          </tbody>
					    </table>
					  </div>

					@endforeach
				</div>
		
			</div>
		</div>
	</div>
	<button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
		Print Question
	</button>
</div>
    <script src="{{ asset('theme/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script type="text/javascript">

$("#print_button").click(function(){
	$("#print_button").hide();
  window.print();
  window.location.reload(true);
});
</script>
</body>
</html>