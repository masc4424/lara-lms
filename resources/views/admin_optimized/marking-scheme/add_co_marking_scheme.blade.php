<div class="">
    <h6 class="text-center fw-bold mb-3">{{ $co_title }}</h6>

    <div class="accordion" id="coAccordion">
        @foreach ($co_list as $index => $co)
            <div class="accordion-item mb-2 card">
                <h2 class="accordion-header" id="heading{{ $index }}">
                    <div class="align-items-center d-flex form-check fs-6 ms-3 py-2">
                        <input class="form-check-input" type="checkbox" name="co_ids[]" 
                               value="{{ $co->co_id }}" id="check{{ $index }}"
                               @if(isset($selected_cos) && in_array($co->co_id, $selected_cos)) checked @endif>
                        <button class="accordion-button collapsed flex-grow-1" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
                                aria-expanded="false" aria-controls="collapse{{ $index }}">
                            <b>{{ $co->co_name }}</b>
                        </button>
                    </div>
                </h2>
                <div id="collapse{{ $index }}" class="accordion-collapse collapse"
                     aria-labelledby="heading{{ $index }}" data-bs-parent="#coAccordion">
                    <div class="accordion-body">
                        <small>{{ $co->description ?? 'No description available.' }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
