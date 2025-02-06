<!-- Reply Box -->
<!-- <div class="card mt-3">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div class="avatar-wrapper">
                <div class="avatar me-2">
                    <span class="avatar-initial rounded-circle bg-label-success">M</span>
                </div>
            </div>
            <input type="text" class="form-control me-2" placeholder="Write a Reply...">
            <button class="btn btn-primary">Post</button>
        </div>
    </div>
</div> -->

<!-- Comment Form -->
<div class="card mt-3">
    <div class="card-body">
        <form action="" method="POST">
            @csrf
            <input type="hidden" name="forum_post_id" value="">
            <div class="d-flex align-items-center">
                <div class="avatar-wrapper">
                    <div class="avatar me-2">
                        <span class="avatar-initial rounded-circle bg-label-success">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </span>
                    </div>
                </div>
                <input type="text" name="comment" class="form-control me-2" placeholder="Write a Comment..." required>
                <button type="submit" class="btn btn-primary">Post</button>
            </div>
        </form>
    </div>
</div>
