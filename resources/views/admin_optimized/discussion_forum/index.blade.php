@extends(theme_admin.'/layouts.master')

@section('title', 'Discussion Forum')

@section('breadcrumbs')


@endsection

@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.css")}}' />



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
    .avatar_size {
        height:20px;
        width:22px;
    }
</style>
@if($discussions->isEmpty() && request('filter') == 'Following')
    <div class="d-flex justify-content-between align-items-center mb-1">
        <h5>Explore Discussions</h5>
    </div>
    <div class="row g-2 mb-3">
            
        <div class="accordion mt-2" id="accordionExample">
            <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Advance Search
                </button>
            </h2>
            <div
                id="accordionTwo"
                class="accordion-collapse collapse"
                aria-labelledby="headingTwo"
                data-bs-parent="#accordionExample">
                <div class="accordion-body">
                <div class="row justify-content-center1">

                    <div class="col-md-3">
                        <label for="creator" class="form-label">Select Creator</label>
                        <select id="creator" name="creator" class="form-select select2" data-allow-clear="true" data-placeholder="Select Creator" style="width:100%">
                            <option value="">Select Creator</option>
                            @foreach($creators as $creator)
                                <option value="{{ $creator->id }}" {{ request('creator') == $creator->id ? 'selected' : '' }}>
                                    {{ $creator->full_name }}
                                </option>
                            @endforeach
                        </select>   
                    </div>

                    <!-- Created From Date -->
                    <div class="col-md-3 mb-4 form-group">
                        <label for="start_on" class="form-label">Created From</label>
                        <div class="input-group datetimepicker has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
                            <input type="text" id="start_on" name="start_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->start_on)) : ''}}" autocomplete="off" data-input>
                            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                        </div>
                    </div>

                    <!-- Created To Date -->
                    <div class="col-md-3 mb-4 form-group">
                        <label for="end_at" class="form-label">Created To</label>
                        <div class="input-group datetimepicker" id="dateTimePickerEnd">
                            <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->end_at)) : ''}}" autocomplete="off" data-input>
                            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                        </div>
                    </div>
                  
                    <div class="col-md-3">
                        <label for="topics" class="form-label">Topic</label>
                        <input type="text" id="topics" name="topics" class="form-control" placeholder="Topic" autocomplete="off">
                    </div>

                </div>
                <div class="justify-content-center mt-3 text-center">
                    <a href="" class="btn btn-label-primary waves-effect reset">
                    Reset
                    </a>
                    <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1" data-url="{{ route('discussion_forum.index') }}">Search</button>
                </div>
                </div>
            </div>
            </div>
        </div>

    </div>
    <div class="d-inline">
        <a href="{{ route('discussion_forum.index', ['filter' => 'All']) }}" 
            class="btn rounded-pill {{ request('filter', 'All') == 'All' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2">
            <small>All</small>
        </a>
        @if(permissionCheck(['filter_discussion_by_you','All Permission']) )
            <a href="{{ route('discussion_forum.index', ['filter' => 'By You']) }}" 
                class="btn rounded-pill {{ request('filter') == 'By You' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2 filter-btn">
                <small>By You</small>
            </a>
        @endif

        <a href="{{ route('discussion_forum.index', ['filter' => 'Following']) }}" 
            class="btn rounded-pill {{ request('filter') == 'Following' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2 filter-btn">
            <small>Following</small>
        </a>

    </div>
    <div class="card text-center mt-3">
        <div class="card-body d-flex flex-column align-items-center justify-content-center pb-2">
            <h5>You currently don’t follow any discussions.</h5>
            <img src="{{ asset('images/discussion/no_follow.png') }}" alt="No followed discussions" class="img-fluid mb-4" style="width: 100px;">
            
        </div>
    </div>
