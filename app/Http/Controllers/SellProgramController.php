<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;


use App\Course;
use App\UniversityProgramModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Setting;
use App\AwardModel;
use App\Models\UniversityProgramCourseModel;
use App\ProgramModel;
use App\ClientSettingsValueModel;
use App\CommonModel;
use Exception;
use Illuminate\Support\Facades\Log;

use App\PoModel;
use App\PoProgramModel;
use App\PoAccountModel;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProgramReportExport;
use App\Models\ActivityLog;

class SellProgramController extends Controller
{
    public function index(Request $request, $term_id)
    {   
        $this->data['term_id'] = $term_id;
        
        // Handle Ajax request for DataTables
        if ($request->ajax()) {
            // Get parent-child account structure for permission filtering
            $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
            
            // Base query with joins to get program list
            $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as', 'as.academic_struct_id', 'adm_mst_university_program.academic_struct_id')
                ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
                ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
                ->leftJoin('adm_tran_term_sell_program as tsp', function($join) use ($term_id) {
                    $join->on('tsp.university_program_id', '=', 'adm_mst_university_program.university_program_id')
                        ->where('tsp.term_id', '=', $term_id)
                        ->where('tsp.is_active', '=', 'y');
                })
                ->leftJoin('adm_mst_university_program_details as upd', 'upd.term_sell_program_id', '=', 'tsp.term_sell_program_id')
                ->where('adm_mst_university_program.client_id', '=', Auth::User()->client_id)
                ->where('adm_mst_university_program.is_active', '=', 'y');

            // Apply parent-child account structure filter if exists
            if (!empty($parentChildAccount)) {
                $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id', $parentChildAccount);
            }

            // Apply filters based on request parameters
            if ($request->name) {
                $programs = $programs->where('adm_mst_university_program.name', 'like', '%' . $request->name . '%');
            }

            if ($request->academic_struct_id) {
                $programs = $programs->where('adm_mst_university_program.academic_struct_id', $request->academic_struct_id);
            }

            if ($request->award_id) {
                $programs = $programs->where('adm_mst_university_program.award_id', $request->award_id);
            }

            if ($request->status != '') {
                $programs = $programs->where('adm_mst_university_program.is_active', $request->status);
            }

            // Order by university_program_id descending
            $programs = $programs->orderBy('adm_mst_university_program.university_program_id', 'desc');

            // Select specific columns
            $programs = $programs->select([
                'adm_mst_university_program.university_program_id',
                'adm_mst_university_program.name',
                'as.name as department',
                'adm_mst_university_program.is_active',
                'a.name as award_name',
                'amp.name as duration',
                'tsp.term_sell_program_id',
                'upd.term_sell_program_id as details_term_sell_program_id'
            ]);

            // Return DataTables formatted response
            return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('name', function($row) {
                    return $row->name;
                })
                ->addColumn('department', function($row) {
                    return $row->department;
                })
                ->addColumn('award_name', function($row) {
                    return $row->award_name;
                })
                ->addColumn('duration', function($row) {
                    return $row->duration;
                })
                ->addColumn('status', function($row) {
                    return $row->is_active == 'y' ? 
                        '<span class="badge bg-success">Active</span>' : 
                        '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row) use ($term_id) {
                    $hasAssignment = !empty($row->term_sell_program_id);
                    $hasDetails = !empty($row->details_term_sell_program_id);
                    
                    $btn = '<div class="dropdown">
                        <button class="btn btn-sm btn-outline-dark border-0 position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu">';
                    
                    if (!$hasAssignment) {
                        // Case 1: Not assigned - Show only Assign button (enabled)
                        $btn .= '<li>
                            <a class="dropdown-item add-to-term" href="javascript:void(0);" 
                            data-program-id="' . $row->university_program_id . '" 
                            data-term-id="' . $term_id . '"
                            data-program-name="' . htmlspecialchars($row->name) . '">
                                <i class="ti ti-plus me-2"></i>Assign
                            </a>
                        </li>';
                    } else {
                        // Case 2: Already assigned
                        if ($hasDetails) {
                            // Case 2a: Assigned and has details - Show Edit Details button using the same route
                            $btn .= '<li>
                                <a class="dropdown-item" href="' . route('universityprogram.details', ['term_sell_program_id' => $row->term_sell_program_id]) . '">
                                    <i class="ti ti-edit me-2"></i>Edit Details
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item disabled" href="javascript:void(0);" tabindex="-1" aria-disabled="true">
                                    <i class="ti ti-plus me-2"></i>Assign
                                </a>
                            </li>';
                        } else {
                            // Case 2b: Assigned but no details - Show Add Details button using the same route
                            $btn .= '<li>
                                <a class="dropdown-item" href="' . route('universityprogram.details', ['term_sell_program_id' => $row->term_sell_program_id]) . '">
                                    <i class="ti ti-file-plus me-2"></i>Add Details
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item disabled" href="javascript:void(0);" tabindex="-1" aria-disabled="true">
                                    <i class="ti ti-plus me-2"></i>Assign
                                </a>
                            </li>';
                        }
                    }
                    
                    $btn .= '</ul>
                    </div>';
                    
                    return $btn;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        
        // For non-Ajax requests, return the view
        return view(theme_admin.'.terms.sell_program', $this->data);
    }

    public function addProgramToTerm(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'term_id' => 'required|integer',
                'program_id' => 'required|integer'
            ]);

            $termId = $request->term_id;
            $programId = $request->program_id;
            $clientId = Auth::User()->client_id;
            $createdBy = Auth::User()->id;

            // Check if the program is already assigned to this term
            $existingRecord = DB::table('adm_tran_term_sell_program')
                ->where('term_id', $termId)
                ->where('university_program_id', $programId)
                ->where('client_id', $clientId)
                ->first();

            if ($existingRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'Program is already assigned to this term.'
                ], 400);
            }

