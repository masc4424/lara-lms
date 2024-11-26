@extends(view_student.'/layouts.master_chat')

@section('title', $title)
@section('body')

@include(view_student.'.chat.layouts.headLinks')
<div class="app-chat card overflow-hidden">
<div class="messenger">
    {{-- ----------------------Users/Groups lists side---------------------- --}}
    <div class="app-chat-contacts app-sidebar flex-grow-0 border-end">
    <div class="messenger-listView {{ !!$id ? 'conversation-active' : '' }}">
        {{-- Header and search bar --}}
        <div class="m-header sidebar-header">
            <nav>
              {{--  <a href="#"><i class="fas fa-inbox"></i> <span class="messenger-headTitle">MESSAGES</span> </a> !--}}
              <div class="align-items-center d-flex me-3 me-lg-0">

                      <div class="avatar avatar-online flex-shrink-0 avatar avatar-online me-3">
                        @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.Auth::user()['user_img']))
                        <img src='{{AWS_PATH_SHOW}}/profile_img/{{Auth::User()["user_img"]}}' alt class="rounded-circle" />
                        @else
                        <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" />
                        @endif
                      </div>



                {{-- Search input --}}
            <div class="flex-grow-1 input-group input-group-merge rounded-pill">
                <span class="input-group-text" id="basic-addon-search31"><i class="ti ti-search"></i></span>
                <input type="text" class="form-control messenger-search chat-search-input" placeholder="Search" />
            </div>

        </div>

                {{-- header buttons --}}
             {{--   <nav class="m-header-right">
                    <a href="#"><i class="fas fa-cog settings-btn"></i></a>
                    <a href="#" class="listView-x"><i class="fas fa-times"></i></a>
                </nav> !--}}
            </nav>
            
            {{-- Tabs --}}
            {{-- <div class="messenger-listView-tabs">
                <a href="#" class="active-tab" data-view="users">
                    <span class="far fa-user"></span> Contacts</a>
            </div> --}}
        </div>
        {{-- tabs and lists --}}
        <div class="m-body contacts-container sidebar-body">
           {{-- Lists [Users/Group] --}}
           {{-- ---------------- [ User Tab ] ---------------- --}}

           <hr class="container-m-nx m-0">
           <div class="chat-contact-list-item-title">
                        <h5 class="text-primary mb-0 px-4 pt-3 pb-2">Chats</h5>
                      </div>
           <div class="show messenger-tab users-tab app-scroll" data-view="users">
               {{-- Favorites --}}
               <div class="favorites-section" style="display:none;">
                <p class="messenger-title"><span>Favorites</span></p>
                <div class="messenger-favorites app-scroll-hidden"></div>
               </div>
               
               {{-- Saved Messages --}}
           {{--    <p class="messenger-title"><span>Your Space</span></p>
               {!! view(view_student.'.chat.layouts.listItem', ['get' => 'saved']) !!}  !--}}
               {{-- Contact --}}
              {{-- <p class="messenger-title"><span>All Messages</span></p>  !--}}

               


               <div class="listOfContacts" style="width: 100%;position: relative;"></div>
           </div>
             {{-- ---------------- [ Search Tab ] ---------------- --}}
           <div class="messenger-tab search-tab app-scroll" data-view="search">
                {{-- items --}}
                <p class="messenger-title"><span>Search</span></p>
                <div class="search-records">
                    <p class="message-hint center-el search-left-msg"><span>No more chats found. Please search a person to start a new conversation.</span></p>
                </div>
             </div>
        </div>
    </div>
    </div>
    {{-- ----------------------Messaging side---------------------- --}}
    <div class="messenger-messagingView">
        {{-- header title [conversation name] amd buttons --}}
        <div class="m-header m-header-messaging">
            <nav class="chatify-d-flex chatify-justify-content-between chatify-align-items-center">
                {{-- header back button, avatar and user name --}}
                <div class="chatify-d-flex chatify-justify-content-between chatify-align-items-center">
                    <a href="#" class="show-listView"><i class="fas fa-arrow-left"></i></a>
                    <div class="avatar av-s header-avatar" style="margin: 0px 10px; margin-top: -5px; margin-bottom: -5px;">
                    </div>
                    <a href="#" class="user-name">{{ config('chatify.name') }}</a>
                </div>
                {{-- header buttons --}}
                <nav class="m-header-right" style="display:none;">
                 {{--   <a href="#" class="add-to-favorite"><i class="fas fa-star"></i></a>
                    <a href="{{ route('admin.index') }}"><i class="fas fa-home"></i></a>
                    <a href="#" class="show-infoSide"><i class="fas fa-info-circle"></i></a> !--}}


                    <div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                            <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end m-0" data-popper-placement="bottom-end">

                            <a href="javascript:;" class="dropdown-item show-infoSide">View Profile</a>

                            <div class="dropdown-divider"></div>

                            <a id="block_contact" href="javascript:;" class="dropdown-item form-open" data-type="add" data-blocked-user-id="" data-structure="0" data-parent-structure="0" data-title="{{ __('adminstaticword.Block') }} / {{ __('adminstaticword.Unblock') }}">{{ __('adminstaticword.Block') }} this user</a>


                            <a id="unblock_contact" href="javascript:;" class="dropdown-item" style="display:none;" data-type="add" data-blocked-user-id="" data-structure="0" data-parent-structure="0" data-title="{{ __('adminstaticword.Block') }} / {{ __('adminstaticword.Unblock') }}">{{ __('adminstaticword.Unblock') }} this user</a>





                            <div class="dropdown-divider"></div>

                            <a href="javascript:;" class="dropdown-item delete-conversation-dd">Clear Chat</a>

                            
                        </div>
                    </div>

                </nav>
            </nav>
            {{-- Internet connection --}}
            <div class="internet-connection">
                <span class="ic-connected">Connected</span>
                <span class="ic-connecting">Connecting...</span>
                <span class="ic-noInternet">No internet access</span>
            </div>
        </div>

        <hr class="container-m-nx m-0">

        {{-- Messaging area --}}
        <div class="m-body messages-container app-scroll empty-content-color">
            <div class="messages">
                <p class="message-hint center-el search-middle-msg"><span>Kickstart your conversations by searching the  person in the left panel !</span>

                    <img class="search-middle-img" src="../theme/assets/img/chat/empty_img.png">

                </p>

            </div>
            {{-- Typing indicator --}}
            <div class="typing-indicator">
                <div class="message-card typing">
                    <div class="message">
                        <span class="typing-dots">
                            <span class="dot dot-1"></span>
                            <span class="dot dot-2"></span>
                            <span class="dot dot-3"></span>
                        </span>
                    </div>
                </div>
            </div>

        </div>
        {{-- Send Message Form --}}
        @include(view_student.'.chat.layouts.sendForm')
    </div>
    {{-- ---------------------- Info side ---------------------- --}}
    <div class="messenger-infoView app-scroll" style="display: none;">
        {{-- nav actions --}}
        <nav>
            <p>User Details</p>
            <a href="#"><i class="fas fa-times"></i></a>
        </nav>
        {!! view(view_student.'.chat.layouts.info')->render() !!}
    </div>
</div>
</div>

<script>
var restrictedWords = {!! (SLANGLANGUAGE) !!};
</script>



@include(view_student.'.chat.layouts.modals')
@include(view_student.'.chat.layouts.footerLinks')

@endsection


