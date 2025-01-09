<form id="slider-form" method="post" action="{{route('course.grading_scheme.update_scale',$row->id)}}">
  {{ csrf_field() }}
  <div class="card">
    <div class="card-body">
      <!-- Labels for the ranges -->
      <div class="slider-labels">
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
      </div>
      <h6 class="mt-3 text-uppercase">Last Updated</h6>
      <div class="card-datatable table-responsive" data-ajax-url="{{route('course.grading_scheme',$row->id)}}" data-page="{{__('adminstaticword.Grading_Scheme')}}">
        <table class="datatables-ajax table table-bordered">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.Grade') }}</th>
              <th>{{ __('adminstaticword.Scale') }}</th>
              <th>{{ __('adminstaticword.Point') }}</th>
              <th>{{ __('adminstaticword.Description') }}</th>
              <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
  <div class="submit-reset-button mt-2 float-end">
    <a class="btn btn-label-danger" href="{{route('course.grading_scheme',$row->id)}}">Cancel</a>
    <button class="btn btn-primary" type="submit">Save</button>
  </div>
</form>