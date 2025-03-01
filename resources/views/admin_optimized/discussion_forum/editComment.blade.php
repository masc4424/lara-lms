<div class="form-group">
    <label for="editCommentInput" class="form-label">Comment</label>
    
    <div class="d-flex align-items-center">
        <input type="text" class="form-control me-2" id="editCommentInput" name="comment" value="{{ old('comment', $comment->comment) }}" required>
        
      
        <i class="speech-to-audio ti ti-microphone ti-sm cursor-pointer me-2" id="editRecordAudio"></i>

      
        <div class="dropdown me-2">
            <button class="btn" type="button" id="editOptionsMenu" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="editOptionsMenu">
                <li>
                    <button class="dropdown-item speech-to-text" id="editRecordToText">
                        <i class="ti ti-microphone"></i> Speech to Text
                    </button>
                </li>
            </ul>
        </div>

    
        <audio id="editAudioPlayer" controls style="display: none;"></audio>
    </div>

    <input type="hidden" id="editAudioBlobInput" name="audio_blob">
</div>