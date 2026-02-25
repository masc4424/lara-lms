<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Sections')}}</h5>
      @if(permissionCheck(['course_section_add','All Permission'])) 
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-title="Add Course Section" data-action="{{route('course.create_section',$row->id)}}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Sections") }}
        </a>
      @endif
    </div>
  </div>
</div>
@php
$hideColumns = [];
if(!permissionCheck(['course_section_program_button','All Permission']) || $syncSetting->is_program_tagging != 'y') {
  $hideColumns[] = 1;
}
$hide_columns = implode(',',$hideColumns);
@endphp
<div class="card">
  <div class="card-datatable"  data-ajax-url="{{route('course.section',$row->id)}}" data-page="{{__('adminstaticword.Section')}}" data-hide-columns="{{$hide_columns}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Section') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Program') }} Tagging</th>
          <th>{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Teachers') }}</th>
          <th>{{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Email') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>