<?php

namespace App\Chatify\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Response;
use App\Models\User;
use App\Models\ChMessage as Message;
use App\Models\ChFavorite as Favorite;
use App\Chatify\Facades\ChatifyMessenger as Chatify;
//use App\Chatify\ChatifyMessenger as Chatify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Str;
use App\AcademicStructureUserRoleModel;
use Illuminate\Support\Facades\Storage;
use App\ChatBlockUserModel;


class MessagesController extends Controller
{
    protected $perPage = 30;

    /**
     * Authenticate the connection for pusher
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function pusherAuth(Request $request)
    {
        return Chatify::pusherAuth(
            $request->user(),
            Auth::user(),
            $request['channel_name'],
            $request['socket_id']
        );
    }

    /**
     * Returning the view of the app with the required data.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index( $id = null)
    {

        $view_folder = Chatify::chat_view_folder();

        $messenger_color = Auth::user()->messenger_color;
        return view($view_folder.'.chat.app', [
            'id' => $id ?? 0,
            'messengerColor' => $messenger_color ? $messenger_color : Chatify::getFallbackColor(),
            'dark_mode' => Auth::user()->dark_mode < 1 ? 'light' : 'dark',
            'title' => 'Chat'
        ]);
    }




    /**
     * Fetch data (user, favorite.. etc).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function idFetchData(Request $request)
    {

        $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id');
          $account_role = $account_role ->join('adm_tran_academic_struct as as', 'as.academic_struct_id', 'adm_trn_academic_structure_user_role.academic_struct_id');
          $account_role = $account_role->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id');
          $account_role = $account_role->select('cr.role_name','as.name as account_name','adm_trn_academic_structure_user_role.academic_structure_user_role_id as id','adm_trn_academic_structure_user_role.user_id')->where('adm_trn_academic_structure_user_role.user_id', $request['id'])->get();

          //dd($account_role);

        $favorite = Chatify::inFavorite($request['id']);
        $fetch = User::where('id', $request['id'])->where('client_id', Auth::user()->client_id)->first();
        if($fetch){
            //$userAvatar = Chatify::getUserWithAvatar($fetch)->avatar;
            $userAvatar = $fetch->user_img;
        }

        $block_user = ChatBlockUserModel::where('blocker_id',Auth::User()->id)
                                    ->where('blocked_id',$request['id'])->first();

        if(isset($block_user))
        {
            $block_user = 'y';
        }
        else
        {   
            $block_user = 'n';
        }

        $chat_block_user = ChatBlockUserModel::where('blocker_id', Auth::user()->id)->where('blocked_id', $request['id'])->where('client_id', Auth::user()->client_id)->first();

        if(isset($chat_block_user))
        {
            if($chat_block_user->block_type == 'y')
            {
                $user_block_by_you = 'y';
                $reason_for_block = $chat_block_user->reason_for_block;
            }
            else
            {
                $user_block_by_you = 'n';
                $reason_for_block = '';
            }            
        }
        else
        {
            $user_block_by_you = 'n';
            $reason_for_block = '';
        }

        return Response::json([
            'firstchar' => substr(strtoupper($fetch->fname), 0, 1),
            'awspath_show' => AWS_PATH_SHOW . '/profile_img/',
            'favorite' => $favorite,
            'fetch' => $fetch ?? null,
            'user_avatar' => $userAvatar ?? '',
            'full_name' => $fetch->full_name,
            'prifile_type' => $account_role,
            'user_block_by_you' => $user_block_by_you,
            'reason_for_block' => $reason_for_block,
            'block_user' => $block_user
        ]);
    }

    /**
     * This method to make a links for the attachments
     * to be downloadable.
     *
     * @param string $fileName
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|void
     */
    public function download($fileName)
    {
        $filePath = config('chatify.attachments.folder') . '/' . $fileName;
        if (Chatify::storage()->exists($filePath)) {
            return Chatify::storage()->download($filePath);
        }
        return abort(404, "Sorry, File does not exist in our server or may have been deleted!");
    }

