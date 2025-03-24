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
<div class="col-md-12 mb-3">
  <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Account') }} </label>
  <div class="form-group">
    <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
      @if(isset($academic_structure) && !empty($academic_structure))
        @foreach($academic_structure as $strc)
        <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
        @endforeach
      @endif
    </select>
  </div>
</div>
<div class="col-md-12 mb-3">
  <div class="form-group">
    <div class="form-check">
      @php $is_default = (isset($row) && $row->is_default == 'y') ? true : false; @endphp
      <input type="checkbox" id="is_default" name="is_default" class="form-check-input" 
             value="y" {{ $is_default ? 'checked' : '' }} disabled>
      <label for="is_default" class="form-check-label">{{ __('adminstaticword.Default') }}</label>
      
      @if($is_default)
      <input type="hidden" name="is_default" value="y">
      @endif
    </div>
  </div>
</div>
@endif
@if($header_code == "master_setup_semester_type")
<div class="col-md-12 mb-3">
  <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Semester') }} {{ __('adminstaticword.nature') }} <span class="text-danger">*</span></label>
  <div class="form-group">
    <select id="semester_nature_id" name="semester_nature_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }} {{ __('adminstaticword.nature') }}" required>
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }} {{ __('adminstaticword.nature') }}</option>
      @if(isset($semester_nature) && !empty($semester_nature))
        @foreach($semester_nature as $sn)
        <option value="{{$sn->semester_nature_id}}" {{(isset($row) && ($sn->semester_nature_id==$row->semester_nature_id)) ? 'selected="selected"' : ''}}>{{$sn->name}}</option>
        @endforeach
      @endif
    </select>
  </div>
</div>
@endif
@if($header_code == "master_setup_course_type")
<div class="col-md-12 mb-3">
  <div class="form-group">
    <div class="form-check">
      @php $is_elective = (isset($row) && $row->is_elective == 'y') ? true : false; @endphp
      <input type="checkbox" id="is_elective" name="is_elective" class="form-check-input" 
             value="y" {{ $is_elective ? 'checked' : '' }}>
      <label for="is_elective" class="form-check-label">{{ __('adminstaticword.Elective') }}</label>
    </div>
  </div>
</div>
@endif