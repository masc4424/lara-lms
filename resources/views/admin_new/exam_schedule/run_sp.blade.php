@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('exam_schedule')}}">{{__('adminstaticword.Exam')}} {{__('adminstaticword.Schedule')}}</a>
</li>
@endsection
@section('body')
  <div class="container">
    <div class="mt-3" id="responseMessage"></div>
    <div class="card">
      <div class="card-body">
        <form id="runSPForm">
          @csrf
          <div class="form-group mb-3">
            <label for="examination_schedule_id">Examination Schedule ID:</label>
            <input type="number" class="form-control" id="examination_schedule_id" name="examination_schedule_id" required>
          </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  $(document).ready(function () {
    $('#runSPForm').on('submit', function (e) {
      e.preventDefault();

      $.ajax({
        url: '{{ route("exam-schedule.run-sps") }}',
        method: 'POST',
        data: $(this).serialize(),
        success: function (response) {
          $('#responseMessage').html(
            '<div class="alert alert-success">' + response.message + '</div>'
          );
        },
        error: function (xhr) {
          const message = xhr.responseJSON?.message ?? 'Something went wrong.';
          $('#responseMessage').html(
              '<div class="alert alert-danger">' + message + '</div>'
          );
        }
      });
    });
  });
</script>
@endsection