    /**
     * Send a message to database
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function send(Request $request)
    {
        // default variables
        $error = (object)[
            'status' => 0,
            'message' => null
        ];
        $attachment = null;
        $attachment_title = null;

        // if there is attachment [file]
        if ($request->hasFile('file')) {
            // allowed extensions
            $allowed_images = Chatify::getAllowedImages();
            $allowed_files  = Chatify::getAllowedFiles();
            $allowed        = array_merge($allowed_images, $allowed_files);

            $file = $request->file('file');
            // check file size
            if ($file->getSize() < Chatify::getMaxUploadSize()) {
                if (in_array(strtolower($file->extension()), $allowed)) {
                    // get attachment name
                    $attachment_title = $file->getClientOriginalName();
                    // upload attachment and store the new name
                    $attachment = Str::uuid() . "." . $file->extension();

                    $folder = config('chatify.attachments.folder');
                    $disk = config('chatify.storage_disk_name');

                    if (!Storage::disk($disk)->exists($folder)) {
                        Storage::disk($disk)->makeDirectory($folder);
                    }


                    $file->storeAs(config('chatify.attachments.folder'), $attachment, config('chatify.storage_disk_name'));
                } else {
                    $error->status = 1;
                    $error->message = "File extension not allowed!";
                }
            } else {
                $error->status = 1;
                $error->message = "File size you are trying to upload is too large!";
            }
        }

        if (!$error->status) {
            $message = Chatify::newMessage([
                'from_id' => Auth::user()->id,
                'to_id' => $request['id'],
                'body' => htmlentities(trim($request['message']), ENT_QUOTES, 'UTF-8'),
                'attachment' => ($attachment) ? json_encode((object)[
                    'new_name' => $attachment,
                    'old_name' => htmlentities(trim($attachment_title), ENT_QUOTES, 'UTF-8'),
                ]) : null,
            ]);
            $messageData = Chatify::parseMessage($message);
            if (Auth::user()->id != $request['id']) {
                Chatify::push("private-chatify.".$request['id'], 'messaging', [
                    'from_id' => Auth::user()->id,
                    'to_id' => $request['id'],
                    'message' => Chatify::messageCard($messageData, true)
                ]);
            }
        }

        // send the response
        return Response::json([
            'status' => '200',
            'error' => $error,
            'message' => Chatify::messageCard(@$messageData),
            'tempID' => $request['temporaryMsgId'],
        ]);
    }

    /**
     * fetch [user/group] messages from database
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function fetch(Request $request)
    {
        $query = Chatify::fetchMessagesQuery($request['id'])->latest();
        $messages = $query->paginate($request->per_page ?? $this->perPage);
        $totalMessages = $messages->total();
        $lastPage = $messages->lastPage();


        $block_user = ChatBlockUserModel::where('blocker_id',Auth::User()->id)
                                    ->where('blocked_id',$request['id'])->first();

        if(isset($block_user))
        {
            $block_user = 'y';
        }
        else
        {   
            $block_user = 'n';
        }
        


        $response = [
            'total' => $totalMessages,
            'last_page' => $lastPage,
            'last_message_id' => collect($messages->items())->last()->id ?? null,
            'messages' => ''
        ];

        // if there is no messages yet.
        if ($totalMessages < 1) {
            $response['messages'] ='<p class="message-hint center-el"><span>Say \'hi\' and start messaging</span></p>';
            return Response::json($response);
        }
        if (count($messages->items()) < 1) {
            $response['messages'] = '';
            return Response::json($response);
        }
        $allMessages = null;
        foreach ($messages->reverse() as $message) {
            $allMessages .= Chatify::messageCard(
                Chatify::parseMessage($message)
            );
        }
        $response['messages'] = $allMessages;
        return Response::json($response);
    }

    /**
     * Make messages as seen
     *
     * @param Request $request
     * @return JsonResponse|void
     */
    public function seen(Request $request)
    {
        // make as seen
        $seen = Chatify::makeSeen($request['id']);
        // send the response
        return Response::json([
            'status' => $seen,
        ], 200);
    }

