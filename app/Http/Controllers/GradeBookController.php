<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\common\Utils;
use DateTime;
use DataTables;
use Mail;
use App\CommonModel;

class GradeBookController extends Controller
{
    public function index(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        if ($request->ajax()) 
        {
            try 
            {                
               
            }
            catch(Exception $e)
            {
                return null;
            }     
        } 
        else 
        {
            $this->data['scheme'] = 0;
            return view(theme_admin.'.gradebook.index', $this->data);
        }   
    }

}
