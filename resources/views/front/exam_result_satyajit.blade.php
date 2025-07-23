@extends("admin/layouts.outside_master")

@section("body")

@section('stylesheets')

@endsection

<style type="text/css">
	.head-part h4{
		font-size: 16px; text-transform: uppercase; font-weight: 700; color: #252525;
	}

	.head-part .lft p{
		text-transform: uppercase; font-size: 16px; color: #252525;
	}

	.head-part .lft small{
		font-size: 16px; color: #252525;
	}

	.head-part .rht h4{
		font-size: 16px; text-transform: uppercase; font-weight: 700; color: #252525;
	}

	.head-part .rht p{
		text-transform: uppercase; font-size: 16px; color: #252525;
	}

	.head-part .rht small{
		font-size: 16px; color: #252525;
	}

	.head-title {text-transform: uppercase; font-size: 16px; color: #252525; font-weight: 500; margin:0 0 25px;}

	hr{border: 1px solid #C9C9C9;}

	.onoffswitch {
	    position: relative;
	    width: 90px;
	    -webkit-user-select: none;
	    -moz-user-select: none;
	    -ms-user-select: none;
	    display: inline-block; vertical-align: middle; margin:0 0 0 15px;
	}

	.onoffswitch-checkbox {
	    display: none;
	}

	.onoffswitch-label {
	    display: block;
	    overflow: hidden;
	    cursor: pointer;
	    border: 2px solid #999999;
	    border-radius: 20px;
	     height: 30px;
	}

	.onoffswitch-checkbox:checked + .onoffswitch-label .onoffswitch-inner {
	    margin-left: 0;
	}

	.onoffswitch-inner:before, .onoffswitch-inner:after {
	    display: block;
	    float: left;
	    width: 50%;
	    height: 30px;
	    padding: 0;
	    line-height: 30px;
	    font-size: 14px;
	    color: white;
	    font-family: Trebuchet, Arial, sans-serif;
	    font-weight: bold;
	    -moz-box-sizing: border-box;
	    -webkit-box-sizing: border-box;
	    box-sizing: border-box;
	}

	.onoffswitch-inner:before {
	    content: "";
	    padding-left: 10px;
	    background-color: #2FCCFF;
	    color: #FFFFFF;
	}

	.onoffswitch-inner:after {
	    content: "";
	    padding-right: 10px;
	    background-color: #EEEEEE;
	    color: #999999;
	    text-align: right;
	}

	.onoffswitch-switch {
	    display: block;
	    width: 18px;
	    margin:3px 6px 8px;
	    background: #FFFFFF;
	    border: 2px solid #999999;
	    border-radius: 20px;
	    position: absolute;
	    top: 0;
	    bottom: 0;
	    right: 56px;
	    -moz-transition: all 0.3s ease-in 0s;
	    -webkit-transition: all 0.3s ease-in 0s;
	    -o-transition: all 0.3s ease-in 0s;
	    transition: all 0.3s ease-in 0s;
	}

	.onoffswitch-checkbox:checked + .onoffswitch-label .onoffswitch-switch {
	    right: 0px;
	}

	.onoffswitch-checkbox:checked + .onoffswitch-label .onoffswitch-inner {
	    margin-left: 0;
	}

	.onoffswitch-inner {
	    display: block;
	    width: 200%;
	    margin-left: -100%;
	    -moz-transition: margin 0.3s ease-in 0s;
	    -webkit-transition: margin 0.3s ease-in 0s;
	    -o-transition: margin 0.3s ease-in 0s;
	    transition: margin 0.3s ease-in 0s;
	}

	.com-topper{
		margin:0 -15px 20px;
	}

	.com-topper span{
		display: inline-block; font-weight: 600;
	}

	.table-sec tr th{
		padding: 18px 12px !important; line-height: 17px !important; color: #ffffff; font-size: 14px; background: #3E3E3E; font-weight: 500;  text-align: center; border-bottom:0 !important; text-transform: uppercase;
	}

	.table-sec tr td{
		padding: 18px 12px !important; line-height: 17px !important; font-size: 14px; font-weight: 500;  text-align: center;
	}


</style>

<body class="bg-light">

    <div class="container">



		<div class="row head-part">
			<div class="col-md-6 lft">
				<h4>{{$exam_info->name}}</h4>
				<p>{{$exam_info->title}}</p>
				<small>{{$exam_info->start_time}}</small>

			</div>

			<div class="col-md-6 pull-right text-right rht p-0">
				<h4>{{$exam_info->fname}} {{$exam_info->lname}}</h4>
				<p>{{$exam_info->email}}</p>
				{{-- <small class="text-success">Pass</small> !--}}
			</div>
			
		</div>

		<hr/>

		{{-- 

		<div class="row com-topper">
			<div class="col-md-12">
				<span>COMPARE WITH TOPPER</span>
				<div class="onoffswitch">
			        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="myonoffswitch" >
			        <label class="onoffswitch-label" for="myonoffswitch">
			            <span class="onoffswitch-inner"></span>
			            <span class="onoffswitch-switch"></span>
			        </label>
			    </div>
			</div>
		</div>


		<div class="row table-sec">

			<div class="col-md-12">

				<table class="table table-bordered">
				  <thead>
				    <tr>
				      <th scope="col">OVERALL RANK</th>
				      <th scope="col">YOUR SCORE</th>
				      <th scope="col">CUTOFF</th>
				      <th scope="col">ATTEMPTED</th>
				      <th scope="col">ACCURACY</th>
				      <th scope="col">PERCENTILE</th>
				    </tr>
				  </thead>
				  <tbody>
				    <tr>
				      <td><b>23/</b>90</td>
				      <td><b>23/</b>90</td>
				      <td>100</td>
				      <td><b>23/</b>90</td>
				      <td>67%</td>
				      <td>78.08%</td>
				    </tr>
				   
				  </tbody>
				</table>

			</div>
			
		</div>

		!--}}

		@if($exam_info->is_result_publish == 'y')
		<div class="row table-sec">

			<div class="col-md-12"> 

					<label class="head-title"> Result Summary </label>
			
			
					<table class="table table-bordered">
					  <thead>
					    <tr>
					      <th scope="col">SECTION</th>
					      <th scope="col">YOUR SCORE</th>
					      <th scope="col">CORRECT</th>
					      <th scope="col">INCORRECT</th>
					      <th scope="col">NOT ATTEMPTED</th>
					      <th scope="col">TIME TAKEN</th>
					      <th scope="col">RESULT</th>
					    </tr>
					  </thead>
					  <tbody>
					  	@foreach($result_summary_details as $key=>$value)
					    <tr>
					      	<td>{{$value->group_name ? $value->group_name : $value->configuration_name}}</td>
							<td><b>{{$value->get_marks}}/</b>{{$value->total_marks}}</td>
							<td><b>{{$value->get_correct}}/</b>{{$value->total_question}}</td>
							<td><b>{{$value->get_incorrect}}/</b>{{$value->total_question}}</td>
							<td><b>{{$value->not_attempted}}/</b>{{$value->total_question}}</td>
							<td><b>23/</b>90 min</td>
							@if($value->pass_marks <= $value->get_marks)
							<td><sapan class="text-success">Pass</sapan></td>
							@else
							<td><sapan class="text-danger">Faild</sapan></td>
							@endif
					    </tr>
					    @endforeach
					    
					  </tbody>
					</table>
			</div>
			
		</div>
		@else
			<center>
				<h1 class="text-danger">Result Not Publish Yet!</h1>
			</center>

		@endif


		<div class="row">
			<div class="col-md-12 text-center">

				@if(Auth::user()->role!=2)
				<a href="{{ route('exam_setup') }}" class="btn btn-primary">Close</a>
				@else
				<a href="{{ route('myexams.show') }}" class="btn btn-primary">Close</a>
				@endif

			</div>
		</div>
    </div>

 



@endsection
@section('scripts')

@endsection 