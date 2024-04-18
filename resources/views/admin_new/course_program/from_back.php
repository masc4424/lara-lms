@extends(view_admin.'/layouts.master')
@section('parent_url', route('courseprogram.index'))
@section('parent_title', __('adminstaticword.Semester'))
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
            <div class="col-12">
              <h6>{{__('adminstaticword.Semester')}} {{__('adminstaticword.details')}}</h6>
              <hr class="mt-0" />
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Title') }}  <span class="text-danger">*</span></label>
                <input type="text" id="name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" name="name" @if(!empty($row->name)) value="{{$row->name}}" @endif />
              </div>
            </div>
            
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description">@if(!empty($row->description)) {{$row->description}} @endif</textarea>
              </div>
            </div>

            <!-- Personal Info -->

            <div class="col-12">
              <h6 class="mt-2 mb-4">{{__('adminstaticword.Term')}} & {{__('adminstaticword.Courses')}}
              <button type="button" class="btn btn-primary btn-sm float-end" data-repeater-create>
                <i class="ti ti-plus me-1"></i>
                <span class="align-middle">{{__('adminstaticword.Term')}}</span>
              </button>
              </h6>
              <hr class="mt-2" />
            </div>

            <div class="term-repeater">
              <div data-repeater-list="group-a">
                <div data-repeater-item>
                  <div class="row">
                    <div class="mb-3 col-lg-5 col-xl-5 col-12 mb-0">
                      <label class="form-label" for="form-repeater-1-1">Term</label>
                      <select id="form-repeater-1-1" name="term[]" class="form-select select2 term" data-allow-clear="true" data-placeholder="Select a term">
                        <option value="">Select a term</option>
                        @foreach($terms as $term)
                        <option value="{{$term->term_id}}">{{$term->term_name}}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="mb-3 col-lg-5 col-xl-5 col-12 mb-0">
                      <label class="form-label" for="form-repeater-1-2">Courses</label>
                      <select id="form-repeater-1-2" name="course[]" class="form-select select2 course" data-ref-id="form-repeater-1-1" data-id="course" data-allow-clear="true" data-placeholder="Select Courses" multiple>
                        <option value="">Select Courses</option>
                      </select>
                    </div>
                    <div class="mb-3 col-lg-2 col-xl-2 col-12 align-items-center mb-0">
                      <button type="button" class="btn btn-label-danger waves-effect waves-light align-top mt-4" data-repeater-delete>
                        <i class="ti ti-x ti-xs"></i>
                        <span class="align-middle">Remove</span>
                      </button>
                    </div>
                  </div>
                  <hr />
                </div>
              </div>
            </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
          Save
        </button>
        <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</button>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>var page = "{{__('adminstaticword.Semester')}}";</script>
<script src='{{asset(theme."assets/vendor/libs/jquery-repeater/jquery-repeater.js")}}'></script>
<script src='{{asset(theme."assets/page/program.js?v=".time())}}'></script>
@endsection