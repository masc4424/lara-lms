<li class="nav-item" role="presentation" data-id="{{ $client['client_id'] }}">
    <a href="javascript:void(0);" class="nav-link btn d-flex flex-column align-items-center justify-content-center border-3 border-solid"
        role="tab" data-bs-toggle="tab" data-bs-target="#navs-orders-id"
        aria-controls="navs-orders-id" aria-selected="true"
        style="width:150px !important; height:170px !important;">
        <h6 class="tab-widget-title mb-0 mt-2">{{ $client['name'] }}</h6>
        <div>
            <img src="{{ $client['full_logo'] ? 'lms_media/client_logo/' . $client['full_logo'] : 'images/logo/default_logo.png' }}"
                alt="{{ $client['name'] }}" class="img-fluid rounded selectable-image">
        </div>
    </a>
</li>