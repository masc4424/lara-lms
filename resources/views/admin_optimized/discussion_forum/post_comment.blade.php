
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
<style>
    .emojionearea .emojionearea-editor {
        min-height: 0rem;
    }
</style>

<div class="p-2 position-relative">
    <a href="{{ route('discussion_forum.index') }}" class="position-absolute start-0 ms-4 text-muted">
        <i class="fa fa-arrow-left"></i>
    </a>
    <h5 class="ms-5">Comments</h5>
</div>
<div class="row px-4 mb-2">
  <div class="col-md-8 mt-2">
    <div class="card p-3 announcements-container">
        <h4 class="mb-2">{{ $discussion->name }}</h4>
        <div class="discussion-content">
            {!! preg_replace('/<img(.*?)>/', '<img class="img-fluid mw-100 rounded d-block mx-auto mt-2" $1>', $discussion->description) !!}
        </div>
    </div>

  </div>
  <div class="col-md-4">
    <div class="card">
        <div class="card-body">
            
            <div class="btn-group mb-2">

                <!-- <button id="replyButton" class="btn btn-primary" style="width:172px">Comment</button> -->
                <button id="replyButton" class="btn btn-primary" style="width:172px" data-forum-id="{{ $discussion->forum_post_id }}">
                    Comment
                </button>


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
        </div>
    </div>
    </div>
</div>


