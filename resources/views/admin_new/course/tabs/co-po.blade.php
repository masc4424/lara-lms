<div class="col-md" id="printarea">
  <!-- <small class="text-light fw-medium">Accordion With Border</small> -->

  
  @php $i = 1; @endphp
   @php $j = 1;@endphp
  <div class="accordion mt-3 accordion-bordered" id="accordionStyle<?=$i?>">      
    <div class="accordion-item card active accordion-inner">
      <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate">
        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionStyle<?=$i?>-<?=$i?>" aria-expanded="false"> 
          Program 01
          <i class="ti ti-pencil me-2 mt-1" style="margin-left: 77%;"></i>
            <a  
                class="btn btn-label-primary text-primary me-2 btn-sm d-inline-flex px-4"
                data-action=""
                data-program=""
                data-semester=""
                data-title="cancel">
                Cancel
              </a>
              <a
                
                class="btn btn-primary text-white btn-sm me-3 d-inline-flex px-4"
                data-action=""
                data-program=""
                data-semester=""
                data-title="save">
                Save
              </a>
        </button>
        
      <div>
      </div>
        
      </div>

      <div id="accordionStyle<?=$i?>-<?=$i?>" class="accordion-collapse collapse show accordion-inner-show" data-bs-parent="#accordionStyle<?=$i?>" style="">
        <div class="accordion-body">

          <table class="table table-bordered mb-2" border="0" cellpadding="0" cellspacing="0">
            <thead>
                <th  class="text-center" rowspan="2"><b>CO/PO</b></th>
                <th  class="text-center" rowspan="2">PO1 <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems." data-bs-original-title="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems."></i></th>
                <th  class="text-center" rowspan="2">PO2 <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems." data-bs-original-title="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems."></i></th>
                <th  class="text-center" rowspan="2">PO3 <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems." data-bs-original-title="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems."></i></th>
                <th  class="text-center" rowspan="2">PO4 <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems." data-bs-original-title="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems."></i></th>
                <th  class="text-center" rowspan="2">PSO1 <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems." data-bs-original-title="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems."></i></th>
                <th  class="text-center" rowspan="2">PSO2 <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems." data-bs-original-title="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems."></i></th>
            </thead>
            <tbody>
              <tr>
                <td width="10%" class="text-center">CO1 <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems." data-bs-original-title="Graduates will have the ability to apply the knowledge of mathematics, science, and fundamental engineering principles to solve complex real-world problems."></i></td>
                <td width="10%">
                  <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select" style="width:100%" required>

                      <option value="">Select</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                  </select>
                </td>
                <td width="10%">
                  <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select" style="width:100%" required>

                      <option value="">Select</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                  </select>
                </td>              
                <td width="10%">
                  <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select" style="width:100%" required>

                      <option value="">Select</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                  </select>
                </td>              
                <td width="10%">
                  <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select" style="width:100%" required>

                      <option value="">Select</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                  </select>
                </td>              
                <td width="10%">
                  <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select" style="width:100%" required>

                      <option value="">Select</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                  </select>
                </td>              
                <td width="10%">
                  <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select" style="width:100%" required>

                      <option value="">Select</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                  </select>
                </td>
              </tr>

              <tr class="bg-label-primary">
                <td width="10%" class="text-center">Average</td>
                <td width="10%" class="text-center">-</td>
                <td width="10%" class="text-center">-</td>
                <td width="10%" class="text-center">-</td>
                <td width="10%" class="text-center">-</td>
                <td width="10%" class="text-center">-</td>
                <td width="10%" class="text-center">-</td>

              </tr>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
  <?php $i++; ?>

</div>

@section('scripts')
<script type="text/javascript">
  $('#printsection').on('click', function () {
  $('#printarea .accordion-inner').addClass('active');  
  $('.accordion-inner-show').addClass('show');
  var pdf_header_title_wrapper = '<div class="text-center pdf-header"><h4 class="card-title mb-0">'+ pdf_header_title +'</h4><hr /></div>';
  var old_html = $("#printarea").html();
  var new_html = pdf_header_title_wrapper + old_html;
  // Add custom CSS for the PDF page
  var custom_css = '<style>';
  custom_css += '#hidden-print-div #exam_result_show {display: none !important;}'; // Add your custom styles here
  custom_css += '#hidden-print-div #view-exam-paper {display: none !important;}'; // Add your custom styles here
  custom_css += '.accordion.accordion-bordered .accordion-item {border-color: #ffffff00 !important;}'; // Add your custom 
  custom_css += '</style>';
  // Include the custom CSS in the new HTML content
  new_html = custom_css + new_html;
  $("#hidden-print-div").html(new_html);
  $("#hidden-print-div").print();
});
</script>
<script src='{{asset(theme."assets/page/department_program.js?v=".time())}}'></script>
<script type="text/JavaScript" src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.0/jQuery.print.js"></script>
@endsection
