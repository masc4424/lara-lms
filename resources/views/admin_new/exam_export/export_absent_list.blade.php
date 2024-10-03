@extends(view_admin.'/layouts.master')
@section('title', 'SMS Absent Data Exchange')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')

@section('body')

<style type="text/css">
@media (min-width: 1400px) {
    .container-xxl, .container-xl, .container-lg, .container-md, .container-sm, .container {
        max-width: 100%;
    }
}
</style>


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">SMS Absent Data Exchange</h5>
    </div>
  </div>
</div>
<form id="validation-form" class="g-1" method="post" action="{{route('reports.export_absent_view')}}">  
        {{ csrf_field() }}
<div class="row">
  <div class="col-xl-6 col-12">
    <div class="card mb-4">
      <h5 class="card-header">Examinations List</h5>
      <div class="card-body">
        <div class="border p-3" id="section-block">
          <div class="form-group">
            <select id="examination_id" name="examination_id[]" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examinations') }}" multiple>
              <option value="">Select {{ __('adminstaticword.Examinations') }}</option>
                @foreach($examinations as $val)
                  <option value="{{$val->examination_id}}">{{$val->name}}</option>
                @endforeach
            </select>
          </div>
        </div>
        <div class="demo-inline-spacing">
          <button class="btn btn-primary btn-section-block waves-effect waves-light">Search</button>
        </div>
      </div>
    </div>
  </div>                
</div>
</form>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/sms_data_excenge.js?v=".time())}}'></script>
@endsection