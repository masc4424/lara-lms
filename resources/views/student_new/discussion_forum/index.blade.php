@extends(view_student.'/layouts.master')

@section('title', 'Discussion Forum')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Forum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('student.discussion_forum.index')}}">Discussion</a>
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

<!-- <div class="row">
  <div class="col-12 d-flex justify-content-between align-items-center">
    <h5 class="card-header">Discussion Forum</h5>
  </div>
</div> -->

@if($discussions->isEmpty())
    <div class="card text-center">
        <div class="card-body d-flex flex-column align-items-center justify-content-center mb-4">
            <h5>No {{ __('adminstaticword.Discussions') }} found.</h5>
            <img src="{{ asset('images/default/Group.svg') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
            <p class="mt-2 mb-4">You can initiate a discussion for any of the following -</p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/default/fi_1271773.svg') }}" alt="Q&A" class="me-1">
                    <small>Q&A sessions</small>
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/default/question-2 1.svg') }}" alt="Q&A" class="me-1">
                    Feedback & Suggestions
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/default/fi_8916410.svg') }}" alt="Q&A" class="me-1">
                    Institute Updates
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/default/fi_18739995.svg') }}" alt="Q&A" class="me-1">
                    Peer Collaboration
                </span>
            </div>
            
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/default/fi_10433945.svg') }}" alt="Q&A" class="me-1">
                    Challenges & Activities
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/default/Layer 2.svg') }}" alt="Q&A" class="me-1">
                    Or Anything Else
                </span>
            </div>
        
            <a href="{{ route('student.discussion_forum.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Discussion
            </a>
        </div>
    </div>
@else
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Explore Discussions</h5>
        <a href="{{ route('student.discussion_forum.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Discussion</a>
    </div>
    @foreach($discussions as $discussion)
        <div class="card shadow-sm w-75 mb-3">
            <div class="card-body">
                <h5 class="card-title mb-1">{{ $discussion->name }}</h5>

            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
              
                @if(!empty($discussion->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$discussion->user_img))
                    <img src="{{AWS_PATH_SHOW}}/profile_img/{{$discussion->user_img}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar">
                @else
                    {!! default_user_profile_image($discussion->created_by_name[0],'avatar me-2 rounded-circle','uploadedAvatar') !!}
                @endif
                <div class = "d-block">
                    <p4 class = "d-block"><small class="text-muted">STARTED BY</small></p4>
                    <small> {{ $discussion->created_by_name ?? 'Unknown' }} {{ $discussion->created_at->diffForHumans() }}</small>
                </div>
                </div>
            </div>

            <div class="mt-3 bg-secondary rounded" style="height: 200px;"></div>

            <p class="card-text mt-3">
                {{ $discussion->description }}
            </p>

            <!-- <small class="text-muted">Moupriya Das & 999 others</small> -->
            <div class="d-flex align-items-center">
                @if($discussion->totalLikes > 0)
                    @if(!empty($discussion->likerImage) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$discussion->likerImage))
                        <img src="{{AWS_PATH_SHOW}}/profile_img/{{$discussion->likerImage}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar">
                    @else
                        {!! default_user_profile_image($discussion->likerName[0],'avatar me-2 rounded-circle','uploadedAvatar') !!}
                    @endif
                @endif
                <small class="text-body liked-users-{{ $discussion->forum_post_id }}">
                    {{ $discussion->likedUsersText }}
                </small>
            </div>


            <hr />

            <div class="d-flex gap-4 align-items-center">
                <a href="javascript:void(0);" class="text-secondary me-3 like-btn" data-forum-id="{{ $discussion->forum_post_id }}">
                    Follow
                </a>
                <a href="javascript:void(0);" class="text-secondary me-3 like-btn" data-forum-id="{{ $discussion->forum_post_id }}">
                    <i class="fa fa-thumbs-up"></i>
                </a>
                <span>{{ $discussion->total_command }} <small>Comments</small></span>
            </div>
            <div class="mt-3">
            <a href="{{ route('student.discussion_forum.commentpage', ['id' => $discussion->forum_post_id]) }}" 
                class="btn btn-primary" style="width:172px">
                Comment
            </a>


                <div class="personal-reply-box"></div>

            </div>
            </div>

        </div>
    @endforeach



    <div class="tab-content bg-transparent shadow-none py-0">
    <div class="nav-align-left mb-4 d-flex">
        <ul class="nav nav-pills" role="tablist" style="border: none;">
            @if(permissionCheck(['discussion_create','All Permission']))
                <a href="" class="btn btn-primary">
                Start a Discussion
                </a>
            @endif
            <li class="nav-item" role="presentation">
                <a href="" 
                class="nav-link " 
                style="background: none; border: none;">
                    All Discussions
                </a>
            </li>
        </ul>

        <div class="col-10 tab-content-area bg-transparent shadow-none py-0 ms-3">
           
                <div class="card" id="tab1Content">
                    <div class="card-body">
                        <form action="{{ route('student.discussion_forum.create') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Title</label>
                                <!-- <input type="text" name="name" id="name" class="form-control" placeholder="Discussion Title" required> -->
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Discussion Title" value="{{ old('name') }}">
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror                            
                            </div>

                            <div class="mb-3 @error('description') border border-danger rounded p-2 @enderror">
                                <label class="form-label" for="detail">Description</label>
                                <!-- <textarea class="form-control" id="discussiondtl" name="description" rows="3" placeholder="Write a Post..." required></textarea> -->
                                <textarea class="form-control" id="discussiondtl" name="description" rows="3" placeholder="Write a Post..." required>{{ old('description') }}</textarea>
                            
                            </div>
                            @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Post Discussion</button>
                            </div>
                        </form>
                    </div>
                </div>
          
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
                                                <a href="{{ route('student.discussion_forum.post_comment', ['id' => $discussion->forum_post_id]) }}" class="text-primary fw-bold">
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
                                                    <li><a class="dropdown-item btn btn-primary waves-effect waves-light form-open" href="javascript:void(0);" data-action="{{route('student.discussion_forum.edit', $discussion->forum_post_id)}}" data-title="Edit Discussion"><i class="fa fa-pencil"></i> Edit</a></li>
                                                @endif
                                                <li><a class="dropdown-item" href="#"><i class="fa fa-thumbtack"></i> Sticky</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="fa fa-lock"></i> Lock</a></li>
                                                @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_delete','All Permission']))
                                                    <li>
                                                        <form class="form-delete" id="form_delete_{{ $discussion->forum_post_id }}" 
                                                            data-title="{{ $discussion->name }}" 
                                                            action="{{ route('student.discussion_forum.delete', $discussion->forum_post_id) }}" 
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
            
        </div>
    </div>
    </div>
@endif
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>

@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/student/discussion_index.js?v=".time())}}'></script>
  <script>
        var likeRoute = "{{ route('student.discussion_forum.like') }}";
        var deleteRoute = "{{ route('student.discussion_forum.delete') }}";
        var replyRoute = "{{ route('student.discussion_forum.replyComment') }}";
        var likeComment = "{{ route('student.discussion_forum.likeComment') }}";
        var emojiCSS = "{{ asset('vendor/emojionearea/emojionearea.css') }}";
        var emojiJS = "{{ asset('theme/assets/page/emojionearea/emojionearea.js') }}";
   </script>
@endsection

