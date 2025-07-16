@if(count($apps) > 0)
    @foreach(array_chunk($apps->all(), 2) as $appPair)
            @foreach($appPair as $app)
                <div class="col-6">
                    <div class="card">
                        @if(isset($app->external_api_name))
                            <div class="card-body">
                                <div class="text-end">
                                    <div class="dropdown d-inline-block">
                                        <button type="button" class="btn dropdown-toggle hide-arrow pt-0" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end shadow">
                                            {!! $app->actions !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted text-uppercase">External Api Name</small>
                                        <div class="fw-semibold">
                                            {{ $app->external_api_name }}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted text-uppercase">API Domain Name</small>
                                        <div class="fw-semibold">
                                            {{ $app->api_domain_name ?? 'N/A' }}
                                        </div>
                                    </div>
                                    
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <small class="text-muted text-uppercase">API Endpoint</small>
                                        <div class="fw-semibold">
                                            {{ $app->api_endpoint ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <small class="text-muted text-uppercase">{{ __('adminstaticword.APIHeaders') }}</small>
                                        <div class="fw-semibold">
                                            @if(isset($app->parameters) && is_array($app->parameters) && count($app->parameters) > 0)
                                                @foreach($app->parameters as $parameter)
                                                    @php
                                                        $key = $parameter['param_key'] ?? null;
                                                        $value = $parameter['param_value'] ?? null;
                                                    @endphp

                                                    @if(!empty($key) && !empty($value))
                                                        {{ $key }}: {{ $value }}<br>
                                                    @else
                                                        N/A<br>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="d-flex justify-content-between align-items-start mt-2 mx-2">
                                <div>
                                    <small class="text-muted text-uppercase">
                                    @if($app->type === 's')
                                        Client Name
                                    @else
                                        Receiver Name
                                    @endif
                                    @if($app->client_code != 'N/A') <i class="ti ti-copy cursor-pointer text-primary" onclick="copyToClipboard('client-code-{{ $app->id }}')"></i> @endif
                                    </small>
                                    <div class="fw-semibold">
                                        @if($app->type === 'r')
                                            @if($app->reciever === 'central')
                                                <span>Central</span>
                                            @elseif($app->receiver_client_name === 'NA')
                                                <span class="text-danger">{{ $app->receiver_client_name }}</span>
                                            @else
                                                {{ $app->receiver_client_name }}
                                            @endif
                                        @elseif($app->type === 's')
                                            @if($app->client_name === 'NA')
                                                <span class="text-danger">{{ $app->client_name }}</span>
                                            @else
                                                {{ $app->client_name }}
                                            @endif
                                        @else
                                            <span class="text-danger">NA</span>
                                        @endif
                                        @if($app->client_code != 'N/A') (<span id="client-code-{{ $app->id }}">{{$app->client_code}}</span>) @endif
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted text-uppercase">App Name</small>
                                    <div class="{{ empty($app->name) ? 'text-danger' : 'fw-semibold' }}">
                                        {{ empty($app->name) ? 'NA' : $app->name }}
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button type="button" class="btn dropdown-toggle hide-arrow pt-0" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                    {!! $app->actions !!}
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3 mx-2 d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-uppercase">
                                    API Key &nbsp;
                                    <i class="ti ti-copy cursor-pointer text-primary" onclick="copyToClipboard('api-key-{{ $app->id }}')"></i>
                                </small>
                                <div class="fw-semibold text-break" id="api-key-{{ $app->id }}">
                                    @if($app->type === 'r' && isset($app->reciver_secret))
                                        {{ $app->reciver_secret }}
                                    @else
                                        {{ $app->secret }}
                                    @endif
                                </div>
                            </div>
                            </div>

                            <div class="mt-3 mx-2 mb-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted text-uppercase">
                                        Call Back URL &nbsp;
                                        <i class="ti ti-copy cursor-pointer text-primary" onclick="copyToClipboard('callback-url-{{ $app->id }}')"></i>
                                    </small>
                                    <div id="callback-url-{{ $app->id }}" class="{{ empty($app->redirect) || $app->redirect == 'N/A' ? 'text-danger' : 'fw-semibold text-break' }}">
                                        {{ empty($app->redirect) ? 'NA' : ($app->redirect == 'N/A' ? 'NA' : $app->redirect) }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                
            @endforeach
        </div>
    @endforeach
@else
    <div class="col-12 text-center">
        <p class="text-muted">No apps found for the selected criteria.</p>
    </div>
@endif