    /**
     * Get contacts list
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getContacts(Request $request)
    {
        // get all users that received/sent message from/to [Auth user]
        $users = Message::join('users',  function ($join) {
            $join->on('ch_messages.from_id', '=', 'users.id')
                ->orOn('ch_messages.to_id', '=', 'users.id');
        })
        ->leftJoin('adm_tran_chat_block_user as bu', function($join) {
                    $join->on('bu.blocker_id', '=', 'users.id')
                         ->where('bu.blocked_id', '=', Auth::user()->id);
        })
        ->where(function ($q) {
            $q->where('ch_messages.from_id', Auth::user()->id)
            ->orWhere('ch_messages.to_id', Auth::user()->id);
        })
        ->where('users.id','!=',Auth::user()->id)
        ->where('ch_messages.client_id', Auth::user()->client_id)

        ->whereNull('bu.chat_block_user_id')

        ->select('users.*',DB::raw('MAX(ch_messages.created_at) max_created_at'))
        ->orderBy('max_created_at', 'desc')
        ->groupBy('users.id')
        ->paginate($request->per_page ?? $this->perPage);

        $usersList = $users->items();

        if (count($usersList) > 0) {
            $contacts = '';
            foreach ($usersList as $user) {
                $contacts .= Chatify::getContactItem($user);
            }
        } else {
            $contacts = '<p class="message-hint center-el empty-contact-list"><span>Your contact list is empty</span></p>';
        }

        return Response::json([
            'contacts' => $contacts,
            'total' => $users->total() ?? 0,
            'last_page' => $users->lastPage() ?? 1,
        ], 200);
    }

    /**
     * Update user's list item data
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updateContactItem(Request $request)
    {
        // Get user data
        $user = User::where('id', $request['user_id'])->where('client_id', Auth::user()->client_id)->first();
        if(!$user){
            return Response::json([
                'message' => 'User not found!',
            ], 401);
        }
        $contactItem = Chatify::getContactItem($user);

        // send the response
        return Response::json([
            'contactItem' => $contactItem,
        ], 200);
    }

    /**
     * Put a user in the favorites list
     *
     * @param Request $request
     * @return JsonResponse|void
     */
    public function favorite(Request $request)
    {
        $userId = $request['user_id'];
        // check action [star/unstar]
        $favoriteStatus = Chatify::inFavorite($userId) ? 0 : 1;
        Chatify::makeInFavorite($userId, $favoriteStatus);

        // send the response
        return Response::json([
            'status' => @$favoriteStatus,
        ], 200);
    }

    /**
     * Get favorites list
     *
     * @param Request $request
     * @return JsonResponse|void
     */
    public function getFavorites(Request $request)
    {
        $view_folder = Chatify::chat_view_folder();
        $favoritesList = null;
        $favorites = Favorite::where('user_id', Auth::user()->id);
        foreach ($favorites->get() as $favorite) {
            // get user data
            $user = User::where('id', $favorite->favorite_id)->first();
            $favoritesList .= view($view_folder.'.chat.layouts.favorite', [
                'user' => $user,
            ]);
        }
        // send the response
        return Response::json([
            'count' => $favorites->count(),
            'favorites' => $favorites->count() > 0
                ? $favoritesList
                : 0,
        ], 200);
    }

