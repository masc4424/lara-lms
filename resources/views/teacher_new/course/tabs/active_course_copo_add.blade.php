<div class="col-md">
  <a href="{{route('teacher.course.copo',$id)}}" class="btn bg-label-primary rounded-pill mt-3">Mapping</a>
  <a href="javascript:void(0)" class="btn btn-primary rounded-pill mt-3">COs</a>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-0 mb-2">
      <h5 class="card-header mb-2">COs</h5>


      <button type="button" name="add_new_section" id="add_new_section" data-action="{{route('teacher.course.getCoRow')}}" class="btn btn-primary waves-effect waves-light mt-2" data-repeater-create=""><i class="ti ti-plus me-1"></i><span class="align-middle">Co</span></button>

    </div>
  </div>
</div>

<form class="submit-no-disable" id="validation-form" action="{{route('teacher.course.active_course_copo_add',$id)}}" method="POST" enctype="multipart/form-data">
      {{ csrf_field() }}

<div class="col-md">
  <div class="row">
    <div class="col-12">
      
      <div class="newpo_wrapper">
        <div class="card mt-2">
          <div class="card-body">            
              <div class="col-md-12">
                <div class="form-group mb-3 text-center mt-4 mb-4">
                  <label class="form-label mt-4 mb-3" for="detail"></label>
                </div>
              </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          {{ __('adminstaticword.Save') }}
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
</div>
</form>
@section('scripts')

@endsection

