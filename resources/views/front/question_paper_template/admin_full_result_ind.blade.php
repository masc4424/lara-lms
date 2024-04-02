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
<link href="{{ url('css/question-paper.css') }}" rel="stylesheet" type="text/css"/>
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

@media print {
    .pagebreak {
        clear: both;
        page-break-after: always;
    }
		div.report-footer {
			position: fixed;
			bottom: 0;
  	}
}
</style>
</head>
<body>
@php $setting = App\Setting::first(); @endphp
<div class="container-fluid p-0">
	@foreach($result_details as $key1=>$value1)	
	<div class="report-card mb-4">
		<div class="report-header mb-lg-5">
			<img src="{{ asset('images/reports/report-header.png') }}" class="img-fluid">
		</div>
		<div class="report-body mt-lg-5">
			<div class="top-report-body mx-4 mb-5">
				<div class="row">
					<div class="col-md-3 py-3">
						<strong>{{$examination_info->examinamtion_name}}</strong>
						<div>Writing Time : {{$examination_info->duration}} mins</div>
					</div>
					<div class="col-md-6 text-center">
						<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
					</div>
					<div class="col-md-3 px-5 py-3 align-content-end">
						<div>Date : {{date('d-m-Y',strtotime($examination_info->start_time))}}</div>
						<div>Full Marks : {{round($examination_info->total_marks)}}</div>
					</div>
				</div>
			</div>
			<div class="middle-report-body mx-4 mb-5">
				<div class="row">
					<div class="col-md-3">
						<strong>Name : {{$value1['result_samary']->full_name}}</strong>
						<div>DOB : {{date('d-m-Y',strtotime($value1['result_samary']->dob))}}</div>
					</div>
					<div class="col-md-6 text-center">
						<strong>Email : {{$value1['result_samary']->email}}</strong>
					</div>
					<div class="col-md-3 px-5">
						<div>Rank : {{$value1['result_samary']->rank_}}</div>
						<div>Score : {{$value1['result_samary']->actual_total_get_marks}}</div>
					</div>
				</div>
			</div>
			<div class="bottom-report-body mx-4">
				<table class="table" cellspacing="2" cellpadding="5">
					<thead>
						<tr>
							<th style="background-color:#d5fffe !important;">{{ __('adminstaticword.Section') }}</th>
							<th style="background-color:#d5fffe !important;">{{ __('adminstaticword.YourScore') }}</th>
							<th style="background-color:#d5fffe !important;">{{ __('adminstaticword.Correct') }}</th>
							<th style="background-color:#d5fffe !important;">Incorrect</th>
							<th style="background-color:#d5fffe !important;">{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Attempted') }}</th>
						</tr>
					</thead>
					<tbody>
						@foreach($value1['result_details'] as $key=>$value)
						<tr>
							<td @if($key%2!=0) style="background-color:#d5fffe !important;" @endif>{!!$value->group_name ? $value->group_name : $value->configuration_name!!}</td>
							<td @if($key%2!=0) style="background-color:#d5fffe !important;" @endif><b>{{$value->get_marks}}/</b>{{$value->total_marks}}</td>
							<td @if($key%2!=0) style="background-color:#d5fffe !important;" @endif><b>{{$value->get_correct}}/</b>{{$value->total_question}}</td>
							<td @if($key%2!=0) style="background-color:#d5fffe !important;" @endif><b>{{$value->get_incorrect}}/</b>{{$value->total_question}}</td>
							<td @if($key%2!=0) style="background-color:#d5fffe !important;" @endif><b>{{$value->not_attempted}}/</b>{{$value->total_question}}</td>
						</tr>
						@endforeach
							
					</tbody>
				</table>
			</div>
		</div>
		<div class="report-footer">
			<img src="{{ asset('images/reports/report-footer.png') }}" class="img-fluid">
		</div>
	</div>
	<div class="pagebreak"></div>
	@endforeach
</div>

<button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
	Print Question
</button>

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