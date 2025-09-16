@php
use App\common\Utils;
@endphp

<div class="d-flex justify-content-between">
  <div class="d-flex">
    <div class="w-px-40 fw-bold">{{$question->off_line_question_sl}}</div>
    <div class="w-px-20">
      <a href="javascript:void(0);" class="@if($button_disabled == 'n') form-open @else btn-label-light @endif {{$button_disabled_class}}" data-id="3" data-action="{{route('myexams.questionPaperTemplateNumberEdit',$question->examination_question_id)}}" style="color:#229cce;" data-title="{{ __('adminstaticword.question') }} {{ __('adminstaticword.number') }}">
        <i class="fa fa-pen" aria-hidden="true" ></i>
      </a>
    </div>
    <div class="ms-3 question-preview-text">
      {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::removeSpanTagsFromParagraphs($question->question_txt)) !!}
    </div>
  </div>

  <div class="d-flex">
    <div class="w-px-75 text-center"></div>
    <div class="w-px-75 text-center">{{$question->co_name}}</div>
    <div class="ms-4 me-3">
      @if($button_disabled == 'n')      
      <a href="{{route('question.edit',[$question->question_id,$question->examination_id]) }}" class=""><i class="fa fa-pen" aria-hidden="true"></i></a>
      @else
      <a href="javascript:void(0);" class="btn-label-light {{$button_disabled_class}}"><i class="fa fa-pen" aria-hidden="true"></i></a>
      @endif
    </div>
    <div class="ms-2 w-px-30">
      @if($button_disabled == 'n')
      <a href="{{ route('exam_setup.removeExamQuestion',$question->examination_question_id) }}" class="text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
      @else
      <a href="javascript:void(0);" class="btn-label-light {{$button_disabled_class}}"><i class="fa fa-trash" aria-hidden="true"></i></a>
      @endif 
    </div>
  </div>
</div>

<div class="d-flex justify-content-between">
  <div class="d-flex w-75">
    <div class="w-px-40 fw-bold"></div>
    <div class="w-px-20"></div>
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
            <div class="col-md-{{$option_columns_no}} mb-2">
              {{NUMTOALPHACAP[$i]}}) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!}
            </div>
            @endif
          @endfor
        @break
        @case(2)
          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)
            <div class="col-md-{{$option_columns_no}} mb-2">
              {{NUMTOALPHACAP[$i]}}) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!}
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
                  <div class="col-md-{{$option_columns_no}} mb-2">
                  @if($question->question_type_label_id == 217)
                    {{NUMTOALPHACAP[$i]}})
                  @endif
                  {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( strip_tags($question->$option_value,'<img>')) !!}
                  </div>
                @endif
              @endif
            @endfor
          @endif
        @break
        @case(7)
        <div class="col-md-{{$option_columns_no}} mb-2">
        {{NUMTOALPHACAP[1]}}) True
        </div>
        <div class="col-md-{{$option_columns_no}} mb-2">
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
</div>

<!-- <table width="100%">
	<tr>
		<td width="5%" style="vertical-align:top; text-align:left">
		</td>
		<td width="95%" style="vertical-align:top; text-align:left">
      @switch($question->question_type_id)
        @case(1)
          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)

              
              <span class="answer ml-2">{{NUMTOALPHACAP[$i]}}) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

              &nbsp;&nbsp;&nbsp;

            
              
              
            @endif
          @endfor
        @break
        @case(2)
          
          

          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)
              
              

              <span class="answer ml-2">{{NUMTOALPHACAP[$i]}}) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>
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
              
              <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

              &nbsp;&nbsp;&nbsp;
              
              
            @endif
            @endfor
            
          @break
        @case(4)
          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)
              
              <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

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
              
              <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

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
              
              <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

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

              <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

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
              
              <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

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
              
              <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!} </span>

              &nbsp;&nbsp;&nbsp;

              @endif
              
              
            @endif
          @endfor
        @break
      @endswitch
  </td>
	</tr>
</table> -->