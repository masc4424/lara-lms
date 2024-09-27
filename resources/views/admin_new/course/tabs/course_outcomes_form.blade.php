<input type="hidden" name="name" value="{{$name}}">
<input type="hidden" name="co_order" value="{{$co_order}}">
<input type="hidden" name="course_id" value="{{$course_id}}">
<div class="modal-header justify-content-center pt-0">
  <h5 class="modal-title text-center" id="backDropModalTitle">New {{$name}}</h5>
</div>
<div class="row">
  <div class="col-md-12">
    <div class="form-group">
      <label for="detail">Description </label>
      <textarea name="description" rows="5"  class="form-control" placeholder="Start writing here..." required></textarea>
    </div>
  </div>
</div>