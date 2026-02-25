<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header mt-2">{{ __('adminstaticword.Grading_Scheme') }}</h5>
    </div>
  </div>
</div>
@if(count($marks_divisions)>0)
<form id="slider-form" method="post" action="{{route('course.grading_scheme.update_scale',$row->id)}}">
  {{ csrf_field() }}
  <div class="card">
    <div class="card-body">
      <!-- Labels for the ranges -->
      <!-- <div class="slider-labels">
        @foreach($marks_divisions as $key => $marks_division)
        <div class="slider-label" id="label{{$key+1}}"></div>
        <div class="slider-label-original d-none" id="label{{$key+1}}">{{$marks_division->name}}</div>
        @endforeach
      </div>
      <div class="noUi-primary mt-5 mb-5" id="slider-primary"></div>
      <div class="row">
        @foreach($marks_divisions as $key => $marks_division)
        <div class="col">
          <input type="hidden" name="result_formate_marks[{{$key}}][result_formate_marks_divition_id]" class="form-control" value="{{$marks_division->result_formate_marks_divition_id}}" />
          <input type="hidden" name="result_formate_marks[{{$key}}][marks_from]" id="@if($key>0) input{{$key}} @else input_mf{{$key}} @endif" class="form-control @if($key>0) slider-input @endif" value="{{ rtrim(rtrim($marks_division->marks_from, '0'), '.') }}" />
          <input type="hidden" name="result_formate_marks[{{$key}}][marks_to]" id="input_mt{{$key}}" class="form-control" value="{{ rtrim(rtrim($marks_division->marks_to, '0'), '.') }}" />
        </div>
        @endforeach
      </div> -->
      <!-- <h6 class="mt-3 text-uppercase">Last Updated</h6> -->
      <div class="card-datatable table-responsive" data-ajax-url="{{route('course.grading_scheme',$row->id)}}" data-page="{{__('adminstaticword.Grading_Scheme')}}">
        <table class="datatables-ajax table table-bordered">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.Grade') }}</th>
              <th>{{ __('adminstaticword.Scale') }}</th>
              <th>{{ __('adminstaticword.Point') }}</th>
              <th>{{ __('adminstaticword.Description') }}</th>
              <!-- <th class="text-center">{{ __('adminstaticword.Action') }}</th> -->
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
  <!-- <div class="submit-reset-button mt-2 float-end">
    <input type="hidden" id="action" name="action"/>
    @if(permissionCheck(['grading_scheme_delete','All Permission']))
      <button class="btn btn-label-danger" type="button" id="deleteScheme" value="delete">Delete</button>
    @endif
    @if(permissionCheck(['grading_scheme_save','All Permission']))
      <button class="btn btn-primary" type="button" id="saveScheme" value="save">Save</button>
    @endif
  </div> -->
</form>
@else
<form id="validation-form" method="post" action="{{route('course.grading_scheme.apply',$row->id)}}">
  {{ csrf_field() }}
  <div class="card">
    <div class="card-body d-flex flex-column align-items-center justify-content-center mb-4">
      <h5>No {{__('adminstaticword.Grading_Scheme')}} found.</h5>
      <img src="{{ asset('images/default/marking_scheme.png') }}" alt="No {{__('adminstaticword.Grading_Scheme')}} found" class="img-fluid w-20 mb-4">
      @if(permissionCheck(['apply_grading_scheme','All Permission']))
        <!-- <div class="d-flex justify-content-center w-px-500">
          <div class="form-group">
          <select class="form-select select2" id="result_formate_header_id" name="result_formate_header_id">
            <option value="">Choose {{__('adminstaticword.Grading_Scheme')}}</option>
            @foreach($grading_schemes as $key => $grading_scheme)
            <option value="{{$grading_scheme->result_formate_header_id}}" @if($row->result_formate_header_id==$grading_scheme->result_formate_header_id) selected @endif>{{$grading_scheme->name}}</option>
            @endforeach
          </select>
          </div>
          <button class="btn btn-primary h-px-40 w-px-100 mx-2" type="submit" name="apply">Apply</button>
        </div>  -->
      @endif
    </div>
  </div>
</form>
@endif