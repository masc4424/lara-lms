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
  
}
table {

}
</style>

</head>
<body style="margin-left: 50px; margin-right: 50px;">

	
<div class="">
	<div id="exportContent">
  {!!   preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $examination_info->instruction)  !!}
	</div>
	@if(!permissionCheck(['Under Development']))
	<div class="col-md-12" style="display: flex;padding: 30px;" >
	<div class="col-md-6">
		<a href="{{route('myexams.questionPaperTemplate',[$examination_info->examination_id,'doc_con_img'])}}">
		<button style="padding-right: 30px;">Solve Math Equation</button></a>
	</div>

	<div class="col-md-6">
		<button onclick="downloadAsWord('exportContent')" style="padding-left:30px">Download as Word</button>
	</div>

	
</div>
	@endif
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