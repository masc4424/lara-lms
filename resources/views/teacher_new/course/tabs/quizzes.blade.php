{{-- <div class="row">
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
      <a href="{{route('exam_setup.create','quiz')}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Examination') }}">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Quizzes") }}
      </a>
    </div>
  </div>
</div> --}}

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Quiz')}}</h5>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Quiz') }}</th>    
          <th>{{ __('adminstaticword.Schedule') }}</th>
          <th>{{ __('adminstaticword.Due') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.Submitted') }}</th>
          <th>{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Submitted') }}</th>      
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>