<div class="mx-4 mt-3 container-reply">
    <div class="row">
        <div class="col-md-12">
        <div id="commentAccordion" class="accordion mt-3">
            @foreach($comments as $comment)
                @if($comment->depth == 0) 
                    <div class="accordion-item card">
                        <!-- Level 1 (Original Main Comment) structure remains same -->
                        <h2 class="accordion-header d-flex justify-content-between" id="heading{{ $comment->forum_post_comment_id }}">
                            <button
                                type="button"
                                class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse{{ $comment->forum_post_comment_id }}"
                                aria-controls="collapse{{ $comment->forum_post_comment_id }}">
                                <small>{{ $comment->full_name }} - {{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</small>
                            </button>
                        </h2>

                        <div id="collapse{{ $comment->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#commentAccordion">
                            <div class="accordion-body">
                                <p>{{ $comment->comment }}</p>
                                @if($comment->audio_blob)
                                    <audio class="w-75 mt-4" id="plyr-audio-player" controls>
                                        <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $comment->audio_blob }}" type="audio/mp3">
                                        Your browser does not support the audio tag.
                                    </audio>
                                @endif

                                
                                <!-- Level 1 actions -->
                                <div class="d-flex align-items-center justify-content-end">
                                    <a href="javascript:void(0);" 
                                        class="text-primary me-3 replyPersonal" 
                                        data-forum-id="{{ $comment->forum_post_id }}" 
                                        data-comment-id="{{ $comment->forum_post_comment_id }}">
                                            Reply
                                    </a>
                                    
                                    <a href="javascript:void(0);" 
                                        class="text-primary me-3 like-btn" 
                                        data-comment-id="{{ $comment->forum_post_comment_id }}">
                                        <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $comment->number_like }}</span>
                                    </a>
                                    <a href="javascript:void(0);" 
                                        class="text-primary me-3 speak-btn" 
                                        data-comment="{{ $comment->comment }}">
                                        <i class="fa fa-volume-up"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                            <i class="fa fa-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_edit','All Permission']))
                                                <li><a class="dropdown-item btn btn-primary waves-effect waves-light form-open" href="javascript:void(0);" data-action="{{route('discussion_forum.editComment', $comment->forum_post_comment_id)}}" data-title="Edit Comment"><i class="fa fa-pencil"></i> Edit</a></li>
                                            @endif
                                            <li>
                                                <form class="form-delete" action="{{ route('discussion_forum.deleteComment') }}" method="POST"  data-title="{{ $comment->comment }}" >
                                                    @csrf
                                                    <input type="hidden" name="forum_post_comment_id" value="{{ $comment->forum_post_comment_id }}">
                                                    <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="personal-reply-box"></div>

                                <!-- Level 2 Comments -->
                                <div id="nestedAccordion{{ $comment->forum_post_comment_id }}" class="accordion mt-3">
                                    @foreach($comments as $reply)
                                        @if($reply->parent_forum_post_comment == $comment->forum_post_comment_id)
                                            <div class="accordion-item card">
                                                <!-- Level 2 structure -->
                                                <h2 class="accordion-header d-flex justify-content-between" id="headingReply{{ $reply->forum_post_comment_id }}">
                                                    <button
                                                        type="button"
                                                        class="accordion-button collapsed"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapseReply{{ $reply->forum_post_comment_id }}"
                                                        aria-controls="collapseReply{{ $reply->forum_post_comment_id }}">
                                                        <small>{{ $reply->full_name }} - {{ \Carbon\Carbon::parse($reply->created_at)->diffForHumans() }}</small>
                                                    </button>
                                                </h2>

                                                <div id="collapseReply{{ $reply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#nestedAccordion{{ $comment->forum_post_comment_id }}">
                                                    <div class="accordion-body">
                                                        <p>{{ $reply->comment }}</p>
                                                        @if($reply->audio_blob)
                                                            <audio class="w-75 mt-4" id="plyr-audio-player" controls>
                                                                <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $reply->audio_blob }}" type="audio/mp3">
                                                                Your browser does not support the audio tag.
                                                            </audio>
                                                        @endif
                                                        <!-- Level 2 actions -->
                                                        <div class="d-flex align-items-center justify-content-end">
                                                            <a href="javascript:void(0);" 
                                                                class="text-primary me-3 replyPersonal" 
                                                                data-forum-id="{{ $comment->forum_post_id }}" 
                                                                data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                                    Reply
                                                            </a>
                                                            <a href="javascript:void(0);" 
                                                                class="text-primary me-3 like-btn" 
                                                                data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                                <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $reply->number_like }}</span>
                                                            </a>
                                                            <a href="javascript:void(0);" 
                                                                class="text-primary me-3 speak-btn" 
                                                                data-comment="{{ $reply->comment }}">
                                                                <i class="fa fa-volume-up"></i>
                                                            </a>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                    <i class="fa fa-ellipsis-h"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_edit','All Permission']))
                                                                        <li><a class="dropdown-item btn btn-primary waves-effect waves-light form-open" href="javascript:void(0);" data-action="{{route('discussion_forum.editComment', $reply->forum_post_comment_id)}}" data-title="Edit Comment"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                    @endif                                                                    <li>
                                                                        <form class="form-delete" action="{{ route('discussion_forum.deleteComment') }}" method="POST" data-title="{{ $reply->comment }}">
                                                                            @csrf
                                                                            <input type="hidden" name="forum_post_comment_id" value="{{ $reply->forum_post_comment_id }}">
                                                                            <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                        </form>
                                                                    </li>                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="personal-reply-box"></div>

                                                        <!-- Level 3 Comments -->
                                                        <div id="subNestedAccordion{{ $reply->forum_post_comment_id }}" class="accordion mt-3">
                                                            @foreach($comments as $subReply)
                                                                @if($subReply->parent_forum_post_comment == $reply->forum_post_comment_id)
                                                                    <div class="accordion-item card">
                                                                        <!-- Level 3 structure -->
                                                                        <h2 class="accordion-header d-flex justify-content-between" id="headingSubReply{{ $subReply->forum_post_comment_id }}">
                                                                            <button
                                                                                type="button"
                                                                                class="accordion-button collapsed"
                                                                                data-bs-toggle="collapse"
                                                                                data-bs-target="#collapseSubReply{{ $subReply->forum_post_comment_id }}"
                                                                                aria-controls="collapseSubReply{{ $subReply->forum_post_comment_id }}">
                                                                                <small>{{ $subReply->full_name }} - {{ \Carbon\Carbon::parse($subReply->created_at)->diffForHumans() }}</small>
                                                                            </button>
                                                                        </h2>

                                                                        <div id="collapseSubReply{{ $subReply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#subNestedAccordion{{ $reply->forum_post_comment_id }}">
                                                                            <div class="accordion-body">
                                                                                <p>{{ $subReply->comment }}</p>
                                                                                @if($subReply->audio_blob)
                                                                                    <audio class="w-75 mt-4" id="plyr-audio-player" controls>
                                                                                        <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $subReply->audio_blob }}" type="audio/mp3">
                                                                                        Your browser does not support the audio tag.
                                                                                    </audio>
                                                                                @endif
                                                                                <!-- Level 3 actions -->
                                                                                <div class="d-flex align-items-center justify-content-end">
                                                                                    <a href="javascript:void(0);" 
                                                                                        class="text-primary me-3 replyPersonal" 
                                                                                        data-forum-id="{{ $comment->forum_post_id }}" 
                                                                                        data-comment-id="{{ $subReply->forum_post_comment_id }}">
                                                                                            Reply
                                                                                    </a>
                                                                                    <a href="javascript:void(0);" 
                                                                                        class="text-primary me-3 like-btn" 
                                                                                        data-comment-id="{{ $subReply->forum_post_comment_id }}">
                                                                                        <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $subReply->number_like }}</span>
                                                                                    </a>
                                                                                    <a href="javascript:void(0);" 
                                                                                        class="text-primary me-3 speak-btn" 
                                                                                        data-comment="{{ $subReply->comment }}">
                                                                                        <i class="fa fa-volume-up"></i>
                                                                                    </a>
                                                                                    <div class="dropdown">
                                                                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                                            <i class="fa fa-ellipsis-h"></i>
                                                                                        </button>
                                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                                            @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_edit','All Permission']))
                                                                                                <li><a class="dropdown-item btn btn-primary waves-effect waves-light form-open" href="javascript:void(0);" data-action="{{route('discussion_forum.editComment', $subReply->forum_post_comment_id)}}" data-title="Edit Comment"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                                            @endif                                                                                               
                                                                                            <li>
                                                                                                <form class="form-delete" action="{{ route('discussion_forum.deleteComment') }}" method="POST" data-title="{{ $subReply->comment }}">
                                                                                                    @csrf
                                                                                                    <input type="hidden" name="forum_post_comment_id" value="{{ $subReply->forum_post_comment_id }}">
                                                                                                    <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                                                </form>
                                                                                            </li>                                                                                            </ul>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="personal-reply-box"></div>
                                                                                <!-- Level 4 Comments (New) -->
                                                                                <div id="fourthLevelAccordion{{ $subReply->forum_post_comment_id }}" class="accordion mt-3">
                                                                                    @foreach($comments as $fourthReply)
                                                                                        @if($fourthReply->parent_forum_post_comment == $subReply->forum_post_comment_id)
                                                                                            <div class="accordion-item card">
                                                                                                <h2 class="accordion-header d-flex justify-content-between" id="headingFourthReply{{ $fourthReply->forum_post_comment_id }}">
                                                                                                    <button
                                                                                                        type="button"
                                                                                                        class="accordion-button collapsed"
                                                                                                        data-bs-toggle="collapse"
                                                                                                        data-bs-target="#collapseFourthReply{{ $fourthReply->forum_post_comment_id }}"
                                                                                                        aria-controls="collapseFourthReply{{ $fourthReply->forum_post_comment_id }}">
                                                                                                        <small>{{ $fourthReply->full_name }} - {{ \Carbon\Carbon::parse($fourthReply->created_at)->diffForHumans() }}</small>
                                                                                                    </button>
                                                                                                </h2>

                                                                                                <div id="collapseFourthReply{{ $fourthReply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#fourthLevelAccordion{{ $subReply->forum_post_comment_id }}">
                                                                                                    <div class="accordion-body">
                                                                                                        <p>{{ $fourthReply->comment }}</p>
                                                                                                        @if($fourthReply->audio_blob)
                                                                                                            <audio class="w-75 mt-4" id="plyr-audio-player" controls>
                                                                                                                <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $fourthReply->audio_blob }}" type="audio/mp3">
                                                                                                                Your browser does not support the audio tag.
                                                                                                            </audio>
                                                                                                        @endif
                                                                                                        <!-- Level 4 actions -->
                                                                                                        <div class="d-flex align-items-center justify-content-end">
                                                                                                            <a href="javascript:void(0);" 
                                                                                                                class="text-primary me-3 replyPersonal" 
                                                                                                                data-forum-id="{{ $comment->forum_post_id }}" 
                                                                                                                data-comment-id="{{ $fourthReply->forum_post_comment_id }}">
                                                                                                                    Reply
                                                                                                            </a>
                                                                                                            <a href="javascript:void(0);" 
                                                                                                                class="text-primary me-3 like-btn" 
                                                                                                                data-comment-id="{{ $fourthReply->forum_post_comment_id }}">
                                                                                                                <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $fourthReply->number_like }}</span>
                                                                                                            </a>
                                                                                                            <a href="javascript:void(0);" 
                                                                                                                class="text-primary me-3 speak-btn" 
                                                                                                                data-comment="{{ $fourthReply->comment }}">
                                                                                                                <i class="fa fa-volume-up"></i>
                                                                                                            </a>
                                                                                                            <div class="dropdown">
                                                                                                                <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                                                                    <i class="fa fa-ellipsis-h"></i>
                                                                                                                </button>
                                                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                                                    @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_edit','All Permission']))
                                                                                                                        <li><a class="dropdown-item btn btn-primary waves-effect waves-light form-open" href="javascript:void(0);" data-action="{{route('discussion_forum.editComment', $fourthReply->forum_post_comment_id)}}" data-title="Edit Comment"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                                                                    @endif                                                                                                                     <li>
                                                                                                                        <form class="form-delete" action="{{ route('discussion_forum.deleteComment') }}" method="POST" data-title="{{ $fourthReply->comment }}">
                                                                                                                            @csrf
                                                                                                                            <input type="hidden" name="forum_post_comment_id" value="{{ $fourthReply->forum_post_comment_id }}">
                                                                                                                            <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                                                                        </form>
                                                                                                                    </li>                                                                                                                </ul>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="personal-reply-box"></div>

                                                                                                        <!-- Level 5 Comments (New) -->
                                                                                                        <div id="fifthLevelAccordion{{ $fourthReply->forum_post_comment_id }}" class="accordion mt-3">
                                                                                                            @foreach($comments as $fifthReply)
                                                                                                                @if($fifthReply->parent_forum_post_comment == $fourthReply->forum_post_comment_id)
                                                                                                                    <div class="accordion-item card">
                                                                                                                        <h2 class="accordion-header d-flex justify-content-between" id="headingFifthReply{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                            <button
                                                                                                                                type="button"
                                                                                                                                class="accordion-button collapsed"
                                                                                                                                data-bs-toggle="collapse"
                                                                                                                                data-bs-target="#collapseFifthReply{{ $fifthReply->forum_post_comment_id }}"
                                                                                                                                aria-controls="collapseFifthReply{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                <small>{{ $fifthReply->full_name }} - {{ \Carbon\Carbon::parse($fifthReply->created_at)->diffForHumans() }}</small>
                                                                                                                            </button>
                                                                                                                        </h2>

                                                                                                                        <div id="collapseFifthReply{{ $fifthReply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#fifthLevelAccordion{{ $fourthReply->forum_post_comment_id }}">
                                                                                                                            <div class="accordion-body">
                                                                                                                                <p>{{ $fifthReply->comment }}</p>
                                                                                                                                @if($fifthReply->audio_blob)
                                                                                                                                    <audio class="w-75 mt-4" id="plyr-audio-player" controls>
                                                                                                                                        <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $fifthReply->audio_blob }}" type="audio/mp3">
                                                                                                                                        Your browser does not support the audio tag.
                                                                                                                                    </audio>
                                                                                                                                @endif
                                                                                                                                <!-- Level 5 actions -->
                                                                                                                                <div class="d-flex align-items-center justify-content-end">
                                                                                                                                    <a href="javascript:void(0);" 
                                                                                                                                        class="text-primary me-3 replyPersonal" 
                                                                                                                                        data-forum-id="{{ $fifthReply->forum_post_id }}" 
                                                                                                                                        data-comment-id="{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                            Reply
                                                                                                                                    </a>
                                                                                                                                    <a href="javascript:void(0);" 
                                                                                                                                        class="text-primary me-3 like-btn" 
                                                                                                                                        data-comment-id="{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                        <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $fifthReply->number_like }}</span>
                                                                                                                                    </a>
                                                                                                                                    <a href="javascript:void(0);" 
                                                                                                                                        class="text-primary me-3 speak-btn" 
                                                                                                                                        data-comment="{{ $fifthReply->comment }}">
                                                                                                                                        <i class="fa fa-volume-up"></i>
                                                                                                                                    </a>
                                                                                                                                    <div class="dropdown">
                                                                                                                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                                                                                            <i class="fa fa-ellipsis-h"></i>
                                                                                                                                        </button>
                                                                                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                                                                                            @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_edit','All Permission']))
                                                                                                                                                <li><a class="dropdown-item btn btn-primary waves-effect waves-light form-open" href="javascript:void(0);" data-action="{{route('discussion_forum.editComment', $fifthReply->forum_post_comment_id)}}" data-title="Edit Comment"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                                                                                            @endif                                                                                                                                          
                                                                                                                                            <li>
                                                                                                                                                <form class="form-delete" action="{{ route('discussion_forum.deleteComment') }}" method="POST" data-title="{{ $fifthReply->comment }}">
                                                                                                                                                    @csrf
                                                                                                                                                    <input type="hidden" name="forum_post_comment_id" value="{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                                    <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                                                                                                </form>
                                                                                                                                            </li>                                                                                                                                        </ul>
                                                                                                                                    </div>
                                                                                                                                </div>
                                                                                                                                <div class="personal-reply-box"></div>

                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                         
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif
                                                                                    @endforeach
                                                                                 
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                         
                                                        </div> 
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                             
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
            <div class="personal-reply-box"></div>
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
    var replyRoute = "{{ route('discussion_forum.replyComment') }}";
    var likeComment = "{{ route('discussion_forum.likeComment') }}";
    var emojiCSS = "{{ asset('vendor/emojionearea/emojionearea.css') }}";
    var emojiJS = "{{ asset('theme/assets/page/emojionearea/emojionearea.js') }}";
    
</script>


@endsection
