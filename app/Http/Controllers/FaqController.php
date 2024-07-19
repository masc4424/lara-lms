<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use DB;
use App\FaqCategoryModel;
use App\FaqModel;
use Auth;
use Session;

class FaqController extends Controller
{
     public function faq_details(Request $request, $faq_id)
     {
        $this->data['faq_details'] = FaqModel::find($faq_id);
        $this->data['title'] = 'Details';
        //$this->data['parent_title'] = __('adminstaticword.Staff');
        //$this->data['route_list'] = route('user.index');
        return view(view_admin.'.faq.faq_details',$this->data);
     }
     public function create(Request $request)
     {
          if($request->ajax()) {
               
               DB::beginTransaction();
               try {
                    
                   $users_support_staff = $request->has('users_support_staff') ? 'y' : 'n';
                   $users_support_teacher = $request->has('users_support_teacher') ? 'y' : 'n';
                   $users_support_students = $request->has('users_support_students') ? 'y' : 'n';

                   $platforms_website = $request->has('platforms_website') ? 'y' : 'n';
                   $platforms_mobile = $request->has('platforms_mobile') ? 'y' : 'n';

                    $input = array(
                         'faq_categories_id' => $request->question_category,
                         'question' => $request->question,
                         'answer' => $request->answer,

                         'users_support_staff' => $users_support_staff,
                         'users_support_teacher' => $users_support_teacher,
                         'users_support_students' => $users_support_students,

                         'platforms_website' => $platforms_website,
                         'platforms_mobile' => $platforms_mobile,

                         'client_id' => Auth::User()->client_id,
                         'created_by' => Auth::User()->id
                    );

                    $data = FaqModel::create($input);
                    $data->save();
                    DB::commit();

                    return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Faq')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->question])]);
                    
               }
               catch(Exception $e)
               {
                 DB::rollback(); 
                 return back();
               }
              
          }
          else
          {
             $this->data['faq_category'] = FaqCategoryModel::all();
             $this->data['title'] = 'New FAQ';
             //$this->data['parent_title'] = __('adminstaticword.Staff');
             $this->data['route_list'] = route('user.index');
             return view(view_admin.'.faq.create_form',$this->data);
          }        
     }
     public function edit(Request $request, $faq_id)
     {
          if($request->ajax()) {
               
               DB::beginTransaction();
               try {

                    $data = FaqModel::where('faq_id',$faq_id)->first();
                    
                   $users_support_staff = $request->has('users_support_staff') ? 'y' : 'n';
                   $users_support_teacher = $request->has('users_support_teacher') ? 'y' : 'n';
                   $users_support_students = $request->has('users_support_students') ? 'y' : 'n';

                   $platforms_website = $request->has('platforms_website') ? 'y' : 'n';
                   $platforms_mobile = $request->has('platforms_mobile') ? 'y' : 'n';

                    $input = array(
                         'faq_categories_id' => $request->question_category,
                         'question' => $request->question,
                         'answer' => $request->answer,

                         'users_support_staff' => $users_support_staff,
                         'users_support_teacher' => $users_support_teacher,
                         'users_support_students' => $users_support_students,

                         'platforms_website' => $platforms_website,
                         'platforms_mobile' => $platforms_mobile,

                         'client_id' => Auth::User()->client_id,
                         'created_by' => Auth::User()->id
                    );
                    
                    $data->update($input);
                   // $data->save();
                    DB::commit();

                    return \Response::json(['status' => 'true', 'success'=> trans('flash.UpdatedSuccessfully',['module'=>__('adminstaticword.Faq')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->question])]);
                    
               }
               catch(Exception $e)
               {
                 DB::rollback(); 
                 return back();
               }
              
          }
          else
          {
             $this->data['faq_details'] = FaqModel::find($faq_id);
             $this->data['faq_category'] = FaqCategoryModel::all();
             $this->data['title'] = 'Edit FAQ';
             $this->data['faq_id'] = $faq_id;
             $this->data['route_list'] = route('user.index');
             return view(view_admin.'.faq.edit_form',$this->data);
          }        
     }
     public function faq_list()
     {
          $faqCategories = FaqCategoryModel::select([
             'adm_mst_faq_categories.faq_categories_id',
             'adm_mst_faq_categories.name AS category_name',
             DB::raw("GROUP_CONCAT(CONCAT(faqs.faq_id, '::', faqs.question) ORDER BY faqs.faq_id SEPARATOR '||') AS questions")
          ])
          ->Join('adm_tran_faq AS faqs', 'adm_mst_faq_categories.faq_categories_id', '=', 'faqs.faq_categories_id')
          ->groupBy('adm_mst_faq_categories.name')
          ->orderBy('adm_mst_faq_categories.faq_categories_id')
          ->get();

          $this->data['category_html'] = $this->makeHtml($faqCategories);

          $this->data['title'] = 'New List';
          //$this->data['parent_title'] = __('adminstaticword.Staff');
          $this->data['route_list'] = route('user.index');
          return view(view_admin.'.faq.faq_list',$this->data);
     }


