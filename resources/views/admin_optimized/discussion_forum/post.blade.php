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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@endsection

@section('body')
@if(Session::has('success') || Session::has('error'))
    <div class="alert {{ Session::has('success') ? 'alert-success' : 'alert-danger' }} alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="fa {{ Session::has('success') ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }} me-2"></i>
        <div>{{ Session::get('success') ?? Session::get('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @php Session::forget('success'); Session::forget('error'); @endphp
@endif

<!-- Discussion Header -->
<div class="bg-secondary text-white text-center p-3">
    <span class="badge bg-light text-dark">General</span>
    <h3 class="m-0">rty</h3>
</div>

<!-- Discussion Content -->
<div class="container mt-3">
    <div class="row">
        <div class="col-md-8">
            <!-- Discussion Post -->
            @php
            for($i=0;$i<5;$i++)
            {


                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <!-- Post Content -->
                            <div class="d-flex">
                                <!-- Avatar -->
                                <div class="avatar-wrapper">
                                    <div class="avatar me-2">
                                        <span class="avatar-initial rounded-circle bg-label-success">M</span>
                                    </div>
                                </div>
                                <div>
                                    <strong class="text-dark">moupriya {{$i}}</strong> 
                                    <small class="text-muted">6 minutes ago</small>
                                    <p class="mt-2">poiu</p>
                                </div>
                            </div>
                            <!-- Reply, Like & Three-Dot Dropdown (Aligned Right) -->
                            <div class="d-flex align-items-center">
                               <a href="javascript:void(0);" id="replyPersonal" class="text-primary me-3">Reply</a>

                                <!-- <a href="#" class="text-primary me-3">Reply</a> -->
                                <a href="#" class="text-secondary me-3"><i class="fa fa-thumbs-up"></i> Like</a>
                                <!-- Three-dot Dropdown -->
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="postOptions" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="postOptions">
                                        <li><a class="dropdown-item" href="#"><i class="fa fa-pencil-alt"></i> Edit</a></li>
                                        <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                         <!-- Reply Box -->
                        <div class="personal-reply-box"></div>
                    </div>
                </div>

            }

            @endphp
           

            <!-- Reply Box -->
            <div class="reply-box"></div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <!-- Reply Button with Dropdown -->
                    <div class="btn-group mb-2">
                        <!-- <button type="button" class="btn btn-primary" style="width:172px">Reply</button> -->
                        <a href="javascript:void(0);" id="replyButton" class="btn btn-primary" style="width:172px">Reply</a>
                        <button class="btn btn-primary dropdown-toggle-split ms-1" type="button" id="sidebarReplyDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-caret-down"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fa fa-pencil-alt"></i> Rename</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa fa-tags"></i> Edit Tags</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa fa-thumbtack"></i> Sticky</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa fa-lock"></i> Lock</a></li>
                            <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                        </ul>
                    </div>

                    <!-- Follow Button with Dropdown -->
                    <div class="btn-group mb-2">
                        <button type="button" class="btn btn-outline-secondary" style="width:172px">
                            <i class="fa fa-star"></i> Follow
                        </button>
                        <button class="btn btn-outline-secondary dropdown-toggle-split ms-1" type="button" id="sidebarFollowDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-caret-down"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fa fa-check"></i> Not Following</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa fa-star"></i> Following</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa fa-eye-slash"></i> Ignoring</a></li>
                        </ul>
                    </div>

                    <hr>
                    <p class="text-muted"><strong>📌 Original Post</strong></p>
                    <p>1 of 2 posts <br> <small class="text-muted">February 2025</small></p>
                </div>
            </div>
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
  <script src='{{asset(theme."assets/page/discussion_post.js?v=".RELEASE_VERSION)}}'></script>


<script>
    var replyRoute = "{{ route('discussion_forum.reply') }}";
</script>


@endsection
