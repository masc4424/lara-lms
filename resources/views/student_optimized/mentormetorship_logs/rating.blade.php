<div class="offcanvas-header">
  <h6 class="offcanvas-title" id="rateSessionLabel">{{ __('adminstaticword.RateSession') }}</h6>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body px-5">
  <form action="{{ route('student.mentorship.rating.store') }}" method="POST" id="ratingForm">
    @csrf
    <input type="hidden" name="mentor_diractory_id" value="{{ $mentor_diractory_id }}">
    <input type="hidden" name="number_of_rating" id="ratingValue">
    <input type="hidden" name="reason_esc" id="reasonEsc">
    
    <div class="d-flex justify-content-start gap-5 mb-4">
      @for ($i = 1; $i <= 5; $i++)
        <i class="ti ti-star fs-4 text-secondary rate-star" data-value="{{ $i }}" style="cursor: pointer;"></i>
      @endfor
    </div>
  
    <div class="d-flex flex-wrap gap-2">
      @php
        $tags = ['Good Communication', 'Empathic', 'Friendly'];
      @endphp
      @foreach($tags as $index => $tag)
        <button type="button" class="btn btn-outline-primary btn-sm tag-btn"
                data-value="{{ $index+1 }}">{{ $tag }}</button>
      @endforeach
    </div>
  
    <div class="d-flex justify-content-end gap-3 mt-4">
      <button type="button" class="btn btn-outline-primary" data-bs-dismiss="offcanvas">{{ __('adminstaticword.Back') }}</button>
      <button type="submit" class="btn btn-primary">{{ __('adminstaticword.Submit') }}</button>
    </div>
  </form>  
</div>