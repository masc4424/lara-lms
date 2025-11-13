@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.index') }}">Bulk Action</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.showimportdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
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
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>  
        </div>
        @endif
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Course Name</label>
                <input type="text" class="form-control" value="{{ $row->c1 }}" disabled>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Program</label>
                <input type="text" class="form-control" value="{{ $row->c2 }}" disabled>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Semester</label>
                <input type="text" class="form-control" value="{{ $row->c3 }}" disabled>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Subject</label>
                <input type="text" class="form-control" value="{{ $row->c4 }}" disabled>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Term</label>
                <input type="text" class="form-control" value="{{ $row->c16 }}" disabled>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Room Allocation 1</label>
                <select id="c5" name="c5" class="form-select select2" data-allow-clear="true">
                  <option value="">Select Room</option>
                  @foreach($venues as $venue)
                    <option value="{{ $venue }}" {{ $row->c5 == $venue ? 'selected' : '' }}>{{ $venue }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Number Of Student (Room 1)</label>
                <input type="text" class="form-control" name="c6" value="{{ $row->c6 }}">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Room Allocation 2</label>
                <select id="c7" name="c7" class="form-select select2" data-allow-clear="true">
                  <option value="">Select Room</option>
                  @foreach($venues as $venue)
                    <option value="{{ $venue }}" {{ $row->c7 == $venue ? 'selected' : '' }}>{{ $venue }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Number Of Student (Room 2)</label>
                <input type="text" class="form-control" name="c8" value="{{ $row->c8 }}">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Room Allocation 3</label>
                <select id="c9" name="c9" class="form-select select2" data-allow-clear="true">
                  <option value="">Select Room</option>
                  @foreach($venues as $venue)
                    <option value="{{ $venue }}" {{ $row->c9 == $venue ? 'selected' : '' }}>{{ $venue }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Number Of Student (Room 3)</label>
                <input type="text" class="form-control" name="c10" value="{{ $row->c10 }}">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Room Allocation 4</label>
                <select id="c11" name="c11" class="form-select select2" data-allow-clear="true">
                  <option value="">Select Room</option>
                  @foreach($venues as $venue)
                    <option value="{{ $venue }}" {{ $row->c11 == $venue ? 'selected' : '' }}>{{ $venue }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Number Of Student (Room 4)</label>
                <input type="text" class="form-control" name="c12" value="{{ $row->c12 }}">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Room Allocation 5</label>
                <select id="c13" name="c13" class="form-select select2" data-allow-clear="true">
                  <option value="">Select Room</option>
                  @foreach($venues as $venue)
                    <option value="{{ $venue }}" {{ $row->c13 == $venue ? 'selected' : '' }}>{{ $venue }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Number Of Student (Room 5)</label>
                <input type="text" class="form-control" name="c14" value="{{ $row->c14 }}">
              </div>
            </div>
          </div>

        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
  loadSelect2();
</script>
@endsection