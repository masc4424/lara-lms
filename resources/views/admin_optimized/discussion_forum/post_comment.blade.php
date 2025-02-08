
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

<div class="p-2 position-relative">
    <a href="{{ route('discussion_forum.index') }}" class="position-absolute start-0 ms-4 text-muted">
        <i class="fa fa-arrow-left"></i>
    </a>
    <h5 class="ms-5">Comments</h5>
</div>
<div class="row px-4 mb-2">
  <div class="accordion mt-2 col-md-8" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingDescription">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#collapseDescription"
          aria-expanded="false"
          aria-controls="collapseDescription">
          {{ $discussion->name }}
          <small class="ms-2 text-primary">show more</small>
        </button>
      </h2>
      <div
        id="collapseDescription"
        class="accordion-collapse collapse"
        aria-labelledby="headingDescription"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          {!! $discussion->description !!}
        </div>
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
                                
                                <div class="d-flex align-items-center justify-content-end">
                                    <!-- <a href="javascript:void(0);" class="text-primary me-3 replyPersonal">Reply</a> -->
                                    <a href="javascript:void(0);" 
                                        class="text-primary me-3 replyPersonal" 
                                        data-forum-id="{{ $comment->forum_post_id }}" 
                                        data-comment-id="{{ $comment->forum_post_comment_id }}">
                                            Reply
                                    </a>
                                    <a href="javascript:void(0);" 
                                        class="text-secondary me-3 like-btn" 
                                        data-comment-id="{{ $comment->forum_post_comment_id }}">
                                        <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $comment->number_like }}</span>
                                    </a>
                                    


                                    <div class="dropdown">
                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                            <i class="fa fa-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="#"><i class="fa fa-pencil-alt"></i> Edit</a></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Inner Accordion for Replies -->
                                <div id="nestedAccordion{{ $comment->forum_post_comment_id }}" class="accordion mt-3">
                                    @foreach($comments as $reply)
                                        @if($reply->parent_forum_post_comment == $comment->forum_post_comment_id)
                                            <div class="accordion-item card">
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
                                                        <div class="d-flex align-items-center justify-content-end">
                                                        <a href="javascript:void(0);" 
                                                            class="text-primary me-3 replyPersonal" 
                                                            data-forum-id="{{ $comment->forum_post_id }}" 
                                                            data-comment-id="{{ $comment->forum_post_comment_id }}">
                                                                Reply
                                                        </a>
                                                        <a href="javascript:void(0);" 
                                                            class="text-secondary me-3 like-btn" 
                                                            data-comment-id="{{ $reply->forum_post_comment_id }}">
                                                            <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $reply->number_like }}</span>
                                                         </a>


                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                    <i class="fa fa-ellipsis-h"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <li><a class="dropdown-item" href="#"><i class="fa fa-pencil-alt"></i> Edit</a></li>
                                                                    <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <!-- Check for deeper replies -->
                                                        <div id="subNestedAccordion{{ $reply->forum_post_comment_id }}" class="accordion mt-3">
                                                            @foreach($comments as $subReply)
                                                                @if($subReply->parent_forum_post_comment == $reply->forum_post_comment_id)
                                                                    <div class="accordion-item card">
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
                                                                                <div class="d-flex align-items-center justify-content-end">
                                                                                <a href="javascript:void(0);" 
                                                                                    class="text-primary me-3 replyPersonal" 
                                                                                    data-forum-id="{{ $comment->forum_post_id }}" 
                                                                                    data-comment-id="{{ $comment->forum_post_comment_id }}">
                                                                                        Reply
                                                                                </a>
                                                                                <a href="javascript:void(0);" 
                                                                                    class="text-secondary me-3 like-btn" 
                                                                                    data-comment-id="{{ $subReply->forum_post_comment_id }}">
                                                                                    <i class="fa fa-thumbs-up"></i> Like <span class="like-count">{{ $subReply->number_like }}</span>
                                                                                </a>


                                                                                    <div class="dropdown">
                                                                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                                            <i class="fa fa-ellipsis-h"></i>
                                                                                        </button>
                                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                                            <li><a class="dropdown-item" href="#"><i class="fa fa-pencil-alt"></i> Edit</a></li>
                                                                                            <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash"></i> Delete</a></li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                            <div class="personal-reply-box"></div>
                                                        </div> <!-- End of subNestedAccordion -->
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                    <div class="personal-reply-box"></div>
                                </div> <!-- End of nestedAccordion -->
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
   
    
</script>


@endsection
