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
use App\CourseStructureContentSessionModel;
use App\Models\ActivityLog;

class FaqController extends Controller
{
     public function faq_details(Request $request, $faq_id)
     {
        $this->data['faq_details'] =  FaqModel::from('adm_tran_faq as f')
                            ->join('adm_mst_faq_categories as fc','fc.faq_categories_id','=','f.faq_categories_id')
                            ->where('f.faq_id',$faq_id)
                            ->first();
        $this->data['title'] = 'Details';
        $this->data['parent_title'] = __('adminstaticword.Faq');
        $this->data['route_list'] = route('faq.list');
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
                    $insertId = $data->faq_id;
                    ActivityLog::create_activity_log('create', 'FAQ', $insertId);         
                    DB::commit();

                    $returnurl = route('master_setup.index_group','general').'?code=master_setup_faq';

                    return \Response::json(['status' => 'true', 'returnurl' => $returnurl, 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Faq')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->question])]);
                    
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
             $this->data['route_list'] = route('master_setup.index').'?code=master_setup_faq';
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

                        // 'client_id' => Auth::User()->client_id,
                        // 'created_by' => Auth::User()->id
                    );
                    
                    $data->update($input);
                   // $data->save();
                   ActivityLog::create_activity_log('update', 'FAQ', $faq_id);         
                    DB::commit();

                    $returnurl = route('master_setup.index_group','general').'?code=master_setup_faq';

                    return \Response::json(['status' => 'true', 'returnurl' => $returnurl, 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Faq')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->question])]);
                    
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
             $this->data['route_list'] = route('master_setup.index').'?code=master_setup_faq';
             return view(view_admin.'.faq.edit_form',$this->data);
          }        
     }
     public function faq_list()
     {
        //dd(Auth::User());
          $faqCategories = FaqCategoryModel::select([
             'adm_mst_faq_categories.faq_categories_id',
             'adm_mst_faq_categories.name AS category_name',
             DB::raw("GROUP_CONCAT(CONCAT(faqs.faq_id, '::', faqs.question) ORDER BY faqs.ordering ASC SEPARATOR '||') AS questions")
          ])
          ->Join('adm_tran_faq AS faqs', 'adm_mst_faq_categories.faq_categories_id', '=', 'faqs.faq_categories_id')
          ->groupBy('adm_mst_faq_categories.name')
          ->orderBy('adm_mst_faq_categories.faq_categories_id')
          //->orderBy('faqs.faq_id')
          ->where('faqs.platforms_website','y')

          ->when(Auth::user()->user_type === 'op', function ($query) {
                // Only include faq entries where users_support_staff is 'y'
                return $query->where('faqs.users_support_staff', 'y');
            });

          if(Auth::user()->client_id != "1")
          {
               $faqCategories = $faqCategories->where( function($con) {
                   $con->where('faqs.client_id', Auth::user()->client_id)
                    ->orWhere('faqs.client_id', '1');
               });
          }

         // $faqCategories = $faqCategories->where('faqs.client_id', Auth::User()->client_id)
          $faqCategories = $faqCategories->where('faqs.is_active','y')

          ->get();

          $this->data['category_html'] = $this->makeHtml($faqCategories);

          $this->data['title'] = 'Support & FAQs';
          //$this->data['parent_title'] = __('adminstaticword.Staff');
          $this->data['route_list'] = route('user.index');
          return view(view_admin.'.faq.faq_list',$this->data);
     }

    public function change_status(Request $request)
    {
            // if(!(Gate::check('All Permission') || Gate::check('term.update')))
            // {
            //  return response()->json(['error' => trans('flash.NoPermission')]);
            // }
        if($request->ajax()) {
          $validator = Validator::make($request->all(), [
              'id' => 'required',
              'status' => 'required',
              'header_code' => 'required'
          ]);
          if($validator->fails()) {
              return response()->json(['error' => trans('flash.UpdateError')]);
          } else {
              DB::beginTransaction();
              try {

                  $data = FaqModel::findOrFail($request->id);
                  $data->is_active = $request->status;
                  $data->save();
                  ActivityLog::create_activity_log('change status', 'FAQ', $request->id);         
                  DB::commit();
                                $status_change = ['module'=>'FAQs','title'=>$data->question];
                  return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
              }   
              catch(Exception $e) {   
                  DB::rollback(); 
                  return back();
              }
          }
        }
    }

    public function delete(Request $request, $id)
    {
        if($request->ajax()) {
          DB::beginTransaction();
                try {
            $header_code = $request->header_code;
            
            $data = FaqModel::findOrFail($request->id);
            $old_data = $data;
            $data->delete();
            ActivityLog::create_activity_log('delete', 'FAQ', $request->id);         
            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'FAQs']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->question])]);
                }   
                catch(Exception $e) {   
                        DB::rollback(); 
                        return back();
                }
        }
    }

     public function update_history(Request $request,$faq_id)
     {
        return redirect()->route('faq.details',$faq_id);
     }

    public function faq_search()
    {

        $contents = FaqModel::where('adm_tran_faq.platforms_website','y')

        ->when(Auth::user()->user_type === 'op', function ($query) {
                // Only include faq entries where users_support_staff is 'y'
                return $query->where('adm_tran_faq.users_support_staff', 'y');
            });

        if(Auth::user()->client_id != "1")
          {
               $contents = $contents->where( function($con) {
                   $con->where('adm_tran_faq.client_id', Auth::user()->client_id)
                    ->orWhere('adm_tran_faq.client_id', '1');
               });
          }

        //->where('adm_tran_faq.client_id', Auth::User()->client_id)
        $contents = $contents->where('adm_tran_faq.is_active','y')

        ->orderBy('adm_tran_faq.faq_id')->get();
        
        $content_array = [];
        foreach($contents as $content) {
            $content_array[] = array(
                'name' => $content->question,
                'url'  => route('faq.details',[$content->faq_id])
            ); 
        }
        $search_data = [
        "content" => $content_array 
        ];
        return response()->json($search_data);
    }


     public function master_setupfaq_details(Request $request, $faq_id)
     {
        $this->data['faq_details'] =  FaqModel::from('adm_tran_faq as f')
                            ->join('adm_mst_faq_categories as fc','fc.faq_categories_id','=','f.faq_categories_id')
                            ->where('f.faq_id',$faq_id)
                            ->first();
        $this->data['title'] = 'Details';
        $this->data['parent_title'] = __('adminstaticword.Faq');
        $this->data['route_list'] = route('master_setup.index').'?code=master_setup_faq';
        return view(view_admin.'.faq.master_setupfaq_details',$this->data);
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
                         
                              $html .= '<div class="tab-pane fade show table-container '.$active.'" id="navs-top-'.$cat_val->faq_categories_id.'" role="tabpanel">
                               <table class="table table-view">                          
                                 <tbody class="table-border-bottom-0">';

                                   foreach ($faqPairs as $pair)
                                   {
                                        list($faq_id, $question) = explode('::', $pair);

                              $html .= '<tr>
                                     <td class="pl-1 border-bottom-0 table-td-faq">
                                        <a href="'.route('faq.update_history', $faq_id).'">
                                            <div  class="card p-1 mb-1">                                       
                                             <div class="accordion-header align-items-center d-flex justify-content-between m-2 row">
                                               <div class="col-11 truncate-faq">'.$question.'</div>
                                               <div class="col-1 text-end"> 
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

     public function change_sequence()
     {
        $faqCategories = FaqCategoryModel::select([
             'adm_mst_faq_categories.faq_categories_id',
             'adm_mst_faq_categories.name AS category_name',
             DB::raw("
                    GROUP_CONCAT(
                        CONCAT(
                            faqs.client_id, '::',
                            faqs.faq_id, '::', 
                            faqs.question
                        ) 
                        ORDER BY faqs.client_id,faqs.ordering ASC 
                        SEPARATOR '||'
                    ) AS questions
                    ")
          ])
          ->Join('adm_tran_faq AS faqs', 'adm_mst_faq_categories.faq_categories_id', '=', 'faqs.faq_categories_id')
          ->groupBy('adm_mst_faq_categories.name')
          ->orderBy('adm_mst_faq_categories.faq_categories_id')
          //->orderBy('faqs.ordering','asc')
          ->where('faqs.platforms_website','y');

          // ->when(Auth::user()->user_type === 'op', function ($query) {
          //       // Only include faq entries where users_support_staff is 'y'
          //       return $query->where('faqs.users_support_staff', 'y');
          //   });

          if(Auth::user()->client_id != "1")
          {
               $faqCategories = $faqCategories->where( function($con) {
                   $con->where('faqs.client_id', Auth::user()->client_id)
                    ->orWhere('faqs.client_id', '1');
               });
          }
          else
          {
            $faqCategories = $faqCategories->where('faqs.client_id', Auth::User()->client_id);
          }

          
          $faqCategories = $faqCategories->where('faqs.is_active','y')

          ->get();
          //dd($faqCategories);
          $this->data['category_html'] = $this->makeHtmlForSortable($faqCategories);

          $this->data['title'] = 'Drag and Drop to change the sequence of FAQs';
          //$this->data['parent_title'] = __('adminstaticword.Staff');
          $this->data['route_list'] = route('master_setup.index').'?code=master_setup_faq';
          return view(view_admin.'.faq.faq_change_sequence',$this->data);
     }

    public function makeHtmlForSortable($faqCategories)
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

                         $nosorting = '';
                         
                            $html .= '<div class="tab-pane fade show table-container '.$active.'" id="navs-top-'.$cat_val->faq_categories_id.'" role="tabpanel">
                               <table class="table table-view">                          
                                 <tbody class="table-border-bottom-0 table-sort">';

                                   foreach ($faqPairs as $pair)
                                   {
                                        list($client_id, $faq_id, $question) = explode('::', $pair);

                                        if(Auth::user()->client_id == $client_id)
                                        {

                                            $html .= '<tr data-faq-id="'.$faq_id.'" data-cat-id="'.$cat_val->faq_categories_id.'">
                                                <td class="pl-1 border-bottom-0 table-td-faq">
                                                    
                                                        <div  class="card p-1 mb-1">

                                                         <div class="accordion-header align-items-center d-flex justify-content-between m-2 row">
                                                           <div class="col-11 truncate-faq">
                                                           <i class="ti ti-grip-vertical ti-sm ms-0 mr-4 drag-handle cursor-move"></i>&nbsp;&nbsp;&nbsp;&nbsp;<a href="'.route('faq.update_history', $faq_id).'">
                                                           '.$question.'</a></div>
                                                           <div class="col-1 text-end"> 
                                                             <a href="'.route('faq.update_history', $faq_id).'"><i class="ti ti-chevron-right me-1"></i></a>
                                                           </div>
                                                         </div>                                        
                                                        </div>
                                                     
                                                 </td>
                                            </tr>';
                                        }
                                        else
                                        {
                                            $nosorting .= '<tr><td class="pl-1 border-bottom-0 table-td-faq"><div  class="card p-1 mb-1"><div class="accordion-header align-items-center d-flex justify-content-between m-2 row">
                                                <div class="col-11 truncate-faq">

                                                <i class="ti ti-grip-vertical ti-sm ms-0 mr-4" style="color: #00000036;"></i>

                                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="'.route('faq.update_history', $faq_id).'">
                                                       '.$question.'</a></div>
                                                       <div class="col-1 text-end"> 
                                                         <a href="'.route('faq.update_history', $faq_id).'"><i class="ti ti-chevron-right me-1"></i></a>
                                            </div></div></div></td></tr>';
                                        }

                                  
                                   }

                              $html .= '</tbody>
                               </table>';
                                if(Auth::user()->client_id != 1)
                                {
                                $html .= '<table class="table table-view"><tbody class="table-border-bottom-0">'.$nosorting.'</table>';
                                }

                             $html .= '</div>';
                         
                    }
               }
      $html .= '</div>
          </div>';

     return $html;
     }

    public function updateFaqOrder(Request $request)
    {

       // dd($request);
        // Validate and get data from request
        // $validated = $request->validate([
        //     'new_order' => 'required|array',
        //     'new_order.*' => 'integer',
        //     'sorting_type' => 'required|string|in:structure,content',
        // ]);

        $newOrder = $request->input('new_order'); // Array of IDs in new order
     //   $sortingType = $request->input('sorting_type'); // Determine whether it's structure or content

        // Determine the table to update based on sorting_type
        // if ($sortingType === 'structure') {
        //     $tableName = 'adm_tran_course_structure';
        //     $idColumn = 'course_structure_id';
        // } elseif ($sortingType === 'content') {
        //     $tableName = 'adm_tran_course_structure_content_session';
        //     $idColumn = 'course_structure_content_session_id';
        // }

        // Fetch existing order
        $existingOrder = FaqModel::from('adm_tran_faq')
            ->orderBy('ordering')
            ->pluck('faq_id')
            ->toArray();
        $existingOrderSubset = array_values(array_intersect($existingOrder, $newOrder));

        // Check if the new order is different from the existing order
        if ($newOrder === $existingOrderSubset) {
            return response()->json([
                'success' => false,
                'message' => 'No changes to the sorting order.',
            ]);
        }
        //dd($existingOrderSubset);
        // Update the ordering column based on the new order
        try {
            foreach ($newOrder as $index => $id) {
                FaqModel::from('adm_tran_faq')
                    ->where('faq_id', $id)
                    ->update(['ordering' => $index + 1]); // Index starts from 0, so add 1
            }

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully.',
                'new_order' => $newOrder, // Optional: return the new order of IDs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update the order.',
            ], 500); // 500 Internal Server Error
        }
    } 

}
