<div class="favorite-list-item">
    @if($user)
        @if(!empty($user->user_img))
        <div class="avatar av-m"
        style="background-image: url('{{App\Helpers\ImageHelper::file_exists_check('profile_img/'.$user->user_img)}}');">
        </div>
        @else
        <div class="avatar-wrapper">
            <div class="me-2">
                <span class="avatar-initial rounded-circle bg-label-success">{{substr(strtoupper($user->fname), 0, 1)}}</span>
            </div>
        </div>
        @endif
    @endif
</div>
