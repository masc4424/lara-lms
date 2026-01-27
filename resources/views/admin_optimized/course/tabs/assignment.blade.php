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
      <div class="d-flex right-button-groups">
          @if($row->contain_seperation == 'n' && count($sections_list))
          <div class="me-2 w-px-250">
            <select id="section_id" name="section_id" class="form-select select2 filter_multi"  data-allow-clear="false" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Section')}}">
              <option value="">Select Section</option>
              @foreach($sections_list as $key=>$value)
              <option value="{{$value->section_id}}">{{$value->name}}</option>
              @endforeach 
            </select>
          </div>
          @endif
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Assignment') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>