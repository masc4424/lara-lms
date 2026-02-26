<div class="d-flex">  
  <div class="col-md-9">
    <div class="form-group mb-3 wizerd-input">
      <h6>{{ __('adminstaticword.Question') }} <span class="text-danger">*</span></h6>
      <textarea id="editor1" name="question_txt" rows="2" class="form-control text-editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_txt) !!} @endif</textarea>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card mb-4">
      <div class="card-body">
        <div class="dropzone needsclick" id="dropzone-multi">
          <div class="dz-message needsclick">
            Drop audio file or click to upload
            <!-- <span class="note needsclick">(You can only upload one file at once. Make a .zip file if you want to upload multiple files.)</span> -->
          </div>
            <div class="fallback">
              <!-- <input name="attachment" type="file" /> -->
              <input name="file" type="file" />
            </div>
        </div>
      </div>
    </div>

    @if(isset($question_header->question_img) && $question_header->question_img != null)
		<div class="d-flex justify-content-between mb-3 m-3 float-end">
			<audio id="audioPlayer" class="mt-xxl-n3" controls="" style="" src="{{App\Helpers\ImageHelper::file_get_path('question_file/' . $question_header->question_img)}}"></audio>
		</div>
		@endif

    
  </div>
</div>
<div class="col-12 p-1">
  <h6 class="mt-2 mb-2">{{ __('adminstaticword.Answer') }} {{ __('adminstaticword.option') }} :</h6>
</div>
<div class="term-repeater">
  <div data-repeater-list="group-a">
    <div data-repeater-item>
      <div class="row wizerd-input">
        <div class="d-flex align-items-center">
          @if($question_array)
          @php $option = 'option_1'; @endphp
          <div class="form-check form-check-inline">	
            <input class="form-check-input minimal" type="radio" name="option[0]" value="T" @if ($question_array->$option == 'T') checked @endif><label class="form-check-label" for="inlineRadio1">True</label> 
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input minimal" type="radio" name="option[0]" value="F" @if ($question_array->$option == 'F') checked @endif><label class="form-check-label" for="inlineRadio1">False </label>
          </div>
          @else
          <div class="form-check form-check-inline">
            <input class="form-check-input minimal" type="radio" name="option[0]" value="T"><label class="form-check-label" for="inlineRadio1">True </label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input minimal" type="radio" name="option[0]" value="F"><label class="form-check-label" for="inlineRadio1">False</label>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
<div class="col-md-12">
  <div class="form-group mt-3 mb-3">
    <label class="form-label" for="detail">{{ __('adminstaticword.Question') }}  {{ __('adminstaticword.Hint') }} </label>
    <textarea id="editor2" name="question_hint" rows="2"  class="form-control text-editor clear_txt height-34" placeholder="{{__('adminstaticword.Enter')}} {{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}">@if(isset($question_header->question_hint_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_hint_txt) !!} @endif</textarea>
  </div>
</div>
{!!$course_question_difficulty_html!!}