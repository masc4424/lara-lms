<div class="row">
  <div class="col mb-3">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Template') }}<span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="result_template_id" name="result_template_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a result template" >
          <option value="">Select a  result template</option>
          @foreach($result_templates as $result_template)
          <option value="{{$result_template->result_template_id}}" {{(isset($row) && ($result_template->result_template_id==$row->result_template_id)) ? 'selected="selected"' : ''}}>{{$result_template->name}}</option>
          @endforeach
        </select>
      </div>
  </div>
</div>