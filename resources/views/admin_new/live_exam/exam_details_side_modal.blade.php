<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">
    {{$examinations->exam_name}}
  </h5>
  <small class="text-muted">{{$examinations->exam_type}}</small>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4"> 
  <p class="fs-tiny">DESCRIPTION</p>
  <p><i class="tf-icons ti ti-info-circle"></i>The provided weightage will be calculated on the score secured by the student.</p>
  <p><i class="tf-icons ti ti-bulb"></i> If the student has scored 90 out of 100 in the homework, then 15% of 90 which is 16.6 will be the score considered for generating gradebook & marksheet.</p>
  <div class="d-flex justify-content-center">
    <button type="button" class="btn btn-primary mb-2 d-grid waves-effect waves-light" data-bs-dismiss="offcanvas">Okay, understood</button>
  </div>
</div>