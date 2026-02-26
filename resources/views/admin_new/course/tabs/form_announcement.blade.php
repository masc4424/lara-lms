<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the title" value="{{isset($row) ? $row->name : ''}}" maxlength="100">
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }} </label>
      <div class="form-group">
        <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="All">
          <option value="">Select a section</option>
          @foreach($course_sections as $section)
          <option value="{{$section->section_id}}" {{(isset($row) && $row->section_id == $section->section_id) ? 'selected' : ''}}>{{$section->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-4 mb-3">
    <div class="form-group">
      <label for="publish_on" class="form-label">Publish on <span class="text-danger">*</span></label>
      <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
        <input type="text" id="publish_on" name="publish_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->publish_on)) :  date('d-m-Y')}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col-sm-4 mb-3">
    <div class="form-group">
      <label for="expires_on" class="form-label">Expires on <span class="text-danger">*</span></label>
      <div class="input-group datepicker end-datepicker" id="datepickerEnd">
        <input type="text" id="expires_on" name="expires_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->expires_on)) : ''}}" autocomplete="off" data-input required>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col-sm-4 mb-3">
    <div class="form-group">
      <label for="publish_on" class="form-label">Upload File</label>

      @if(isset($row) && $row->announcement_file!="" && App\Helpers\ImageHelper::file_exists_check('announcements/'.$row->announcement_file))
      {{-- <a href="{{route('course.announcement_download_pdf_file',$row->announcements_id)}}" class="btn btn-xs btn-primary waves-effect waves-light float-end mb-1" title="Download Attachment" target="_blank">
        <i class="ti ti-download"></i>
      </a> --}}

      <a href="{{App\Helpers\ImageHelper::file_get_path('announcements/'.$row->announcement_file)}}" id="downloadLink"  class="btn btn-xs btn-primary waves-effect waves-light float-end mb-1" title="Download Attachment" target="_blank">
        <i class="ti ti-download"></i>
      </a>
      @endif

      <div class="input-group">
        <input type="file" class="form-control" id="inputGroupFile04" name="announcement_file" aria-describedby="inputGroupFileAddon04" aria-label="Upload">

      </div>

      

    </div>
</div>


<div class="row">
  {{--
  <div class="col mb-3">
    <div class="form-group">
      <label for="publish_on" class="form-label">Publish on <span class="text-danger">*</span></label>
      <input type="text" id="publish_on" name="publish_on" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->publish_on)) : ''}}">
    </div>
  </div>
  
  <div class="col-sm-12 mb-3">
    <div class="form-group">
      <label for="publish_on" class="form-label">Upload File</label>
      <div class="input-group">
        <input type="file" class="form-control" id="inputGroupFile04" name="announcement_file" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
      </div>
    </div>
  </div>
  !--}}
</div>
<div class="row g-2">
  <div class="col">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="description">{{isset($row) ? $row->description : ''}}</textarea>
    </div>
  </div>
</div>

@section('scripts')
<script type="text/javascript">
  $(document).ready(function() {
    
    $('#downloadLink').click(function() {
      var fileUrl = $(this).attr('url'); // Replace this with your file URL

        // Create a temporary link element
        var link = document.createElement('a');
        link.href = fileUrl;

        // Set the download attribute and filename
        link.download = fileUrl.split('/').pop();

        // Override the download attribute with the desired filename
        link.download = "announcement";

        // Append the link to the document body
        document.body.appendChild(link);

        // Trigger a click on the link
        link.click();

        // Remove the link from the document body
        document.body.removeChild(link);

        // Prevent the default anchor behavior
        return false;
    });
});

</script>
@endsection