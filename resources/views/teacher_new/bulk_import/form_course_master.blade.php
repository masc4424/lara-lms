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
                <input type="text" id="c3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Credits') }}" name="c3" maxlength="32" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
                <ul class="list-group">
                  <li class="list-group-item d-flex justify-content-between flex-column">
                    <div class="row">
                      <div class="col-md-6 mb-2">
                        <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}</label>
                        <div class="form-group">
                          <select id="academic_group_id_new" name="c4" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}" >
                            <option value="">{{ __('adminstaticword.Select') }} a {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }} </option>
                            @foreach($academic_structure_group as $group)
                            <option value="{{$group->name}}" academic_g_id="{{$group->academic_group_id}}" {{(isset($row) && ($group->name==$row->c4)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6 mb-2">
                        <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} </label>
                        <div class="form-group">
                          <select id="academic_struct_id_new" name="c5" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.select_a_level') }}" >
                            <option value="">{{ __('adminstaticword.select_a_level') }}</option>
                                @foreach($academic_structure as $struct)
                                  <option value="{{$struct->name}}" {{($row->c5 == $struct->name) ? 'selected="selected"' : ''}}>{{$struct->name}}</option>
                                @endforeach
                          </select>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Template') }} </label>
                <div class="form-group mb-2">
                  <select id="c6" name="c6" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.select_a_template') }}" >
                    <option value="">{{ __('adminstaticword.select_a_template') }}</option>
                    @foreach($templates as $template)
                    <option value="{{$template->name}}" {{(isset($row) && ($template->name==$row->c6)) ? 'selected="selected"' : ''}}>{{$template->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
{{--
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Description') }} </label>
                

                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="c7" name="c7">{{isset($row) ? $row->c7 : ''}}</textarea>

              </div>
            </div>
!--}}

          </div>            
        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
  $(document).on('change', 'select#academic_group_id_new', function() {
    var levelSelector = $('select#academic_struct_id_new');
   // var id = $(this).attr('academic_g_id');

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