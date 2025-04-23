<div class="row">
  <div class="col-12 mb-3">
    <div class="form-group">
      <label for="c1" class="form-label">
        {{ __('adminstaticword.ShowFilesstudent_profile_image') }} <span class="text-danger">*</span>
      </label>
      <input type="text" id="c1" name="c1" class="form-control" 
             placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.showuploadedData_student_profile_image') }}"
             value="{{ !empty($row->c1) ? $row->c1 : old('c1') }}" required />
    </div>
  </div>

  <div class="col-12 mb-4">
    <div class="form-group">
      <label for="c2" class="form-label">
        {{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Image') }} <span class="text-danger">*</span>
      </label>
      <input type="file" id="c2" class="form-control" name="file" accept="image/*" required />
    </div>
  </div>

  <div class="col-md-12 mb-3">
    <div class="row">
      <div class="col-md-6 text-center">
        <label class="form-label d-block">{{ __('adminstaticword.Attach') }} {{ __('adminstaticword.Image') }}</label>
          @if($profile_img)
            <img src="{{ $profile_img }}" alt="Image" class="img-fluid w-50">
          @endif
      </div>
      <div class="col-md-6 text-center">
        <label class="form-label d-block">{{ __('adminstaticword.Current') }} {{ __('adminstaticword.Image') }}</label>
        @if($attach_profile_img)
          <img src="{{ asset('lms_media/profile_img/' . $row->c2) }}" 
               alt="Current Image" class="img-fluid rounded" style="max-width: 150px; height: auto;">
        @endif
      </div>
    </div>
  </div>
</div>
