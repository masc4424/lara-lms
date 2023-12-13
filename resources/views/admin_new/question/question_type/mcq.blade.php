

                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }} <span class="text-danger">*</span></label>
                        
                        <textarea id="editor1" name="question_txt" rows="2" class="form-control text-editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {!! $question_header->question_txt !!} @endif</textarea>
                      </div>
                    </div>

                    <div class="col-12 p-1">
                      <h6 class="mt-2 mb-4">Answer Option:
                        <div class="demo-inline-spacing"> 

                        	<input type="hidden" id="i" @if(isset($question_array->maxoption)) value="{{$question_array->maxoption}}" @else value="4" @endif>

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
		                                    <th>Sr No.</th>
		                                    <th>{{__('adminstaticword.option')}}</th>
		                                    <th>{{__('adminstaticword.is_correct')}}</th>
		                                 
		                                  </tr>
		                                </thead>
		                                <tbody class="table-border-bottom-0">

											@if($question_array)


											@php 
											//dd($question_array);
											$option_number = 0; @endphp
											@for($i=1;$i <= $question_array->maxoption;$i++)
											@php 
											$option_number = $option_number + 1;
											$option = 'option_'.$option_number;
											$correct = 'courrect_'.$option_number;
											@endphp
											<tr>
												<td>{{$option_number}}</td>
												<td>
													<textarea name="option[]" id="editor{{$i+2}}" class="form-control text-editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{!! $question_array->$option !!}</textarea>
												</td>
												<td>
				                                  <input
				                                  class="form-check-input"
				                                  type="radio"
				                                  name="is_correct"
				                                  id="inlineRadio1"
				                                  value="{{$option_number}}" {{$question_array->$correct == 'on' ? 'checked' : ''}} />
				                                </td>
											</tr>
											@endfor
											@else
											<tr>
												<td>1</td>
												<td>
													<textarea name="option[]" id="editor3" class="form-control text-editor clear_txt height-34" placeholder="Enter option 1" required/></textarea>
												</td>
												<td>
				                                  <input
				                                  class="form-check-input"
				                                  type="radio"
				                                  name="is_correct"
				                                  id="inlineRadio1"
				                                  value="iq" 
				                                 
				                                  />
				                                </td>
											</tr>
											<tr>
												<td>2</td>
												<td>
													<textarea name="option[]" id="editor4" class="form-control text-editor clear_txt height-34" placeholder="Enter option 2" required/></textarea>
												</td>
												<td>
				                                  <input
				                                  class="form-check-input"
				                                  type="radio"
				                                  name="is_correct"
				                                  id="inlineRadio1"
				                                  value="iq" 
				                                 
				                                  />
				                                </td>
											</tr>

											<tr>
												<td>3</td>
												<td>
													<textarea name="option[]" id="editor5" class="form-control text-editor clear_txt height-34" placeholder="Enter option 3" required/></textarea>
												</td>
												<td>
				                                  <input
				                                  class="form-check-input"
				                                  type="radio"
				                                  name="is_correct"
				                                  id="inlineRadio1"
				                                  value="iq" 
				                                 
				                                  />
				                                </td>
											</tr>

											<tr>
												<td>4</td>
												<td>
													<textarea name="option[]" id="editor6" class="form-control text-editor clear_txt height-34" placeholder="Enter option 4" required/></textarea>
												</td>
												<td>
				                                  <input
				                                  class="form-check-input"
				                                  type="radio"
				                                  name="is_correct"
				                                  id="inlineRadio1"
				                                  value="iq" 
				                                 
				                                  />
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