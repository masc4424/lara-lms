@extends(view_student.'/layouts.master')

@section('title', 'Discussion Forum')



@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />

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
<style>
    .emojionearea .emojionearea-editor {
        min-height: 0rem;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }
    .emojiarea {
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        width: 100%; /* Ensure it takes full width */
        max-width: 100%; /* Prevent overflow */
      }
    .avatar_size {
        height:20px;
        width:22px;
    }
    .avatar_size_comment {
      height:30px;
      width:30px;
    }

</style>

<div class="mb-3">
    <span class="text-body">
        <a href="{{ route('student.discussion_forum.index') }}">
            <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
        </a>
    </span>  
</div>


<div class="card shadow-sm w-75">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h5 class="card-title mb-1 text-truncate" title="{{ $discussion->name }}">
                {{ strlen($discussion->name) > 70 ? substr($discussion->name, 0, 70) . '...' : $discussion->name }}
            </h5>
            @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_delete','All Permission']) || permissionCheck(['discussion_edit','All Permission']))
                <span id="dropdownMenuButton{{ $discussion->forum_post_id }}" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <i class="fa fa-ellipsis-h"></i>
                </span>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $discussion->forum_post_id }}">
                    @if($discussion->created_by == Auth::id() || permissionCheck(['discussion_edit','All Permission']))
                        <li><a class="dropdown-item btn  waves-effect waves-light form-open" href="{{ route('student.discussion_forum.edit', ['id' => $discussion->forum_post_id]) }}" data-title="Edit Discussion"><i class="fa fa-pencil"></i> Edit</a></li>
                    @endif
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
            @endif
        </div>

    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
      
        @if(!empty($discussion->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$discussion->user_img))
            <img src="{{AWS_PATH_SHOW}}/profile_img/{{$discussion->user_img}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar">
        @else
            {!! default_user_profile_image($discussion->original_name[0],'avatar me-2 rounded-circle','uploadedAvatar') !!}
        @endif
        
        <div class = "d-block">
            <p4 class = "d-block" style="letter-spacing:3px;"><small class="text-muted" style="font-size:11px;">STARTED BY</small></p4>
            <div class="d-flex gap-1">
                <small class="fst-normal"> {{ $discussion->created_by_name ?? 'Unknown' }}</small> <small>&bull;</small>
                <small class="fst-normal">
                    @if($discussion->updated_at && $discussion->updated_at != $discussion->created_at)
                    edited {{ $discussion->updated_at->diffForHumans() }}
                    @else
                        {{ $discussion->created_at->diffForHumans() }}
                    @endif
                </small>
            </div>
        </div>
        </div>
    </div>

    @if(!empty($discussion->img) && App\Helpers\ImageHelper::file_exists_check('forum_posts/'.$discussion->img))
        <div class="d-flex justify-content-center mt-3 bg-label-secondary">
            <div class="d-flex justify-content-center align-items-center w-100" style="max-width: 500px; max-height: 400px; overflow: hidden;">
                <img src="{{ AWS_PATH_SHOW }}/forum_posts/{{ $discussion->img }}" 
                    alt="Post Image" 
                    class="img-fluid mw-100 mh-100">
            </div>
        </div>
    @endif
    <p class="card-text mt-3">
          @if(strlen($discussion->description) > 200)
              <span class="short-description" id="short-desc-{{ $discussion->forum_post_id }}">
                  {{ substr($discussion->description, 0, 200) }}...
                  <a href="javascript:void(0);" class="see-more" onclick="showFullDescription('{{ $discussion->forum_post_id }}')">See more</a>
              </span>
              <span class="full-description" id="full-desc-{{ $discussion->forum_post_id }}" style="display: none;">
                  {{ $discussion->description }}
                  <a href="javascript:void(0);" class="see-less" onclick="showShortDescription('{{ $discussion->forum_post_id }}')">See less</a>
              </span>
          @else
              {{ $discussion->description }}
          @endif
      </p>

    <!-- <small class="text-muted">Moupriya Das & 999 others</small> -->
    @if(permissionCheck(['view_likers','All Permission']))
        <div class="d-flex align-items-center">
            @if($discussion->totalLikes > 0)
                @if(!empty($discussion->likerImage) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$discussion->likerImage))
                    <img src="{{AWS_PATH_SHOW}}/profile_img/{{$discussion->likerImage}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar" style="width:20px; height:20px">
                @else
                    {!! default_user_profile_image($discussion->likerName[0],'avatar me-2 rounded-circle avatar_size','uploadedAvatar') !!}
                @endif
            @endif
            <small class="text-body liked-users-{{ $discussion->forum_post_id }}">
                {{ $discussion->likedUsersText }}
            </small>
        </div>
    @endif


    <hr />

    <div class="d-flex gap-4 align-items-center">
        @if(permissionCheck(['follow_post','All Permission']))
            <a href="javascript:void(0);" 
                class="me-3 follow-btn {{ $discussion->user_has_followed ? 'badge bg-label-warning p-2 px-3 rounded-pill text-warning' : '' }}" 
                data-forum-id="{{ $discussion->forum_post_id }}">
                <small class="{{ $discussion->user_has_followed ? 'text-warning' : 'text-body' }}">{{ $discussion->user_has_followed ? 'Followed' : 'Follow' }}</small>
            </a>
        @endif
        @if(permissionCheck(['like_post','All Permission']))
            @if($discussion->user_has_liked)
                <a href="javascript:void(0);" class="badge bg-label-warning me-3 p-2 px-3 rounded-pill like-btn_post" data-forum-id="{{ $discussion->forum_post_id }}">
                    <i class="fa fa-thumbs-up"></i>
                        <small>Liked</small>
                </a>
            @else
                <a href="javascript:void(0);" class="text-secondary me-3 like-btn_post" data-forum-id="{{ $discussion->forum_post_id }}">
                    <i class="text-black fs-5 ti ti-thumb-up"></i>
                </a>
            @endif
        @endif
        @if(permissionCheck(['view_post_comments','All Permission']))
            <a href="{{ route('student.discussion_forum.commentpage', ['id' => $discussion->forum_post_id]) }}" 
                class="">
                <small>{{ $discussion->total_command }} Comments</small>
            </a>
        @endif
    </div>
    <div class="mt-4">
      @if(isset($discussion) && $discussion)
        @if(permissionCheck(['add_post_comment','All Permission']))
          <form action="{{ route('student.discussion_forum.comment') }}" method="POST">
              @csrf
              <input type="hidden" name="forum_post_id" value="{{ $discussion->forum_post_id }}">
              <input type="hidden" name="parent_forum_post_comment" value="{{ $parentCommentId ?? 0 }}"> <!-- Added Parent Comment ID -->

              <div class="d-flex align-items-center w-100 mx-xl-n3" style="gap: 8px;">
                <div class="avatar-wrapper">
                        <div class="avatar me-2">
                            @if(!empty(Auth::user()->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/' . Auth::user()->user_img))
                                <img src="{{ AWS_PATH_SHOW }}/profile_img/{{ Auth::user()->user_img }}" 
                                    alt="User Avatar" 
                                    class="rounded-circle avatar_size_comment"
                                    style="height: 35px; width: 35px;">
                            @else
                                <span class="avatar-initial rounded-circle bg-label-success">
                                    {{ strtoupper(substr(Auth::user()->full_name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                        </div>
                </div>
                <div class="flex-grow-1 comment col-md-8 col-lg-9">
                  <input type="text" id="commentInput" name="comment" class="form-control me-2" placeholder="Write a Comment..." >
                </div>
                  <i class="speech-to-audio ti ti-microphone ti-sm cursor-pointer me-2" id="record"></i>
                  <i class="speech-to-audio ti ti-trash ti-sm cursor-pointer me-2 text-danger" id="reRecord" style="display:none"></i>

                  <div class="btn-group" role="group" aria-label="First group" id="recordingScreen" style="display:none">
                    <button type="button" class="btn btn-outline-secondary waves-effect" id="pause" disabled style="padding: 7px 14px;">
                      <i class="ti ti-player-pause"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary waves-effect" id="resume" disabled style="padding: 7px 14px; display:none;">
                      <i class="ti ti-player-play-filled"></i>
                    </button>
                    <button class="btn btn-primary waves-effect waves-light" id="loadingStatus" type="button" disabled="" style="width:207px">
                      <span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Recording...
                    </button>
                    <button type="button" class="btn btn-outline-secondary waves-effect" id="stop" disabled style="padding: 7px 14px;">
                      <i class="ti ti-player-stop-filled"></i>
                    </button>
                  </div>

                  <div class="dropdown me-2">
                      <button class="btn p-0" type="button" id="optionsMenu" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="ti ti-dots"></i>
                      </button>
                      <ul class="dropdown-menu" aria-labelledby="optionsMenu">
                          <li>
                              <button class="dropdown-item speech-to-text" id="recordToText">
                                  <i class="ti ti-microphone"></i> Speech to Text
                              </button>
                          </li>
                      </ul>
                  </div>

                
                  <audio id="audioPlayer" controls style="display: none;"></audio>

                  <button type="submit" class="btn btn-primary d-flex">Post</button>
              </div>

              <input type="hidden" id="audioBlobInput" name="audio_blob">
          </form>
        @endif
      @else
          <p class="text-danger">Error: Forum post not found.</p>
      @endif
    </div>
    </div>

</div>
<div id="commentAccordion" class="accordion mt-3 w-75">
    @foreach($comments as $comment)
        @if($comment->depth == 0) 
            <div class="accordion-item card">
                <!-- Level 1 (Original Main Comment) structure remains same -->
                <h2 class="accordion-header" id="heading{{ $comment->forum_post_comment_id }}">
                    <button
                        type="button"
                        class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $comment->forum_post_comment_id }}"
                        aria-controls="collapse{{ $comment->forum_post_comment_id }}">
                        <span class="d-block">
                            @if($comment->is_pinned)
                                <small class="fs-tiny text-muted" style="letter-spacing:3px; font-size:11px;">
                                    <img src="{{ asset('images/discussion/pinned.svg') }}" class="me-2" alt="pinned">PINNED BY {{ $comment->pinned_by_name }}
                                </small>
                            @endif                        
                            <span class="d-flex mb-2 mt-1">
                                @if(!empty($comment->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$comment->user_img))
                                    <img src="{{AWS_PATH_SHOW}}/profile_img/{{$comment->user_img}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar" style="width:33px; height:33px">
                                @else
                                    {!! default_user_profile_image($comment->original_name[0],'avatar me-2 rounded-circle avatar_size_comment','uploadedAvatar') !!}
                                @endif
                                <div class="d-flex gap-1">
                                    <small class="fst-normal text-black"> {{ $comment->full_name ?? 'Unknown' }}</small> <small>&bull;</small>
                                    <small class="fst-normal text-body">
                                        {{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}
                                    </small>
                                </div>
                            </span>
                        </span>                      
 
                    </button>
                </h2>
               

                <div id="collapse{{ $comment->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#commentAccordion">
                    <div class="accordion-body">
                      <div class="d-flex">
                         <span class=" text-truncate" title="{{ $comment->comment }}">{{ strlen($comment->comment) > 70 ? substr($comment->comment, 0, 70) . '...' : $comment->comment }} </span>

                      </div>
                        @if($comment->audio_blob)
                            <audio class="w-50 mt-4" id="plyr-audio-player" controls>
                                <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $comment->audio_blob }}" type="audio/mp3">
                                Your browser does not support the audio tag.
                            </audio>
                        @endif
                       <!-- Level 1 actions -->
                       <span class="d-flex align-items-center mt-3" style="font-size:13px;">
                        @if(permissionCheck(['add_comment_reply','All Permission']))
                            <a href="javascript:void(0);" 
                                class="text-black me-3 replyPersonal" 
                                data-forum-id="{{ $comment->forum_post_id }}" 
                                data-comment-id="{{ $comment->forum_post_comment_id }}">
                                <img src="{{ asset('images/discussion/reply.svg') }}" alt="reply">
                                    Reply
                            </a>
                        @endif
                        @if(permissionCheck(['like_comment','All Permission']))
                            <a href="javascript:void(0);" 
                                class="me-3 gap-1 like-btn {{ $comment->number_like > 0 ? 'badge bg-label-warning rounded-pill' : 'text-black' }}"
                                data-comment-id="{{ $comment->forum_post_comment_id }}">
                                <i class="{{ $comment->user_has_liked ? 'fa fa-thumbs-up' : 'ti ti-thumb-up' }}"></i> Like <span class="like-count">{{ $comment->number_like }}</span>
                            </a>
                        @endif
                        @if($discussion->created_by == Auth::id() || permissionCheck(['pin_comment','All Permission']))
                            <a href="javascript:void(0);" 
                                class="text-black me-3 pin-btn" 
                                data-comment-id="{{ $comment->forum_post_comment_id }}">
                                @if($comment->is_pinned)
                                    <img src="{{ asset('images/discussion/pin.svg') }}" style="height:15px;"alt="pin">
                                @else
                                    <img src="{{ asset('images/discussion/pin_blank.svg') }}" style="height:13px;"alt="pin">
                                @endif                            
                            </a>
                        @endif
                            <a href="javascript:void(0);" 
                                class="text-black me-3 speak-btn" 
                                data-comment="{{ $comment->comment }}">
                                <i class="fa fa-volume-up"></i>
                            </a>
                            @if($comment->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']) || permissionCheck(['comment_edit','All Permission']))
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                        <i class="fa fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        @if($comment->created_by == Auth::id() || permissionCheck(['comment_edit','All Permission']))
                                            <li><a class="dropdown-item btn  waves-effect waves-light form-open editComment" href="javascript:void(0);" data-forum-id="{{ $comment->forum_post_id }}" 
                                            data-comment-id="{{ $comment->forum_post_comment_id }}"><i class="fa fa-pencil"></i> Edit</a></li>
                                        @endif
                                        @if($comment->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']))
                                            <li>
                                                <form class="form-delete" action="{{ route('student.discussion_forum.deleteComment') }}" method="POST"  data-title="{{ $comment->comment }}" >
                                                    @csrf
                                                    <input type="hidden" name="forum_post_comment_id" value="{{ $comment->forum_post_comment_id }}">
                                                    <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                </form>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </span>

                        <div class="personal-reply-box"></div>
                        <div class="edit-comment"></div>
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
                                                <span class="d-block">
                                                    @if($reply->is_pinned)
                                                        <small class="fs-tiny text-muted" style="letter-spacing:3px; font-size:11px;">
                                                            <img src="{{ asset('images/discussion/pinned.svg') }}" class="me-2" alt="pinned">PINNED BY {{ $reply->pinned_by_name }}
                                                        </small>
                                                    @endif                        
                                                    <span class="d-flex mb-2 mt-1">
                                                        @if(!empty($reply->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$reply->user_img))
                                                            <img src="{{AWS_PATH_SHOW}}/profile_img/{{$comment->user_img}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar"  style="width:33px; height:33px">
                                                        @else
                                                            {!! default_user_profile_image($reply->original_name[0],'avatar me-2 rounded-circle avatar_size_comment','uploadedAvatar') !!}
                                                        @endif
                                                        <div class="d-flex gap-1">
                                                            <small class="fst-normal text-black"> {{ $reply->full_name ?? 'Unknown' }}</small> <small>&bull;</small>
                                                            <small class="fst-normal text-body">
                                                                {{ \Carbon\Carbon::parse($reply->created_at)->diffForHumans() }}
                                                            </small>
                                                        </div>
                                                    </span>
                                                </span>

                                              </button>
                                        </h2>

                                        <div id="collapseReply{{ $reply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#nestedAccordion{{ $comment->forum_post_comment_id }}">
                                            <div class="accordion-body">
                                            <div class="d-flex">
                                                <span class=" text-truncate" title="{{ $reply->comment }}">{{ strlen($reply->comment) > 70 ? substr($reply->comment, 0, 70) . '...' : $reply->comment }} </span>
                                               
              
                                           </div>
                                           @if($reply->audio_blob)
                                                <audio class="w-50 mt-4" id="plyr-audio-player" controls>
                                                    <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $reply->audio_blob }}" type="audio/mp3">
                                                    Your browser does not support the audio tag.
                                                </audio>
                                            @endif
                                           <!-- Level 2 actions -->
                                           <span class="d-flex align-items-center mt-3" style="font-size:13px;">
                                                    <a href="javascript:void(0);" 
                                                        class="text-black me-3 replyPersonal" 
                                                        data-forum-id="{{ $reply->forum_post_id }}" 
                                                        data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                        <img src="{{ asset('images/discussion/reply.svg') }}" alt="reply">
                                                            Reply
                                                    </a>
                                                    <a href="javascript:void(0);" 
                                                        class="me-3  gap-1 like-btn {{ $reply->number_like > 0 ? 'badge bg-label-warning rounded-pill' : 'text-black' }}"
                                                        data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                        <i class="{{ $reply->user_has_liked ? 'fa fa-thumbs-up' : 'ti ti-thumb-up' }}"></i> Like <span class="like-count">{{ $reply->number_like }}</span>
                                                    </a>
                                                    <a href="javascript:void(0);" 
                                                        class="text-black me-3 pin-btn" 
                                                        data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                        @if($reply->is_pinned)
                                                            <img src="{{ asset('images/discussion/pin.svg') }}" style="height:15px;"alt="pin">
                                                        @else
                                                            <img src="{{ asset('images/discussion/pin_blank.svg') }}" style="height:13px;"alt="pin">
                                                        @endif   
                                                    </a>
                                                    <a href="javascript:void(0);" 
                                                        class="text-black me-3 speak-btn" 
                                                        data-comment="{{ $reply->comment }}">
                                                        <i class="fa fa-volume-up"></i>
                                                    </a>
                                            @if(permissionCheck(['add_comment_reply','All Permission']))
                                                <a href="javascript:void(0);" 
                                                    class="text-black me-3 replyPersonal" 
                                                    data-forum-id="{{ $reply->forum_post_id }}" 
                                                    data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                    <img src="{{ asset('images/discussion/reply.svg') }}" alt="reply">
                                                        Reply
                                                </a>
                                            @endif
                                            @if(permissionCheck(['like_comment','All Permission']))
                                                <a href="javascript:void(0);" 
                                                    class="me-3  gap-1 like-btn {{ $reply->number_like > 0 ? 'badge bg-label-warning rounded-pill' : 'text-black' }}"
                                                    data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                    <i class="{{ $reply->user_has_liked ? 'fa fa-thumbs-up' : 'ti ti-thumb-up' }}"></i> Like <span class="like-count">{{ $reply->number_like }}</span>
                                                </a>
                                            @endif
                                            @if($discussion->created_by == Auth::id() || permissionCheck(['pin_comment','All Permission']))
                                                <a href="javascript:void(0);" 
                                                    class="text-black me-3 pin-btn" 
                                                    data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                    @if($reply->is_pinned)
                                                        <img src="{{ asset('images/discussion/pin.svg') }}" style="height:15px;"alt="pin">
                                                    @else
                                                        <img src="{{ asset('images/discussion/pin_blank.svg') }}" style="height:13px;"alt="pin">
                                                    @endif   
                                                </a>
                                            @endif
                                                <a href="javascript:void(0);" 
                                                    class="text-black me-3 speak-btn" 
                                                    data-comment="{{ $reply->comment }}">
                                                    <i class="fa fa-volume-up"></i>
                                                </a>
                                                @if($reply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']) || permissionCheck(['comment_edit','All Permission']))
                                                    <div class="dropdown">
                                                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                <i class="fa fa-ellipsis-h"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                @if($reply->created_by == Auth::id() || permissionCheck(['comment_edit','All Permission']))
                                                                    <li><a class="dropdown-item btn  waves-effect waves-light form-open editComment" href="javascript:void(0);" data-forum-id="{{ $reply->forum_post_id }}" 
                                                                    data-comment-id="{{ $reply->forum_post_comment_id }}"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                @endif  
                                                                @if($reply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']))
                                                                    <li>
                                                                    <form class="form-delete" action="{{ route('student.discussion_forum.deleteComment') }}" method="POST" data-title="{{ $reply->comment }}">
                                                                        @csrf
                                                                        <input type="hidden" name="forum_post_comment_id" value="{{ $reply->forum_post_comment_id }}">
                                                                        <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                    </form>
                                                                    </li>
                                                                @endif                                                                
                                                                </ul>
                                                        </div>
                                                    @endif
                                                </span>
                                                <div class="personal-reply-box"></div>
                                                <div class="edit-comment"></div>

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
                                                                        <span class="d-block">
                                                                            @if($subReply->is_pinned)
                                                                                <small class="fs-tiny text-muted" style="letter-spacing:3px; font-size:11px;">
                                                                                    <img src="{{ asset('images/discussion/pinned.svg') }}" class="me-2" alt="pinned">PINNED BY {{ $subReply->pinned_by_name }}
                                                                                </small>
                                                                            @endif                        
                                                                            <span class="d-flex mb-2 mt-1">
                                                                                @if(!empty($subReply->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$subReply->user_img))
                                                                                    <img src="{{AWS_PATH_SHOW}}/profile_img/{{$subReply->user_img}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar"  style="width:33px; height:33px">
                                                                                @else
                                                                                    {!! default_user_profile_image($subReply->original_name[0],'avatar me-2 rounded-circle avatar_size_comment','uploadedAvatar') !!}
                                                                                @endif
                                                                                <div class="d-flex gap-1">
                                                                                    <small class="fst-normal text-black"> {{ $subReply->full_name ?? 'Unknown' }}</small> <small>&bull;</small>
                                                                                    <small class="fst-normal text-body">
                                                                                        {{ \Carbon\Carbon::parse($subReply->created_at)->diffForHumans() }}
                                                                                    </small>
                                                                                </div>
                                                                            </span>
                                                                        </span>
                           
                                                                      </button>
                                                                </h2>

                                                                <div id="collapseSubReply{{ $subReply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#subNestedAccordion{{ $reply->forum_post_comment_id }}">
                                                                    <div class="accordion-body">
                                                                    <div class="d-flex">
                                                                        <span class=" text-truncate" title="{{ $subReply->comment }}">{{ strlen($subReply->comment) > 70 ? substr($subReply->comment, 0, 70) . '...' : $subReply->comment }} </span>
                                                                        
                                                                        
                                                                         </div>
                                                                         @if($subReply->audio_blob)
                                                                            <audio class="w-50 mt-4" id="plyr-audio-player" controls>
                                                                                <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $subReply->audio_blob }}" type="audio/mp3">
                                                                                Your browser does not support the audio tag.
                                                                            </audio>
                                                                        @endif
                                                                         <!-- Level 3 actions -->
                                                                        <span class="d-flex align-items-center mt-3" style="font-size:13px;">
                                                                            @if(permissionCheck(['add_comment_reply','All Permission']))
                                                                                <a href="javascript:void(0);" 
                                                                                    class="text-black me-3 replyPersonal" 
                                                                                    data-forum-id="{{ $comment->forum_post_id }}" 
                                                                                    data-comment-id="{{ $subReply->forum_post_comment_id }}">
                                                                                    <img src="{{ asset('images/discussion/reply.svg') }}" alt="reply">
                                                                                        Reply
                                                                                </a>
                                                                            @endif
                                                                            @if(permissionCheck(['like_comment','All Permission']))
                                                                                <a href="javascript:void(0);" 
                                                                                    class="me-3  gap-1 like-btn {{ $subReply->number_like > 0 ? 'badge bg-label-warning rounded-pill' : 'text-black' }}"
                                                                                    data-comment-id="{{ $subReply->forum_post_comment_id }}">
                                                                                    <i class="{{ $subReply->user_has_liked ? 'fa fa-thumbs-up' : 'ti ti-thumb-up' }}"></i></i> Like <span class="like-count">{{ $subReply->number_like }}</span>
                                                                                </a>
                                                                            @endif
                                                                            @if($discussion->created_by == Auth::id() || permissionCheck(['pin_comment','All Permission']))
                                                                                <a href="javascript:void(0);" 
                                                                                    class="text-black me-3 pin-btn" 
                                                                                    data-comment-id="{{ $subReply->forum_post_comment_id }}">
                                                                                    @if($subReply->is_pinned)
                                                                                        <img src="{{ asset('images/discussion/pin.svg') }}" style="height:15px;"alt="pin">
                                                                                    @else
                                                                                        <img src="{{ asset('images/discussion/pin_blank.svg') }}" style="height:13px;"alt="pin">
                                                                                    @endif  
                                                                                </a>
                                                                            @endif
                                                                            <a href="javascript:void(0);" 
                                                                                class="text-black me-3 speak-btn" 
                                                                                data-comment="{{ $subReply->comment }}">
                                                                                <i class="fa fa-volume-up"></i>
                                                                            </a>
                                                                            @if($subReply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']) || permissionCheck(['comment_edit','All Permission']))
                                                                                <div class="dropdown">
                                                                                    <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                                        <i class="fa fa-ellipsis-h"></i>
                                                                                    </button>
                                                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                                                        @if($subReply->created_by == Auth::id() || permissionCheck(['comment_edit','All Permission']))
                                                                                            <li><a class="dropdown-item btn  waves-effect waves-light form-open editComment" href="javascript:void(0);" data-forum-id="{{ $subReply->forum_post_id }}" 
                                                                                            data-comment-id="{{ $subReply->forum_post_comment_id }}"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                                        @endif 
                                                                                        @if($subReply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']))       
                                                                                            <li>
                                                                                                <form class="form-delete" action="{{ route('student.discussion_forum.deleteComment') }}" method="POST" data-title="{{ $subReply->comment }}">
                                                                                                    @csrf
                                                                                                    <input type="hidden" name="forum_post_comment_id" value="{{ $subReply->forum_post_comment_id }}">
                                                                                                    <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                                                </form>
                                                                                            </li>    
                                                                                        @endif                                                                                        
                                                                                    </ul>
                                                                                </div>
                                                                            @endif
                                                                          </span>
                                                                        <div class="personal-reply-box"></div>
                                                                        <div class="edit-comment"></div>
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
                                                                                                <span class="d-block">
                                                                                                    @if($fourthReply->is_pinned)
                                                                                                        <small class="fs-tiny text-muted" style="letter-spacing:3px; font-size:11px;">
                                                                                                            <img src="{{ asset('images/discussion/pinned.svg') }}" class="me-2" alt="pinned">PINNED BY {{ $fourthReply->pinned_by_name }}
                                                                                                        </small>
                                                                                                    @endif                        
                                                                                                    <span class="d-flex mb-2 mt-1">
                                                                                                        @if(!empty($fourthReply->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$fourthReply->user_img))
                                                                                                            <img src="{{AWS_PATH_SHOW}}/profile_img/{{$fourthReply->user_img}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar"  style="width:33px; height:33px">
                                                                                                        @else
                                                                                                            {!! default_user_profile_image($fourthReply->original_name[0],'avatar me-2 rounded-circle avatar_size_comment','uploadedAvatar') !!}
                                                                                                        @endif
                                                                                                        <div class="d-flex gap-1">
                                                                                                            <small class="fst-normal text-black"> {{ $fourthReply->full_name ?? 'Unknown' }}</small> <small>&bull;</small>
                                                                                                            <small class="fst-normal text-body">
                                                                                                                {{ \Carbon\Carbon::parse($fourthReply->created_at)->diffForHumans() }}
                                                                                                            </small>
                                                                                                        </div> 
                                                                                                    </span>
                                                                                                </span>
                                    
                                                                                              </button>
                                                                                        </h2>

                                                                                        <div id="collapseFourthReply{{ $fourthReply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#fourthLevelAccordion{{ $subReply->forum_post_comment_id }}">
                                                                                            <div class="accordion-body">
                                                                                            <div class="d-flex">
                                                                                                <span class=" text-truncate" title="{{ $fourthReply->comment }}">{{ strlen($fourthReply->comment) > 70 ? substr($fourthReply->comment, 0, 70) . '...' : $fourthReply->comment }} </span>
                                                                                               
                                                                                                
                                                                                                </div>
                                                                                                @if($fourthReply->audio_blob)
                                                                                                    <audio class="w-50 mt-4" id="plyr-audio-player" controls>
                                                                                                        <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $fourthReply->audio_blob }}" type="audio/mp3">
                                                                                                        Your browser does not support the audio tag.
                                                                                                    </audio>
                                                                                                @endif
                                                                                                <!-- Level 4 actions -->
                                                                                                <span class="d-flex align-items-center mt-3" style="font-size:13px;">
                                                                                                    @if(permissionCheck(['add_comment_reply','All Permission']))
                                                                                                        <a href="javascript:void(0);" 
                                                                                                            class="text-black me-3 replyPersonal" 
                                                                                                            data-forum-id="{{ $comment->forum_post_id }}" 
                                                                                                            data-comment-id="{{ $fourthReply->forum_post_comment_id }}">
                                                                                                            <img src="{{ asset('images/discussion/reply.svg') }}" alt="reply">
                                                                                                                Reply
                                                                                                        </a>
                                                                                                    @endif
                                                                                                    @if(permissionCheck(['like_comment','All Permission']))
                                                                                                        <a href="javascript:void(0);" 
                                                                                                            class="me-3 gap-1 like-btn {{ $fourthReply->number_like > 0 ? 'badge bg-label-warning rounded-pill' : 'text-black' }}"
                                                                                                            data-comment-id="{{ $fourthReply->forum_post_comment_id }}">
                                                                                                            <i class="{{ $fourthReply->user_has_liked ? 'fa fa-thumbs-up' : 'ti ti-thumb-up' }}"></i> Like <span class="like-count">{{ $fourthReply->number_like }}</span>
                                                                                                        </a>
                                                                                                    @endif
                                                                                                    @if($discussion->created_by == Auth::id() || permissionCheck(['pin_comment','All Permission']))
                                                                                                        <a href="javascript:void(0);" 
                                                                                                            class="text-black me-3 pin-btn" 
                                                                                                            data-comment-id="{{ $fourthReply->forum_post_comment_id }}">
                                                                                                            @if($fourthReply->is_pinned)
                                                                                                                <img src="{{ asset('images/discussion/pin.svg') }}" style="height:15px;"alt="pin">
                                                                                                            @else
                                                                                                                <img src="{{ asset('images/discussion/pin_blank.svg') }}" style="height:13px;"alt="pin">
                                                                                                            @endif
                                                                                                        </a>
                                                                                                    @endif
                                                                                                    <a href="javascript:void(0);" 
                                                                                                        class="text-black me-3 speak-btn" 
                                                                                                        data-comment="{{ $fourthReply->comment }}">
                                                                                                        <i class="fa fa-volume-up"></i>
                                                                                                    </a>
                                                                                                    @if($fourthReply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']) || permissionCheck(['comment_edit','All Permission']))
                                                                                                        <div class="dropdown">
                                                                                                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                                                                <i class="fa fa-ellipsis-h"></i>
                                                                                                            </button>
                                                                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                                                                @if($fourthReply->created_by == Auth::id() || permissionCheck(['comment_edit','All Permission']))
                                                                                                                    <li><a class="dropdown-item btn  waves-effect waves-light form-open editComment" href="javascript:void(0);" data-forum-id="{{ $fourthReply->forum_post_id }}" 
                                                                                                                    data-comment-id="{{ $fourthReply->forum_post_comment_id }}"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                                                                @endif 
                                                                                                                @if($fourthReply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']))                                                                                                                    
                                                                                                                    <li>
                                                                                                                        <form class="form-delete" action="{{ route('student.discussion_forum.deleteComment') }}" method="POST" data-title="{{ $fourthReply->comment }}">
                                                                                                                            @csrf
                                                                                                                            <input type="hidden" name="forum_post_comment_id" value="{{ $fourthReply->forum_post_comment_id }}">
                                                                                                                            <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                                                                        </form>
                                                                                                                    </li> 
                                                                                                                @endif                                                                                                               
                                                                                                            </ul>
                                                                                                        </div>
                                                                                                    @endif
                                                                                                  </span>
                                                                                                <div class="personal-reply-box"></div>
                                                                                                <div class="edit-comment"></div>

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
                                                                                                                        <span class="d-block">
                                                                                                                            @if($fifthReply->is_pinned)
                                                                                                                                <small class="fs-tiny text-muted" style="letter-spacing:3px; font-size:11px;">
                                                                                                                                    <img src="{{ asset('images/discussion/pinned.svg') }}" class="me-2" alt="pinned">PINNED BY {{ $fifthReply->pinned_by_name }}
                                                                                                                                </small>
                                                                                                                            @endif                        
                                                                                                                            <span class="d-flex mb-2 mt-1">
                                                                                                                                @if(!empty($fifthReply->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$fifthReply->user_img))
                                                                                                                                    <img src="{{AWS_PATH_SHOW}}/profile_img/{{$fifthReply->user_img}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar" style="width:33px; height:33px">
                                                                                                                                @else
                                                                                                                                    {!! default_user_profile_image($fifthReply->original_name[0],'avatar me-2 rounded-circle avatar_size_comment','uploadedAvatar') !!}
                                                                                                                                @endif
                                                                                                                                <div class="d-flex gap-1">
                                                                                                                                    <small class="fst-normal text-black"> {{ $fifthReply->full_name ?? 'Unknown' }}</small> <small>&bull;</small>
                                                                                                                                    <small class="fst-normal text-body">
                                                                                                                                        {{ \Carbon\Carbon::parse($fifthReply->created_at)->diffForHumans() }}
                                                                                                                                    </small>
                                                                                                                                </div>   
                                                                                                                            </span>
                                                                                                                        </span>                                                                                                                    
                                                                                                                      </button>
                                                                                                                </h2>

                                                                                                                <div id="collapseFifthReply{{ $fifthReply->forum_post_comment_id }}" class="accordion-collapse collapse" data-bs-parent="#fifthLevelAccordion{{ $fourthReply->forum_post_comment_id }}">
                                                                                                                    <div class="accordion-body">
                                                                                                                    <div class="d-flex justify-content-between">
                                                                                                                        <span class=" text-truncate" title="{{ $fifthReply->comment }}">{{ strlen($fifthReply->comment) > 70 ? substr($fifthReply->comment, 0, 70) . '...' : $fifthReply->comment }} </span>
                                                                                                                        
                                                                                                                        
                                                                                                                        </div>
                                                                                                                        @if($fifthReply->audio_blob)
                                                                                                                            <audio class="w-50 mt-4" id="plyr-audio-player" controls>
                                                                                                                                <source src="{{ AWS_PATH_SHOW }}/comment_audio/{{ $fifthReply->audio_blob }}" type="audio/mp3">
                                                                                                                                Your browser does not support the audio tag.
                                                                                                                            </audio>
                                                                                                                        @endif
                                                                                                                        <!-- Level 5 actions -->
                                                                                                                        <span class="d-flex align-items-center mt-3" style="font-size:13px;">
                                                                                                                            @if(permissionCheck(['add_comment_reply','All Permission']))
                                                                                                                                <a href="javascript:void(0);" 
                                                                                                                                    class="text-black me-3 replyPersonal" 
                                                                                                                                    data-forum-id="{{ $fifthReply->forum_post_id }}" 
                                                                                                                                    data-comment-id="{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                    <img src="{{ asset('images/discussion/reply.svg') }}" alt="reply">
                                                                                                                                        Reply
                                                                                                                                </a>
                                                                                                                            @endif
                                                                                                                            @if(permissionCheck(['like_comment','All Permission']))
                                                                                                                                <a href="javascript:void(0);" 
                                                                                                                                    class="me-3 gap-1 like-btn {{ $fifthReply->number_like > 0 ? 'badge bg-label-warning rounded-pill' : 'text-black' }}"
                                                                                                                                    data-comment-id="{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                    <i class="{{ $fifthReply->user_has_liked ? 'fa fa-thumbs-up' : 'ti ti-thumb-up' }}"></i> Like <span class="like-count">{{ $fifthReply->number_like }}</span>
                                                                                                                                </a>
                                                                                                                            @endif
                                                                                                                            @if($discussion->created_by == Auth::id() || permissionCheck(['pin_comment','All Permission']))
                                                                                                                                <a href="javascript:void(0);" 
                                                                                                                                    class="text-black me-3 pin-btn" 
                                                                                                                                    data-comment-id="{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                    @if($fifthReply->is_pinned)
                                                                                                                                        <img src="{{ asset('images/discussion/pin.svg') }}" style="height:15px;"alt="pin">
                                                                                                                                    @else
                                                                                                                                        <img src="{{ asset('images/discussion/pin_blank.svg') }}" style="height:13px;"alt="pin">
                                                                                                                                    @endif
                                                                                                                                </a>
                                                                                                                            @endif
                                                                                                                            <a href="javascript:void(0);" 
                                                                                                                                class="text-black me-3 speak-btn" 
                                                                                                                                data-comment="{{ $fifthReply->comment }}">
                                                                                                                                <i class="fa fa-volume-up"></i>
                                                                                                                            </a>
                                                                                                                            @if($fifthReply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']) || permissionCheck(['comment_edit','All Permission']))
                                                                                                                                <div class="dropdown">
                                                                                                                                    <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                                                                                        <i class="fa fa-ellipsis-h"></i>
                                                                                                                                    </button>
                                                                                                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                                                                                                        @if($fifthReply->created_by == Auth::id() || permissionCheck(['comment_edit','All Permission']))
                                                                                                                                            <li><a class="dropdown-item btn  waves-effect waves-light form-open editComment" href="javascript:void(0);" data-forum-id="{{ $fifthReply->forum_post_id }}" 
                                                                                                                                            data-comment-id="{{ $fifthReply->forum_post_comment_id }}"><i class="fa fa-pencil"></i> Edit</a></li>
                                                                                                                                        @endif  
                                                                                                                                        @if($fifthReply->created_by == Auth::id() || $discussion->created_by == Auth::id() || permissionCheck(['comment_delete','All Permission']))
                                                                                                                                            <li>
                                                                                                                                                <form class="form-delete" action="{{ route('student.discussion_forum.deleteComment') }}" method="POST" data-title="{{ $fifthReply->comment }}">
                                                                                                                                                    @csrf
                                                                                                                                                    <input type="hidden" name="forum_post_comment_id" value="{{ $fifthReply->forum_post_comment_id }}">
                                                                                                                                                    <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                                                                                                                                                </form>
                                                                                                                                            </li>    
                                                                                                                                        @endif                                                                                                                                    
                                                                                                                                        </ul>
                                                                                                                                </div>
                                                                                                                            @endif
                                                                                                                          </span>
                                                                                                                        <div class="personal-reply-box"></div>
                                                                                                                        <div class="edit-comment"></div>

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


@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>

@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/student/comment.js?v=".time())}}'></script>
  
  <script>
        var replyRoute = "{{ route('student.discussion_forum.replyComment') }}";
        var likeRoute = "{{ route('student.discussion_forum.like_commentpage') }}";
        var followRoute = "{{ route('student.discussion_forum.follow') }}";
        var pinComment = "{{ route('student.discussion_forum.pin_comment') }}";
        var editCommentRoute = "{{ route('student.discussion_forum.editCommentPage') }}";
        var likeComment = "{{ route('student.discussion_forum.likeComment') }}";
        var emojiCSS = "{{ asset('vendor/emojionearea/emojionearea.css') }}";
        var emojiJS = "{{ asset('theme/assets/page/emojionearea/emojionearea.js') }}";
        var AWS_PATH_SHOW = "{{ AWS_PATH_SHOW }}/profile_img/";
   </script>
@endsection