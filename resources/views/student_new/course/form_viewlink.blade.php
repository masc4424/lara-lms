@extends(view_student.'/layouts.master')
@section('title', $title)
@section('parent_url', route('student.course.index'))
@section('parent_title', __('adminstaticword.Course'))
@section('body')






@endsection

@section('scripts')
<script type="text/javascript">
  var url = '{{ $media_content_url }}';

window.location.href = url;


</script>
@endsection