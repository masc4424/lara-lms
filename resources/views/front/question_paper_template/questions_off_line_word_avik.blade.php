@php
use App\common\Utils;
@endphp

<div style="margin-bottom:5px">
  <span style="width:40px;color:#000;"><strong>{{$question->off_line_question_sl}}</strong></span>
  <span class="question-text" style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;font-weight:bold">{!! $question->question_txt !!}</span>
</div>

<div style="margin-bottom:5px">
  @switch($question->question_type_id)
    @case(1)
      @for($i=1;$i<=$question->maxoption;$i++)
        @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
        @if($question->$option_id)
        <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
          {{NUMTOALPHACAP[$i]}}) {!! Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value)) !!}
        </p>
        @endif
      @endfor
    @break
    @case(2)
      @for($i=1;$i<=$question->maxoption;$i++)
        @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
        @if($question->$option_id)
        <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
          {{NUMTOALPHACAP[$i]}}) {!! Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value)) !!}
        </p>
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
              {!! strip_tags($question->$option_value,'<img>') !!}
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



<!-- <div class="d-flex justify-content-between">
  <div class="d-flex w-75">
    <div class="w-px-40 fw-bold"></div>
    <div class="ms-3 w-100">
      <div class="row">
        @php 
          if($question->option_columns_no == 4) $option_columns_no = 3;
          else if($question->option_columns_no == 3) $option_columns_no = 4;
          else if($question->option_columns_no == 2) $option_columns_no = 6;
          else $option_columns_no = 12;
        @endphp
        @switch($question->question_type_id)
        @case(1)
          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)
            <div class="col-md-{{$option_columns_no}} mb-3">
              {{NUMTOALPHACAP[$i]}}) {!! Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value)) !!}
            </div>
            @endif
          @endfor
        @break
        @case(2)
          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)
            <div class="col-md-{{$option_columns_no}} mb-3">
              {{NUMTOALPHACAP[$i]}}) {!! Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value)) !!}
            </div>
            @endif
          @endfor
        @break
        @case(5)
          @if($question->question_type_label_id != 124)
            @for($i=1;$i<=$question->maxoption;$i++)
              @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
              @if($question->$option_id)
                @if($question->$option_value != '<p>.</p>')
                  <div class="col-md-{{$option_columns_no}} mb-3">
                  @if($question->question_type_label_id == 217)
                    {{NUMTOALPHACAP[$i]}})
                  @endif
                  {!! strip_tags($question->$option_value,'<img>') !!}
                  </div>
                @endif
              @endif
            @endfor
          @endif
        @break
        @case(7)
        <div class="col-md-{{$option_columns_no}} mb-3">
        {{NUMTOALPHACAP[1]}}) True
        </div>
        <div class="col-md-{{$option_columns_no}} mb-3">
        {{NUMTOALPHACAP[2]}}) False
        </div>
        @break
        @endswitch
      </div>
    </div>
  </div>
  <div class="d-flex w-25">
    <div class="w-px-75 text-center"></div>
    <div class="ms-4 me-3"></div>
    <div class="ms-2 w-px-30"></div>
  </div>
</div> -->