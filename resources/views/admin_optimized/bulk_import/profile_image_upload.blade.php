@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.BulkAction'))
@section('body')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css")}}' />
<style type="">
  a.disablehref {
    color: inherit;
}
</style>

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

@if(Session::has('error'))
<div class="alert alert-warning alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-warning me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Profile Image</h5>


      <div class="dropdown">Show 
                        <button
                          type="button"
                          class="btn dropdown-toggle px-0 me-3 border pl-1 pe-2"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          {{$upload_row_count}}
                        </button>entries
                        <ul class="dropdown-menu dropdown-menu-end">
                          <li>
                            <a href="{{ route('bulkimport.profileImageUpload',10) }}" class="dropdown-item d-flex align-items-center {{ $upload_row_count == 10 ? 'active' : '' }}">10</a>
                          </li>
                          <li>
                            <a href="{{ route('bulkimport.profileImageUpload',20) }}" class="dropdown-item d-flex align-items-center {{ $upload_row_count == 20 ? 'active' : '' }}">20</a>
                          </li>
                          <li>
                            <a href="{{ route('bulkimport.profileImageUpload',50) }}" class="dropdown-item d-flex align-items-center {{ $upload_row_count == 50 ? 'active' : '' }}"
                              >50</a
                            >
                          </li>
                          <li>
                            <a href="{{ route('bulkimport.profileImageUpload',100) }}" class="dropdown-item d-flex align-items-center {{ $upload_row_count == 100 ? 'active' : '' }}"
                              >100</a>
                          </li>                          
                        </ul>
                      </div>
    </div>
  </div>
</div>
<form action="{{ route('bulkimport.profileImageUpload') }}" method="POST" id="" enctype="multipart/form-data">
    {{ csrf_field() }}
<div class="card">
  <div class="card-datatable table-responsive mb-4" data-ajax-url="{{route('academic_structure.group.index')}}" data-page="{{__('adminstaticword.BulkAction')}}">
    <table class="dt-row-grouping table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.ID') }}</th>
          <th>{{ __('adminstaticword.Profile') }} {{ __('adminstaticword.Image') }}</th>
        </tr>
      </thead>
      <tbody>
      @if(isset($upload_row_count))
        @for($i = 0; $i < $upload_row_count; $i++)
        <tr>
          <td>
            {{$i+1}}
          </td>
          <td>
            <input type="text" name="user[{{$i}}]['id']" class="form-control w-50">
          </td>
          <td>
            <input type="file" name="user[{{$i}}]['profile_image']" class="form-control w-60">
          </td>         
        </tr>
        @endfor
      @endif
      </tbody>
    </table>
  </div>
</div>
<div class="col-12">
             
          <div class="demo-inline-spacing"> 
          <button name="submit" value="submit" type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end" id="submit"> {{ __('adminstaticword.Upload') }}</button>&nbsp;

            
          </div>
</div>
</form>
@endsection

@section('scripts')

@endsection
