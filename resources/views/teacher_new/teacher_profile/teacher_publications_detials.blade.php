<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Type <span class="text-danger">*</span></label>
        <input type="text" id="publications_type" name="publications_type" class="form-control" placeholder="Enter Type" value="{{$profile_data->publications_type ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" id="publications_title" name="publications_title" class="form-control" placeholder="Enter Title" value="{{$profile_data->publications_title ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Author<span class="text-danger">*</span></label>
        <input type="text" id="publications_author" name="publications_author" class="form-control" placeholder="Enter Author" value="{{$profile_data->publications_author ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" id="publications_name" name="publications_name" class="form-control" placeholder="Enter Name" value="{{$profile_data->publications_name ?? ''}}" required>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">From <span class="text-danger">*</span></label>
        <div class="input-group datepicker has-end-datepicker"
         id="datepickerStart"
         data-startafter="#application_end_date"
         data-enddatepicker="#datepickerEnd">
          <input type="text" id="publications_from" name="publications_from" class="form-control" placeholder="Enter From" @if(!empty($profile_data->publications_from)) value="{{date('d-m-Y',strtotime($profile_data->publications_from))}}" @else value="{{old('publications_from')}}" @endif data-input required>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">To <span class="text-danger">*</span></label>
        <div class="input-group datepicker has-end-datepicker"
         id="datepickerEnd"
         data-startafter="#publications_from">
          <input type="text" id="publications_to" name="publications_to" class="form-control" placeholder="Enter To" @if(!empty($profile_data->publications_to)) value="{{date('d-m-Y',strtotime($profile_data->publications_to))}}" @else value="{{old('publications_to')}}" @endif data-input required>
        </div>
      </div>
    </div>
  </div>

</div>