@elseif($discussions->isEmpty() && request('filter') == 'By You')
    <div class="d-flex justify-content-between align-items-center mb-1">
        <h5>Explore Discussions</h5>
    </div>
    <div class="row g-2 mb-3">
            
        <div class="accordion mt-2" id="accordionExample">
            <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Advance Search
                </button>
            </h2>
            <div
                id="accordionTwo"
                class="accordion-collapse collapse"
                aria-labelledby="headingTwo"
                data-bs-parent="#accordionExample">
                <div class="accordion-body">
                <div class="row justify-content-center1">

                    <div class="col-md-3">
                        <label for="creator" class="form-label">Select Creator</label>
                        <select id="creator" name="creator" class="form-select select2" data-allow-clear="true" data-placeholder="Select Creator" style="width:100%">
                            <option value="">Select Creator</option>
                            @foreach($creators as $creator)
                                <option value="{{ $creator->id }}" {{ request('creator') == $creator->id ? 'selected' : '' }}>
                                    {{ $creator->full_name }}
                                </option>
                            @endforeach
                        </select>   
                    </div>

                    <!-- Created From Date -->
                    <div class="col-md-3 mb-4 form-group">
                        <label for="start_on" class="form-label">Created From</label>
                        <div class="input-group datepicker" id="datepickerStart">
                            <input type="text" id="start_on" name="start_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->start_on)) : ''}}" autocomplete="off" data-input>
                            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                        </div>
                    </div>

                    <!-- Created To Date -->
                    <div class="col-md-3 mb-4 form-group">
                        <label for="end_at" class="form-label">Created To</label>
                        <div class="input-group datepicker" id="datepickerEnd">
                            <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->end_at)) : ''}}" autocomplete="off" data-input>
                            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="topics" class="form-label">Topic</label>
                        <input type="text" id="topics" name="topics" class="form-control" placeholder="Topic" autocomplete="off">
                    </div>

                </div>
                <div class="justify-content-center mt-3 text-center">
                    <a href="" class="btn btn-label-primary waves-effect reset">
                    Reset
                    </a>
                    <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1" data-url="{{ route('discussion_forum.index') }}">Search</button>
                </div>
                </div>
            </div>
            </div>
        </div>

    </div>
    <div class="d-inline">
        <a href="{{ route('discussion_forum.index', ['filter' => 'All']) }}" 
            class="btn rounded-pill {{ request('filter', 'All') == 'All' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2">
            <small>All</small>
        </a>
        @if(permissionCheck(['filter_discussion_by_you','All Permission']) )
            <a href="{{ route('discussion_forum.index', ['filter' => 'By You']) }}" 
                class="btn rounded-pill {{ request('filter') == 'By You' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2 filter-btn">
                <small>By You</small>
            </a>
        @endif

        <a href="{{ route('discussion_forum.index', ['filter' => 'Following']) }}" 
            class="btn rounded-pill {{ request('filter') == 'Following' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2 filter-btn">
            <small>Following</small>
        </a>

    </div>
    <div class="card text-center mt-3">
        <div class="card-body d-flex flex-column align-items-center justify-content-center pb-2">
            <h5>No Discussion Found</h5>
            <img src="{{ asset('images/discussion/no_follow.png') }}" alt="No followed discussions" class="img-fluid mb-4" style="width: 100px;">
            
        </div>
    </div>
@elseif($discussions->isEmpty())
    <div class="card text-center">
        <div class="card-body d-flex flex-column align-items-center justify-content-center mb-4">
            <h5>No {{ __('adminstaticword.Discussions') }} found.</h5>
            <img src="{{ asset('images/discussion/Illustration.png') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
            <p class="mt-2 mb-4">You can initiate a discussion for any of the following -</p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/discussion/fi_1271773.svg') }}" alt="Q&A" class="me-1">
                    <small>Q&A sessions</small>
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/discussion/question-2 1.svg') }}" alt="Q&A" class="me-1">
                    Feedback & Suggestions
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/discussion/fi_8916410.svg') }}" alt="Q&A" class="me-1">
                    Institute Updates
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/discussion/fi_18739995.svg') }}" alt="Q&A" class="me-1">
                    Peer Collaboration
                </span>
            </div>
            
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/discussion/fi_10433945.svg') }}" alt="Q&A" class="me-1">
                    Challenges & Activities
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/discussion/Layer 2.svg') }}" alt="Q&A" class="me-1">
                    Or Anything Else
                </span>
            </div>
            @if(permissionCheck(['discussion_create','All Permission']))
                <a href="{{ route('discussion_forum.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Discussion
                </a>
            @endif
        </div>
    </div>
       
