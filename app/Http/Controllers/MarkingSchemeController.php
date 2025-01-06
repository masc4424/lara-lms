<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use DataTables;
use App\Course;
use App\CommonModel;
use Validator;
use DB;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeHeader;


use Illuminate\Http\Request;

class MarkingSchemeController extends Controller
{
  public function index(Request $request){
    return view(theme_admin.'.marking-scheme.index');
  }

  public function create(Request $request)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'name' => 'required',
        'cards' => 'required',
        'cards.*.type' => 'required',
        'cards.*.weightage' => 'required',
        'cards.*.examination_name_id' => 'required_if:cards.*.type,e',
        'cards.*.custom_name' => 'required_if:cards.*.type,c',
      ]);

      // Check if the name already exists for the current client
      if (MarkingSchemeHeader::where('client_id', Auth::user()->client_id)
          ->where('name', 'like', '%' . $request->name . '%')
          ->exists()
      ) {
          $validator->after(function ($validator) {
              $validator->errors()->add('name', 'Name already exists.');
          });
      }

      if ($validator->fails()) {
        if ($request->ajax()) {
          return response()->json(['errors' => $validator->errors()->all()]);
        } else {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }

      DB::beginTransaction();
      try {
          // Insert marking scheme header
          $markingschemeHeader = MarkingSchemeHeader::create([
              'name' => $request->name,
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
          ]);

          // Insert marking scheme details (cards)
          foreach ($request->cards as $card) {
              $markingschemeData = [
                  'gc_marking_scheme_header_id' => $markingschemeHeader->gc_marking_scheme_header_id,
                  'nevigate_type' => $card['type'],
                  'weightage' => $card['weightage'],
                  'client_id' => Auth::user()->client_id,
                  'created_by' => Auth::user()->id,
              ];

              if ($card['type'] === 'e') {
                  $markingschemeData['examination_name_id'] = $card['examination_name_id'];
              } elseif ($card['type'] === 'c') {
                  $markingschemeData['custom_name'] = $card['custom_name'];
              }

              MarkingScheme::create($markingschemeData);
          }

          DB::commit();
          return response()->json([
              'status' => true,
              'message' => 'Marking scheme created successfully',
          ]);
      } catch (\Exception $e) {
          DB::rollback();
          return response()->json([
              'status' => false,
              'message' => 'An error occurred: ' . $e->getMessage(),
          ], 500);
      }
    }
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    return view(theme_admin . '.marking-scheme.create', $this->data);
  }

}
