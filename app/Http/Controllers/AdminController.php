<?php

namespace App\Http\Controllers;

use DB;

use App\admin;
use Illuminate\Http\Request;
use Auth;
use App\Charts\VisitorsChart;
use App\Order;
use App\Charts\UserChart;
use App\User;
use App\Charts\UserDistributionChart;
use App\CompletedPayout;
use Illuminate\Support\Facades\Http;
use Session;
use Illuminate\Support\Facades\Gate;
use App\ProgramModel;
use App\Course;
use App\CourseUser;
use App\Terms;
use App\RoutineModel;



class AdminController extends Controller
{
    public function __construct()
    {
        return $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    /*Backup*/
    public function indexBackup()
    {
    


        if(Auth::User()->first_login =='y')
        {
            return redirect()->route('reset_password');
        }

        if(Auth::User()->role != 2)
        {
            $userenroll = array(
                Order::whereMonth('created_at', '01')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //January
                Order::whereMonth('created_at', '02')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //Feb
                Order::whereMonth('created_at', '03')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //March
                Order::whereMonth('created_at', '04')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //April
                Order::whereMonth('created_at', '05')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //May
                Order::whereMonth('created_at', '06')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //June
                Order::whereMonth('created_at', '07')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //July
                Order::whereMonth('created_at', '08')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //August
                Order::whereMonth('created_at', '09')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //September
                Order::whereMonth('created_at', '10')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //October
                Order::whereMonth('created_at', '11')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //November
                Order::whereMonth('created_at', '12')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //December
            );

            $userEnrolled = new VisitorsChart;
            $userEnrolled->labels(['January', 'Febuary', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']);
            $userEnrolled->label('Enrolled Users')->title('Total Orders in ' . date('Y'))->dataset('Monthly Enrolled Users', 'area', $userenroll)->options([
                'fill' => 'true',
                'shadow' => true,
                'borderWidth' => '2',
                'color' => '#f9616d',
               
            ]);

            
           

            $activeuser = array(
                User::whereMonth('created_at', '01')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //January
                User::whereMonth('created_at', '02')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //Feb
                User::whereMonth('created_at', '03')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //March
                User::whereMonth('created_at', '04')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //April
                User::whereMonth('created_at', '05')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //May
                User::whereMonth('created_at', '06')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //June
                User::whereMonth('created_at', '07')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //July
                User::whereMonth('created_at', '08')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //August
                User::whereMonth('created_at', '09')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //September
                User::whereMonth('created_at', '10')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //October
                User::whereMonth('created_at', '11')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //November
                User::whereMonth('created_at', '12')->where('status', '1')
                    ->whereYear('created_at', date('Y'))
                    ->count(), //December
            );

            $usersChart = new UserChart;
            $usersChart->labels(['January', 'Febuary', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']);

            $usersChart->title('Monthly Registered Users in ' . date('Y'))->dataset('Monthly Registered Users', 'bar', $activeuser)
            ->backgroundColor("rgba(80,111,228,0.4)")
            ->color("rgba(80,111,228,0.4)")
            ->dashed([0])
            ->fill(true)
            ->linetension(0.1);

            
            $fillColors = [
                "rgba(255, 205, 86, 0.2)",
                "rgba(255, 99, 132, 0.2)",
                "rgba(22,160,133, 0.2)",
                
            ];

            $admin = User::where('role', '!=', 2)->count();
            $instructor = User::where('role', '=', 'instructor')->count();
            $user = User::where('role', '=', 'user')->count();

            $data = [$admin, $instructor, $user];


            $pieChart = new UserDistributionChart;
            $pieChart->labels(['Admin', 'Instructor', 'User']);
            $pieChart->minimalist(true);
            $pieChart->title('User Distribution')->dataset('Users by trimester', 'doughnut', $data)
            ->color($fillColors)
            ->backgroundcolor($fillColors);
             
            return view('admin.dashboard', compact('userEnrolled', 'usersChart', 'pieChart'));
        }


       
        else
        {

            
            return view('student.dashboard');
        }
        
    }

    public function index()
    {
        if( Auth::User()->user_type == 't')
        {

            $teacher_course = Course::join('adm_trn_term as t','t.term_id','courses.term_id')
            ->join('adm_trn_course_user as cu','cu.course_id','courses.id')

            ->where('cu.user_id',Auth::User()->id)
            ->where('t.start_date','<=',date('Y-m-d'))
            ->where('t.end_date','>=',date('Y-m-d'));
            

            $this->data['acive_course_count'] = $teacher_course->count();

            $this->data['teacher_course'] = $teacher_course->get();



            $this->data['today_class'] = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')
           ->join('adm_mst_program as p','p.program_id','c.program_id')
           ->join('adm_trn_term as t','t.term_id','c.term_id')
           ->join('adm_mst_section as se','se.section_id','adm_tran_routine.section_id')


            ->select('adm_tran_routine.*','c.title','p.name as p_name','t.term_name as t_name','se.name as se_name')


            ->where('user_id',Auth::User()->id)

            ->where('date',date('Y-m-d'))
            ->get();
            //dd($this->data['today_class']);

            //dd($this->data['teacher_course']);
            return view(view_teacher.'.index',$this->data);
        }
        elseif(Auth::User()->user_type == 's')
        {
            return view(view_student.'.index');
        }
        else
        {
            $this->data['student'] = count(User::getStudent(Auth::User()->client_id));
            $this->data['teachers'] = count(User::getTeacher(Auth::User()->client_id));
            $this->data['admin'] = count(User::getUser(Auth::User()->client_id));
            $this->data['active_programmes'] = count(ProgramModel::getClientProgram());
            $this->data['active_courses'] = count(Course::getClientCourse());
            $this->data['active_terms'] = count(Terms::getClientTerms());

            $this->data['today_list'] = DB::select("SELECT COUNT(r.user_id) as total_class ,r.user_id , concat(u.fname,' ',if(u.mname,concat(u.mname,' '),''),if(u.lname,u.lname,''))   as full_name FROM `adm_tran_routine` as r JOIN users as u on u.id = r.user_id WHERE date = '".date('Y-m-d')."' GROUP BY r.routine_id;");

            $this->data['chart_date'] = [];

            return view(view_admin.'.index',$this->data);
        }

    }

    public function changedomain(Request $request)
    {

        $request->validate([
            'domain' => 'required'
        ]);

        $code = (file_exists(public_path().'/code.txt') &&  @file_get_contents(public_path().'/code.txt') != null) ? @file_get_contents(public_path().'/code.txt') : 0;
        if($code == NULL || $code == 0){
            return back()->withInput()->withErrors(['domain' => 'Purchase code not found please contact support !']);
        }

        $d = $request->domain;
        $domain = str_replace("www.", "", $d);  
        $domain = str_replace("http://", "", $domain);  
        $domain = str_replace("https://", "", $domain);  
        $alldata = ['app_id' => "25613271", 'ip' => $request->ip(), 'domain' => $domain , 'code' => $code];
        $data = $this->make_request($alldata);

        if ($data['status'] == 1)
        {
            $put = 1;
            file_put_contents(public_path().'/config.txt', $put);

            Session::flash('success', 'Domain permission changed successfully !');

            return redirect('/');
        }
        elseif ($data['msg'] == 'Already Register')
        {   
            return back()->withInput()->withErrors(['domain' => 'User is already registered !']);
        }
        else
        {
            return back()->withInput()->withErrors(['domain' => $data['msg']]);
        }

    }

    public function make_request($alldata)
    {
            return array(
                'msg' => 'Valid key!',
                'status' => '1'
            );
    }
}
