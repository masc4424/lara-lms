<div class="offcanvas-header">
  <h5 class="offcanvas-title">Checkout</h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body">
  <div class="card mb-2">
    <div class="card-header">
      Current Subjects
    </div>
    <hr class="mt-0">
    <div class="card-body">
      <table>
        <tbody>
          @foreach($courses as $course)
          <tr>
            <td style="width: 50%;">
              <div class="mb-2">
                <h6 class="mb-0">{{ $course->course_name }}</h6>
                <small class="text-muted">{{ $course->course_code }}</small>
              </div>
            </td>
            <td style="width: 50%;" class="text-center">
              <a href="javascript:void(0);" class="btn-sm btn-icon text-danger delete-course-btn" data-review-application-id="{{ $course->selected }}">
                <i class="ti ti-trash"></i>
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      Payment Details
    </div>
    <hr class="mt-0">
    <div class="card-body">
      <form action="">
        <label class="form-label" for="">ENTER INVOICE NUMBER</label>
        <input type="text" class="form-control">
        <label for="" class="form-label">Upload a supporting document</label>
        <input type="file" class="form-control">
        <small><b>Mark as paid will be activated once all the Payment details are filled</b></small>
        <div class="d-flex float-end mt-4">
        <button type="submit" class="btn btn-success disabled">Mark as Paid</button>
        </div>
      </form>
    </div>
  </div>
</div>
