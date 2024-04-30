@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.create').' '.__('adminstaticword.Client'))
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


<div class="row">
  <div class="nav-align-left mb-4">
    
    @include('admin_new.client.sidebar')
    
    <div class="bg-transparent shadow-none py-0 col-md-9">   
      <div class="card mb-4"> 
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif               
        <div class="card-body">  
          <div class="row g-4">
            <form id="msform" action="{{Route('client.accessPermission',$client_per_info->client_id)}}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}
              <input type="hidden" name="role_id" id="role_id" value="{{$getUperInfo->role}}">
              <div class="accordion" id="accordionWithIcon">
                @foreach($package_model as $key => $value)
                <div class="card accordion-item {{($key==0) ? 'active' : ''}}">
                  <h2 class="accordion-header d-flex align-items-center">
                    <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-{{$key}}" aria-expanded="true">
                      <i class="ti ti-star ti-xs me-2"></i>
                      {{$value->name}}
                    </button>
                  </h2>
                  @php
                  if(Auth::user()->client_id ==1) {
                    $parent_label = GetPermissionLabeHelperl::paprentLabel($value->module_id,$client_per_info->client_id);
                  } else {
                    $parent_label = GetPermissionLabeHelperl::paprentLabelRole($value->module_id,Auth::user()->role,$getUperInfo->role);
                  }
                  @endphp
                  <div id="accordionWithIcon-{{$key}}" class="accordion-collapse collapse show" style="">
                    <div class="accordion-body">
                      <div class="table-basic">
                        <table class="table table-flush-spacing">
                          <tbody>
                            <tr>
                              <td class="text-nowrap fw-medium">
                                <div class="form-check">
                                  <input class="form-check-input selectAll" type="checkbox" id="selectAll_{{$key}}" data-id="{{$key}}">
                                  <label class="form-check-label" for="selectAll_{{$key}}"> All Access </label>
                                  <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Allows a full access" data-bs-original-title="Allows a full access of {{$value->name}}"></i>
                                </div>
                              </td>
                              <td>
                              </td>
                            </tr>
                            @foreach($parent_label as $parent_label_key => $parent_label_value)
                            @php
                            if(Auth::user()->client_id ==1) {
                              $permission_info = GetPermissionLabeHelperl::childLable($parent_label_value->id,$client_per_info->client_id);
                            } else {
                              $permission_info = GetPermissionLabeHelperl::childLableRole($parent_label_value->id,Auth::user()->role,$getUperInfo->role);
                            }
                            @endphp
                            <tr>
                              <td class="text-nowrap fw-medium align-text-top">
                                <div class="form-check form-check-inline mb-3">
                                  <input class="form-check-input selectModule" type="checkbox" id="permission_{{$parent_label_value->id}}" value="1">
                                  <label class="form-check-label" for="permission_{{$parent_label_value->id}}">{{$parent_label_value->label_name}}</label>
                                </div>
                              </td>
                              <td>
                                <div class="permission-checkbox" id="permission-form-{{$parent_label_value->id}}">
                                  @foreach($permission_info as $permission_info_key=>$permission_info_value)
                                  <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input selectPermission" type="checkbox" id="permission_{{$permission_info_value->id}}" name="permission[{{$permission_info_value->id}}]" value="{{$permission_info_value->id}}" {{$permission_info_value->permission_id ? 'checked' : ''}}>
                                    <label class="form-check-label" for="permission_{{$permission_info_value->id}}"> {{$permission_info_value->label_name}} </label>
                                  </div>
                                  @endforeach
                                </div>
                              </td>
                            </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>





              <div id="accordionPayment" class="accordion">
                @foreach($package_model as $key=>$value)
                  <div class="card accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" aria-expanded="true" data-bs-target="#accordionPayment-{{$key}}" aria-controls="accordionPayment-{{$key}}">{{$value->name}}</button>
                    </h2>
                    <div id="accordionPayment-{{$key}}" class="accordion-collapse collapse show">
                      <div class="accordion-body">
                        <div class="box-body">
                          @php
                          if(Auth::user()->client_id ==1)
                          {
                            $parent_label = GetPermissionLabeHelperl::paprentLabel($value->module_id,$client_per_info->client_id);
                          }
                          else
                          {
                            $parent_label = GetPermissionLabeHelperl::paprentLabelRole($value->module_id,Auth::user()->role,$getUperInfo->role);
                          }
                          @endphp
                          @foreach($parent_label as $parent_label_key=>$parent_label_value)
                          @php
                          if(Auth::user()->client_id ==1)
                          {
                          $permission_info = GetPermissionLabeHelperl::childLable($parent_label_value->id,$client_per_info->client_id);
                          }
                          else
                          {
                            $permission_info = GetPermissionLabeHelperl::childLableRole($parent_label_value->id,Auth::user()->role,$getUperInfo->role);
                          }
                          @endphp
                          <div class="border rounded p-4 mb-3 pb-3">
                            <div class="row">
                              <div class="col-sm-12">
                                <!-- radio -->
                                <div class="form-group mb-3">
                                  <label class="text-uppercase" for="exampleInputDetails">
                                    {{$parent_label_value->label_name}}
                                  </label>
                                </div>
                              </div>
                              <div class="col-sm-4 mb-3">
                                <label class="sub-label permission-box" style="display: inline-block;">
                                  <div class="form-group">
                                    <input type="checkbox" name="permission[{{$parent_label_value->id}}]" class="minimal permission form-check-input checkAll" value="{{$parent_label_value->id}}" {{$parent_label_value->permission_id ? 'checked' : ''}}> <span class="ml-5">All Access</span>
                                  </div>
                                </label>
                              </div>
                              <hr>
                              @foreach($permission_info as $permission_info_key=>$permission_info_value)
                              <div class="col-sm-4 mb-3">
                                <label class="sub-label permission-box" style="display: inline-block;">
                                  <div class="form-group">
                                    <input type="checkbox" name="permission[{{$permission_info_value->id}}]" class="minimal permission form-check-input checkPem_{{$parent_label_value->id}}" value="{{$permission_info_value->id}}" {{$permission_info_value->permission_id ? 'checked' : ''}}> <span class="ml-5">{{$permission_info_value->label_name}}</span>
                                  </div>
                                </label>
                              </div>
                              @endforeach
                            </div>
                          </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
              <div class="d-flex justify-content-between gap-3">
              <button type="reset" class="btn btn-primary text-left reset" data-url="{{ route('client.package',$client_per_info->client_id) }}">
              <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
              </button>
              <button type="submit" class="btn btn-primary btn-question-action" name="submit" value="submit">
                {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
              </button>
              </div>

            </form>
          </div>
        </div>                 
      </div>        
      
      
    </div>

   
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
@endsection