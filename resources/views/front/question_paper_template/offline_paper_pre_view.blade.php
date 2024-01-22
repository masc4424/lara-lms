@php
$language = Session::get('changed_language'); //or 'english' //set the system language
$rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
$met = App\Setting::first();
@endphp

<!DOCTYPE html>
<head>
<meta name="csrf-token" content="{{csrf_token()}}">
<title>Question Paper Preview | {{ $project_title ?? '' }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />

<!-- Icons -->
<link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/fontawesome.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/tabler-icons.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/flag-icons.css")}}' />

<!-- Core CSS -->
<link rel="stylesheet" href='{{asset(theme."assets/vendor/css/rtl/core.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/css/rtl/theme-default.css")}}' />

<!-- Page CSS -->
<link rel="stylesheet" href='{{asset(theme."assets/css/demo.css?v=".time())}}'>

<!-- Helpers -->
<script src='{{asset(theme."assets/vendor/js/helpers.js")}}'></script>
<style>





body {
  font-family: serif;
  font-size: 1rem;
  margin: 0;
}

.logo img {
    width: 99px;
}
.exam-details, .text-center .my-1, .text-center .my-1 strong,.top-date .my-1,.small-desc-head pre {
    font-size: 1.2rem;
    font-family: serif;
}
.top-date
{
	text-align: right;
	top: 100px;
}
.exam-instruction p{
  line-height: 16px;
}
.exam-details
{
	margin-top: 10px;
}

hr.top-divider {

    border-top: 3px solid rgb(0 0 0);
}

.small-desc-head pre {
    text-align: center;
    font-style: italic;
    border: none;
}

.question-wrapper { page-break-inside:auto }
.question-container { page-break-inside:avoid; page-break-after:auto }
#print_button{
	margin-bottom: 10px;
}
.text-info {
    color: #171818 !important;
    text-transform: uppercase;
    margin-top: 17px;
}

/*.question-container .question .num{
	display: inline-block; vertical-align: middle; margin-right: 8px;
}

.question-container .question .inline-text, .question-container .question .inline-text > p:first-child{
	display: inline-block; vertical-align: middle;
}
*/
.question-container .question .inline-text + p, .question-container .question .inline-text ul, .question-container .question .inline-text ol{
   margin: 0 !important; padding-left: 10px; list-style: none;
}

.question-passage p, .question-passage ul, .question-passage ol {
	 margin: 0 !important; padding-left: 10px; list-style: none;
}

</style>



</head>
<body>



