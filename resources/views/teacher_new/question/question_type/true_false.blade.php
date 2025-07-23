

                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }} <span class="text-danger">*</span></label>
                        
                        <textarea id="editor1" name="question_txt" rows="2" class="form-control editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_txt) !!} @endif</textarea>
                      </div>
                    </div>

                    <div class="col-12 p-1">
                      <h6 class="mt-2 mb-4">Answer Option:
                        
                      </h6>
                     
                    </div>
                    <hr class="mt-2" />

                    <div class="term-repeater">
                      <div data-repeater-list="group-a">
                        <div data-repeater-item>

                          	<div class="row">

				               	<div class="form-check d-flex align-items-center mb-3">
				                    @if($question_array)
									@php $option = 'option_1'; @endphp
									<div class="form-check form-check-inline">	
									<input class="form-check-input minimal" type="radio" name="option[0]" value="True" @if ($question_array->$option == 'True') checked @endif><label class="form-check-label" for="inlineRadio1">True</label> 
									</div>
									<div class="form-check form-check-inline">
									<input class="form-check-input minimal" type="radio" name="option[0]" value="False" @if ($question_array->$option == 'False') checked @endif><label class="form-check-label" for="inlineRadio1">False </label>
									</div>
									
									@else
									<div class="form-check form-check-inline">
									<input class="form-check-input minimal" type="radio" name="option[0]" value="True"><label class="form-check-label" for="inlineRadio1">True </label>
									</div>
									<div class="form-check form-check-inline">
									<input class="form-check-input minimal" type="radio" name="option[0]" value="False"><label class="form-check-label" for="inlineRadio1">False</label>
									</div>
									@endif
				                </div>

                          	</div>

                          <hr />
                        </div>
                      </div>
                    </div>


                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }}  {{ __('adminstaticword.Hint') }} </label>
                        <textarea id="editor2" name="question_hint" rows="2"  class="form-control editor clear_txt height-34" placeholder="{{__('adminstaticword.Enter')}} {{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}">@if(isset($question_header->question_hint_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_hint_txt) !!} @endif</textarea>
                      </div>
                    </div>


                    {!!$course_question_difficulty_html!!}