<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      

      


      <div class="col-md-6 fv-plugins-icon-container">
          <label class="form-label">Block User :</label>
          <div class="d-flex">
            <div class="form-check custom me-3">
              <input type="radio" id="block_user_no" name="block_type" class="form-check-input" value="n" @if(!empty($block_user->block_type)) {{ $block_user->block_type === 'n' ? 'checked' : '' }} @endif>
              <label class="form-check-label" for="formValidationGender">No</label>
            </div>
            
            <div class="form-check custom">
              <input type="radio" id="block_user_yes" name="block_type" class="form-check-input" value="y" @if(!empty($block_user->block_type)) {{ $block_user->block_type === 'y' ? 'checked' : '' }} @endif>
              <label class="form-check-label" for="formValidationGender2">Yes</label>
            </div>
          </div>
          <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
        </div>


    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="details">Reason for block :</label>
      <textarea rows="3" class="form-control" placeholder="Reason"  name="reason_for_block"> @if(!empty($block_user->reason_for_block)) {{$block_user->reason_for_block}} @endif</textarea>
    </div>
  </div>
</div>
