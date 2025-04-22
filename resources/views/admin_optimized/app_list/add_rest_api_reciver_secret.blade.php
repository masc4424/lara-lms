@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Development</a>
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
    <form id="addRestApiRegisterKey" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="row">
            
            <div class="col-md-12 col-sm-12 mb-3">
              <div class="form-group">
                <label for="app_name" class="form-label">App Name <span class="text-danger">*</span></label>
                <input type="text" id="app_name" name="app_name" class="form-control" placeholder="" required>
              </div>
            </div>

            <div class="col-md-12 col-sm-12 mb-3">
              <div class="form-group">
                <label for="register_key" class="form-label">Register Key</label>
                <input type="text" id="register_key" name="register_key" class="form-control" placeholder="">
              </div>
            </div>

            <div class="col-md-12 col-sm-12 mb-3">
              <div class="form-group">
                <label for="receiver" class="form-label">Receiver</label>
                <select id="receiver" name="receiver" class="form-control">
                  <option value="">-- Select Receiver --</option>
                  <option value="central">Central</option>
                  <option value="others">Others</option>
                </select>
              </div>
            </div>
            
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">Create</button>
        <a href="{{ route('indexreciverlist') }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
      <div id="result"></div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/app_list.js?v=".time())}}'></script>
<script>
    register_rest_api_app_key = "{{ route('restapiregisterReceiverKey') }}"
    receiver_rest_api_key_list_route = "{{ route('restapiindexreciverlist') }}"
</script>
@endsection
