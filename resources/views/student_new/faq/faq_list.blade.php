@extends(view_student.'/layouts.master')
@section('parent_url', '#')
@section('parent_title', __('adminstaticword.SupportFAQ'))
@section('title', $title)
@section('body')


@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<style type="text/css">
  .twitter-typeahead {
    width: 100%;
}
.navbar-search-suggestion {
    width: 100% !important;
}

.card-for-question a
{
  color: #6f6b7d !important;
}
.input-group:focus-within .form-control, .input-group:focus-within .input-group-text {
    border-color: #6f6b7d29 !important;
}
.input-group-merge input {
    border-right: 1px !important;
}

.navbar-search-suggestion {
    width: 100% !important;
    height: 100% !important;
    top: 0 !important;
    position: relative !important;
}
.input-group:focus-within {
    box-shadow: 0 0.125rem 0.25rem rgb(165 163 174 / 0%) !important;
}
.truncate-faq {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 98%;
}
.table-td-faq {
    padding-top: 1px !important;
    padding-bottom: 1px !important;
    padding-left: 3px !important;
    padding-right: 3px !important;
}
.table-view {
    width: 100% !important;
    table-layout: fixed;
}
.table-container {
    width: 100%;
    overflow-x: auto;
}
</style>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h5 class="card-header">Support</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">

      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <p>You can mail your issue or directly call us and expect a solution very soon.</p>
          </div>


          <div class="row gy-4 gy-md-0">
            <div class="col-md-3 col-4 border-end w-20">
              <a href="mailto:lms-issues-student@riceindia.org" class="btn btn-primary mt-0 waves-effect waves-light float-lg-start" type="submit">
              <span class="ti-email"></span> Send an email 
              </a>
            </div>
            <div class="col-4 col-md-5 mt-2 mx-4"> Call us at <strong>+91 0000000000</strong></div>
          </div>



          

        </div>
      </div>


  </div>
</div>

<div class="row">
  <div class="col-12 mt-4 mt-2 mb-2">
    <h6 class="card-header">Find your question here -</h6>
  </div>
</div>


<div class="row">
  <div class="col-12">
    <div class="card card-for-question mt-2">
        <div class="card-body">

          <div class="input-group input-group-merge mb-3">
            <input type="text" class="form-control border-end" id="faq_search_list" data-url="{{route('student.faq.faq_search')}}" placeholder="Search" aria-label="Search" aria-describedby="basic-icon-default-fullname2">
          </div>

          {!! $category_html !!}

        </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/student/faq_list.js?v=".time())}}'></script>
@endsection