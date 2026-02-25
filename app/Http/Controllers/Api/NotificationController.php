<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\FaqCategoryModel;
use App\FaqModel;
use App\Models\NotificationUser;
use App\Helpers\ImageHelper;

class NotificationController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}


	public function faqCategory(Request $request)
	{
    
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

      $faqCategories = FaqCategoryModel::select([
             'adm_mst_faq_categories.faq_categories_id',
             'adm_mst_faq_categories.name AS category_name',
          ])
          ->Join('adm_tran_faq AS faqs', 'adm_mst_faq_categories.faq_categories_id', '=', 'faqs.faq_categories_id')
          ->groupBy('adm_mst_faq_categories.name')
          ->orderBy('adm_mst_faq_categories.faq_categories_id')
          ->orderBy('faqs.faq_id')
          ->where('faqs.platforms_mobile','y')

          ->when($userType === 's', function ($query) {
                // Only include faq entries where users_support_students is 'y'
                return $query->where('faqs.users_support_students', 'y');
            })

          ->when($userType === 't', function ($query) {
              // Only include faq entries where users_support_students is 'y'
              return $query->where('faqs.users_support_teacher', 'y');
          })

          ->when($userType === 'op', function ($query) {
              // Only include faq entries where users_support_staff is 'y'
              return $query->where('faqs.users_support_staff', 'y');
          })
          ->where('faqs.is_active','y');

          $faqCategories = $faqCategories->where(function($con){
            $con->where('faqs.client_id', $clientId)
            ->orWhere('faqs.client_id', '1');
          })         
          
          ->get();

        $this->data['faq_category'] = $faqCategories;
			  return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

  // public function getNotification(Request $request)
	// {
    
	// 	try {
  //     $client_id = Auth::user()->client_id;
  //     $user_id = Auth::user()->id;
	// 		$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
	// 		$limit = $request->has('limit') ? $request->get('limit') : 10;
  //     $notification = NotificationUser::join('adm_trn_notification_headers as nh', 'nh.notification_header_id', '=', 'adm_trn_notification_users.notification_header_id')
  //               ->join('adm_trn_notification_messages as nm', 'nm.notification_header_id', '=', 'nh.notification_header_id')
  //               ->leftJoin('adm_trn_notification_attachments as na', 'na.notification_message_id', '=', 'nm.notification_message_id')
  //               ->where('adm_trn_notification_users.client_id', $client_id)
  //               ->where('adm_trn_notification_users.is_sent', 'y')
  //               ->where('nh.platform', 's')                
  //               ->where('adm_trn_notification_users.user_id', $user_id);                            
  //     $notification = $notification->select('adm_trn_notification_users.is_seen', 'nm.msg_title', 'nm.msg_body', DB::raw("CAST(adm_trn_notification_users.notification_user_id AS UNSIGNED) AS notification_user_id"), 'na.attachment',DB::raw("CAST(nm.notification_message_id AS CHAR) AS notification_message_id"), 
  //               DB::raw("CONCAT('" . AWS_PATH_SHOW . "/notification_file/', na.attachment) AS attachment_path"),'nm.created_at AS notification_date'
  //               );
  //     $notification = $notification->orderBy('nh.created_at', 'desc'); //->get();
  //     $this->data['total_record'] = $notification->count();
  //     $notification = $notification->limit($limit)->offset(($page - 1) * $limit);

  //     $this->data['notification'] = $notification->get();
  //     return $this->sendResponse($this->data,'', 'array');
	// 	}
	// 	catch(Exception $e) {   
	// 		return $this->sendError('Forbidden', 403);
	// 	}
	// }

  public function getNotification(Request $request)
  {
    try {
        $client_id = Auth::user()->client_id;
        $user_id   = Auth::user()->id;
        $page      = $request->get('pageNo', 1);
        $limit     = $request->get('limit', 10);

        $notification = NotificationUser::join(
                'adm_trn_notification_headers as nh',
                'nh.notification_header_id',
                '=',
                'adm_trn_notification_users.notification_header_id'
            )
            ->join(
                'adm_trn_notification_messages as nm',
                'nm.notification_header_id',
                '=',
                'nh.notification_header_id'
            )
            ->leftJoin(
                'adm_trn_notification_attachments as na',
                'na.notification_message_id',
                '=',
                'nm.notification_message_id'
            )
            ->where('adm_trn_notification_users.client_id', $client_id)
            ->where('adm_trn_notification_users.is_sent', 'y')
            ->where('nh.platform', 's')
            ->where('adm_trn_notification_users.user_id', $user_id)
            ->select(
                'adm_trn_notification_users.is_seen',
                'nm.msg_title',
                'nm.msg_body',
                DB::raw("CAST(adm_trn_notification_users.notification_user_id AS UNSIGNED) AS notification_user_id"),
                'na.attachment',
                DB::raw("CAST(nm.notification_message_id AS CHAR) AS notification_message_id"),
                'nm.created_at AS notification_date'
            )
            ->orderBy('nh.created_at', 'desc');

        $this->data['total_record'] = $notification->count();

        $notification = $notification
            ->limit($limit)
            ->offset(($page - 1) * $limit)
            ->get();

        // 👉 Post-process attachments
        $notification->transform(function ($item) use ($client_id) {
            if ($item->attachment) {
                $item->attachment_path = ImageHelper::file_get_path(
                    "notification_file/" . $item->attachment,
                    $client_id
                );
            } else {
                $item->attachment_path = null;
            }
            return $item;
        });

        $this->data['notification'] = $notification;

        return $this->sendResponse($this->data, '', 'array');
    } catch (Exception $e) {
        return $this->sendError('Forbidden', 403);
    }
  }


  public function changeNotificationStatus(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'notification_user_id' => 'required'
    ]);
    if($validator->fails()) {
        return $this->sendError('Invalid Input', 403);
    } else {
        DB::beginTransaction();
        try {
            $data = NotificationUser::findOrFail($request->notification_user_id);
            $data->is_seen = 'y';
            $data->save();
            DB::commit();
    
          return $this->sendResponse('','', 'array');
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return $this->sendError('Something went wrong!', 403);
        }
    }
  }

}