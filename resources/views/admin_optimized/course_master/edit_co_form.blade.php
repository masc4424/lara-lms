<input type="hidden" name="co_id" value="{{$results->co_id}}">
<div class="modal-header justify-content-center pt-0">
  <h5 class="modal-title text-center" id="backDropModalTitle">Edit CO{{$results->co_order}}</h5>
</div>
<div class="row">
  <div class="col-md-12 mb-3">
    <div class="form-group">
          <label for="name" class="form-label">{{ __('adminstaticword.Description') }}</label>
    <textarea name="description" class="form-control">{{$results->description}}</textarea>
    </div>
  </div>
</div>