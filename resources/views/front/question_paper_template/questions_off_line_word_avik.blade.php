@php
use App\common\Utils;
@endphp

<div style="margin-bottom:5px">
  <span style="width:40px;color:#000;"><strong>{{$question->off_line_question_sl}}</strong></span>
  {!! Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div style='padding-left: 15px;display: inline-block;'><div class='html-content-holder' style='display: inline-block;'><math","</math></div></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->question_txt)  ))!!}
</div>

<div style="margin-bottom:5px">
  @switch($question->question_type_id)
    @case(1)
      @for($i=1;$i<=$question->maxoption;$i++)
        @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
        @if($question->$option_id)
        <span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{{NUMTOALPHACAP[$i]}})  {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;' ><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!}</div></span>
        @endif
      @endfor
    @break
    @case(2)
      @for($i=1;$i<=$question->maxoption;$i++)
        @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
        @if($question->$option_id)
        <span class="answer ml-2"><div style='padding-left: 15px;display: inline-block;'>{{NUMTOALPHACAP[$i]}})  {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>","<math","</math>"],["","","","","","","<div class='html-content-holder' style='display: inline-block;' ><math","</math></div>"],  preg_replace('/<img(.*?)style="(.*?)height:(\d+(\.\d+)?)pt;\s*width:(\d+(\.\d+)?)pt(.*?)"(.*?)>/',
                      '<img$1height="$3" width="$5"$6>',
                      $question->$option_value)  ))) !!}</div></span>
        @endif
      @endfor
    @break
    @case(5)
      @if($question->question_type_label_id != 124)
        @for($i=1;$i<=$question->maxoption;$i++)
          @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
          @if($question->$option_id)
            @if($question->$option_value != '<p>.</p>')
            <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
              @if($question->question_type_label_id == 217)
                {{NUMTOALPHACAP[$i]}})
              @endif
              {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( strip_tags($question->$option_value,'<img>')) !!}
              </p>
            @endif
          @endif
        @endfor
      @endif
    @break
    @case(7)
    <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
      {{NUMTOALPHACAP[1]}}) True &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{NUMTOALPHACAP[2]}}) False
    </p>
    @break
  @endswitch
</div>