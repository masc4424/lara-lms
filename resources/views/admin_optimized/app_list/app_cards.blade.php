@if(count($apps) > 0)
    @foreach($apps as $index => $app)
        @if($index % 2 == 0)
            <div class="row">
        @endif
        
        <div class="col-6">
            <div class="card">
                <div class="d-flex justify-content-between align-items-start mt-2 mx-2">
                    <div>
                        <small class="text-muted text-uppercase">Client Name</small>
                        <div class="fw-semibold">{{ $app->client_name }}</div>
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
            </div>
        </div>
        
        @if($index % 2 == 1 || $loop->last)
            </div>
        @endif
    @endforeach
@else
    <div class="col-12 text-center">
        <p class="text-muted">No apps found for the selected criteria.</p>
    </div>
@endif