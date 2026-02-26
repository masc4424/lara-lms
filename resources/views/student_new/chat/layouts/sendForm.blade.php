<div class="messenger-sendCard form-control">
    <form id="message-form" method="POST" action="{{ route('send.message') }}" enctype="multipart/form-data">
        @csrf
        <textarea readonly='readonly' name="message" class="m-send app-scroll" placeholder="Type your message here.."></textarea>
        <label><i class="ti ti-photo ti-sm cursor-pointer"></i><input disabled='disabled' type="file" class="upload-attachment" name="file" accept=".{{implode(', .',config('chatify.attachments.allowed_images'))}}, .{{implode(', .',config('chatify.attachments.allowed_files'))}}" /></label>
        <button class="emoji-button  mt-1"><i class="far fa-smile"></i></button>
        
        <button disabled='disabled' class="btn btn-primary d-flex send-msg-btn waves-effect waves-light send-button"><i class="ti ti-send me-md-1 me-0"></i> <span class="align-middle d-md-inline-block d-none">Send</span></button>
    </form>
    <div class="block-msg" style="display:none;">You have disabled this contact .
        <span class="block-msg-under-div"></span>
    </div>
</div>
