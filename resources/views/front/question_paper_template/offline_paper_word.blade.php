@php

use App\common\Utils;

@endphp

<!DOCTYPE html>
<head>
<meta name="csrf-token" content="{{csrf_token()}}">
<title>@yield('title') | {{ $project_title ?? '' }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<script src="https://www.wiris.net/demo/plugins/app/WIRISplugins.js"></script>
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


		{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade(   preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $examination_info->instruction) ) !!}


                      

	<div class="row mt-3">
		<div class="col-md-12">
			<div class="question-wrapper">
				 
				@foreach($section_details as $key=>$examination_question_groups_val)
				
					<h5 class="question-number text-center text-info">{!! $examination_question_groups_val->group_name !!}</h5>
					
					@foreach($sl_no[$key] as $key1=>$question_new_val)

						
						@if($question_new_val['question_sl_txt'])
					

						<table width="100%">
							<tr>
								
								<td width="80%" style="vertical-align:top; text-align:left">
									<strong>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['question_sl_txt']) !!}</strong>
								</td>
								<td width="20%" style="vertical-align:top; text-align:right">
									<span>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['marks_division']) !!}</span>
									
								</td>
							</tr>
						</table>

						@endif
						

						@foreach($off_line_question_lebel_id[$key][$key1] as $key2=>$off_line_question_lebel_id_val)

							@if($off_line_question_lebel_id_val['add_on_opt'])


							<b><center><p>{{$off_line_question_lebel_id_val['add_on_opt']}}</p></center></b>
							@endif


							@if($off_line_question_lebel_id_val['lebel_txt'])




								<table width="100%">
									<tr>
										
										<td width="80%" style="vertical-align:top; text-align:left">
											<strong>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lebel_txt']) !!}</strong></span>
										</td>
										<td width="20%" style="vertical-align:top; text-align:right">
											<span>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lql_marks_division']) !!}</span>
											
										</td>
									</tr>
								</table>


						   @endif

							@if($off_line_question_lebel_id_val['contain'])
						

							<table width="100%">
								<tr>
									
									<td width="10%" style="vertical-align:top; text-align:left">
										
									</td>
									<td width="80%" style="vertical-align:top; text-align:left">
										<span>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['contain']) !!}</span>
										
									</td>
								</tr>
							</table>


							@endif




							@foreach($question_details[$key][$key1][$key2] as $key3=>$question)
											
							<div class="question-container" @if($off_line_question_lebel_id_val['contain']) style="margin-left:20px" @endif>

								@include('front.question_paper_template.questions_off_line_word', [$question]) 	
								<p>&nbsp;&nbsp;</p>
							</div>
							@endforeach
						@endforeach
					@endforeach
				
				@endforeach
				
			</div>
		</div>
	</div>
	</div>
	
	<div class="col-md-12" style="display: flex;padding: 30px;" >
	@if(permissionCheck(['Under Development']))
	<div class="col-md-6">
		<a href="{{route('myexams.questionPaperTemplate',[$examination_info->examination_id,'doc_con_img'])}}">
		<button style="padding-right: 30px;">Solve Math Equation</button></a>
	</div>
	@endif
	<div class="col-md-6">
		<button onclick="downloadAsWord('exportContent')" style="padding-left:30px">Download as Word</button>
	</div>

	
</div>
	
</div>
    <script src="{{ asset('theme/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script type="text/javascript">





function downloadAsWord(element)
{
  var customCss = '<style></style>';
    var preHtml = "<!DOCTYPE html><html><head><meta http-equiv='Content-type' content='text/html;charset=UTF-8'><title>Export HTML To Doc</title><link href=\"https://qb.adamas.co.in/css/bootstrap.min.css\" rel=\"stylesheet\" type=\"text/css\"/>" + customCss + "</head><body>";
    var postHtml = "</body></html>";


    const htmlContent = preHtml+document.getElementById(element).innerHTML+postHtml;
    // Create a Blob containing the HTML content

    //console.log(htmlContent);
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



$(document).ready(function() {
  // Find all img elements and update the attributes
  $('img').each(function() {
    var $img = $(this);
    var style = $img.attr('style');
    
    if (style) {
      // Extract width and height from the style attribute
      var matches = style.match(/width\s*:\s*(\d+)\s*px\s*;\s*height\s*:\s*(\d+)\s*px\s*;?/);

      if (matches && matches.length === 3) {
        // Remove the style attribute
        $img.removeAttr('style');
        // Set width and height as separate attributes
    
        $img.attr('width', matches[1] );
        $img.attr('height', matches[2] );
      }
    }
  });
});


</script>
</body>
</html>