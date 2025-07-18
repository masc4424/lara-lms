<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column mt-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-right justify-content-md-between justify-content-start flex-md-row flex-column float-end">
      @if(permissionCheck(['course_student_view','All Permission']))
        <a href="{{route('teacher_student_view.course.page',$row->id)}}" class="btn btn-label-primary waves-effect waves-light">
          <i class="ti ti-eyeglass me-1"></i>Student View
        </a>
      @endif
    </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <div class="col-md-2">
        <select id="sort_by" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
          <option value="">Sort By</option>
          <option value="id_desc">Relevance</option>
          <option value="date_asc">Date (Old to Recent)</option>
          <option value="date_desc">Date (Recent to Old)</option>
        </select>
      </div>
      @if(permissionCheck(['course_page_create','All Permission']))
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.create_page', $row->id)}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Page') }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Page") }}
        </a>
      @endif
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.PageTitle') }}</th>
          <th>{{ __('adminstaticword.CreatedBy') }}</th>
          <th>{{ __('adminstaticword.Publish') }} {{ __('adminstaticword.ON') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>