     public function update_history(Request $request)
     {
        dd($request);
     }
     public function faq_list1()
     {
        $this->data['title'] = 'New List';
        //$this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('user.index');
        return view(view_admin.'.faq.faq_list1',$this->data);
     }
     public function faq_list2()
     {
        $this->data['title'] = 'New List';
        //$this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('user.index');
        return view(view_admin.'.faq.faq_list2',$this->data);
     }
     public function faq_list3()
     {
        $this->data['title'] = 'New List';
        //$this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('user.index');
        return view(view_admin.'.faq.faq_list3',$this->data);
     }
     public function makeHtml($faqCategories)
     {
     $html = '';
     $html .= '<div class="">
            <ul class="nav nav-tabs mx-0" role="tablist">';
          if(isset($faqCategories))
          {
               foreach($faqCategories as $key => $cat_val)
               {
                    if($key == 0)
                    {
                         $active = 'active';
                    }
                    else
                    {
                         $active = '';
                    }
          $html .= '<li class="nav-item">
                <button
                  type="button"
                  class="nav-link '.$active.'"
                  role="tab"
                  data-bs-toggle="tab"
                  data-bs-target="#navs-top-'.$cat_val->faq_categories_id.'"
                  aria-controls="navs-top-'.$cat_val->faq_categories_id.'"
                  aria-selected="true">
                  '.$cat_val->category_name.'
                </button>
              </li>';
               }
          }
     $html .= '</ul>
            <div class="tab-content px-0">';
               if(isset($faqCategories))
               {
                    foreach($faqCategories as $key => $cat_val)
                    {
                         if($key == 0)
                         {
                              $active = 'active';
                         }
                         else
                         {
                              $active = '';
                         }
                         $faqPairs = explode('||', $cat_val->questions);
                         
                              $html .= '<div class="tab-pane fade show '.$active.'" id="navs-top-'.$cat_val->faq_categories_id.'" role="tabpanel">
                               <table class="table">                          
                                 <tbody class="table-border-bottom-0">';

                                   foreach ($faqPairs as $pair)
                                   {
                                        list($faq_id, $question) = explode('::', $pair);

                              $html .= '<tr class="card mb-1">
                                     <td>
                                       <div  class="">
                                         <div class="accordion-header align-items-center d-flex justify-content-between">
                                           <div class="d-flex">'.$question.'</div>
                                           <div class="d-flex"> 
                                             <a class="list-details" data-faqid="'.$faq_id.'" data-url="'.route('faq.update_history', $faq_id).'"><i class="ti ti-chevron-right me-1"></i></a> 
                                           </div>
                                         </div>
                                       </div>
                                     </td>
                                   </tr>';
                                  
                                   }

                              $html .= '</tbody>
                               </table>
                             </div>';
                         
                    }
               }
      $html .= '</div>
          </div>';

     return $html;
     }

}
