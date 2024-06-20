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
            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }} </label>

                <select id="c1" name="c1" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" >
                  <option value="">{{ __('adminstaticword.select_a_term') }}</option>
                  @foreach($term_list as $value)
                  <option value="{{$value->term_name}}" {{(isset($row) && ($value->term_name==$row->c1)) ? 'selected="selected"' : ''}}>{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>          
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>

                <select id="c2" name="c2" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" >
                  <option value="">{{ __('adminstaticword.select_a_program') }}</option>
                  @foreach($program_name as $pvalue)
                  <option value="{{$pvalue->name}}" {{(isset($row) && ($pvalue->name==$row->c2)) ? 'selected="selected"' : ''}}>{{$pvalue->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>          
         
            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }} </label>

                <select id="c3" name="c3" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" >
                  <option value="">{{ __('adminstaticword.select_a_course_name') }}</option>
                  @foreach($course_code as $cvalue)
                  <option value="{{$cvalue->course_code}}" {{(isset($row) && ($cvalue->course_code==$row->c3)) ? 'selected="selected"' : ''}}>{{$cvalue->course_code}}</option>
                  @endforeach
                </select>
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