            // Insert the new record
            $termSellProgramId = DB::table('adm_tran_term_sell_program')->insertGetId([
                'term_id' => $termId,
                'university_program_id' => $programId,
                'client_id' => $clientId,
                'is_active' => 'y',
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_by' => $createdBy,
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Program successfully assigned to term.',
                'term_sell_program_id' => $termSellProgramId
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (Exception $e) {
            // Log the error for debugging
            Log::error('Error in addProgramToTerm: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error occurred while assigning program: ' . $e->getMessage()
            ], 500);
        }
    }

    public function programDetails($term_sell_program_id)
    {
        $record = DB::table('adm_tran_term_sell_program')->where('term_sell_program_id', $term_sell_program_id)->first();

        if (!$record) {
            return redirect()->back()->withErrors('No program found for the given ID.');
        }

        $existingDetails = DB::table('adm_mst_university_program_details')
            ->where('term_sell_program_id', $term_sell_program_id)
            ->first();
        // dd($existingDetails);    

        // Pass both record and existing details to the view
        return view(view_admin . '.university_program.program_details', [
            'record' => $record,
            'existingDetails' => $existingDetails
        ]);
    }

    // public function saveProgramDetails(Request $request, $term_sell_program_id)
    // {
    //     try {
    //         // Validate required inputs
    //         $request->validate([
    //             'display_name' => 'required|string|max:255',
    //             'language' => 'nullable|string|max:255',
    //             'description' => 'nullable|string',
    //             'no_of_teacher' => 'required|integer',
    //             'no_of_lesson_plan' => 'required|integer',
    //             'no_of_total_video' => 'required|integer',
    //             'no_of_content' => 'required|integer',
    //             'no_of_main_exam' => 'required|integer',
    //             'no_of_quiz' => 'required|integer',
    //             'no_of_assessment' => 'required|integer',
    //             'no_of_live_classes' => 'required|integer',
    //             'syllabus_details' => 'required|string',
    //             'actual_amount' => 'required|integer',
    //             'discount_percentage' => 'required|integer|max:100', // Use integer for decimal(10,0)

