@if((isset($getPo)) && (count($getPo) > 0))
<input type="text" id="i" name="i" value="{{count($getPo)}}" hidden>
  @foreach($getPo as $co => $po)
      <div class="card mt-2">
        <div class="card-body">
            <div class="col-md-12">
                <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">

                  <div class="wrapper-counter-status">
                  <span class="badge bg-label-info counter-de">{{$co+1}}</span>

                            <label class="switch switch-primary switch-sm me-4 pe-2">
                              <input type="checkbox" class="switch-input"  name="status[]" value="{{$po->is_active}}"   @if($po->is_active == 'y') checked="checked" @else @endif />
                              <span class="switch-toggle-slider">
                                <span class="switch-on">
                                  <span class="switch-off"></span>
                                </span>
                              </span>
                            </label>
                  </div>

                  <div class="create-button" id="add_button_master_setup_degree_type">

                    <input type="text" name="po_id[]" value="{{$po->po_id}}" hidden>

                      <a type="button" data-po_id="{{$po->po_id}}" name="btn_rem_from_table" data-action="{{route('master_setup.delete_po',$po->po_id)}}" href="javascript:void(0)" class="btn btn-close btn_rem_from_table waves-effect waves-light"><i class="ti ti-x ti-xs"></i></a>
                  </div>
                </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="detail">Description <span class="text-danger">*</span></label>
                <textarea rows="2" class="form-control " id="description" placeholder="Start writing here..." name="description[]" required>{{$po->description}}</textarea>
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
                  <span class="badge bg-label-info counter-de">1</span>

                            <label class="switch switch-primary switch-sm me-4 pe-2">
                              <input type="checkbox" class="switch-input" checked="" name="status[]" value="y" />
                              <span class="switch-toggle-slider">
                                <span class="switch-on">
                                  <span class="switch-off"></span>
                                </span>
                              </span>
                            </label>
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