{{-- <div class="offcanvas-header">
  <h6 class="offcanvas-title">{{ __('adminstaticword.Change') }} {{ __('adminstaticword.Mentor') }}</h6>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body px-4">
  <form action="{{ route('student.mentorship.reason') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label for="reason" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Reason') }} <span class="text-danger">*</span></label>
      <select class="form-select select2" id="reason" name="reason" required>
        <option>{{ __('adminstaticword.Select') }}</option>
        <option value="not_available">Mentor Not Available</option>
        <option value="miscommunication">Miscommunication</option>
      </select>
    </div>

    <hr class="my-3">

    <div class="mb-3">
      <label for="description" class="form-label">{{ __('adminstaticword.Description') }}</label>
      <textarea class="form-control" id="description" name="description" rows="3" placeholder="Write"></textarea>
    </div>

    <div class="d-flex justify-content-end gap-3">
      <button type="button" class="btn btn-outline-primary" data-bs-dismiss="offcanvas" aria-label="Close">{{ __('adminstaticword.Back') }}</button>
      <button type="submit" class="btn btn-primary">{{ __('adminstaticword.Submit') }}</button>
    </div>
  </form>
</div> --}}
<div class="mb-3">
  <label class="form-label" for="formValidationName">{{ __('adminstaticword.Reason') }} <span class="text-danger">*</span></label>
  <div class="form-group">
    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Write reason"></textarea>
  </div>
</div>