    //             'program_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //             'syllabus_doc' => 'nullable|mimes:pdf|max:5000',
    //         ]);

    //         $userId = Auth::id();

    //         // Check if details already exist for this term_sell_program_id
    //         $existingDetails = DB::table('adm_mst_university_program_details')
    //             ->where('term_sell_program_id', $term_sell_program_id)
    //             ->first();

    //         if ($existingDetails) {
    //             return response()->json([
    //                 'success' => false, 
    //                 'message' => 'Program details already exist for this term sell program ID.'
    //             ]);
    //         }

    //         // Handle image upload - store only filename in database
    //         $imageName = null;
    //         if ($request->hasFile('program_img')) {
    //             $image = $request->file('program_img');
    //             $imageName = 'program_' . time() . '.' . $image->getClientOriginalExtension();
                
    //             // Create directory if it doesn't exist
    //             $imageDir = public_path('lms_media/program_files/program_img');
    //             if (!file_exists($imageDir)) {
    //                 mkdir($imageDir, 0755, true);
    //             }
                
    //             $image->move($imageDir, $imageName);
    //             // Only store the filename, not the full path
    //         }

    //         // Handle PDF upload - store only filename in database
    //         $pdfName = null;
    //         if ($request->hasFile('syllabus_doc')) {
    //             $pdf = $request->file('syllabus_doc');
    //             $pdfName = 'syllabus_' . time() . '.' . $pdf->getClientOriginalExtension();
                
    //             // Create directory if it doesn't exist
    //             $pdfDir = public_path('lms_media/program_files/syllabus_doc');
    //             if (!file_exists($pdfDir)) {
    //                 mkdir($pdfDir, 0755, true);
    //             }
                
    //             $pdf->move($pdfDir, $pdfName);
    //             // Only store the filename, not the full path
    //         }

    //         DB::table('adm_mst_university_program_details')->insert([
    //             'term_sell_program_id' => $term_sell_program_id,
    //             'description' => $request->input('description'),
    //             'image' => $imageName, // Store only filename instead of full path
    //             'display_name' => $request->input('display_name'),
    //             'languages' => $request->input('language'),
    //             'teacher_number' => $request->input('no_of_teacher'),
    //             'lession_plan' => $request->input('no_of_lesson_plan'),
    //             'total_video' => $request->input('no_of_total_video'),
    //             'number_content' => $request->input('no_of_content'),
    //             'main_exam' => $request->input('no_of_main_exam'),
    //             'number_quizze' => $request->input('no_of_quiz'),
    //             'number_assement' => $request->input('no_of_assessment'),
    //             'number_livd_class' => $request->input('no_of_live_classes'),
    //             'syllabus_details' => $request->input('syllabus_details'),
    //             'syllabus_documnet' => $pdfName,
    //             'actual_amount' => $request->input('actual_amount'),
    //             'discount_percentage' => $request->input('discount_percentage'),
    //             'is_active' => 'y',
    //             'created_by' => $userId,
    //             'created_at' => now(),
    //             'updated_by' => $userId,
    //             'updated_at' => now(),
    //             'erp_id' => null // or fill with actual data if required
    //         ]);

    //         return response()->json(['success' => true, 'message' => 'Program details saved successfully.']);

    //     } catch (\Exception $e) {
    //         Log::error('Error saving program details: ' . $e->getMessage(), [
    //             'trace' => $e->getTraceAsString(),
    //             'data' => $request->all()
    //         ]);

    //         return response()->json(['success' => false, 'message' => 'Failed to save program details.']);
    //     }
    // }

