<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use DB;
use App\FaqCategoryModel;
use App\FaqModel;
use Auth;
use Session;
use App\CourseStructureContentSessionModel;

class FaqController extends Controller
{
    public function faq_details(Request $request, $faq_id)
     {
        $this->data['faq_details'] =  FaqModel::from('adm_tran_faq as f')
                            ->join('adm_mst_faq_categories as fc','fc.faq_categories_id','=','f.faq_categories_id')
                            ->where('f.faq_id',$faq_id)
                            ->first();
        $this->data['title'] = 'Details';
        $this->data['parent_title'] = __('adminstaticword.SupportFAQ');
        $this->data['route_list'] = route('teacher.faq.list');
        return view(view_teacher.'.faq.faq_details',$this->data);
     }
     public function faq_list()
     {//dd(Auth::User()->user_type);
          $faqCategories = FaqCategoryModel::select([
             'adm_mst_faq_categories.faq_categories_id',
             'adm_mst_faq_categories.name AS category_name',
             DB::raw("GROUP_CONCAT(CONCAT(faqs.faq_id, '::', faqs.question) ORDER BY faqs.client_id,faqs.ordering ASC SEPARATOR '||') AS questions")
          ])
          ->Join('adm_tran_faq AS faqs', 'adm_mst_faq_categories.faq_categories_id', '=', 'faqs.faq_categories_id')
          ->groupBy('adm_mst_faq_categories.name')
          ->orderBy('adm_mst_faq_categories.faq_categories_id', 'ASC')
          //->orderByDesc('faqs.faq_id')
          ->where('faqs.platforms_website','y')

            ->when(Auth::user()->user_type === 't', function ($query) {
                // Only include faq entries where users_support_teacher is 'y'
                return $query->where('faqs.users_support_teacher', 'y');
            });
        //->where('faqs.client_id', Auth::User()->client_id)
        //->orwhere('faqs.client_id', '1')


        if(Auth::user()->client_id != "1")
        {
               $faqCategories = $faqCategories->where( function($con) {
                   $con->where('faqs.client_id', Auth::user()->client_id)
                    ->orWhere('faqs.client_id', '1');
               });
        }

        $faqCategories = $faqCategories->where('faqs.is_active','y')->get();

          $this->data['category_html'] = $this->makeHtml($faqCategories);

          $this->data['title'] = 'Faq List';
          $this->data['route_list'] = route('user.index');
          return view(view_teacher.'.faq.faq_list',$this->data);
     }

    public function faq_search()
    {

        $contents = FaqModel::where('adm_tran_faq.platforms_website','y')
        ->when(Auth::user()->user_type === 't', function ($query) {
                // Only include faq entries where users_support_teacher is 'y'
                return $query->where('adm_tran_faq.users_support_teacher', 'y');
            });


        //->where('adm_tran_faq.client_id', Auth::User()->client_id)
        //->orwhere('adm_tran_faq.client_id', '1')

        if(Auth::user()->client_id != "1")
          {
               $contents = $contents->where( function($con) {
                   $con->where('adm_tran_faq.client_id', Auth::user()->client_id)
                    ->orWhere('adm_tran_faq.client_id', '1');
               });
          }

        $contents = $contents->where('adm_tran_faq.is_active','y')
        ->orderBy('adm_tran_faq.faq_id')->get();
        //dd($contents);
        $content_array = [];
        foreach($contents as $content) {
            $content_array[] = array(
                'name' => $content->question,
                'url'  => route('teacher.faq.details',[$content->faq_id])
            ); 
        }
        $search_data = [
        "content" => $content_array 
        ];
        return response()->json($search_data);
    }
     
     public function makeHtml($faqCategories)
     {

     $html = '';
     $html .= '<div class="question-tab">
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
                         
                              $html .= '<div class="tab-pane fade table-container show '.$active.'" id="navs-top-'.$cat_val->faq_categories_id.'" role="tabpanel">
                               <table class="table table-view">                          
                                 <tbody class="table-border-bottom-0">';

                                   foreach ($faqPairs as $pair)
                                   {
                                        list($faq_id, $question) = explode('::', $pair);

                              $html .= '<tr>
                                     <td class="p-0 border-bottom-0 table-td-faq">
                                        <a href="'.route('teacher.faq.details', $faq_id).'">
                                            <div  class="card p-1 mb-1">                                       
                                             <div class="accordion-header align-items-center d-flex justify-content-between m-2 row">
                                               <div class="col-11 truncate-faq">'.$question.'</div>
                                               <div class="col-1"> 
                                                 <i class="ti ti-chevron-right me-1"></i>
                                               </div>
                                             </div>                                        
                                            </div>
                                        </a> 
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