<div class="container">
	<div id="exportContent">

	{!! $examination_info->instruction !!}




	<div class="row mt-3">
		<div class="col-md-12">
			<div class="question-wrapper">
				 
				@foreach($section_details as $key=>$examination_question_groups_val)

				@php
				//dd($examination_question_groups_val->examination_configuration_details_id);
				@endphp
				
					<h5 class="question-number text-center text-info">{!! $examination_question_groups_val->group_name !!}</h5>
					
					@foreach($sl_no[$key] as $key1=>$question_new_val)

						@php
						//dd($question_new_val['off_line_question_sl_id']);
						@endphp

						
						@if($question_new_val['question_sl_txt'])
						<div class="d-flex align-items-center justify-content-between">

							<strong>{!! $question_new_val['question_sl_txt'] !!}</strong>

							 <span>{!! $question_new_val['marks_division'] !!}

								<a href="javascript:void(0);" class="btn form-open" data-id="3"><i class="fa fa-pen" aria-hidden="true"></i></a>

								<a href="{{ route('exam_setup.removeExamQuestionSl',$question_new_val['off_line_question_sl_id']) }}" class="btn " style="color:red"><i class="fa fa-trash" aria-hidden="true"></i></a> 

							 </span>


						</div>

						@endif
						

						@foreach($off_line_question_lebel_id[$key][$key1] as $key2=>$off_line_question_lebel_id_val)


							@if($off_line_question_lebel_id_val['add_on_opt'])


							<b><center><p>{{$off_line_question_lebel_id_val['add_on_opt']}}</p></center></b>
							@endif
						
							@if($off_line_question_lebel_id_val['contain']) <div class="d-flex parent"> @endif

							@if($off_line_question_lebel_id_val['lebel_txt'])



							   <div class="d-flex align-items-center justify-content-between">

								<strong>{!! $off_line_question_lebel_id_val['lebel_txt'] !!}</strong>

								 <span>
								 	{!! $off_line_question_lebel_id_val['lql_marks_division'] !!}

									 <a href="javascript:void(0);" class="btn form-open" data-id="3"><i class="fa fa-pen" aria-hidden="true"></i></a>

									<a href="{{ route('exam_setup.removeExamQuestionLebel',$off_line_question_lebel_id_val['off_line_question_lebel_id']) }}" class="btn " style="color:red"><i class="fa fa-trash" aria-hidden="true"></i></a> 


								 </span>


							   </div>
						   @endif

							@if($off_line_question_lebel_id_val['contain'])
							<div class="question-passage">
								{!! $off_line_question_lebel_id_val['contain'] !!}
							</div>
							@endif

						
						

							@foreach($question_details[$key][$key1][$key2] as $key3=>$question)
											
							<div class="question-container">


								@include('front.question_paper_template.questions_off_line_pre_view', [$question]) 	
						
							</div>
							@endforeach

							<a href="{{route('exam_setup.assignQuestionSelectionOffline',[$examination_info->examination_id,$examination_question_groups_val->examination_configuration_details_id,$question_new_val['off_line_question_sl_id'],$off_line_question_lebel_id_val['off_line_question_lebel_id']])}}" class="float-end text-danger m-5"><i class="fa fa-link"></i> Add  New Question In This Position  </a>
						@endforeach
					@endforeach
				
				@endforeach
				
			</div>
		</div>
	</div>
	</div>

	<div class="float-end p-5">
		<a href="{{route('myexams.questionPaperTemplate',[$examination_info->examination_id,'off'])}}" class="btn btn-primary"><i class="fa fa-file" aria-hidden="true"></i> Preview In PDF</a>

		<a href="{{route('myexams.questionPaperTemplate',[$examination_info->examination_id,'doc'])}}" class="btn btn-info" ><i class="fa fa-file-word" aria-hidden="true"></i> Preview in DOC</a>

		<a href="{{route('exam_setup.assignQuestionSelection',$examination_info->examination_id)}}" class="float-end text-danger"><i class="fa fa-link"></i> Add Other Group/New Label of Question </a>
	</div>
</div>

<div class="modal fade" id="backDropModal" data-id="commonModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form class="modal-content" id="validation-form" method="post" action="" enctype="multipart/form-data">
			{{ csrf_field() }}
			<div class="modal-header justify-content-center">
				<h5 class="modal-title text-center" id="backDropModalTitle">New Chapter</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col mb-3">
						<div class="form-group">
							<label for="title" class="form-label">Title <span class="text-danger">*</span></label>
							<input type="text" id="title" name="title" class="form-control" placeholder="Enter the title" value="">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
				<button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">
					{{ __('adminstaticword.cancel') }}
				</button>
			</div>
		</form>
	</div>
</div>

<script src='{{asset(theme."assets/vendor/libs/jquery/jquery.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/popper/popper.js")}}'></script>
<script src='{{asset(theme."assets/vendor/js/bootstrap.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/node-waves/node-waves.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/hammer/hammer.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/i18n/i18n.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/typeahead-js/typeahead.js")}}'></script>
<script src='{{asset(theme."assets/vendor/js/menu.js")}}'></script>
<script type="text/javascript">

$(document).on('click', '.form-open', function() {
	$('.modal[data-id="commonModal"]').modal('show');   
  })

$("#print_button").click(function(){
	$("#print_button").hide();
  window.print();
  window.location.reload(true);
});

function downloadAsWord(element)
{
  var customCss = '<style></style>';
    var preHtml = "<!DOCTYPE html><html><head><meta http-equiv='Content-type' content='text/html;charset=UTF-8'><title>Export HTML To Doc</title><link href=\"https://qb.adamas.co.in/css/bootstrap.min.css\" rel=\"stylesheet\" type=\"text/css\"/>" + customCss + "</head><body>";
    var postHtml = "</body></html>";
    const htmlContent = preHtml+document.getElementById(element).innerHTML+postHtml;
    // Create a Blob containing the HTML content
    const blob = new Blob([htmlContent], { type: 'application/msword' });
    // Create a link element
    const link = document.createElement('a')
    // Set the download attribute and create an object URL for the Blob
    link.download = 'document6.doc';
    link.href = URL.createObjectURL(blob);
    // Append the link to the body
    document.body.appendChild(link);
    // Programmatically click the link to trigger the download
    link.click();
    // Remove the link from the document
    document.body.removeChild(link);
}

</script>
</body>
</html>