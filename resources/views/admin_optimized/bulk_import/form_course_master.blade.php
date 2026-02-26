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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }} </label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }}" name="c1"  maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }} </label>
                <input type="text" id="c2"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}" name="c2" maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }} </label>
                <input type="number" id="c3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Credits') }}" name="c3" maxlength="32" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.L') }}</label>
                <input type="number" id="c8"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.L') }}" name="c8" maxlength="32" @if(!empty($row->c8)) value="{{$row->c8}}" @else value="{{old('c8')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.T') }}</label>
                <input type="number" id="c9"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.T') }}" name="c9" maxlength="32" @if(!empty($row->c9)) value="{{$row->c9}}" @else value="{{old('c9')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.P') }}</label>
                <input type="number" id="c10"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.P') }}" name="c10" maxlength="32" @if(!empty($row->c10)) value="{{$row->c10}}" @else value="{{old('c10')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Template') }} </label>
                <div class="form-group mb-2">
                  <select id="c4" name="c4" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template" >
                    <option value="">Select a template</option>
                    @foreach($templates as $template)
                    <option value="{{$template->name}}" {{(isset($row) && ($template->name==$row->c4)) ? 'selected="selected"' : ''}}>{{$template->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Award') }} </label>
                

              

                <select id="c5" name="c5" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Award') }}" >
                <option value="">Select {{ __('adminstaticword.Award') }}</option>
                @foreach($award as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c5)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>


              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }}</label>
                

              

                <select id="c6" name="c6" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }}" >
                <option value="">Select {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }}</option>
                @foreach($course_type as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c6)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>


              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Account') }} </label>
                

                <select id="c11" name="c11" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Account') }}" >
                <option value="">Select {{ __('adminstaticword.Account') }}</option>
                @foreach($account as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c11)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>

              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Department </label>
                

                <select id="c12" name="c12" class="form-select select2" data-allow-clear="true" data-placeholder="Select Department" >
                <option value="">Select Department</option>
                @foreach($department as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c12)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>

              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Erpid') }}</label>
                <input type="text" id="c13"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Erpid') }}" name="c13" maxlength="32" @if(!empty($row->c13)) value="{{$row->c13}}" @else value="{{old('c13')}}" @endif />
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
  $(document).on('change', 'select#academic_group_id_new', function() {
    var levelSelector = $('select#academic_struct_id_new');
    var id = $('option:selected', this).attr("academic_g_id");
    if(id) 
    {
      var ajaxUrl = APP_URL+"/bulk-import/bulk_academic_structure/level/"+id;
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        success:function(data){
          var html = "<option value=''>Select a level</option>";
          $.each(data, function(index, itemData) {
            html+= "<option value='"+itemData.name+"'>"+itemData.name+"</option>"
          })
          levelSelector.html(html);
        }
      });
    }
    else
    {
      levelSelector.empty();
    }
  })
</script>
@endsection