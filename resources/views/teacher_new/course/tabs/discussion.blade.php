<div class="card text-center mt-3">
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
    
        <a href="{{ route('teacher.course.create_discussion', $row->id) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Discussion
        </a>
    </div>
</div>