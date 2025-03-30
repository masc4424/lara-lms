@if((isset($getCo)) && (count($getCo) > 0))
<input type="text" id="i" name="i" value="{{count($getCo)}}" hidden>
  @foreach($getCo as $coun => $co)
      <div class="card mt-2">
        <div class="card-body">
            <div class="col-md-12">
                <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">

                  <div class="wrapper-counter-status">
                  <span class="badge bg-label-info counter-de">CO{{$coun+1}}</span>
                  </div>

                  <div class="create-button" id="add_button_master_setup_degree_type">

                    <input type="text" name="co_id[]" value="{{$co->co_id}}" hidden>

                      <a type="button" data-po_id="{{$co->co_id}}" name="btn_rem_from_table" data-action="{{route('teacher.course.delete_co',[$co->co_id,$course_id])}}" href="javascript:void(0)" class="btn btn-close btn_rem_from_table waves-effect waves-light"><i class="ti ti-x ti-xs"></i></a>
                  </div>
                </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="detail">Description <span class="text-danger">*</span></label>
                <textarea rows="2" class="form-control " id="description" placeholder="Start writing here..." name="description[]" required>{{$co->description}}</textarea>
              </div>

              <div class="form-group mb-3">
                <label class="form-label" for="detail">Blooms Taxonomy for this CO</label>
                <div class="col-md-4">
                  <select class="form-select select2" id="btl_{{$coun}}" name="btl[{{$coun}}][]" data-row="{{$coun}}" multiple data-placeholder="No Data Selected">
                      @foreach($blooms_taxonomy_levels as $blooms_taxonomy_level)
                      <option value="{{$blooms_taxonomy_level->blooms_taxonomy_level_id}}" >{{$blooms_taxonomy_level->name}}</option>
                      @endforeach
                    </select>  
                </div>
              </div>


            </div>
        </div>
      </div>
  @endforeach
@else
<input type="text" id="i" name="i" value="1" hidden>
      <div class="card mt-2">
        <div class="card-body">
            <div class="col-md-12">
                <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                  

                  <div class="wrapper-counter-status">
                  <span class="badge bg-label-info counter-de">CO1</span>
                  </div>


                  <div class="create-button" id="add_button_master_setup_degree_type">
                      <a type="button" name="btn_rem" href="javascript:void(0)" class="btn btn-close btn_rem_del waves-effect waves-light"><i class="ti ti-x ti-xs"></i></a>
                  </div>
                </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="detail">Description <span class="text-danger">*</span></label>
                <textarea rows="2" class="form-control " id="description" placeholder="Start writing here..." name="description[]" required></textarea>
              </div>
            </div>
        </div>
      </div>

@endif