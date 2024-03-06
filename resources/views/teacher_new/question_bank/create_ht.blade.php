

@extends(view_teacher.'/layouts.master')
@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url',route('teacher.question.index'))

@section('title',  __('adminstaticword.Add').' '. __('adminstaticword.Question'))


@section('body')



@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


  
<?php
$contain= isset($contain_info) ? $contain_info->contain : null;

$paragraph_contain_id = isset($contain_info) ? $contain_info->paragraph_contain_id : null;
?>
<form id="validation-form" class="g-3" method="post">
  {{ csrf_field() }}
    <input type="hidden" name="paragraph_contain_id" id="paragraph_contain_id" value="{{$paragraph_contain_id}}">
    <input type="hidden" name="library_id" value="{{$library_id}}">
    <div class="card g-3 mt-5">
      <div class="card-body row g-3">
        <div class="col-lg-12">
          <div class="accordion stick-top accordion-bordered" id="courseContent">


            <div class="accordion-item active mb-0">
              <div class="accordion-header" id="headingOne">
                <button
                  type="button"
                  class="accordion-button bg-lighter rounded-0"
                  data-bs-toggle="collapse"
                  data-bs-target="#Basis_of_question"
                  aria-expanded="true"
                  aria-controls="Basis_of_question">
                  <span class="d-flex flex-column">
                    <span class="h5 mb-1">{{__('adminstaticword.Basis_of') }} {{__('adminstaticword.Question') }} </span>
                    
                  </span>
                </button>
              </div>
              <div id="Basis_of_question" class="accordion-collapse collapse show" data-bs-parent="#courseContent">
                <div class="accordion-body py-3 border-top">

                  <div class="form-check d-flex align-items-center mb-3">
                    <div class="form-check form-check-inline">
                      <input
                        class="form-check-input"
                        type="radio"
                        name="categories"
                        id="inlineRadio1"
                        value="iq" 
                        @if($paragraph_contain_id == null)checked @endif
                        />
                      <label class="form-check-label" for="inlineRadio1">Individual Question </label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input
                        class="form-check-input"
                        type="radio"
                        name="categories"
                        id="inlineRadio2"
                        value="gq"
                        @if($paragraph_contain_id != null)checked @endif 

                        />
                      <label class="form-check-label" for="inlineRadio2">Group Question</label>
                    </div>
                  </div>

                  <div class="form-check d-flex align-items-center mb-3">
                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <a  href="{{Route('teacher.question.previous_contain')}}" id="Previous_contain" class="float-end form-label text-danger" for="formValidationName"> Click for Add question in pevious contain<i class="text-primary ti ti-pencil"></i> </a>
                        <textarea rows="3" class="form-control" placeholder="Enter Description" name="description"></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="form-check d-flex align-items-center mb-3">
                    <div class="col-md-12">
                      <label for="select2Basic" class="form-label">Basic</label>
                      <select id="select2Basic" class="select2 form-select form-select-lg" data-allow-clear="true">
                        <option value="AK">Alaska</option>
                        <option value="HI">Hawaii</option>
                        <option value="CA">California</option>
                      </select>
                    </div>
                  </div>

                </div>
              </div>
            </div>


            <div class="accordion-item mb-0">
              <div class="accordion-header" id="headingTwo">
                <button
                  type="button"
                  class="bg-lighter rounded-0 accordion-button collapsed"
                  data-bs-toggle="collapse"
                  data-bs-target="#chapterTwo"
                  aria-expanded="false"
                  aria-controls="chapterTwo">
                  <span class="d-flex flex-column">
                    <span class="h5 mb-1">{{  __('adminstaticword.Question')}} {{  __('adminstaticword.Details')}}</span>
                    
                  </span>
                </button>
              </div>
              <div id="chapterTwo" class="accordion-collapse collapse" data-bs-parent="#courseContent">
                <div class="accordion-body py-3 border-top">
                  
                  <div id="question_body">

                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="detail">{{ __('adminstaticword.Question') }}</label>
                        <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description"></textarea>
                      </div>
                    </div>

                    <div class="col-12">
                      <h6 class="mt-2 mb-4">Answer Option:
                      <button type="button" class="btn btn-primary btn-sm float-end" data-repeater-create>
                        <i class="ti ti-plus me-1"></i>
                        <span class="align-middle">{{__('adminstaticword.option')}}</span>
                      </button>
                      </h6>
                      <hr class="mt-2" />
                    </div>

                    <div class="term-repeater">
                      <div data-repeater-list="group-a">
                        <div data-repeater-item>

                          <div class="row">

                            <div class="table-responsive text-nowrap">
                              <table class="table">
                                <thead class="table-light">
                                  <tr>
                                    <th>Sr No.</th>
                                    <th>{{__('adminstaticword.option')}}</th>
                                    <th>{{__('adminstaticword.is_correct')}}</th>
                                 
                                  </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                  <tr>
                                    <td>
                                      1.
                                    </td>
                                    <td>
                                      <textarea rows="3" class="form-control" placeholder="Enter Description" name="description"></textarea>
                                    </td>
                                    <td>
                                      <input
                                      class="form-check-input"
                                      type="radio"
                                      name="categories"
                                      id="inlineRadio1"
                                      value="iq" 
                                     
                                      />
                                    </td>
                                    
                                  </tr>
                                  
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
                        <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description"></textarea>
                      </div>
                    </div>

                  </div>
                  
                </div>
              </div>
            </div>


            <div class="accordion-item mb-0">
              <div class="accordion-header" id="headingThree">
                <button
                  type="button"
                  class="bg-lighter rounded-0 accordion-button collapsed"
                  data-bs-toggle="collapse"
                  data-bs-target="#chapterThree"
                  aria-expanded="false"
                  aria-controls="chapterThree">
                  <span class="d-flex flex-column">
                    <span class="h5 mb-1">{{  __('adminstaticword.Related_to') }} {{  __('adminstaticword.Question') }} </span>
                    
                  </span>
                </button>
              </div>
              <div id="chapterThree" class="accordion-collapse collapse" data-bs-parent="#courseContent">
                <div class="accordion-body py-3 border-top">
                  
                  <div id="question_body1">
                    <div class="col-12 p-1">
                      

                       <div class="demo-inline-spacing"> 

                      <button type="button" class="btn btn-primary waves-effect waves-light float-end" data-repeater-create>
                          <i class="ti ti-x ti-xs"></i>
                          <span class="align-middle">Remove</span>
                      </button>
                      &nbsp;
                      <button type="button" class="btn btn-warning waves-effect waves-light float-end" data-repeater-create>
                        <i class="ti ti-plus me-1"></i>
                        <span class="align-middle">{{__('adminstaticword.More')}}</span>
                      </button>

                      </div>

                     

                     </div>
                     <br>
                      <hr class="mt-2" />
                    

                    <div class="term1-repeater">
                      <div data-repeater-list="group-a">
                        <div data-repeater-item>
                          <div class="row">
                            <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
                              <label class="form-label" for="form-repeater-1-1">Examination :</label>
                              <select id="form-repeater-1-1" name="term[]" class="form-select select2 term" data-allow-clear="true" data-placeholder="Select a term">
                                <option value="">Select a term</option>
                                
                              </select>
                            </div>

                            <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
                              <label class="form-label" for="form-repeater-1-1">Subject :</label>
                              <select id="form-repeater-1-1" name="term[]" class="form-select select2 term" data-allow-clear="true" data-placeholder="Select a term">
                                <option value="">Select a term</option>
                                
                              </select>
                            </div>
                          </div>

                          <div class="row">
                            <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
                              <label class="form-label" for="form-repeater-1-1">Question Categories :</label>
                              <select id="form-repeater-1-1" name="term[]" class="form-select select2 term" data-allow-clear="true" data-placeholder="Select a term">
                                <option value="">Select a term</option>
                                
                              </select>
                            </div>

                            <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
                              <label class="form-label" for="form-repeater-1-1">Difficulty :</label>
                              <select id="form-repeater-1-1" name="term[]" class="form-select select2 term" data-allow-clear="true" data-placeholder="Select a term">
                                <option value="">Select a term</option>
                                
                              </select>
                            </div>

                            <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
                              <label class="form-label" for="form-repeater-1-1">Marks :</label>
                              <input type="text" id="name" class="form-control" placeholder="Enter Name" name="name" disabled="disabled" value="AIS">
                                
                              </select>
                            </div>

                          </div>

                          <hr />
                        </div>
                      </div>
                    </div>
                  </div>
             
            
                  
                </div>
              </div>
            </div>

            <div class="col-12">
              <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
                Save
              </button>
              <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</button>
            </div>

          </div>
        </div>
      </div>
    </div>
</form>
 
@endsection

@section('scripts')
<script>var page = "{{__('adminstaticword.Question')}}";</script>
<script src='{{asset(theme."assets/vendor/libs/jquery-repeater/jquery-repeater.js")}}'></script>
<script src='{{asset(theme."assets/page/question_bank.js")}}'></script>
@endsection