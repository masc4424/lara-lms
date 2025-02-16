@extends(theme_admin.'/discussion_forum.forum_master')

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
  <div class="col-12 d-flex justify-content-between align-items-center">
    <h5 class="card-header">Discussion Forum</h5>
  </div>
</div>

<div class="tab-content bg-transparent shadow-none py-0">
  <div class="nav-align-left mb-4 d-flex">
    <ul class="nav nav-pills" role="tablist" style="border: none;">
        @if(permissionCheck(['discussion_create','All Permission']))
            <a href="{{ route('discussion_forum.index', ['tab' => 'tab1']) }}" class="btn btn-primary">
            Start a Discussion
            </a>
        @endif
        <li class="nav-item" role="presentation">
            <a href="{{ route('discussion_forum.index', ['tab' => 'tab2']) }}" 
               class="nav-link {{ $activeTab == 'tab2' ? 'text-primary fw-bold' : 'text-dark' }}" 
               style="background: none; border: none;">
                All Discussions
            </a>
        </li>
    </ul>

    <div class="col-10 tab-content-area bg-transparent shadow-none py-0 ms-3">
        @if($activeTab == 'tab1')
            <div class="card" id="tab1Content">
                <div class="card-body">
                    <form action="{{ route('discussion_forum.create') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Title</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Discussion Title" required>                            
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="detail">Description</label>
                            <textarea class="form-control" id="discussiondtl" name="description" rows="3" placeholder="Write a Post..." required></textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Post Discussion</button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="card" id="tab2Content">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="latestDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                Latest
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="latestDropdown">
                                <li><a class="dropdown-item active" href="#">Latest</a></li>
                                <li><a class="dropdown-item" href="#">Top</a></li>
                                <li><a class="dropdown-item" href="#">Newest</a></li>
                                <li><a class="dropdown-item" href="#">Oldest</a></li>
                            </ul>
                        </div>

                        <div>
                            <button class="btn btn-light me-2"><i class="fa fa-sync"></i></button>
                            <button class="btn btn-light"><i class="fa fa-check"></i></button>
                        </div>
                    </div>

                    <ul class="discussion-list list-unstyled mt-3">
                        @foreach($discussions as $discussion)
                            <li class="discussion-item p-3 rounded mb-3">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar mb-5 me-2">
                                            <span class="avatar-initial rounded-circle bg-label-success">M</span>
                                        </div>
                                        <div class=col-10>
                                            <a href="{{ route('discussion_forum.post_comment', ['id' => $discussion->forum_post_id]) }}" class="text-primary fw-bold">
                                                {{ $discussion->name }}
                                            </a>
                                            <div class="discussion-content{{ !str_contains($discussion->description, '<img') ? ' mb-0' : '' }}">
                                                {!! preg_replace('/<img(.*?)>/', '<img class="img-fluid w-100 rounded d-block mx-auto mt-2" $1>', $discussion->description) !!}
                                            </div>

                                            <p class="small text-muted{{ !str_contains($discussion->description, '<img') ? ' mt-1' : '' }}">Started by {{ $discussion->created_by_name ?? 'Unknown' }} {{ $discussion->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center col-2">
                                        <a href="javascript:void(0);" class="text-primary me-3 like-btn" data-forum-id="{{ $discussion->forum_post_id }}">
                                            <i class="fa fa-thumbs-up"></i> Like <span id="like-count-{{ $discussion->forum_post_id }}">{{ $discussion->total_like }}</span>
                                        </a>
                                        <span><i class="fa fa-comment"></i> <span>{{ $discussion->total_command }}</span></span>
                                        <span class="dropdown ms-4">
                                        <span id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </span>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-star"></i> Follow</a></li>
                                            @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_edit','All Permission']))
                                                <li><a class="dropdown-item btn btn-primary waves-effect waves-light form-open" href="javascript:void(0);" data-action="{{route('discussion_forum.edit', $discussion->forum_post_id)}}" data-title="Edit Discussion"><i class="fa fa-pencil"></i> Edit</a></li>
                                            @endif
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-thumbtack"></i> Sticky</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-lock"></i> Lock</a></li>
                                            @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_delete','All Permission']))
                                                <li>
                                                    <form class="form-delete" id="form_delete_{{ $discussion->forum_post_id }}" 
                                                        data-title="{{ $discussion->name }}" 
                                                        action="{{ route('discussion_forum.delete', $discussion->forum_post_id) }}" 
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE') 
                                                        <input type="hidden" name="forum_post_id" value="{{ $discussion->forum_post_id }}">
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fa fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                        </ul>
                                    </span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
  </div>
</div>

@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/discussion_forum.js?v=".RELEASE_VERSION)}}'></script>
  <script>
        var likeRoute = "{{ route('discussion_forum.like') }}";
        var deleteRoute = "{{ route('discussion_forum.delete') }}";
   </script>
@endsection

