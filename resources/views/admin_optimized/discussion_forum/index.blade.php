@extends(theme_admin.'/layouts.master')

@section('title', 'Discussion Forum')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Forum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('discussion_forum.index')}}">Discussion</a>
</li>
@endsection

@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
@endsection

@section('body')
@if(Session::has('success') || Session::has('error'))
    @if(Session::has('success'))
        <div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-success me-2">
                <i class="ti ti-check ti-sm"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @else
        <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-danger me-2">
                <i class="fa-solid fa-xmark"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @php Session::forget('success'); Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">
        Discussion Forum
      </h5>
    </div>
  </div>
</div>

<div class="tab-content bg-transparent shadow-none py-0">
  <div class="nav-align-left mb-4">
    <ul class="nav nav-pills me-2" role="tablist" style="width:20%">
        <li class="nav-item" role="presentation">
            <a href="{{ route('discussion_forum.index', ['tab' => 'tab2']) }}" class="nav-link {{ $activeTab == 'tab2' ? 'active' : '' }}">
                All Discussions
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('discussion_forum.index', ['tab' => 'tab1']) }}" class="nav-link {{ $activeTab == 'tab1' ? 'active' : '' }}">
                Start a Discussion
            </a>
        </li>
       
        <!-- <li class="nav-item" role="presentation">
            <a href="{{ route('discussion_forum.index', ['tab' => 'tab3']) }}" class="nav-link {{ $activeTab == 'tab3' ? 'active' : '' }}">
                Following
            </a>
        </li> -->
    </ul>

    <div class="tab-content-area bg-transparent shadow-none py-0" style="width:80%">
        @if($activeTab == 'tab1')
            <!-- Start a Discussion -->
            <div class="card" id="tab1Content">
                <div class="card-body">
                    <!-- Button and Input Field -->
                    <div class="row mb-3">
                        <!-- <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open col-3 me-2" data-action="{{route('discussion_forum.create')}}" data-title="">
                        choose tag
                        </a> -->
                        <input type="text" class="form-control col-3" placeholder="Discussion Title">
                    </div>

                    <div class="d-flex justify-content-start align-items-center user-name">
                        <div class="avatar-wrapper mb-lg-auto">
                            <div class="avatar me-2">
                                <span class="avatar-initial rounded-circle bg-label-success">M</span>
                            </div>
                        </div>
                        <div class="d-flex flex-column w-100">
                            <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
                            <textarea class="form-control" id="discussiondtl" rows="3" placeholder="Write a Post..."></textarea>
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end">
                        <button class="btn btn-primary" onclick="window.location='{{ route('discussion_forum.post') }}'">
                            Post Discussion
                        </button>
                    </div>
                </div>
            </div>

        @else
            <!-- All Discussions (Default View) -->
            <div class="card" id="tab2Content">
                <div class="card-body">
                    <!-- Header with Dropdown and Icons -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <!-- Latest Dropdown -->
                            <div class="dropdown me-2">
                                <button class="btn btn-light dropdown-toggle" type="button" id="latestDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Latest
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="latestDropdown">
                                    <li><a class="dropdown-item active" href="#">Latest</a></li>
                                    <li><a class="dropdown-item" href="#">Top</a></li>
                                    <li><a class="dropdown-item" href="#">Newest</a></li>
                                    <li><a class="dropdown-item" href="#">Oldest</a></li>
                                </ul>
                            </div>
                            <!-- Icons -->
                            <button class="btn btn-light me-2" style="margin-left: 560px;"><i class="fa fa-sync"></i></button>
                            <button class="btn btn-light"><i class="fa fa-check"></i></button>
                        </div>
                    </div>

                    <ul class="discussion-list list-unstyled mt-3">
                        <li class="discussion-item">
                            <!-- Your existing discussion items here -->
                            <div class="d-flex justify-content-start align-items-center user-name">
                                <div class="avatar-wrapper">
                                    <div class="avatar me-2">
                                        <span class="avatar-initial rounded-circle bg-label-success">M</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="emp_name text-truncate">Discussion 1</span>
                                    <p class="discussion-meta">moupriya started 33 minutes ago</p>
                                </div>
                                <div class="d-flex ms-auto">
                                    <span class="discussion-category">General</span>
                                    <span class="ms-2"><i class="fa fa-comment"></i> 0</span>
                                    <!-- Dropdown Menu -->
                                    <span class="dropdown ms-4">
                                        <span id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </span>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-star"></i> Follow</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-pencil"></i> Rename</a></li>
                                            <!-- <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open col-3 me-2" data-action="{{route('discussion_forum.create')}}" data-title="">
                        choose tag
                        </a> -->
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-tags"></i> Edit Tags</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-thumbtack"></i> Sticky</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-lock"></i> Lock</a></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </li>
                        <li class="discussion-item">
                            <!-- Your existing discussion items here -->
                            <div class="d-flex justify-content-start align-items-center user-name">
                                <div class="avatar-wrapper">
                                    <div class="avatar me-2">
                                        <span class="avatar-initial rounded-circle bg-label-success">A</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="emp_name text-truncate">Discussion 2</span>
                                    <p class="discussion-meta">moupriya started 53 minutes ago</p>
                                </div>
                                <div class="d-flex ms-auto">
                                    <span class="discussion-category">General</span>
                                    <span class="ms-2"><i class="fa fa-comment"></i> 3</span>
                                    <!-- Dropdown Menu -->
                                    <span class="dropdown ms-4">
                                        <span id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </span>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-star"></i> Follow</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-pencil"></i> Rename</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-tags"></i> Edit Tags</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-thumbtack"></i> Sticky</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-lock"></i> Lock</a></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </li>
                        <li class="discussion-item">
                            <!-- Your existing discussion items here -->
                            <div class="d-flex justify-content-start align-items-center user-name">
                                <div class="avatar-wrapper">
                                    <div class="avatar me-2">
                                        <span class="avatar-initial rounded-circle bg-label-success">D</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="emp_name text-truncate">Discussion 3</span>
                                    <p class="discussion-meta">moupriya started 13 minutes ago</p>
                                </div>
                                <div class="d-flex ms-auto">
                                    <span class="discussion-category">General</span>
                                    <span class="ms-2"><i class="fa fa-comment"></i> 5</span>
                                    <!-- Dropdown Menu -->
                                    <span class="dropdown ms-4">
                                        <span id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </span>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-star"></i> Follow</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-pencil"></i> Rename</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-tags"></i> Edit Tags</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-thumbtack"></i> Sticky</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-lock"></i> Lock</a></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </li>
                        <!-- Add more discussion items as needed -->
                    </ul>
                </div>
            </div>
        @endif

    <!-- Following -->
    <!-- @if($activeTab == 'tab3')
        <div class="card" id="tab3Content">
            <div class="card-body">
                <h5 class="card-header">FAQ</h5>
                <p class="text-muted">Find answers to frequently asked questions.</p>
            </div>
        </div>
    @endif -->
    </div>
    </div> 
</div>
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
@endsection

@section('scripts')
  <script src='{{asset(theme."assets/page/discussion_forum.js?v=".RELEASE_VERSION)}}'></script>
@endsection
