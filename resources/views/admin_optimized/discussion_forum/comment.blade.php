<!-- Comment Form -->
<!-- <div class="card mt-3">
    <div class="card-body">
        @if(isset($discussion) && $discussion)
            <form action="{{ route('discussion_forum.comment') }}" method="POST">
                @csrf
                <input type="hidden" name="forum_post_id" value="{{ $discussion->forum_post_id }}">
                <input type="hidden" name="parent_forum_post_comment" value="{{ $parentCommentId ?? 0 }}"> 

                <div class="d-flex align-items-center">
                    <div class="avatar-wrapper">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded-circle bg-label-success">
                                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                            </span>
                        </div>
                    </div>
                    
                 
                    <input type="text" id="commentInput" name="comment" class="form-control me-2" placeholder="Write a Comment..." >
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
                        <button class="btn" type="button" id="optionsMenu" data-bs-toggle="dropdown" aria-expanded="false">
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

                    <button type="submit" class="btn btn-primary">Post</button>
                </div>

                <input type="hidden" id="audioBlobInput" name="audio_blob">
            </form>
        @else
            <p class="text-danger">Error: Forum post not found.</p>
        @endif
    </div>
</div> -->

<!-- Comment Form -->
<div class="comment-card mt-3">
    <div class="comment-body">
        @if(isset($discussion) && $discussion)
            <form action="{{ route('discussion_forum.comment') }}" method="POST">
                @csrf
                <input type="hidden" name="forum_post_id" value="{{ $discussion->forum_post_id }}">
                <input type="hidden" name="parent_forum_post_comment" value="{{ $parentCommentId ?? 0 }}"> <!-- Added Parent Comment ID -->

                <div class="comment-input-group d-flex align-items-center w-100 mx-xl-n3" style="gap: 8px;">
                <div class="user-avatar-wrapper">
                        <div class="badge  me-2 rounded-circle user-avatar">
                            @if(!empty(Auth::user()->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/' . Auth::user()->user_img))
                                <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/' . Auth::user()->user_img) }}" 
                                    alt="User Avatar" 
                                    class="rounded-circle avatar_size_comment"
                                    style="height: 35px; width: 35px;">
                            @else
                                 {!! default_user_profile_image(
                                    strtoupper(substr(Auth::user()->full_name ?? 'U', 0, 1)), 
                                    'avatar-initial rounded-circle avatar_size_comment', 
                                    'uploadedAvatar'
                                ) !!}
                                {{-- <span class="user-avatar-initial rounded-circle bg-label-success">
                                    {{ strtoupper(substr(Auth::user()->full_name ?? 'U', 0, 1)) }}
                                </span> --}}
                            @endif
                        </div>
                    </div>
                    <div class="flex-grow-1 comment_new col-md-8 col-lg-8">
                        <input type="text" id="commentTextBox" name="comment" class="form-control me-2" placeholder="Write a Comment...">
                    </div>
                    <i class="audio-record-btn ti ti-microphone ti-sm cursor-pointer me-2" id="startRecording"></i>
                    <i class="audio-delete-btn ti ti-trash ti-sm cursor-pointer me-2 text-danger" id="deleteRecording" style="display:none"></i>

                    <div class="recording-controls btn-group" role="group" aria-label="Recording Controls" id="recordingContainer" style="display:none">
                      <button type="button" class="btn btn-outline-secondary waves-effect" id="pauseRecording" disabled style="padding: 7px 14px;">
                        <i class="ti ti-player-pause"></i>
                      </button>
                      <button type="button" class="btn btn-outline-secondary waves-effect" id="resumeRecording" disabled style="padding: 7px 14px; display:none;">
                        <i class="ti ti-player-play-filled"></i>
                      </button>
                      <button class="btn btn-primary waves-effect waves-light" id="recordingStatus" type="button" disabled style="width:207px">
                        <span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Recording...
                      </button>
                      <button type="button" class="btn btn-outline-secondary waves-effect" id="stopRecording" disabled style="padding: 7px 14px;">
                        <i class="ti ti-player-stop-filled"></i>
                      </button>
                    </div>

                    <div class="options-dropdown dropdown me-2">
                        <button class="btn" type="button" id="optionsDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="optionsDropdownBtn">
                            <li>
                                <button class="dropdown-item speech-to-text-btn" id="convertSpeechToText">
                                    <i class="ti ti-microphone"></i> Speech to Text
                                </button>
                            </li>
                        </ul>
                    </div>

                    <audio id="audioPlayback" controls style="display: none;"></audio>

                    <button type="submit" class="btn btn-primary">Post</button>
                </div>

                <input type="hidden" id="recordedAudioInput" name="audio_blob">
            </form>
        @else
            <p class="text-danger">Error: Forum post not found.</p>
        @endif
    </div>
</div>
