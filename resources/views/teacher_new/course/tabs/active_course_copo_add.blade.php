<div class="col-md">
  <a href="{{route('teacher.course.copo',$id)}}" class="btn bg-label-primary rounded-pill mt-3">Mapping</a>
  <a href="javascript:void(0)" class="btn btn-primary rounded-pill mt-3">COs</a>
</div>

@if($total_co>0)
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-0 mb-2">
      <h5 class="card-header mb-2">COs</h5>
      <button type="button" data-action="{{route('teacher.course.active_course_copo_add',$id)}}"  data-title="{{ __('adminstaticword.New') }} CO" class="btn btn-primary waves-effect waves-light mt-2 form-open"><i class="ti ti-plus me-1"></i><span class="align-middle">Co</span></button>
    </div>
  </div>
</div>
@else
<div class="card text-center mt-3 mb-3">
  <div class="card-body">
    <h5 class="card-title">COs</h5>
    <p class="card-text">No COs mapped with {{$row->title}}</p>
    <button type="button" data-action="{{route('teacher.course.active_course_copo_add',$id)}}" data-title="{{ __('adminstaticword.New') }} CO" class="btn btn-primary waves-effect waves-light mt-2 form-open"><i class="ti ti-plus me-1"></i><span class="align-middle">Co</span></button>
  </div>
</div>
@endif
<div class="row">
@foreach($course_cos as $course_co)
  <div class="col-md-6 mb-3">
    <div class="card mt-2 h-100">
      <div class="card-body">
        <div class="col-md-12">
          <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
            <div class="wrapper-counter-status">
              <span class="badge bg-label-primary counter-de fs-6">{{'CO'.$course_co->co_order}}</span>
            </div>
            <div class="create-button">
              <a href="javascript:void(0)" class="waves-effect waves-light form-open" data-action="{{route('teacher.course.active_course_copo_edit',[$id, $course_co->co_id])}}" data-title="Edit CO"><i class="ti ti-pencil ti-xs"></i></a>
              <a href="javascript:void(0)" class="btn_rem_from_table waves-effect waves-light text-danger" data-action="{{route('teacher.course.delete_co',[$course_co->co_id,$id])}}" data-title="{{ __('adminstaticword.Edit') }} CO"><i class="ti ti-trash ti-xs"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group mb-3">
            <h6 class="mb-1">Description</h6>
            <label>{{$course_co->description}}</label>
          </div>
          <div class="form-group">
            <h6 class="mb-0">Blooms Taxonomy for this CO</h6>
            <div class="demo-inline-spacing">
              {!! $course_co->blooms_taxonomy !!}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endforeach
</div>
