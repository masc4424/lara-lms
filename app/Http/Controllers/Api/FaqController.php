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

class FaqController extends BaseController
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

          $faqCategories = $faqCategories->where(function($con) use ($clientId){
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

  public function getFaqs(Request $request)
	{
    
		try {
      $user_details = Auth::User();
			$userId = $user_details->id;
      $userType = getUserTypeByAPI($userId);
			$clientId = $user_details->client_id;

      $category_id = $request->has('faq_category_id') ? $request->get('faq_category_id') : '';
			$page = $request->has('pageNo') ? $request->get('pageNo') : 1;
			$limit = $request->has('limit') ? $request->get('limit') : 10;

      $faqs = FaqModel::select([
            'adm_tran_faq.faq_id as id',
            'adm_tran_faq.question as faq_qsn',
            'adm_tran_faq.answer as faq_ans',
          ])          
          ->orderBy('adm_tran_faq.faq_id')
          ->where('adm_tran_faq.platforms_mobile','y')

          ->when($userType === 's', function ($query) {
            // Only include faq entries where users_support_students is 'y'
            return $query->where('adm_tran_faq.users_support_students', 'y');
          })

          ->when($userType === 't', function ($query) {
            // Only include faq entries where users_support_students is 'y'
            return $query->where('adm_tran_faq.users_support_teacher', 'y');
          })

          ->when($userType === 'op', function ($query) {
            // Only include faq entries where users_support_staff is 'y'
            return $query->where('adm_tran_faq.users_support_staff', 'y');
          })

          ->where('adm_tran_faq.is_active','y');

          if(!empty($category_id)) {
            $faqs = $faqs->where('adm_tran_faq.faq_categories_id', $category_id);
          }

          $faqs = $faqs->where(function($con) use ($clientId){
            $con->where('adm_tran_faq.client_id', $clientId)
              ->orWhere('adm_tran_faq.client_id', '1');
          });         
          

        $this->data['total_record'] = $faqs->count();
        $faqs = $faqs->limit($limit)->offset(($page - 1) * $limit);

        $this->data['faq'] = $faqs->get();
			  return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
	}

}