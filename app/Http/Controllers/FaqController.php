<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\FaqCategoryModel;

class FaqController extends Controller
{
   public function faq_details()
   {
        $this->data['title'] = 'Details';
        //$this->data['parent_title'] = __('adminstaticword.Staff');
        //$this->data['route_list'] = route('user.index');
        return view(view_admin.'.faq.faq_details',$this->data);
   }
   public function create()
   {
        $this->data['faq_category'] = FaqCategoryModel::all();
        $this->data['title'] = 'New FAQ';
        //$this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('user.index');
        return view(view_admin.'.faq.create_form',$this->data);
   }
   public function faq_list()
   {
        $this->data['title'] = 'New List';
        //$this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('user.index');
        return view(view_admin.'.faq.faq_list',$this->data);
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

}
