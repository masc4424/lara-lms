@extends(view_admin.'/layouts.master')




@section('title', __('adminstaticword.blukImportConfiguration'))
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<form action="{{ route('bulkimport.getBulkImportSubmit_ONE') }}" method="POST" id="" enctype="multipart/form-data">
    {{ csrf_field() }}
<div class="card bulk-config">
  <div class="table-responsive" >
    @if(isset($select_validation) && count($select_validation) > 0)
      <input type="text" id="i" name="i" value="{{ count($select_validation) }}" hidden>
    @else
      <input type="text" id="i" name="i" value="1" hidden>
    @endif
    <input type="text" id="slug" name="slug" value="{{$slug}}" hidden>
   
    <div class="demo-inline-spacing">
     {{-- <button type="button" name="btn_rem" id="rem_qua" class="btn btn-warning waves-effect waves-light float-end mt-2" data-repeater-create=""><i class="ti ti-x ti-xs"></i><span class="align-middle">Remove</span></button>
      <button type="button" name="btn_add" id="add_qua" class="btn btn-primary waves-effect waves-light float-end mt-2" data-repeater-create=""><i class="ti ti-plus me-1"></i><span class="align-middle">More</span></button> !--}}    
    </div>
    
{{--
    <table id="dynamic_table" class="table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.No') }}.</th>
          <th>{{ __('adminstaticword.fild') }} {{ __('adminstaticword.name') }}</th>
          <th>{{ __('adminstaticword.type') }} </th>
          <th class="text-center" width="200">{{ __('adminstaticword.decidetorecord') }}</th>
          
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
      <tbody>
      @if(isset($select_validation) && count($select_validation) > 0)
        @foreach($select_validation as $sl => $val_select_data)
          <tr>
            <td>{{$sl += 1}}.
              <input type="text" id="validation_id" name="validation_id[]" value="{{$val_select_data->fieldvalidation_id}}" hidden>

            </td>
            <td>
                 <select id="field_name_1" name="field_name[]" class="form-select select2 copy-same country-state-city field_name"  data-placeholder="{{ __('adminstaticword.Select') }}">
                    <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($field_name as $key => $val)
                    <option value="{{ $key }}" {{(isset($val_select_data) && ($val_select_data->field_name==$key)) ? 'selected="selected"' : ''}}>{{ $val }}</option>
                  @endforeach
                  </select>
            </td>
            <td>

              <select id="field_type_1" name="field_type[]" class="form-select select2 copy-same country-state-city"  data-placeholder="{{ __('adminstaticword.Select') }}">
                    <option value="">{{ __('adminstaticword.Select') }}</option>
                    @foreach ($select_type as $type_key => $type_val)
                    <option value="{{ $type_val->rule_id }}" {{(isset($val_select_data) && ($val_select_data->rule_id==$type_val->rule_id)) ? 'selected="selected"' : ''}}>{{ $type_val->rule_name }}</option>
                    @endforeach
                  </select>
            </td>
            <td class="text-center">
                <select id="decidetorecord_1" name="decidetorecord[]" class="form-select"  data-placeholder="{{ __('adminstaticword.Select') }}">                  
                    <option value="y" {{(isset($val_select_data) && ($val_select_data->status=='y')) ? 'selected="selected"' : ''}}>Yes</option>
                    <option value="n" {{(isset($val_select_data) && ($val_select_data->status=='n')) ? 'selected="selected"' : ''}}>No</option>
                </select>
            </td>
            <td class="text-center">
                <a type="button" name="btn_rem" href="{{ route('bulkimport.getBulkImportDeleteRow',['slug' => $slug, 'fieldvalidation_id' => $val_select_data->fieldvalidation_id]) }}" class="btn btn-error"><i class="ti ti-x ti-xs"></i></a>
            </td>
          </tr>
          @endforeach
        @else        
          @php
          $sl = 0;
          @endphp
          <tr>
            <td>{{$sl += 1}}.<input type="text" id="validation_id" name="validation_id[]" value="new" hidden></td>
            <td>
                 <select id="field_name_1" name="field_name[]" class="form-select select2 copy-same country-state-city field_name"  data-placeholder="{{ __('adminstaticword.Select') }}">
                    <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($field_name as $key => $val)
                    <option value="{{ $key }}">{{ $val }}</option>
                  @endforeach
                  </select>
            </td>
            <td>
              <select id="field_type_1" name="field_type[]" class="form-select select2 copy-same country-state-city"  data-placeholder="{{ __('adminstaticword.Select') }}">
                    <option value="">{{ __('adminstaticword.Select') }}</option>
                    @foreach ($select_type as $type_key => $type_val)
                    <option value="{{ $type_val->rule_id }}">{{ $type_val->rule_name }}</option>
                    @endforeach
                  </select>
            </td>
            <td class="text-center">
                <select id="decidetorecord_1" name="decidetorecord[]" class="form-select"  data-placeholder="{{ __('adminstaticword.Select') }}">                  
                    <option value="y">Yes</option>
                    <option value="n">No</option>
                </select>
            </td>
          </tr>
        @endif





      </tbody>
    </table>
!--}}

   @php
   echo "<pre>";
   // print_r($select_validation);
  echo "</pre>";
   @endphp   

    <table id="dynamic_table" class="table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.No') }}.</th>
          <th>{{ __('adminstaticword.fild') }} {{ __('adminstaticword.name') }}</th>
          <th>{{ __('adminstaticword.type') }} </th>          
        </tr>
      </thead>
      <tbody>
        @php
          $sl = 0;
        @endphp
        @if(isset($field_name))
          @foreach ($field_name as $key => $val)
          <tr>
              <td>{{$sl += 1}}.</td>
              <td>{{$val}}<input type="text" id="field_name" name="field_name[]" value="{{$key}}" hidden></td>
              <td class="text-left" width="60%">
                <div class="permission-checkbox">
                @if(isset($select_type))
                  @foreach ($select_type as $type_key => $type_val)
                    <div class="form-check form-check-inline mb-3">
                      <input class="form-check-input form-check-input" type="checkbox" id="{{$type_val->rule_key}}_{{$type_val->rule_id}}_{{$key}}" name="{{$type_val->rule_key}}[]" value="{{$key}}_{{$type_val->rule_id}}">
                      <label class="form-check-label" for="permission_3"> {{$type_val->rule_name}} </label>
                    </div>
                  @endforeach
                @endif
                </div>
              </td>
          </tr>
          @endforeach
        @endif
      </tbody>
    </table>

  </div>
</div>

<div class="col-12">
             
              <div class="demo-inline-spacing"> 
              <button name="submit" value="submit" type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end" id="submit"> Save</button>&nbsp;

                
              </div>
    </div>
</form>
@endsection

@section('scripts')
<script type="text/javascript">
$(document).on('click','#add_qua',function(){
  var i = parseInt($('#i').val()) + 1;
  $('#i').val(i);
  $("#rem_qua").prop("disabled",false);
  var urlLike = "{{route('bulkimport.getBulkImportRow')}}";
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {i:i},
    success:function(data){   
      $('#dynamic_table tbody').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});
/* Remove dynamic option */
$(document).on('click','#rem_qua',function(){
  if($('#i').val()>1) {
    var i = parseInt($('#i').val()) - 1;
    $('#i').val(i);
    $('#dynamic_table tbody tr:last-child').remove();
    if($('#i').val()<=1) $("#rem_qua").prop("disabled",true);
  }
});



</script>

@endsection