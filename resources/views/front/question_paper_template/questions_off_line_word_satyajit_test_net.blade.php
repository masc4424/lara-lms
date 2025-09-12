
@php

use App\common\Utils;

@endphp


<b> {{$paper_question_sl_no}}. </b>


{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade(   Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div style='padding-left: 15px;display: inline-block;'><div class='html-content-holder' style='display: inline-block;'><math","</math></div></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
          '<img$1height="$3" width="$5"$6>',
          $question->question_txt)  )))!!}

		
<br>

			
		
@switch($question->question_type_id)
	@case(1)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)
				
				<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{{NUMTOALPHACAP[$i]}})  {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;' ><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!}</div></span>

				&nbsp;&nbsp;&nbsp;
				
				
			@endif
		@endfor
	@break
	
@endswitch
