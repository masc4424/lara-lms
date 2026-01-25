<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Quiz')}}</h5>
          @if($row->contain_seperation == 'n' && count($sections_list))
          <div class="me-2 w-px-250">
            <select id="section_id_quiz" name="section_id" class="form-select select2 filter_multi"  data-allow-clear="false" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Section')}}">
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
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Quiz') }}</th>          
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>