@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('teacher.bulkimport.index') }}">{{ __('adminstaticword.BulkAction') }}</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('teacher.bulkimport.showimportdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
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
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Basic') }} {{ __('adminstaticword.Information') }}</h6>
            <hr class="mt-0" />
          </div>
          
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.Basic') }} {{ __('adminstaticword.Information') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} {{ __('adminstaticword.Name') }} </label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Semester') }} {{ __('adminstaticword.Name') }}" name="c1" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Description') }} </label>
                

                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="c2" name="c2">{{isset($row) ? $row->c2 : ''}}</textarea>

              </div>
            </div>           
          </div>            
        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @else {{ __('adminstaticword.Save') }} @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
</script>
@endsection