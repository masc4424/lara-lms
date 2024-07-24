<input type="hidden" name="header_code" value="{{$header_code}}">
<div class="row">
  <div class="col-md-12 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the name" value="{{isset($row) ? $row->name : ''}}">
    </div>
  </div>
</div>
@if($header_code == "master_setup_question_type")
@php $is_numeric_or_single_word = (isset($row) && $row->is_numeric_or_single_word == 'y') ? 'y' : 'n'; @endphp
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.question_type') }} {{ __('adminstaticword.Group') }} <span class="text-danger">*</span></label>
      <select id="question_type_id" name="question_type_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.question_type') }} {{ __('adminstaticword.Group') }}">
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.question_type') }} {{ __('adminstaticword.Group') }}</option>
        @foreach($mst_question_type as  $question_type)
        <option value="{{$question_type->question_type_id}}" @if(!empty($row)) {{($row->question_type_id==$question_type->question_type_id) ? 'selected="selected"' : ''}} @endif>{{$question_type->name}} </option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col mb-3 align-content-end">
    <div class="d-flex flex-column flex-md-row justify-content-between">
      <label class="form-label" for="question_navigation">{{ __('adminstaticword.word_numeric') }} <span class="text-danger">*</span></label>
      <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
        <input type="radio" class="btn-check" name="is_numeric_or_single_word" id="is_numeric_or_single_word1" value="y" {{($is_numeric_or_single_word=='y') ? 'checked' : ''}}>
        <label class="btn btn-outline-primary btn-sm waves-effect" for="is_numeric_or_single_word1">Yes</label>
        <input type="radio" class="btn-check" name="is_numeric_or_single_word" id="is_numeric_or_single_word2" value="n"  {{($is_numeric_or_single_word=='n') ? 'checked' : ''}}>
        <label class="btn btn-outline-primary btn-sm waves-effect" for="is_numeric_or_single_word2">No</label>
      </div>
    </div>
  </div>
</div>
@endif

@if($header_code == "master_setup_section")
@php $is_default = (isset($row) && $row->is_default == 'y') ? 'y' : 'n'; @endphp
<div class="row">
  <div class="col mb-3 align-content-end">
    <div class="d-flex flex-column flex-md-row justify-content-between">
      <label class="form-label" for="question_navigation">Is Default? <span class="text-danger">*</span></label>
      <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
        <input type="radio" class="btn-check" name="is_default" id="is_default1" value="y" {{($is_default=='y') ? 'checked' : ''}}>
        <label class="btn btn-outline-primary btn-sm waves-effect" for="is_default1">Yes</label>
        <input type="radio" class="btn-check" name="is_default" id="is_default2" value="n"  {{($is_default=='n') ? 'checked' : ''}}>
        <label class="btn btn-outline-primary btn-sm waves-effect" for="is_default2">No</label>
      </div>
    </div>
  </div>
</div>
@endif