    public function saveProgramDetails(Request $request, $term_sell_program_id)
    {
        try {
            // Validate required inputs
            $request->validate([
                'display_name' => 'required|string|max:255',
                'language' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'no_of_teacher' => 'required|integer',
                'no_of_lesson_plan' => 'required|integer',
                'no_of_total_video' => 'required|integer',
                'no_of_content' => 'required|integer',
                'no_of_main_exam' => 'required|integer',
                'no_of_quiz' => 'required|integer',
                'no_of_assessment' => 'required|integer',
                'no_of_live_classes' => 'required|integer',
                'syllabus_details' => 'required|string',
                'actual_amount' => 'required|integer',
                'discount_percentage' => 'required|integer|max:100',
                'discount_amount' => 'required|integer',
                'program_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'syllabus_doc' => 'nullable|mimes:pdf|max:5000',
            ]);

            $userId = Auth::id();

            // Check if details already exist for this term_sell_program_id
            $existingDetails = DB::table('adm_mst_university_program_details')
                ->where('term_sell_program_id', $term_sell_program_id)
                ->first();

            // Prepare data array
            $data = [
                'term_sell_program_id' => $term_sell_program_id,
                'description' => $request->input('description'),
                'display_name' => $request->input('display_name'),
                'languages' => $request->input('language'),
                'teacher_number' => $request->input('no_of_teacher'),
                'lession_plan' => $request->input('no_of_lesson_plan'),
                'total_video' => $request->input('no_of_total_video'),
                'number_content' => $request->input('no_of_content'),
                'main_exam' => $request->input('no_of_main_exam'),
                'number_quizze' => $request->input('no_of_quiz'),
                'number_assement' => $request->input('no_of_assessment'),
                'number_livd_class' => $request->input('no_of_live_classes'),
                'syllabus_details' => $request->input('syllabus_details'),
                'actual_amount' => $request->input('actual_amount'),
                'discount_percentage' => $request->input('discount_percentage'),
                'discount_amount' => $request->input('discount_amount'),
                'updated_by' => $userId,
                'updated_at' => now(),
            ];

            // Handle image upload
            if ($request->hasFile('program_img')) {
                $image = $request->file('program_img');
                $imageName = 'program_' . time() . '.' . $image->getClientOriginalExtension();
                
                // Create directory if it doesn't exist
                $imageDir = public_path('lms_media/program_files/program_img');
                if (!file_exists($imageDir)) {
                    mkdir($imageDir, 0755, true);
                }
                
                $image->move($imageDir, $imageName);
                $data['image'] = $imageName;

                // Delete old image if updating
                if ($existingDetails && $existingDetails->image) {
                    $oldImagePath = public_path('lms_media/program_files/program_img/' . $existingDetails->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }

            // Handle PDF upload
            if ($request->hasFile('syllabus_doc')) {
                $pdf = $request->file('syllabus_doc');
                $pdfName = 'syllabus_' . time() . '.' . $pdf->getClientOriginalExtension();
                
                // Create directory if it doesn't exist
                $pdfDir = public_path('lms_media/program_files/syllabus_doc');
                if (!file_exists($pdfDir)) {
                    mkdir($pdfDir, 0755, true);
                }
                
                $pdf->move($pdfDir, $pdfName);
                $data['syllabus_documnet'] = $pdfName;

                // Delete old PDF if updating
                if ($existingDetails && $existingDetails->syllabus_documnet) {
                    $oldPdfPath = public_path('lms_media/program_files/syllabus_doc/' . $existingDetails->syllabus_documnet);
                    if (file_exists($oldPdfPath)) {
                        unlink($oldPdfPath);
                    }
                }
            }

            if ($existingDetails) {
                // Update existing record
                DB::table('adm_mst_university_program_details')
                    ->where('term_sell_program_id', $term_sell_program_id)
                    ->update($data);
                
                $message = 'Program details updated successfully.';
            } else {
                // Create new record
                $data['is_active'] = 'y';
                $data['created_by'] = $userId;
                $data['created_at'] = now();
                $data['erp_id'] = null;
                
                DB::table('adm_mst_university_program_details')->insert($data);
                $message = 'Program details saved successfully.';
            }

            return response()->json(['success' => true, 'message' => $message]);

        } catch (\Exception $e) {
            Log::error('Error saving program details: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to save program details.']);
        }
    }
}
