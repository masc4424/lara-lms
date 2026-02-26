@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_configuration') }}">Api Configuration</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.viewLogdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
@section('title', $title)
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
       
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
         
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }} </label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}" name="c1"  @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif required   />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }} </label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="c2" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif required />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.program') }}</label>
                <div class="form-group mb-2">
                  <select id="c3" name="c3" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template" >
                    <option value="">Select a Program</option>
                    @if($uinversity_program)
                    @foreach($uinversity_program as $val)
                    <option value="{{$val->name}}" {{$val->name == $row->c3 ? 'selected="selected"' : ''}}>{{$val->name}}</option>
                    @endforeach
                    @endif            
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.promoted_from') }} {{ __('adminstaticword.Semester') }}</label>
                <div class="form-group mb-2">
                  <select id="c4" name="c4" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template" >
                    <option value="">Select a {{ __('adminstaticword.Semester') }}</option>
                    @if($semester)
                    @foreach($semester as $val)
                    <option value="{{$val->name}}" {{$val->name == $row->c4 ? 'selected="selected"' : ''}}>{{$val->name}}</option>
                    @endforeach
                    @endif            
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.promoted_to') }} {{ __('adminstaticword.Semester') }}</label>
                <div class="form-group mb-2">
                  <select id="c5" name="c5" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template" >
                    <option value="">Select a {{ __('adminstaticword.Semester') }}</option>
                    @if($semester)
                    @foreach($semester as $val)
                    <option value="{{$val->name}}" {{$val->name == $row->c5 ? 'selected="selected"' : ''}}>{{$val->name}}</option>
                    @endforeach
                    @endif            
                  </select>
                </div>
              </div>
            </div>

            

          </div>            
        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>

</script>
@endsection