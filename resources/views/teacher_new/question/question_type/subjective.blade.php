

                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }} <span class="text-danger">*</span></label>
                        
                        <textarea id="editor1" name="question_txt" rows="2" class="form-control editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_txt) !!} @endif</textarea>
                      </div>
                    </div>



                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }}  {{ __('adminstaticword.Hint') }} </label>
                        <textarea id="editor2" name="question_hint" rows="2"  class="form-control editor clear_txt height-34" placeholder="{{__('adminstaticword.Enter')}} {{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}">@if(isset($question_header->question_hint_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_hint_txt) !!} @endif</textarea>
                      </div>
                    </div>


                    {!!$course_question_difficulty_html!!}