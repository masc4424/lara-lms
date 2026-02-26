

			
		@php

use App\common\Utils;

@endphp

<table width="100%">
	<tr>
		<td width="5%" style="vertical-align:top; text-align:left">
			<b>{{$question->off_line_question_sl}}</b>
		</td>
		<td width="75%" style="vertical-align:top; text-align:left;">
			
			{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade(   Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div style='padding-left: 15px;display: inline-block;'><div class='html-content-holder' style='display: inline-block;'><math","</math></div></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->question_txt)  )))!!}

		</td>
		<td width="20%" style="vertical-align:top; text-align:right">
			
		</td>
	</tr>
</table>
<br>
<table width="100%">
	<tr>
		<td width="5%" style="vertical-align:top; text-align:left">
		</td>
		<td width="95%" style="vertical-align:top; text-align:left">



			
		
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
	@case(2)
		
		

		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)
				
				

				<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{{NUMTOALPHACAP[$i]}})  {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!} </div></span>
				&nbsp;&nbsp;&nbsp;
				
				
				
			@endif
		@endfor
			
	@break
	@case(3)
		
			<table width="100%"  border="1" cellpadding="2">
				<thead>
					<tr>
						<th style="width:5%"></th>
						<th style="width:45%" align="center">Left Column</th>
						<th style="width:5%"></th>
						<th style="width:45%" align="center">Right Column</th>
					</tr>
				</thead>
				<tbody>
					@for($i=1;$i<=$question->maxmatching;$i++)
					@php $left_matching = 'left_matching_'.$i; $right_matching = 'right_matching_'.$i; @endphp
					@if($question->$left_matching && $question->$right_matching)
					<tr>
						<td>{{$i}}.</td>
						<td>
							{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$left_matching) !!}
						</td>
						<td>{{NUMTOALPHACAP[$i]}}.</td>
						<td>
							{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$right_matching) !!}
						</td>
					</tr>
					@endif
					@endfor
				</tbody>
			</table>
			
			@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)
				
				<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!} </div></span>

				&nbsp;&nbsp;&nbsp;
				
				
			@endif
			@endfor
			
		@break
	@case(4)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)
				
				<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!} </div></span>

				&nbsp;&nbsp;&nbsp;
				
				
			@endif
		@endfor
	@break
		
	@case(5)
		@if($question->question_type_label_id != 124)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)

				@if($question->$option_value != '<p>.</p>')
			
				@if($question->question_type_label_id == 217)
				{{NUMTOALPHACAP[$i]}})
				@endif
				
				{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( strip_tags($question->$option_value,'<img>')) !!}

				&nbsp;&nbsp;&nbsp;

				@endif
				
				
			@endif
		@endfor
		@endif
	@break

	@case(6)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)

				@if($question->$option_value != '<p>.</p>')
				
				<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!} </div></span>

				&nbsp;&nbsp;&nbsp;

				@endif
				
				
			@endif
		@endfor
	@break

	@case(7)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)

				@if($question->$option_value != '<p>.</p>')
				
				<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!} </div></span>

				&nbsp;&nbsp;&nbsp;

				@endif
				
				
			@endif
		@endfor
	@break

	@case(8)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)

				@if($question->$option_value != '<p>.</p>')
				
				<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!} </div></span>

				&nbsp;&nbsp;&nbsp;

				@endif
				
				
			@endif
		@endfor
	@break

	@case(9)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)

				@if($question->$option_value != '<p>.</p>')
				
					<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
	                      '<img$1height="$3" width="$5"$6>',
	                      $question->$option_value)  ))) !!} </div></span>

					&nbsp;&nbsp;&nbsp;

				@endif
				
				
			@endif
		@endfor
	@break

	@case(10)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)

				@if($question->$option_value != '<p>.</p>')
					<span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;'><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
	                      '<img$1height="$3" width="$5"$6>',
	                      $question->$option_value)  ))) !!} </div></span>

					&nbsp;&nbsp;&nbsp;
				@endif
				
				
			@endif
		@endfor
	@break
@endswitch
</td>
	</tr>
</table>