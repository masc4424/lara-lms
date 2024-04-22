
					
                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }} <span class="text-danger">*</span></label>
                        
                        <textarea id="editor1" name="question_txt" rows="2" class="form-control text-editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {{$question_header->question_txt}} @endif</textarea>
                      </div>
                    </div>

                    <div class="col-12 p-1">
                      <h6 class="mt-2 mb-4">Answer Option:
                        <div class="demo-inline-spacing"> 

                        	<input type="hidden" id="i" @if(isset($question_array->maxoption)) value="{{$question_array->maxoption}}" @else value="1" @endif>

                          	<button type="button" name="btn_rem" id="rem_qua" class="btn btn-warning waves-effect waves-light float-end" data-repeater-create>
                              <i class="ti ti-x ti-xs"></i>
                              <span class="align-middle">Remove</span>
                          	</button>
                          	&nbsp;
                          	<button type="button" name="btn_add" id="add_qua" class="btn btn-primary waves-effect waves-light float-end" data-repeater-create>
                            	<i class="ti ti-plus me-1"></i>
                            	<span class="align-middle">{{__('adminstaticword.More')}}</span>
                          	</button>
                        </div>
                      </h6>
                     
                    </div>
                    <hr class="mt-2" />

                    <div class="term-repeater">
                      <div data-repeater-list="group-a">
                        <div data-repeater-item>

                          	<div class="row">

	                            <div class="table-responsive text-nowrap">
		                            <table id="dynamic_table" class="table">
		                                <thead class="table-light">
											<tr>
												<th style="width:10%">Sr No.</th>
												<th style="width:90%">{{ __('adminstaticword.option') }} :</th>
											</tr>
		                                </thead>
		                                <tbody class="table-border-bottom-0">										

											@if($question_array)
											@php $option_number = 0; @endphp
											@for($i=1;$i <= $question_array->maxoption;$i++)
											@php 
											$option_number = $option_number + 1;
											$option = 'option_'.$option_number;
											$correct = 'courrect_'.$option_number;
											@endphp
											<tr>
												<td>{{$option_number}}</td>
												<td>

													@if(isset($question_type_level) && $question_type_level->is_numeric_or_single_word == 'n')
													<textarea name="option[]" id="editor{{$i+2}}" class="form-control text-editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{{$question_array->$option}}</textarea>
													@else
													<textarea name="option[]" id="" class="form-control text-editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{{$question_array->$option}}</textarea>
													@endif


												</td>
												
											</tr>
											@endfor
											@else
											<tr>
												<td>1</td>
												<td>
													@if(isset($question_type_level) && $question_type_level->is_numeric_or_single_word == 'n')
													<textarea name="option[]" id="editor3" class="form-control text-editor clear_txt height-34" placeholder="Enter option 1" required/></textarea> <!-- editor3 -->
													@else
													<textarea name="option[]" id="" class="form-control text-editor clear_txt height-34" placeholder="Enter option 1" required/></textarea>
													@endif
												</td>
												
											</tr>
											
											@endif

		                                </tbody>
		                            </table>
	                            </div>

                            

                          	</div>

                          <hr />
                        </div>
                      </div>
                    </div>


                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }}  {{ __('adminstaticword.Hint') }} </label>
                        <textarea id="editor2" name="question_hint" rows="2"  class="form-control text-editor clear_txt height-34" placeholder="{{__('adminstaticword.Enter')}} {{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}">@if(isset($question_header->question_hint_txt)) {{$question_header->question_hint_txt}} @endif</textarea>
                      </div>
                    </div>


                    {!!$course_question_difficulty_html!!}