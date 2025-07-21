<ul id="progressbar">

    @php
    if(Auth::User()->client_id ==1)
    {
    $with = 'width: 25%';
    }
    else
    {
    $with = 'width: 33.33%';
    }
    @endphp

    <a href="{{Route('client.edit',$client_per_info->client_id)}}" ><li  id="account" style="{{$with}}" class="{{$active_tab == 1 ? 'active' : ''}}"><strong>Client Information</strong></li></a>



    @if(Auth::User()->client_id ==1)

    <a href="{{Route('client.package',$client_per_info->client_id)}}">
    	<li id="personal" style="{{$with}}" class="{{$active_tab == 2 ? 'active' : ''}}"><strong>{{ __('adminstaticword.Package') }}</strong></li>
	</a>
    @endif

	<a href="{{Route('client.user',$client_per_info->client_id)}}">
    	<li id="payment" style="{{$with}}" class="{{$active_tab == 3 ? 'active' : ''}}"><strong>Access Credentials</strong></li>
	</a>

	<a href="{{Route('client.accessPermission',$client_per_info->client_id)}}">

    	<li id="confirm" style="{{$with}}" class="{{$active_tab == 4 ? 'active' : ''}}"><strong>Access Permission</strong></li>
    </a>	
</ul>