@else
    <div class="d-flex justify-content-between align-items-center">
        <h5>Explore Discussions</h5>
        @if(permissionCheck(['discussion_create','All Permission']))
            <a href="{{ route('discussion_forum.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> New Discussion</a>
        @endif
    </div>
    <div class="row g-2 mb-3">
            
        <div class="accordion mt-2" id="accordionExample">
            <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Advance Search
                </button>
            </h2>
            <div
                id="accordionTwo"
                class="accordion-collapse collapse"
                aria-labelledby="headingTwo"
                data-bs-parent="#accordionExample">
                <div class="accordion-body">
                <div class="row justify-content-center1">

                    <div class="col-md-3">
                        <label for="creator" class="form-label">Select Creator</label>
                        <select id="creator" name="creator" class="form-select select2" data-allow-clear="true" data-placeholder="Select Creator" style="width:100%">
                            <option value="">Select Creator</option>
                            @foreach($creators as $creator)
                                <option value="{{ $creator->id }}" {{ request('creator') == $creator->id ? 'selected' : '' }}>
                                    {{ $creator->full_name }}
                                </option>
                            @endforeach
                        </select>   
                    </div>

                    <!-- Created From Date -->
                    <div class="col-md-3 mb-4 form-group">
                        <label for="start_on" class="form-label">Created From</label>
                        <div class="input-group datetimepicker datetimepicker-disable-past has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
                            <input type="text" id="start_on" name="start_on" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{ isset($row) ? date('d-m-Y H:i', strtotime($row->start_on)) : '' }}" autocomplete="off" data-input>
                            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                        </div>
                    </div>

                    <!-- Created To Date -->
                    <div class="col-md-3 mb-4 form-group">
                        <label for="end_at" class="form-label">Created To</label>
                        <div class="input-group datetimepicker" id="dateTimePickerEnd">
                            <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{ isset($row) ? date('d-m-Y H:i', strtotime($row->end_at)) : '' }}" autocomplete="off" data-input>
                            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="topics" class="form-label">Topic</label>
                        <input type="text" id="topics" name="topics" class="form-control" placeholder="Topic" autocomplete="off">
                    </div>

                </div>
                <div class="justify-content-center mt-3 text-center">
                    <a href="" class="btn btn-label-primary waves-effect reset">
                    Reset
                    </a>
                    <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1" data-url="{{ route('discussion_forum.index') }}">Search</button>
                </div>
                </div>
            </div>
            </div>
        </div>

    </div>
    <div class="d-inline">
        <a href="{{ route('discussion_forum.index', ['filter' => 'All']) }}" 
            class="btn rounded-pill {{ request('filter', 'All') == 'All' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2">
            <small>All</small>
        </a>

        @if(permissionCheck(['filter_discussion_by_you','All Permission']) )
            <a href="{{ route('discussion_forum.index', ['filter' => 'By You']) }}" 
                class="btn rounded-pill {{ request('filter') == 'By You' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2 filter-btn">
                <small>By You</small>
            </a>
        @endif

        <a href="{{ route('discussion_forum.index', ['filter' => 'Following']) }}" 
            class="btn rounded-pill {{ request('filter') == 'Following' ? 'btn-primary' : 'btn-label-primary' }} waves-effect waves-light btn-duration me-2 filter-btn">
            <small>Following</small>
        </a>

    </div>
    
    <div id="discussion-container">  
        @foreach($discussions as $discussion)
            <div class="card shadow-sm w-75 mb-3 mt-3">
                <div class="card-body">
                    <!-- <h5 class="card-title mb-1">{{ $discussion->name }}</h5> -->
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
                                <li><a class="dropdown-item btn  waves-effect waves-light form-open" href="{{ route('discussion_forum.edit', ['id' => $discussion->forum_post_id]) }}" data-title="Edit Discussion"><i class="fa fa-pencil"></i> Edit</a></li>
                            @endif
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
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                
                    @if(!empty($discussion->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$discussion->user_img))
                        <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$discussion->user_img)}}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar">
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
                            <img src="{{ App\Helpers\ImageHelper::file_get_path('forum_posts/'.$discussion->img) }}" 
                                alt="Post Image" 
                                class="img-fluid mw-100 mh-100">
                        </div>
                    </div>
                @endif


                <!-- <div class="mt-3 bg-secondary rounded" style="height: 200px;"></div> -->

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

                            @php
                                $likerImageFile = $discussion->likerImage ?? null;
                            @endphp
                                       
                            @if(!empty($likerImageFile))
                                <img src="{{ $likerImageFile }}" alt="user-avatar" class="avatar me-2 rounded-circle" style="width:20px; height:20px">
                            @else
                                {!! default_user_profile_image($discussion->likerName[0],'avatar me-2 rounded-circle avatar_size','uploadedAvatar',) !!}
                            @endif
                        @endif
                        <small class="text-black liked-users-{{ $discussion->forum_post_id }}">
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
                           <small class="{{ $discussion->user_has_followed ? 'text-warning' : 'text-body' }}"> {{ $discussion->user_has_followed ? 'Followed' : 'Follow' }}</small>
                        </a>
                    @endif
                

                    @if(permissionCheck(['like_post','All Permission']))
                        @if($discussion->user_has_liked)
                            <a href="javascript:void(0);" class="badge bg-label-warning like-btn me-3 p-2 px-3 rounded-pill" data-forum-id="{{ $discussion->forum_post_id }}">
                                <i class="fa fa-thumbs-up"></i>
                                    <small>Liked</small>
                            </a>
                        @else
                            <a href="javascript:void(0);" class="text-secondary me-3 like-btn" data-forum-id="{{ $discussion->forum_post_id }}">
                                <i class="text-black fs-5 ti ti-thumb-up"></i>
                            </a>
                        @endif
                    @endif
                    @if(permissionCheck(['view_post_comments','All Permission']))
                        <a href="{{ route('discussion_forum.commentpage', ['id' => $discussion->forum_post_id]) }}" 
                            class="">
                            <small> {{ $discussion->total_command }} Comments</small>
                        </a>
                    @endif
                    
                </div>
                <div class="mt-3">
                @if(permissionCheck(['view_post_comments','All Permission']))
                    <a href="{{ route('discussion_forum.commentpage', ['id' => $discussion->forum_post_id]) }}" 
                        class="btn btn-primary">
                        Comment
                    </a>
                @endif


                    <div class="personal-reply-box"></div>

                </div>
                </div>

            </div>
        @endforeach
    </div>

@endif
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/tagify/tagify.js")}}'></script>


@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/discussion_index.js?v=".RELEASE_VERSION)}}'></script>
  <script>
        var likeRoute = "{{ route('discussion_forum.like') }}";
        var followRoute = "{{ route('discussion_forum.follow') }}";
        var indexRoute = "{{ route('discussion_forum.index') }}";
        var deleteRoute = "{{ route('discussion_forum.delete') }}";
        var replyRoute = "{{ route('discussion_forum.replyComment') }}";
        var likeComment = "{{ route('discussion_forum.likeComment') }}";
        var emojiCSS = "{{ asset('vendor/emojionearea/emojionearea.css') }}";
        var emojiJS = "{{ asset('theme/assets/page/emojionearea/emojionearea.js') }}";
        var AWS_PATH_SHOW = "{{ AWS_PATH_SHOW }}/profile_img/";
        var assetUrl = "{{ asset('images/discussion/no_follow.png') }}";
        console.log('AWS_PATH_SHOW', AWS_PATH_SHOW);
   </script>
   <script>
        const topicsInput = document.querySelector('#topics');
        new Tagify(topicsInput);
    </script>
  
@endsection

