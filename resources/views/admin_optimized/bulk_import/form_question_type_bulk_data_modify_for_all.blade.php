@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.index') }}">Bulk Action</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.showimportdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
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
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">



            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Name') }} </label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Question') }} {{ __('adminstaticword.Type') }} {{ __('adminstaticword.Name') }}" name="c2"  @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.question_type') }} {{ __('adminstaticword.Group') }}</label>
                

              

                <select id="c3" name="c3" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.question_type') }} {{ __('adminstaticword.Group') }}" >
                <option value="">Select {{ __('adminstaticword.question_type') }} {{ __('adminstaticword.Group') }}</option>
                @foreach($mst_question_type as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c3)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>


              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Description') }} </label>
                

                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="c4" name="c4">{{isset($row) ? $row->c4 : ''}}</textarea>

              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Hint Text </label>
                

                <textarea rows="3" class="form-control" placeholder="Hint Text" id="c5" name="c5">{{isset($row) ? $row->c5 : ''}}</textarea>

              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.word_numeric') }} </label>
                

                <select id="c6" name="c6" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.word_numeric') }}" >
                <option value="">Select {{ __('adminstaticword.word_numeric') }}</option>
                <option value="y" {{(isset($row) && ($row->c6=='y')) ? 'selected="selected"' : ''}}>Yes</option>
                <option value="n" {{(isset($row) && ($row->c6=='n')) ? 'selected="selected"' : ''}}>No</option>
                </select>

              </div>
            </div>


            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Erpid') }}</label>
                <input type="text" id="c7"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Erpid') }}" name="c7" maxlength="32" @if(!empty($row->c7)) value="{{$row->c7}}" @else value="{{old('c7')}}" @endif />
              </div>
            </div> 


                       
          </div>            
        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
</script>
@endsection