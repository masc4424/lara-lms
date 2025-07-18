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
					<div>Writing Time : 
							@php
									$totalMinutes = $examination_info->duration;
									$hours = floor($totalMinutes / 60);
									$minutes = floor($totalMinutes % 60);
									$seconds = ($totalMinutes - floor($totalMinutes)) * 60;
							@endphp
							
							@if($hours > 0){{ $hours }}h @endif
							@if($minutes > 0){{ $minutes }}m @endif
							@if($seconds > 0){{ number_format($seconds, 0) }}s @endif
					</div>
					@endif
			</div>
		</div>
		<div class="col-md-6 mx-auto">
			<div class="text-center">
				<div class="logo">
					<!-- @php
					$setting = App\Setting::first();
					@endphp
					@if(Auth::user()->role=='admin')
					<a href="{{ route('exam_setup') }}">
					@else
					<a href="{{ route('myexams.show') }}">
					@endif -->
					<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
					<!-- </a> -->
				</div>
				<div class="my-1"><strong>{{$examination_info->name}}</strong></div>
				{{--<div class="my-1">Subject : English Literature (Paper-I)</div>
				<div class="my-1"><strong>Class X</strong></div> !--}}
			</div>
		</div>
		<div class="col-md-3">
			@if(isset($scheduleDetail) && !empty($scheduleDetail->start_time) && strtotime($scheduleDetail->start_time))
					<div class="my-1">Date : <strong>{{ date('d-m-Y', strtotime($scheduleDetail->start_time)) }}</strong></div>
			@else
					<div class="my-1">Exam not scheduled</div>
			@endif
			
			<h6 class="my-1">Full Marks : {{round($examination_info->total_marks)}}</h6>
		</div>
	</div>



	<div class="row mt-3">
		<div class="col-md-12">
			<div class="question-wrapper">
				
				@foreach($examination_question_groups as $examination_question_groups_val)
				@php
					$question_new = $examination_question_groups_val->examination_questions;


								
				@endphp
				<h5 class="question-number text-center text-info">{!! $examination_question_groups_val->group_name !!}</h5><hr>
					@foreach($question_new as $question_new_val)
						@php
							$question = $question_new_val;


							//dd($examination_question_groups);
						@endphp						
						<div class="question-container">


							@if($type == 'woa')
										
								@include('front.question_paper_template.questions_without_ans', [$question])

							@else


								@include('front.question_paper_template.questions', [$question])	

							@endif
							<hr/>
						</div>
					@endforeach
				@endforeach
				
			</div>
		</div>
	</div>
	<button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
		Print Question
	</button>
</div>
    <script src="{{ asset('theme/assets/vendor/libs/jquery/jquery.js') }}"></script>

<script type="text/javascript">
	// window.onload = addPageNumbers;
	// function addPageNumbers() {
	// 	var totalPages = Math.ceil(document.body.scrollHeight / 1123);  //842px A4 pageheight for 72dpi, 1123px A4 pageheight for 96dpi, 
	// 	for (var i = 1; i <= totalPages; i++) {
	// 		var pageNumberDiv = document.createElement("div.container");
	// 		var pageNumber = document.createTextNode("Page " + i + " of " + totalPages);
	// 		pageNumberDiv.style.position = "absolute";
	// 		pageNumberDiv.style.top = "calc((" + i + " * (297mm - 0.5px)) - 40px)"; //297mm A4 pageheight; 0,5px unknown needed necessary correction value; additional wanted 40px margin from bottom(own element height included)
	// 		pageNumberDiv.style.height = "16px";
	// 		pageNumberDiv.appendChild(pageNumber);
	// 		document.body.insertBefore(pageNumberDiv, document.getElementById("content"));
	// 		pageNumberDiv.style.left = "calc(100% - (" + pageNumberDiv.offsetWidth + "px + 20px))";
	// 	}
	// }
// 	(function () {
//   window.print();
// })();
// 	$("#print_page").click(function(){
//   alert("The paragraph was clicked.");
// });
// function print() {alert("");
// 		window.print();
// }
$("#print_button").click(function(){
	$("#print_button").hide();
  window.print();
  window.location.reload(true);
});
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.7/MathJax.js?config=TeX-MML-AM_CHTML" async></script>

</body>
</html>