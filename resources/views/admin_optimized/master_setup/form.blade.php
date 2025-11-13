<input type="hidden" name="header_code" value="{{$header_code}}">
@if($header_code == "master_setup_authority")
@else
<div class="row">
  <div class="col-md-12 mb-3">
    <div class="form-group">
      @if ($header_code !== 'master_setup_external_link' && $header_code !== 'bulk_assign_grading_scheme')
        <label for="name" class="form-label">{{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" class="form-control" placeholder="Enter the name" value="{{ isset($row) ? $row->name : '' }}">
      @endif
    </div>
  </div>
</div>
@endif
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
  <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Account') }} <span class="text-danger">*</span></label>
  <div class="form-group">
    <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}" required>
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
      @if(isset($academic_structure) && !empty($academic_structure))
        @foreach($academic_structure as $strc)
        <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
        @endforeach
      @endif
    </select>
  </div>
</div>
@if($client_setting == 'section_with_order')
<div class="col-md-12">
  <div class="col mb-3">
    <div class="form-group">
      <label for="manual_order" class="form-label">Manual Order <span class="text-danger">*</span></label>
      <input type="number" min="0" max="99" id="manual_order" name="manual_order" class="form-control" placeholder="Enter the manual number" value="{{isset($row) ? $row->manual_order : ''}}" required>
    </div>
  </div>
</div>
@endif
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
@if($header_code == "master_setup_external_link")
  <p class="text-muted">This link will be visible to the selected roles in the vertical menu on the left.</p>
                    
  <div class="mb-3">
      <div class="form-check form-check-inline">
          <input class="form-check-input" type="checkbox" id="is_admin" name="is_admin" value="y" {{ isset($row) && $row->is_admin == 'y' ? 'checked' : '' }}>
          <label class="form-check-label" for="is_admin">Staff</label>
      </div>
      <div class="form-check form-check-inline">
          <input class="form-check-input" type="checkbox" id="is_teacher" name="is_teacher" value="y" {{ isset($row) && $row->is_teacher == 'y' ? 'checked' : '' }}>
          <label class="form-check-label" for="is_teacher">Teacher</label>
      </div>
      <div class="form-check form-check-inline">
          <input class="form-check-input" type="checkbox" id="is_student" name="is_student" value="y" {{ isset($row) && $row->is_student == 'y' ? 'checked' : '' }}>
          <label class="form-check-label" for="is_student">Student</label>
      </div>
  </div>
    
   <div class="row">
      <div class="col-md-6 mb-3">
          <label for="custom_link" class="form-label">Web Page Link <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="custom_link" name="custom_link" placeholder="For eg: www.youtube.com Acidsbases&s"  value="{{ isset($row) ? $row->custom_link : '' }}">
      </div>
      <div class="col-md-6 mb-3">
          <label for="display_text" class="form-label">Display text <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="display_text" name="display_text" placeholder="For eg: Fees payment" value="{{ isset($row) ? $row->display_text : '' }}" 
          onkeyup="updateButtonText(this.value)" maxlength="20">
      </div>
    
        <div class="col-md-6">
          <p class="text-body">BUTTON COLOR</p>
          <div class="d-flex gap-3">
              <div class="form-check form-check-inline m-0 p-0">
                  <!-- <input class="form-check-input d-none" type="radio" name="colorOptions" id="color1" onclick="changeColor('#7167E8')" value="#7167E8"  {{ isset($row) && $row->set_color == '#7167E8' ? 'checked' : '' }}>  -->
                  <input class="form-check-input d-none" type="radio" name="colorOptions" id="color1" onclick="changeColor('#7167E8')" value="#7167E8" 
                      {{ isset($row) && $row->set_color == '#7167E8' ? 'checked' : '' }}> 
                  <label class="color-option border border-2 p-2 d-flex justify-content-center align-items-center rounded-3" 
                        for="color1">
                      <span class="d-block p-3" style="background-color: #7167E8;"></span>
                  </label>
              </div>
              <div class="form-check form-check-inline m-0 p-0">
                  <!-- <input class="form-check-input d-none" type="radio" name="colorOptions" id="color2" onclick="changeColor('#429193')" value="#429193"  {{ isset($row) && $row->set_color == '#429193' ? 'checked' : '' }}> -->
                  <input class="form-check-input d-none" type="radio" name="colorOptions" id="color2" onclick="changeColor('#429193')" value="#429193" 
                    {{ isset($row) && $row->set_color == '#429193' ? 'checked' : '' }}>
                  <label class="color-option border border-2 p-2 d-flex justify-content-center align-items-center rounded-3" 
                        for="color2">
                      <span class="d-block p-3" style="background-color: #429193;"></span>
                  </label>
              </div>
              <div class="form-check form-check-inline m-0 p-0">
                  <!-- <input class="form-check-input d-none" type="radio" name="colorOptions" id="color3"  onclick="changeColor('#F3AF44')" value="#F3AF44"  {{ isset($row) && $row->set_color == '#F3AF44' ? 'checked' : '' }}> -->
                  <input class="form-check-input d-none" type="radio" name="colorOptions" id="color3" onclick="changeColor('#F3AF44')" value="#F3AF44" 
                    {{ isset($row) && $row->set_color == '#F3AF44' ? 'checked' : '' }}>
                  <label class="color-option border border-2 p-2 d-flex justify-content-center align-items-center rounded-3" 
                        for="color3">
                      <span class="d-block p-3" style="background-color: #F3AF44;"></span>
                  </label>
              </div>
              <div class="form-check form-check-inline m-0 p-0">
                  <!-- <input class="form-check-input d-none" type="radio" name="colorOptions" id="color4" onclick="changeColor('#D94C65')" value="#D94C65"  {{ isset($row) && $row->set_color == '#D94C65' ? 'checked' : '' }}> -->
                  <input class="form-check-input d-none" type="radio" name="colorOptions" id="color4" onclick="changeColor('#D94C65')" value="#D94C65" 
                    {{ isset($row) && $row->set_color == '#D94C65' ? 'checked' : '' }}>
                  <label class="color-option border border-2 p-2 d-flex justify-content-center align-items-center rounded-3" 
                        for="color4">
                      <span class="d-block p-3" style="background-color: #D94C65;"></span>
                  </label>
              </div>
              <div class="form-check form-check-inline m-0 p-0">
                  <!-- <input class="form-check-input d-none" type="radio" name="colorOptions" id="color5" value="#4790E5" onclick="changeColor('#4790E5')" value="#4790E5"  {{ isset($row) && $row->set_color == '#4790E5' ? 'checked' : '' }}> -->
                  <input class="form-check-input d-none" type="radio" name="colorOptions" id="color5" onclick="changeColor('#4790E5')" value="#4790E5" 
                     {{ isset($row) && $row->set_color == '#4790E5' ? 'checked' : '' }}>
                  <label class="color-option border border-2 p-2 d-flex justify-content-center align-items-center rounded-3" 
                        for="color5">
                      <span class="d-block p-3" style="background-color: #4790E5;"></span>
                  </label>
              </div>
          </div>
      </div>
      <div class="col-md-6">
          <p class="text-body">HOVER PREVIEW</p>
          <span class="btn" id="previewButton" 
                  style="background-color: {{ isset($row) && $row->set_color ? $row->set_color : '#7167E8' }}; color: white;">
              <i class="ti ti-arrow-up-right me-2"></i>
              {{ isset($row) ? $row->display_text : 'Display Text' }}
          </span>
      </div>
  </div>
  
  <div class="form-check form-switch mt-3">
      <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="y" {{ isset($row) && $row->is_active == 'y' ? 'checked' : '' }}>
      <label class="form-check-label" for="is_active">Active</label>
  </div>
  
@endif
@if($header_code == "master_setup_semester_nature")
<div class="col-md-12 mb-3">
  <label for="duration_unit_in_months" class="form-label">Duration (in months) <span class="text-danger">*</span></label>
<input type="number" id="duration_unit_in_months" name="duration_unit_in_months" class="form-control"
       placeholder="Enter duration in months"
       min="1" max="99"
       oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value.length > 2) this.value = this.value.slice(0,2);"
       value="{{ isset($row) ? $row->duration_unit_in_months : '' }}"
       required>
