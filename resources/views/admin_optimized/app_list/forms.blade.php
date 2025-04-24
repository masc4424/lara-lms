<input type="hidden" name="app_type" value="{{ $appType }}">
<input type="hidden" name="type" value="{{ $type }}">
<input type="hidden" name="app_id" value="{{ $app->id ?? '' }}">

<div class="form-group mb-3">
    <label class="form-label">App Name<span class="text-danger">*</span></label>
    <input type="text" class="form-control" name="app_name" value="{{ $app->name ?? '' }}" placeholder="Enter App Name" >
</div>

@if($appType == 'sso' && $type == 's')
    <div class="form-group mb-3">
        <label class="form-label">Callback URL (Optional)</label>
        <input type="url" class="form-control" name="callback_url" value="{{ $app->redirect ?? '' }}" placeholder="Enter Callback URL">
    </div>
@endif

@if(($appType == 'sso' && $type == 'r') || ($appType == 'rest_api' && $type == 'r'))
    <div class="form-group mb-3">
        <label class="form-label">API Key<span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="register_key" value="{{ $app->reciver_secret ?? '' }}" placeholder="Enter API key" >
    </div>
@endif

@if($appType == 'rest_api' && $type == 'r')
    <div class="form-group mb-3">
        <label class="form-label">Receiver Type</label>
        <select class="form-select" name="reciever" id="receiverType">
            <option value="">Select Receiver Type</option>
            <option value="central" {{ isset($app) && $app->reciever == 'central' ? 'selected' : '' }}>Central</option>
            <option value="others" {{ isset($app) && $app->reciever == 'others' ? 'selected' : '' }}>Others</option>
        </select>
    </div>
@endif

@if(($appType == 'sso' && $type == 'r') || ($appType == 'rest_api' && $type == 'r'))
  <div class="form-group mb-3">
        <label class="form-label">Receiver Code<span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="receiver_code" value="{{ $app->receiver_code ?? '' }}" placeholder="Enter Receiver Code">
    </div>
@endif