    /**
     * Search in messenger
     *
     * @param Request $request
     * @return JsonResponse|void
     */
    public function search(Request $request)
    {
        $view_folder = Chatify::chat_view_folder();
        $getRecords = null;
        $input = trim(filter_var($request['input']));
        $records = User::leftJoin('adm_tran_chat_block_user as bu', function($join) {
                    $join->on('bu.blocker_id', '=', 'users.id')
                         ->where('bu.blocked_id', '=', Auth::user()->id);
                    })
                    ->where('users.id','!=',Auth::user()->id)
                    ->where('users.client_id', Auth::user()->client_id)
                    ->where('users.full_name', 'LIKE', "%{$input}%")
                    ->whereNull('bu.chat_block_user_id')
                    ->paginate($request->per_page ?? $this->perPage);
        foreach ($records->items() as $record) {
            $getRecords .= view($view_folder.'.chat.layouts.listItem', [
                'get' => 'search_item',
                'user' => Chatify::getUserWithAvatar($record),
            ])->render();
        }
        if($records->total() < 1){
            $getRecords = '<p class="message-hint center-el"><span>Nothing to show.</span></p>';
        }
        // send the response
        return Response::json([
            'records' => $getRecords,
            'total' => $records->total(),
            'last_page' => $records->lastPage()
        ], 200);
    }

    /**
     * Get shared photos
     *
     * @param Request $request
     * @return JsonResponse|void
     */
    public function sharedPhotos(Request $request)
    {
        $view_folder = Chatify::chat_view_folder();
        $shared = Chatify::getSharedPhotos($request['user_id']);
        $sharedPhotos = null;

        // shared with its template
        for ($i = 0; $i < count($shared); $i++) {
            $sharedPhotos .= view($view_folder.'.chat.layouts.listItem', [
                'get' => 'sharedPhoto',
                'image' => Chatify::getAttachmentUrl($shared[$i]),
            ])->render();
        }
        // send the response
        return Response::json([
            'shared' => count($shared) > 0 ? $sharedPhotos : '<p class="message-hint"><span>Nothing shared yet</span></p>',
        ], 200);
    }