</div>
@endif

@if($header_code == "master_setup_category_calender_activity")
<div class="col-md-12 mb-3">
  <label for="code" class="form-label">Code <span class="text-danger">*</span></label>
  <input type="text" id="code" name="code" class="form-control" 
         placeholder="Enter code" 
         value="{{ isset($row) ? $row->code : '' }}" required>
</div>
@endif

@if($header_code == "bulk_assign_grading_scheme")
<div class="col-md-12 mb-3">
  <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Grading_Scheme') }} <span class="text-danger">*</span></label>
  <div class="form-group">
    <select id="result_formate_header_id" name="result_formate_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Grading_Scheme') }}" required>
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Grading_Scheme') }}</option>
      @if(isset($gd_schemes) && !empty($gd_schemes))
        @foreach($gd_schemes as $gd_scheme)
        <option value="{{$gd_scheme->result_formate_header_id}}" {{(isset($row) && ($gd_scheme->result_formate_header_id==$row->result_formate_header_id)) ? 'selected="selected"' : ''}}>{{$gd_scheme->name}}</option>
        @endforeach
      @endif
    </select>
  </div>
</div>


<div class="col-md-12 mb-2">

  <div class="card">
    <div class="card-datatable table-responsive pt-0">
      @if($mst_courses->isEmpty())
      <div class="alert alert-danger" role="alert">This is no new Course to assign into {{ __('adminstaticword.Grading_Scheme') }}</div>
      @else                    
      <table class="datatables-basic table">
        <thead>
          <tr>
            <th><input type="checkbox" class="form-check-input checkall" ></th>
            <th>Name</th>
            <th>Code</th>
        </thead>

        <tbody>
          
          @foreach($mst_courses as $val)
          <tr class="odd">
            <td class="dt-checkboxes-cell">
              <input type="checkbox" class="dt-checkboxes form-check-input multi_mst_course" name="mst_courses_id[]" value="{{$val->mst_courses_id}}">
            </td>
            <td>{{$val->course_name}}</td>
            
            <td>{{$val->course_code}}</td>                        
          </tr>
          @endforeach
        
        </tbody>
      </table>
      
      @endif
    </div>
  </div>

</div>


@endif

@if($header_code == "master_setup_authority")
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="signature" class="form-label">{{ __('adminstaticword.Signature') }} (100 X 100) <span class="text-danger">*</span> 
      <p>(File type allowed: JPG, JPEG, PNG | File Size: 50 KB )</p>
    </label>
    <input type="file" id="signature" name="signature" class="form-control" accept="image/png, image/jpeg, image/jpg" required onchange="validateFileSize(this)">
  </div>

  <div class="col-md-6 mb-3">
    <label class="form-label">{{ __('adminstaticword.Uploaded') }} {{ __('adminstaticword.Signature') }}</label>
    @php
      $signaturePath = null;
      if (!empty($row->signature)) {
        $signaturePath = App\Helpers\ImageHelper::file_get_path('signature/' . $row->signature);
      }
    @endphp

    @if($signaturePath && App\Helpers\ImageHelper::file_exists_check('signature/' . $row->signature))
      <div class="text-center">
        <img src="{{ $signaturePath }}" alt="Uploaded Signature" class="w-50 h-50">
      </div>
    @else
      <p class="text-muted">No signature uploaded yet.</p>
    @endif
  </div>
</div>
@endif