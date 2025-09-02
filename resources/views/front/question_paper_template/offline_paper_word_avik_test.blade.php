@php

use App\common\Utils;

@endphp

<!DOCTYPE html>
<head>
<meta name="csrf-token" content="{{csrf_token()}}">
<title>@yield('title') | {{ $project_title ?? '' }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">



<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

<script src="https://www.wiris.net/demo/plugins/app/WIRISplugins.js?viewer=image"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-alpha1/html2canvas.js"></script>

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





.loader-wrapper {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.8);
  z-index: 9999;
}

.loader {
  border: 16px solid #f3f3f3;
  border-top: 16px solid #3498db;
  border-radius: 50%;
  width: 120px;
  height: 120px;
  animation: spin 2s linear infinite;
  position: absolute;
  top: 50%;
  left: 50%;
  margin-top: -60px;
  margin-left: -60px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}



</style>

</head>
<body>
<div class="loader-wrapper">
  <div class="loader"></div>
</div>

<div id="content" style="display: none;">
	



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
            <div style="margin-bottom:8px;">
              <span style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;"><strong>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['question_sl_txt']) !!}</strong></span>
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              <span style="font-size:16px; font-family: 'Times New Roman', serif;">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['marks_division']) !!}</span>
            </div>
						@endif
						
						@foreach($off_line_question_lebel_id[$key][$key1] as $key2=>$off_line_question_lebel_id_val)
							@if($off_line_question_lebel_id_val['add_on_opt'])
							<b><center><p>{{$off_line_question_lebel_id_val['add_on_opt']}}</p></center></b>
							@endif

							@if($off_line_question_lebel_id_val['lebel_txt'])
                <div style="margin-bottom:8px;">
                  <span style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;"><strong>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lebel_txt']) !!}</strong></span>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <span style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lql_marks_division']) !!}</span>
                </div>
						   @endif

							@if($off_line_question_lebel_id_val['contain'])
              <div style="margin-bottom:8px; font-family: 'Times New Roman', serif;color:#000;">
                {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['contain']) !!}
              </div>
							@endif

							@foreach($question_details[$key][$key1][$key2] as $key3=>$question)		
							<div class="question-container" @if($off_line_question_lebel_id_val['contain']) style="margin-left:20px" @endif>
								@include('front.question_paper_template.questions_off_line_word_avik_test', [$question]) 	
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
  <button onclick="downloadAsWord('exportContent')" style="display:block;" id="download_word_button">Download as Word</button>

  <button class="converttocan">convert</button>
  <button class="converttocan_step2" style="display:none;">convert2</button>
	@if(permissionCheck(['Under Development']))
	

	


	
	@endif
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


async function convertContentToImage(holder) {
  try {
			
			const canvas = await html2canvas(holder.get(0));
			holder.empty(); // Clear the content before appending canvas
			holder.append(canvas);
			var imgageData = canvas.toDataURL("image/png");
			var html = '<img src="' + imgageData + '" class="base64canvas">';
			holder.empty(); // Clear the content before appending the image
			holder.append(html);
			holder.removeClass('html-content-holder').addClass('html-content-holder_setp2');

  } catch (error) {
      //console.error(error);
  }
}

async function convertAllContent() {
    const holders = $('.html-content-holder');
    const promises = holders.map(function() {
        const holder = $(this);

        return convertContentToImage(holder);
    }).get();

    await Promise.all(promises).then(function(results){
			$(".loader-wrapper").hide();
			$('.converttocan').click();
    });
}

$('.converttocan').on('click', function() {

	$(this).hide();

	var count1 = $('.html-content-holder').length;

  if(count1 > 0)
  {
  	
  	convertAllContent();
  	$(".loader-wrapper").show();
	  //alert("process incomplete = "+count1);
  }
  else
  {
  	$('.converttocan').hide();
  	$('.converttocan_step2').click();
  	$(".loader-wrapper").show();
  }
    
});






/*Image Store*/

async function convertContentToImage_step2(holder) {
  try {
			var imgageData = holder.find('.base64canvas').attr('src');
			
			const data = await $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            url: "{{ route('ajax.imgConvertWord_forAIS') }}",
            data: {
                imgageData: imgageData
            },
            async: false,
             success: function(response) {
             	//console.log(response);
                //const html = '<img src="' + response.trim() + '">';
                //holder.empty(); // Clear the content before appending the image
                holder.html(response);
               // holder.removeClass('html-content-holder');
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error:", textStatus, errorThrown);
            }


        });

  } catch (error) {
      //console.error(error);
  }
}

async function convertAllContent_step2() {
    const holders = $('.html-content-holder_setp2');
    const promises = holders.map(function() {
        var holder = $(this);

        return convertContentToImage_step2(holder);
    }).get();

    await Promise.all(promises).then(function(results){
			$(".loader-wrapper").hide();
			$("#download_word_button").show();
    });
}

$('.converttocan_step2').on('click', function() {

	var count1 = $('.html-content-holder_setp2').length;

  if(count1 > 0)
  {
  	
  	convertAllContent_step2();
  }

    
});



document.addEventListener("DOMContentLoaded", function() {
  // Simulate a delay for demonstration purposes
  setTimeout(function() {
    document.getElementById("content").style.display = "block";
    document.querySelector(".loader-wrapper").style.display = "none";
  }, 15000); // Change 2000 to the desired loading time in milliseconds
});

</script>
</body>
</html>