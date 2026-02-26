<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UniversityProgramModel;
use App\CommonModel;
use Auth;
use App\ProgramModel;
use App\Terms;
use App\User;
use DataTables;

class DatatableController extends Controller
{
  public function index(Request $request)
  {
    $this->data['table_header'] = ['Student ID', 'Name', 'Email', 'Mobile', 'Status'];
    $statuses = ['Active', 'Inactive', 'Pending'];
    for ($i = 1; $i <= 20; $i++) {
      $studentId = 'S' . str_pad($i, 3, '0', STR_PAD_LEFT);
      $name = 'Student' . $i;
      $email = strtolower($name) . '@example.com';
      $mobile = '09' . rand(100000000, 999999999);
      $status = $statuses[array_rand($statuses)];
      $this->data['table_body1'][] = [
        'id' => $studentId,
        'name'       => $name,
        'email'      => $email,
        'mobile'     => $mobile,
        'status'     => $status
      ];
    }
    for ($i = 31; $i <= 50; $i++) {
      $studentId = 'S' . str_pad($i, 3, '0', STR_PAD_LEFT);
      $name = 'Student' . $i;
      $email = strtolower($name) . '@example.com';
      $mobile = '09' . rand(100000000, 999999999);
      $status = $statuses[array_rand($statuses)];
      $this->data['table_body2'][] = [
        'id' => $studentId,
        'name'       => $name,
        'email'      => $email,
        'mobile'     => $mobile,
        'status'     => $status
      ];
    }
    return view(theme_admin.'.datatable.index', $this->data);
  }
}
