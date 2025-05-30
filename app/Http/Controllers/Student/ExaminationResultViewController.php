<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use App\CommonModel;
use Carbon;
use Session;
use DB;
use Auth;
use DataTables;
use App\Models\ActivityLog;

class ExaminationResultViewController extends Controller
{
  public function result_view(Request $request)
  {
      
    return view(view_student . '.exam_result_view.result_view');     
        
  }

  public function getResultViewRow(Request $request)
  {
    $i = $request->input('i');

    $new_qua = '
        <tr>
          <td class="border">' . $i . '</td>
          <td class="border">
            <div class="dropzone needsclick" id="dropzone-multi-' . $i . '">
              <div class="dz-message needsclick text-black">Drop files here or click to upload
                <span class="note needsclick">Max upload range 5 files</span>
              </div>
              <div class="fallback">
                <input name="file" id="image-' . $i . '" type="file"/>
              </div>
            </div> 
          </td>
          <td class="align-content-center border text-center">
            <button type="button" class="btn btn-primary btn-sm"> <i class="fa fa-eye"></i> View</button>
          </td>
        </tr>
    ';

    return response($new_qua);
  }
}
