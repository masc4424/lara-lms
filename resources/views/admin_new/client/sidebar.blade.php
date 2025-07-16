
<style type="text/css">
.menu-item-client{
  margin-right: 0px !important; 
  padding-right: 0px !important; 
  width: 38px !important;
  justify-content: center !important;
  --bs-nav-link-padding-x: 1.1rem;
}
</style>
<div class="col-md-3">
  <ul class="nav nav-pills me-4" role="tablist">
        
    <li class="nav-item mb-1">     
      <a class="py-1 d-flex align-items-cente" href="{{Route('client.edit',$client_per_info->client_id)}}" {{--  role="presentation"  role="tab" data-bs-toggle="tab" data-header="Client_information" data-bs-target="#Client_information" aria-controls="Client_information" aria-selected="true" --}} >
        <div class="avatar menu-item-client nav-link {{$active_tab == 1 ? 'active' : ''}} " ><i class="ti ti-info-circle me-3  "></i> </div>
        <div class="ms-2"><span class="align-middle text-dark">{{ __('adminstaticword.client_information')}}<br><small class="text-muted">Step 1</small></span> </div>
      </a>  
    </li>
    <li class="nav-item mb-1" role="presentation">     
      <a class="py-1 d-flex align-items-cente" href="{{Route('client.user',$client_per_info->client_id)}}" {{-- role="tab" data-bs-toggle="tab" data-header="Access_Credentials" data-bs-target="#Access_Credentials" aria-controls="Access_Credentials" tabindex="-1" --}}>
        <div class="avatar menu-item-client nav-link {{$active_tab == 2 ? 'active' : ''}} " ><i class="ti ti-user me-3 "></i> </div>
        <div class="ms-2"><span class="align-middle text-dark">{{__('adminstaticword.Access_Credentials')}}<br><small class="text-muted">Step 2</small></span></div>
      </a>   
    </li>
    <li class="nav-item mb-1" role="presentation">     
      <a class="py-1 d-flex align-items-cente" href="{{Route('client.package',$client_per_info->client_id)}}" {{-- role="tab" data-bs-toggle="tab" data-header="Client_Permissions" data-bs-target="#Client_Permissions" aria-controls="Client_Permissions" tabindex="-1" --}}>
        <div class="avatar menu-item-client nav-link {{$active_tab == 3 ? 'active' : ''}} " ><i class="ti ti-click me-3  "></i> </div>
        <div class="ms-2"><span class="align-middle text-dark">{{__('adminstaticword.client_package')}}<br><small class="text-muted">Step 3</small></span></div>
      </a>   
    </li>
    <li class="nav-item mb-1" role="presentation">     
      <a class="py-1 d-flex align-items-cente" href="{{Route('client.settings_variable',$client_per_info->client_id)}}" {{-- role="tab" data-bs-toggle="tab" data-header="Settings_Variable" data-bs-target="#Settings_Variable" aria-controls="Settings_Variable" tabindex="-1" --}}>
        <div class="avatar menu-item-client nav-link {{$active_tab == 5 ? 'active' : ''}} " ><i class="ti ti-settings me-3 "></i> </div>
        <div class="ms-2"><span class="align-middle text-dark">Settings Variable<br><small class="text-muted">Step 4</small></span></div>
      </a>   
    </li>
    <li class="nav-item mb-1" role="presentation">     
      <a class="py-1 d-flex align-items-cente" href="{{Route('client.view',$client_per_info->client_id)}}" {{-- role="tab" data-bs-toggle="tab" data-header="View_Summary" data-bs-target="#View_Summary" aria-controls="View_Summary" tabindex="-1" --}}>
        <div class="avatar menu-item-client nav-link {{$active_tab == 4 ? 'active' : ''}} " ><i class="ti ti-list-details me-3 "></i> </div>
        <div class="ms-2"><span class="align-middle text-dark">View Summary<br><small class="text-muted">Final Step</small></span></div>
      </a>   
    </li>
    

  </ul>
</div>