<!-- Layout wrapper -->
<div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu" id="arivooContent" style="opacity:0.9">
  <div class="layout-container">

    <!-- TOP NAVBAR (Logo + Horizontal Menu + Icons ALL IN ONE BAR) -->
    <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
      <div class="container-xxl d-flex align-items-center w-100">

        <!-- Logo -->
        <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4 ms-0 flex-shrink-0">
          <a href="{{ route('admin.index') }}" class="app-brand-link">
            <span class="app-brand-logo demo" style="margin-left: -9px;">
              <img title="{{ $project_title }}" src="@if($client_info->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_info->logomark)) {{url('lms_media/client_logo/'.$client_info->logomark)}}?v={{RELEASE_VERSION}} @else {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} @endif" alt="{{ $project_title }}" style="height:40px; width:auto;"/>
            </span>
            <span class="app-brand-img demo menu-text fw-bold logo-img-container">
              <img title="{{ $project_title }}" src="@if($client_info->logo_2 && file_exists(AWS_PATH.'/client_logo/'.$client_info->logo_2)) {{url('lms_media/client_logo/'.$client_info->logo_2)}}?v={{RELEASE_VERSION}} @else {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} @endif" alt="{{ $project_title }}" />
            </span>
          </a>
          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
            <i class="ti ti-x ti-sm"></i>
          </a>
        </div>

        <!-- Mobile menu toggle -->
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 d-xl-none">
          <a class="nav-item nav-link px-0" href="javascript:void(0)">
            <i class="ti ti-menu-2 ti-sm"></i>
          </a>
        </div>

        <!-- HORIZONTAL MENU INLINE IN NAVBAR -->
        <div id="layout-menu" class="layout-menu-horizontal menu-horizontal menu flex-grow-1 d-none d-xl-flex">
          <div class="container-xxl d-flex h-100">
            @include(theme_admin.'.layouts.sidebar_horizontal', ['customLinkList' => $customLinkList])
          </div>
        </div>
        <!-- /HORIZONTAL MENU -->

        <!-- Right side icons -->
        <ul class="navbar-nav flex-row align-items-center ms-auto flex-shrink-0">

          <!-- Search -->
          <li class="nav-item navbar-search-wrapper mb-0">
            <a class="nav-item nav-link search-toggler header-master-search d-flex align-items-center px-0 me-2" href="javascript:void(0);">
              <i class="ti ti-search ti-md me-1"></i>
              <span class="d-none d-md-inline-block text-muted">Search ...</span>
            </a>
          </li>

          <!-- Role Switcher -->
          @php $roll = getUserRolll(); @endphp
          @if($roll)
          <li class="nav-item dropdown me-1">
            <a class="btn text-primary waves-effect" href="javascript:void(0);" data-bs-toggle="dropdown">
              <p class="fs-tiny mb-1 text-muted">CURRENT ROLE</p>
              {{$lastRoleName}}
              <i class="fas fa-chevron-down" style="margin-left: 5px;"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end roll-nav-dropdown">
              @php $cou = 0; @endphp
              @foreach($roll as $roll_val)
                @php
                  $cou++;
                  $isCurrentRole = $lastRoleName == $roll_val->role_name;
                  $isCurrentAccountStructure = Auth::user()->last_login_auth_struct == $roll_val->academic_struct_id;
                  $isActive = $isCurrentRole && $isCurrentAccountStructure;
                @endphp
                <li>
                  <a class="dropdown-item {{ $isActive ? 'bg-primary text-white' : '' }}" href="{{route('role.updateUserLastlogin',$roll_val->academic_structure_user_role_id)}}">
                    @if($isActive)<i class="fas fa-check text-white"></i>@endif
                    <span class="align-middle">{{$roll_val->role_name}}<br>{{$roll_val->ac_name}}</span>
                  </a>
                </li>
                @if(count($roll) > 1 && $cou < count($roll))
                  <li><div class="dropdown-divider"></div></li>
                @endif
              @endforeach
            </ul>
          </li>
          @endif

          <!-- Help -->
          <li class="nav-item me-1">
            <a class="nav-link" href="{{route('faq.list')}}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Help">
              <i class="ti ti-help ti-md"></i>
            </a>
          </li>

          <!-- Notifications -->
          @php $notifications = notificationTray(); @endphp
          <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-2">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
              <i class="ti ti-bell ti-md"></i>
              <span class="badge bg-danger rounded-pill badge-notifications">{{$notifications['total_new_notification']}}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end py-0">
              <li class="dropdown-menu-header border-bottom">
                <div class="dropdown-header d-flex align-items-center py-3">
                  <i class="ti ti-notification fs-3"></i>&nbsp;
                  <h5 class="text-body mb-0 me-auto">Notification</h5>
                  <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip" data-bs-placement="top" title="New Notification">
                    <span class="badge bg-label-primary fs-6">{{$notifications['total_new_notification']}} New</span>
                  </a>
                </div>
              </li>
              <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush">
                  @if(isset($notifications['new_notification']) && !empty($notifications['new_notification']))
                    @foreach($notifications['new_notification'] as $notification)
                      @php
                        $msg_body = strip_tags($notification->msg_body);
                        if (strlen($msg_body) > 50) { $msg_body = substr($msg_body, 0, 50) . '...'; }
                        $currentDateTime = new DateTime();
                        $previousDateTime = new DateTime($notification->created_at);
                        $interval = $currentDateTime->diff($previousDateTime);
                        $hours = $interval->days * 24 + $interval->h;
                        $minutes = $interval->i;
                        $created_at = $notification->created_at;
                        $now = Carbon::now();
                        $diffInDays = $created_at->diffInDays($now);
                        $diffInWeeks = floor($diffInDays / 7);
                        $diffInMonths = floor($diffInDays / 30);
                        $diffInYears = floor($diffInDays / 365);
                      @endphp
                      <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar">
                              @if($notification->user_img != null && $notification->user_img !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$notification->user_img))
                                <img src='{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$notification->user_img)}}' alt class="h-auto rounded-circle" />
                              @else
                                <img src='{{ Avatar::create($notification->full_name)->toBase64() }}' alt class="rounded-circle" />
                              @endif
                            </div>
                          </div>
                          <a href="{{route('notification.inbox_view', $notification->notification_message_id)}}" class="text-body">
                            <div class="flex-grow-1">
                              <h6 class="mb-1">{{$notification->msg_title}} 🎉</h6>
                              <p class="mb-0">{!! $msg_body !!}</p>
                              @if($diffInDays < 1)
                                <small class="text-muted">
                                  @if($hours > 0){{ $hours }}h @endif
                                  @if($minutes > 0){{$minutes}}m ago @else Just now @endif
                                </small>
                              @elseif($diffInDays >= 1 && $diffInDays <= 7)
                                <small class="text-muted">{{ $diffInDays }} day{{ $diffInDays > 1 ? 's' : '' }}</small>
                              @elseif($diffInWeeks >= 1 && $diffInWeeks <= 4)
                                <small class="text-muted">{{ $diffInWeeks }} week{{ $diffInWeeks > 1 ? 's' : '' }}</small>
                              @elseif($diffInMonths >= 1 && $diffInMonths <= 12)
                                <small class="text-muted">{{ $diffInMonths }} month{{ $diffInMonths > 1 ? 's' : '' }}</small>
                              @else
                                <small class="text-muted">{{ $diffInYears }} year{{ $diffInYears > 1 ? 's' : '' }}</small>
                              @endif
                            </div>
                          </a>
                        </div>
                      </li>
                    @endforeach
                  @endif
                </ul>
              </li>
              <li class="dropdown-menu-footer border-top">
                <a href="{{route('notification.inbox')}}" class="btn btn-primary dropdown-item d-flex justify-content-center text-white p-2 h-px-40 mb-1 align-items-center">
                  View all notifications
                </a>
              </li>
            </ul>
          </li>
          <!-- /Notifications -->

          <!-- User Dropdown -->
          <li class="nav-item navbar-dropdown dropdown-user dropdown">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
              <div class="avatar avatar-online">
                @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.Auth::user()['user_img']))
                  <img src='{{App\Helpers\ImageHelper::file_get_path('profile_img/'.Auth::user()['user_img'])}}' alt class="rounded-circle" />
                @else
                  <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" />
                @endif
              </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="{{route('user.my_profile')}}">
                  <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                      <div class="avatar avatar-online">
                        @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.Auth::user()['user_img']))
                          <img src='{{App\Helpers\ImageHelper::file_get_path('profile_img/'.Auth::user()['user_img'])}}' alt class="rounded-circle" />
                        @else
                          <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" />
                        @endif
                      </div>
                    </div>
                    <div class="flex-grow-1">
                      <span class="fw-medium d-block">{{Auth::User()['full_name']}}</span>
                      <small class="text-muted">{{$lastRoleName}}</small>
                    </div>
                  </div>
                </a>
              </li>
              <li><div class="dropdown-divider"></div></li>
              <li>
                <a class="dropdown-item" href="{{route('user.my_profile')}}">
                  <i class="ti ti-user-check me-2 ti-sm"></i>
                  <span class="align-middle">My Profile</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{route('user.my_security')}}">
                  <i class="ti ti-lock me-2 ti-sm"></i>
                  <span class="align-middle">Security</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{route('faq.list')}}">
                  <i class="ti ti-help me-2"></i>
                  <span class="align-middle">Support & FAQs</span>
                </a>
              </li>
              <li><div class="dropdown-divider"></div></li>
              <li>
                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-h').submit();">
                  <i class="ti ti-logout-2 me-2 ti-sm"></i>
                  <span class="align-middle">Log Out</span>
                </a>
                <form id="logout-form-h" action="{{ route('logout') }}" method="POST">@csrf</form>
              </li>
            </ul>
          </li>
          <!-- /User -->

          <!-- Chat -->
          @if(permissionCheck(['chat_function','All Permission']))
          <li class="nav-item">
            <a target="__blank" class="nav-link" href="{{route('chat')}}">
              <i class="ti ti-messages ti-md"></i>
            </a>
          </li>
          @endif

          <!-- Term Selector -->
          @if(permissionCheck(['pi_square_client_dashboard','All Permission']))
          <li class="nav-item dropdown-calendar dropdown me-1">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
              <i class="ti ti-calendar rounded-circle ti-md"></i>
            </a>
            @php
              $terms = termTray();
              $selectedTermId = $selected_term_id ?? request()->get('term_id') ?? ($terms->first()->term_id ?? null);
            @endphp
            <ul class="dropdown-menu dropdown-menu-end">
              @foreach($terms as $term)
                <li>
                  <a class="dropdown-item term-selector {{ $selectedTermId == $term->term_id ? 'active' : '' }}"
                    href="javascript:void(0);"
                    data-term-id="{{ $term->term_id }}">
                    <span class="align-middle">{{ $term->term_name }}</span>
                    @if($selectedTermId == $term->term_id)
                      <i class="ti ti-check ms-2"></i>
                    @endif
                  </a>
                </li>
              @endforeach
            </ul>
          </li>
          @endif
          <!-- /Term Selector -->

        </ul>
        <!-- /Right side icons -->

      </div>
    </nav>
    <!-- /TOP NAVBAR -->

    <!-- Layout Page -->
    <div class="layout-page">
      <div class="content-wrapper">

        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

          @if(View::hasSection('title'))
          <nav aria-label="breadcrumb" class="dashboard-hide">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
              @if(View::hasSection('parent_title'))
                <li class="breadcrumb-item">
                  <a href="@yield('parent_url')" class="text-black">@yield('parent_title')</a>
                </li>
              @elseif(View::hasSection('breadcrumbs'))
                @yield('breadcrumbs')
              @endif
              <li class="breadcrumb-item active">@yield('title')</li>
            </ol>
          </nav>
          @endif

          @yield('body')

          <!-- Common Modal -->
          <div class="modal fade" id="backDropModal" data-id="commonModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <form class="modal-content" id="validation-form" method="post" action="" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-header justify-content-center">
                  <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer justify-content-center">
                  <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                  <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">{{ __('adminstaticword.cancel') }}</button>
                </div>
              </form>
            </div>
          </div>

          <!-- Import Modal -->
          <div class="modal fade" data-id="importModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <form class="modal-content" id="validation-import-form" method="post" action="" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-header justify-content-center">
                  <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer justify-content-center">
                  <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                  <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">{{ __('adminstaticword.cancel') }}</button>
                </div>
              </form>
            </div>
          </div>

          <!-- Export Modal -->
          <div class="modal fade" data-id="exportModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <form class="modal-content" id="export-form" method="post" action="" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-header justify-content-center">
                  <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer justify-content-center">
                  <button type="submit" class="btn btn-primary waves-effect waves-light">Download Now</button>
                  <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">{{ __('adminstaticword.cancel') }}</button>
                </div>
              </form>
            </div>
          </div>

          <!-- First Login Modal -->
          <div class="modal fade" data-id="firstLoginModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header justify-content-center">
                  <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer justify-content-center">
                  <a href="{{route('user.switchRoleAccount')}}" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.okay') }}</a>
                  <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">{{ __('adminstaticword.close') }}</button>
                </div>
              </div>
            </div>
          </div>

          <!-- Discard Modal -->
          <div class="modal fade" data-id="discardModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header justify-content-center">
                  <h5 class="modal-title text-center" id="discardModalTitle"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer justify-content-center">
                  <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                  <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">{{ __('adminstaticword.cancel') }}</button>
                </div>
              </div>
            </div>
          </div>

          <!-- Req/Res Modal -->
          <div class="modal fade" data-id="reqresModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <form class="modal-content">
                {{ csrf_field() }}
                <div class="modal-header justify-content-center">
                  <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
              </form>
            </div>
          </div>

          <!-- Approve Modal -->
          <div class="modal fade" data-id="appoveModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <form class="modal-content" id="validation-form" method="post" action="" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-header justify-content-center">
                  <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer justify-content-center">
                  <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                  <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">{{ __('adminstaticword.cancel') }}</button>
                </div>
              </form>
            </div>
          </div>

          <!-- Side Modal -->
          <div class="offcanvas offcanvas-end side_modal w-50" data-id="common_sideModal" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
            <div class="side_modal_body" style="max-height: 100vh; overflow-y: auto;"></div>
          </div>

        </div>
        <!-- /Content -->

        <!-- Footer -->
        <footer class="content-footer footer bg-footer-theme">
          <div class="container-xxl">
            <div class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
              <div>{{$cpy_txt}}</div>
              @php $footerLogoPath = public_path('images/logo/' . $gsetting->footer_logo_inside_login); @endphp
              @if(file_exists($footerLogoPath) && !empty($gsetting->footer_logo_inside_login) && $gsetting->is_footer_logo_inside == 'y')
                <div class="d-none d-lg-inline-block app-brand-img footer">
                  <a href="https://arivoo.in/" target="__blank">
                    <img title="{{ $project_title }}" src="{{ url('images/logo/'.$gsetting->footer_logo_inside_login) }}" alt="{{ $project_title }}" />
                  </a>
                </div>
              @endif
            </div>
          </div>
        </footer>
        <!-- /Footer -->

        <div class="content-backdrop fade"></div>
      </div>
    </div>
    <!-- /Layout Page -->

  </div>
</div>

<!-- Mobile Search -->
<div class="navbar-search-wrapper search-input-wrapper d-none">
  <input type="text" class="form-control search-input container-xxl border-0" placeholder="Search..." aria-label="Search..." />
  <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
</div>

<!-- Overlay for mobile -->
<div class="layout-overlay layout-menu-toggle"></div>
<div class="drag-target"></div>
<div id="hidden-print-div"></div>