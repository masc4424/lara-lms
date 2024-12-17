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
@media print {

    .col-md-6 {
        -webkit-box-flex: 0;
        -ms-flex: 0 0 50%;
        flex: 0 0 50%;
        max-width: 50%;
    }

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
		<div class="col-md-6 mx-auto">
			<div class="text-center">
				<div class="logo">
					@php
					$setting = App\Setting::first();
					@endphp
					<a href="#">
					<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
					</a>
				</div>
				<div class="my-1"><strong>{{$examination_info->name}}</strong></div>
				{{--<div class="my-1">Subject : English Literature (Paper-I)</div>
				<div class="my-1"><strong>Class X</strong></div> !--}}
			</div>
		</div>
		<div class="col-md-3">
			<div class="my-1">Date : {{$exam_session['exam_date']}}</strong></div>
			<h6 class="my-1">Full Marks : {{round($examination_info->total_marks)}}</h6>
			{{--<h6 class="my-1">Score : {{round($marks->get_marks)}}</h6>!--}}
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


							


								@include('front.question_paper_template.questions_with_ans_email_solution_view', [$question])	

						
							<hr/>
						</div>
					@endforeach
				@endforeach
				
			</div>
		</div>
	</div>
	<button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
		Download PDF
	</button>

				<div>
					<table cellspacing="0" cellpadding="0" border="0">
						<tr>
							<td colspan="8">&nbsp;</td>
						</tr>
						<tr>
							<td><i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i></td>
							<td>&nbsp;Correct answer</td>
							<td width="20">&nbsp;</td>
							<td><i class="fa fa-check-circle text-success"></i></td>
							<td>&nbsp;Correct answer given by the student</td>
							<td width="20">&nbsp;</td>
							<td><i class="fa fa-times-circle text-danger"></i></td>
							<td>&nbsp;Wrong answer given by the student</td>
						</tr>
					</table>
				</div>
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