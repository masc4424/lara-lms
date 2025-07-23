@extends(view_student.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $row->name)
@section('body')

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{$row->name}}</h5>

      @if($row->announcement_file!="" && App\Helpers\ImageHelper::file_exists_check('announcements/'.$row->announcement_file))
        {{-- <a href="{{route('student.announcement.download',$row->announcements_id)}}" class="btn btn-primary waves-effect waves-light" target="_blank">
          <i class="ti ti-download me-1"></i>{{ __('adminstaticword.Download') }} {{ __('adminstaticword.Attachment') }}
        </a> --}}

        <a href="{{App\Helpers\ImageHelper::file_get_path('announcements/'.$row->announcement_file)}}" id="downloadLink"  class="btn btn-xs btn-primary waves-effect waves-light" title="Download Attachment" target="_blank">
          <i class="ti ti-download me-1"></i>{{ __('adminstaticword.Download') }} {{ __('adminstaticword.Attachment') }}
        </a>
      @endif


    </div>
  </div>
</div>

<div class="row invoice-preview">
  <!-- Invoice -->
  <div class="col-12 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body announcements-container">
        {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $row->description )!!}
      </div>
    </div>
  </div>
  <!-- /Invoice -->
</div>

@endsection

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