@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Account Management</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('department.index')}}">Department</a>
</li>
<li class="breadcrumb-item">
  {{__('adminstaticword.university_program')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Courses'))
@section('stylesheets')
<style>
.accordion-button::before {
    flex-shrink: 0;
    width: var(--bs-accordion-btn-icon-width);
    height: var(--bs-accordion-btn-icon-width);
    content: "";
    margin-right:5px;
    background-image: var(--bs-accordion-btn-icon);
    background-repeat: no-repeat;
    background-size: var(--bs-accordion-btn-icon-width);
    transition: var(--bs-accordion-btn-icon-transition);
}
.accordion-button:not(.collapsed)::before {
    background-image: var(--bs-accordion-btn-active-icon);
    transform: var(--bs-accordion-btn-icon-transform);
}
.accordion-button::after {
  display:none
}
.accordion.accordion-without-arrow .accordion-button::before {
  background-image: none !important;
  width: 0px;
}
</style>
@endsection
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif




  <div class="col-md" id="printarea">
    <!-- <small class="text-light fw-medium">Accordion With Border</small> -->

   
    
    <div class="accordion mt-3 accordion-bordered" id="accordionStyle">      
      <div class="accordion-item card active accordion-inner">
        <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate m-4">    
          <p>B.A (Hons) Political Science</p>
          <span class="badge rounded-pill bg-label-secondary me-2">Core - , Elective - </span>
        </div>

        <div class="accordion-body">
          <div id="accordionStyle" class="accordion-collapse collapse show accordion-inner-show mt-xxl-n4" style="">
            <table class="table table-bordered mb-2" border="0" cellpadding="0" cellspacing="0">
              <thead>
                <tr>
                  <th width="10%" class="text-center"><b>SI No</b></th>
                  <th width="15%" class="text-center"><b>Category Index</b></th>
                  <th width="15%" class="text-center"><b>Paper code</b></th>
                  <th width="30%" class="text-center"><b>Name of the paper</b></th>
                  <th width="30%" class="text-center"><b>Core/Elective</b></th>
                  <th width="10%" class="text-center"><b>Action</b></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center">1</td>
                  <td class="text-center">AEC</td>
                  <td class="text-center">AEC101</td>
                  <td class="text-center">Communicative English-I</td>                
                  <td class="text-center">Core</td>
                  <td class="text-center"></td>
                </tr>
                <tr>
                  <td class="text-center">2</td>
                  <td class="text-center">PSC</td>
                  <td class="text-center">PSC101</td>
                  <td class="text-center">Political Science</td>                
                  <td class="text-center">Elective</td>
                  <td class="text-center">
                    <small>
                      <button type="submit" class="btn btn-label-primary m-1 waves-effect">Apply</button>
                    </small>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>


<div id="hidden-print-div" class="disabled"></div>
@endsection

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