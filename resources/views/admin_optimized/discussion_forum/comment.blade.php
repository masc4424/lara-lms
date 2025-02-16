<!-- Comment Form -->
<div class="card mt-3">
    <div class="card-body">
        @if(isset($discussion) && $discussion)
            <form action="{{ route('discussion_forum.comment') }}" method="POST">
                @csrf
                <input type="hidden" name="forum_post_id" value="{{ $discussion->forum_post_id }}">
                <input type="hidden" name="parent_forum_post_comment" value="{{ $parentCommentId ?? 0 }}"> <!-- Added Parent Comment ID -->

                <div class="d-flex align-items-center">
                    <div class="avatar-wrapper">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded-circle bg-label-success">
                                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Comment Input -->
                    <input type="text" id="commentInput" name="comment" class="form-control me-2" placeholder="Write a Comment..." required>
                    <!-- Speech to Audio Button (Always Visible) -->
                    <i class="speech-to-audio ti ti-microphone ti-sm cursor-pointer me-2" id="recordAudio"></i>
                    
                    <!-- Three-dot menu for dropdown -->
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

                    <!-- Audio Player (Hidden by default) -->
                    <audio id="audioPlayer" controls style="display: none;"></audio>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">Post</button>
                </div>

                <input type="hidden" id="audioBlobInput" name="audio_blob">
            </form>
        @else
            <p class="text-danger">Error: Forum post not found.</p>
        @endif
    </div>
</div>
