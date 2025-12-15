<div class="row">
  <div class="col-12 mb-3">
    <div class="form-group">
      <label for="c1" class="form-label">
        {{ __('adminstaticword.StudentIdentificationNumber') }} <span class="text-danger">*</span>
      </label>
      <input type="text" id="c1" name="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.showuploadedData_student_profile_image') }}" value="{{ !empty($row->c1) ? $row->c1 : old('c1') }}" required />
    </div>
  </div>

  <div class="col-12 mb-4">
    <div class="form-group">
      <label for="c2" class="form-label">
        {{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Signature') }}
      </label>
      <input type="file" id="c2" class="form-control" name="file" accept="image/*" />
    </div>
  </div>

  <div class="col-md-12 mb-3">
    <div class="row">
      <div class="col-md-6 text-center">
        <label class="form-label d-block">{{ __('adminstaticword.Attach') }} {{ __('adminstaticword.Image') }}</label>
          @if($student_signature)
            <img src="{{ $student_signature }}" alt="Image" class="img-fluid rounded" style="max-width: 150px; height: auto;">
          @endif
      </div>
      <div class="col-md-6 text-center">
        @if(!empty($user_image->signature_img) && App\Helpers\ImageHelper::file_exists_check('student_signature/'.$user_image->signature_img))
          <label class="form-label d-block">{{ __('adminstaticword.Current') }} {{ __('adminstaticword.Image') }}</label>
          <img src="{{ App\Helpers\ImageHelper::file_get_path('student_signature/'.$user_image->signature_img) }}" alt="Attach Image" class="img-fluid rounded" style="max-width: 150px; height: auto;"> 
        @endif
      </div>
    </div>
  </div>
</div>