    /**
     * Delete conversation
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteConversation(Request $request)
    {
        // delete
        $delete = Chatify::deleteConversation($request['id']);

        // send the response
        return Response::json([
            'deleted' => $delete ? 1 : 0,
        ], 200);
    }

    /**
     * Delete message
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteMessage(Request $request)
    {
        // delete
        $delete = Chatify::deleteMessage($request['id']);

        // send the response
        return Response::json([
            'deleted' => $delete ? 1 : 0,
        ], 200);
    }

    public function updateSettings(Request $request)
    {
        $msg = null;
        $error = $success = 0;

        // dark mode
        if ($request['dark_mode']) {
            $request['dark_mode'] == "dark"
                ? User::where('id', Auth::user()->id)->where('client_id', Auth::user()->client_id)->update(['dark_mode' => 1])  // Make Dark
                : User::where('id', Auth::user()->id)->where('client_id', Auth::user()->client_id)->update(['dark_mode' => 0]); // Make Light
        }

        // If messenger color selected
        if ($request['messengerColor']) {
            $messenger_color = trim(filter_var($request['messengerColor']));
            User::where('id', Auth::user()->id)
                ->update(['messenger_color' => $messenger_color]);
        }
        // if there is a [file]
        if ($request->hasFile('avatar')) {
            // allowed extensions
            $allowed_images = Chatify::getAllowedImages();

            $file = $request->file('avatar');
            // check file size
            if ($file->getSize() < Chatify::getMaxUploadSize()) {
                if (in_array(strtolower($file->extension()), $allowed_images)) {
                    // delete the older one
                    if (Auth::user()->avatar != config('chatify.user_avatar.default')) {
                        $avatar = Auth::user()->avatar;
                        if (Chatify::storage()->exists($avatar)) {
                            Chatify::storage()->delete($avatar);
                        }
                    }
                    // upload
                    $avatar = Str::uuid() . "." . $file->extension();
                    $update = User::where('id', Auth::user()->id)->update(['avatar' => $avatar]);
                    $file->storeAs(config('chatify.user_avatar.folder'), $avatar, config('chatify.storage_disk_name'));
                    $success = $update ? 1 : 0;
                } else {
                    $msg = "File extension not allowed!";
                    $error = 1;
                }
            } else {
                $msg = "File size you are trying to upload is too large!";
                $error = 1;
            }
        }

        // send the response
        return Response::json([
            'status' => $success ? 1 : 0,
            'error' => $error ? 1 : 0,
            'message' => $error ? $msg : 0,
        ], 200);
    }

    

    /**
     * Set user's active status
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function setActiveStatus(Request $request)
    {
        $activeStatus = $request['status'] > 0 ? 1 : 0;
        $status = User::where('id', Auth::user()->id)->where('client_id', Auth::user()->client_id)->update(['active_status' => $activeStatus]);
        return Response::json([
            'status' => $status,
        ], 200);
    }



    public function block_user(Request $request)
    {
        $this->data['blocked_user_id'] = $request->blocked_user_id;


        $block_user = ChatBlockUserModel::where('blocker_id',Auth::User()->id)
                                    ->where('blocked_id',$request->blocked_user_id)->first();

        $this->data['block_user'] = $block_user;

        if(isset($block_user))
        {
            $user_blocked = 'y';
        }
        else
        {
            $user_blocked = 'n';
        }

        $formHtml = view(view_admin.'.chat.layouts.formBlockUser', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('chat.update_block_user',$request->blocked_user_id), 'user_blocked'=>$user_blocked]);
    }

    public function update_block_user(Request $request, $blocked_user_id)
    {        
        $data = ChatBlockUserModel::where('blocker_id',Auth::User()->id)
                                    ->where('blocked_id',$blocked_user_id)->first();
        if(isset($data))
        {
            if($request->block_type == 'y')
            {
                $data->block_type = $request->block_type;
                $data->reason_for_block = $request->reason_for_block;
                $data->save();
                DB::commit();

                $success = 1;
                $msg = "Contact blocked update successfully.";
                $error = 0;
                if($request->reason_for_block!="")
                {
                   $reason_for_block = $request->reason_for_block; 
                }
                else
                {
                    $reason_for_block = '';
                }
                
            }
            else
            {
                $data->delete();
                DB::commit();

                $success = 1;
                $msg = "Contact blocked remove successfully.";
                $error = 0;
                $reason_for_block = '';
            }
            return Response::json([
                'status' => $success ? 1 : 0,
                'error' => $error ? 1 : 0,
                'message' => $msg,
                'block_type' => $request->block_type,
                'reason_for_block' => $reason_for_block
            ], 200);
        }
        else
        {
            if($request->block_type=='y')
            {
                $SaveData=array(
                'block_type' => $request->block_type,
                'blocker_id' => Auth::User()->id,
                'blocked_id' => $blocked_user_id,
                'reason_for_block' => $request->reason_for_block,
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id
                );
                $isinsert = ChatBlockUserModel::insert($SaveData);


                if(isset($isinsert))
                {
                    $success = 1;
                    $msg = "Contact blocked successfully.";
                    $error = 0; 
                    if($request->reason_for_block!="")
                    {
                       $reason_for_block = $request->reason_for_block; 
                    }
                    else
                    {
                        $reason_for_block = '';
                    }         
                }
                else
                {
                    $success = 0;
                    $msg = "Something went wrong! Please try again";
                    $error = 1;
                    $reason_for_block = '';
                }
            }
            else
            {
                $success = 1;
                $msg = "Contact blocked remove successfully.";
                $error = 0;
                $reason_for_block = '';
            }
            

            return Response::json([
                'status' => $success ? 1 : 0,
                'error' => $error ? 1 : 0,
                'message' => $msg,
                'block_type' => $request->block_type,
                'reason_for_block' => $reason_for_block
            ], 200);
        }
    }



    public function unblock_user(Request $request, $blocked_user_id)
    {
        $data = ChatBlockUserModel::where('blocker_id',Auth::User()->id)
                                    ->where('blocked_id',$blocked_user_id)->first();
        if(isset($data))
        {       
            $data->delete();
            DB::commit();

            $success = 1;
            $msg = "Unblock successfully.";
            $error = 0;
            $reason_for_block = '';
           
            return Response::json([
                'status' => $success ? 1 : 0,
                'error' => $error ? 1 : 0,
                'message' => $msg,
                'reason_for_block' => ''
            ], 200);
        }
    }


    


    
}