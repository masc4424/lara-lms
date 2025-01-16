@if($marking_scheme_count == 0)
 @php
  $empty_class = "d-block";
  $scheme_class = "d-none";
 @endphp
@else
 @php
  $scheme_class = "d-block";
  $empty_class = "d-none";
 @endphp
@endif
<div class="card mt-2 {{$empty_class}}">
  <div id="rpa-blnk" class="">
    <div class="text-center mb-3">
      <div class="card-body">
        <div class="d-flex flex-column align-items-center justify-content-center vh-50">
          <img src="{{ asset('images/default/no_slot.png') }}" alt="No marking scheme" class="img-fluid w-20 mb-4">
          <h5 class="card-text">Click on the button below to add your first marking scheme.</h5>
        </div>
        
        <a href="{{route('grading-certificate.marking-scheme')}}" class="btn btn-primary waves-effect waves-light mt-3"> 
          <i class="ti ti-plus me-1"></i> {{__('adminstaticword.create')}} 
        </a>
      </div>
    </div>
  </div>
</div>
<div class="{{$scheme_class}}">
  <div class="row g-2 mb-2 m-0"> 
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item d-flex justify-content-between">
        <div class="accordion-body">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
                <div id="dropdownContainer" class="col-md-6" @if(isset($selected_marking_scheme)) style="display: none;" @endif>
                  <select id="gc_marking_scheme_header_id" name="gc_marking_scheme_header_id" data-id="{{$row->id}}" data-action="{{ route('ajax.getMarkingSchemeByAjax') }}" class="form-select select2" data-allow-clear="true" data-placeholder="Select Marking Scheme" style="width:100%">
                    <option value="">Select Marking Scheme</option>
                    @foreach($scheme as $marking_scheme)
                      <option value="{{ $marking_scheme->gc_marking_scheme_header_id }}" 
                          @if(isset($selected_marking_scheme) && $selected_marking_scheme->gc_marking_scheme_header_id == $marking_scheme->gc_marking_scheme_header_id) 
                              selected 
                          @endif>
                          {{ $marking_scheme->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div id="markingSchemeNameContainer" class="col-md-6" @if(!isset($selected_marking_scheme)) style="display: none;" @endif>
                  <h5 id="markingSchemeName">
                    @if(isset($selected_marking_scheme))
                      {{ $selected_marking_scheme->scheme_name }}
                    @endif
                  </h5>
                </div>
                <div id="saveEditContainer" class="my-2 @if(isset($selected_marking_scheme)) d-none @endif">
                  <button id="saveButton" class="btn btn-primary waves-effect waves-light save-marking-scheme" 
                    data-action="{{route('course.save_marking_scheme')}}" 
                    data-id="{{$row->id}}">Save
                  </button>
                </div>
                <div id="editContainer" class="my-2 @if(!isset($selected_marking_scheme)) d-none @endif">
                  <a id="editButton" class="waves-effect waves-light save-marking-scheme" 
                    data-action="{{route('course.save_marking_scheme')}}" 
                    data-id="{{$row->id}}"><i class="ti ti-pencil"></i>
                  </a>
                </div>
              </div>
            </div>
          </div> 
          <div class="c_m_s">
            @if(isset($initial_marking_scheme))
              {!! $initial_marking_scheme !!}
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <h5 id="offcanvasEndLabel" class="offcanvas-title"><i class="tf-icons ti ti-clipboard-list"></i> Mid-Term Examination</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0">
    <p class="fs-tiny">DESCRIPTION</p>
    <p><i class="tf-icons ti ti-info-circle"></i> The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
    <p><i class="tf-icons ti ti-bulb"></i> If the student has scored 90 & 56 out of 100 & 60 respectively in the examinations, then 30% of 90+56 which is 43.8 will be the score considered for generating gradebook & marksheet.</p>
    <div class="d-flex justify-content-center">
      <button type="button" class="btn btn-primary mb-2 d-grid waves-effect waves-light">Okay, understood</button>
    </div>
  </div>
</div>
