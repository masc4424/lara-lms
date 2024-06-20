@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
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
            <div class="col-md-12">
              <div class="form-group mb-3">
                <select id="c1" name="c1" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" required>
                  <option value="">Select a Term</option>
                  @foreach($term_list as $value)
                  <option value="{{$value->term_name}}" {{(isset($row) && ($value->term_name==$row->c1)) ? 'selected="selected"' : ''}}>{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }}" name="c2" required maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }} <span class="text-danger">*</span></label>
                <input type="text" id="c3" required class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}" name="c3" maxlength="32" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }} <span class="text-danger">*</span></label>
                <input type="text" id="c4" required class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Credits') }}" name="c4" maxlength="32" @if(!empty($row->c4)) value="{{$row->c4}}" @else value="{{old('c4')}}" @endif />
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
                <ul class="list-group">
                  <li class="list-group-item d-flex justify-content-between flex-column">
                    <div class="row">
                      <div class="col-md-6 mb-2">
                        <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}<span class="text-danger">*</span></label>
                        <div class="form-group">
                          <select id="academic_group_id_new" name="c5" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}" required>
                            <option value="">Select a {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }} </option>
                            @foreach($academic_structure_group as $group)
                            <option value="{{$group->name}}" academic_g_id="{{$group->academic_group_id}}" {{(isset($row) && ($group->name==$row->c5)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6 mb-2">
                        <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
                        <div class="form-group">
                          <select id="academic_struct_id_new" name="c6" class="form-select select2" data-allow-clear="true" data-placeholder="Select a {{ __('adminstaticword.level') }}" required>
                            <option value="">Select a {{ __('adminstaticword.level') }}</option>
                                @foreach($academic_structure as $struct)
                                  <option value="{{$struct->name}}" {{($row->c6 == $struct->name) ? 'selected="selected"' : ''}}>{{$struct->name}}</option>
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
                <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Template') }} <span class="text-danger">*</span></label>
                <div class="form-group mb-2">
                  <select id="c7" name="c7" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template" required>
                    <option value="">Select a template</option>
                    @foreach($templates as $template)
                    <option value="{{$template->name}}" {{(isset($row) && ($template->name==$row->c7)) ? 'selected="selected"' : ''}}>{{$template->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Description') }} </label>
                

                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="c8" name="c8">{{isset($row) ? $row->c8 : ''}}</textarea>

              </div>
            </div>           
          </div>            
        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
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