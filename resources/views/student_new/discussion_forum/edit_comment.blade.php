<div class="comment-card-edit mt-3">
    <div class="comment-body-edit">
        @if(isset($discussion) && $discussion)
          <form action="{{ route('student.discussion_forum.editComment', $comment->forum_post_comment_id) }}" method="POST" enctype="multipart/form-data">
          @csrf
              <input type="hidden" name="delete_audio" id="deleteAudioFlag" value="0">
                <input type="hidden" name="forum_post_id" value="{{ $discussion->forum_post_id }}">
                <input type="hidden" name="parent_forum_post_comment" value="{{ $parentCommentId ?? 0 }}">

                <div class="comment-input-group-edit d-flex align-items-center w-100 mx-xl-n3" style="gap: 8px;">
                    <div class="user-avatar-wrapper-edit">
                        <div class="badge bg-label-success me-2 rounded-circle user-avatar-edit">
                            @if(!empty(Auth::user()->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/' . Auth::user()->user_img))
                                <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/' . Auth::user()->user_img) }}" 
                                    alt="User Avatar" 
                                    class="rounded-circle avatar_size_comment"
                                    style="height: 35px; width: 35px;">
                            @else
                                <span class="user-avatar-initial-edit rounded-circle bg-label-success">
                                    {{ strtoupper(substr(Auth::user()->full_name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex-grow-1 comment_new_edit col-md-4 col-lg-4">
                        <input type="text" id="commentTextBoxEdit" name="comment" class="form-control-edit me-2" 
                        placeholder="Write a Comment..." 
                        value="{{ $comment->comment ?? '' }}">
                    </div>
                     <!-- Add this value -->  
                      <i class="audio-record-btn-edit ti ti-microphone ti-sm cursor-pointer me-2" 
                       id="startRecordingEdit" 
                       style="{{ isset($comment->audio_blob) ? 'display:none' : '' }}"></i>
                    <i class="audio-delete-btn-edit ti ti-trash ti-sm cursor-pointer me-2 text-danger" 
                       id="deleteRecordingEdit" 
                       style="{{ isset($comment->audio_blob) ? 'display:inline-block' : 'display:none' }}"></i>

                    <div class="recording-controls-edit btn-group" role="group" aria-label="Recording Controls" id="recordingContainerEdit" style="display:none">
                        <button type="button" class="btn btn-outline-secondary waves-effect" id="pauseRecordingEdit" disabled style="padding: 7px 14px;">
                            <i class="ti ti-player-pause"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary waves-effect" id="resumeRecordingEdit" disabled style="padding: 7px 14px; display:none;">
                            <i class="ti ti-player-play-filled"></i>
                        </button>
                        <button class="btn btn-primary waves-effect waves-light" id="recordingStatusEdit" type="button" disabled style="width:207px">
                            <span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Recording...
                        </button>
                        <button type="button" class="btn btn-outline-secondary waves-effect" id="stopRecordingEdit" disabled style="padding: 7px 14px;">
                            <i class="ti ti-player-stop-filled"></i>
                        </button>
                    </div>

                    <div class="options-dropdown-edit dropdown me-2">
                        <button class="btn" type="button" id="optionsDropdownBtnEdit" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="optionsDropdownBtnEdit">
                            <li>
                                <button class="dropdown-item speech-to-text-btn-edit" id="convertSpeechToTextEdit">
                                    <i class="ti ti-microphone"></i> Speech to Text
                                </button>
                            </li>
                        </ul>
                    </div>

                    @if(isset($comment->audio_blob))
                    <audio id="audioPlaybackEdit" controls style="display:inline-block;">
                        <source src="{{ $audioUrl }}" type="audio/mpeg">
                    </audio>
                    <input type="hidden" id="existingAudioPath" value="{{ $comment->audio_blob }}">
                    @else
                    <audio id="audioPlaybackEdit" controls style="display:none;"></audio>
                    @endif

                    <button type="submit" class="btn btn-primary">Update</button>
                </div>

                <input type="hidden" id="recordedAudioInputEdit" name="audio_blob">
            </form>
        @else
            <p class="text-danger">Error: Forum post not found.</p>
        @endif
    </div>
</div>