<input type="hidden" name="app_type" value="{{ $appType }}">
<input type="hidden" name="type" value="{{ $type }}">
<input type="hidden" name="app_id" value="{{ $app->id ?? '' }}">

<div class="mb-3">
    <label class="form-label">App Name</label>
    <input type="text" class="form-control" name="app_name" value="{{ $app->name ?? '' }}" placeholder="Enter App Name" required>
</div>

@if($appType == 'sso' && $type == 's')
    <div class="mb-3">
        <label class="form-label">Callback URL (Optional)</label>
        <input type="url" class="form-control" name="callback_url" value="{{ $app->redirect ?? '' }}" placeholder="Enter Callback URL">
    </div>
@endif

@if(($appType == 'sso' && $type == 'r') || ($appType == 'rest_api' && $type == 'r'))
    <div class="mb-3">
        <label class="form-label">API Key</label>
        <input type="text" class="form-control" name="register_key" value="{{ $app->reciver_secret ?? '' }}" placeholder="Enter API key" required>
    </div>
@endif

@if($appType == 'rest_api' && $type == 'r')
    <div class="mb-3">
        <label class="form-label">Receiver Type</label>
        <select class="form-select" name="reciever" id="receiverType" required>
            <option value="">Select Receiver Type</option>
            <option value="central" {{ isset($app) && $app->reciever == 'central' ? 'selected' : '' }}>Central</option>
            <option value="others" {{ isset($app) && $app->reciever == 'others' ? 'selected' : '' }}>Others</option>
        </select>
    </div>
@endif

@if(($appType == 'sso' && $type == 'r') || ($appType == 'rest_api' && $type == 'r'))
  <div class="mb-3">
        <label class="form-label">Receiver Code</label>
        <input type="text" class="form-control" name="receiver_code" value="{{ $app->receiver_code ?? '' }}" placeholder="Enter Receiver Code" required>
    </div>
@endif