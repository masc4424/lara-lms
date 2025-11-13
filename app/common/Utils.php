<?php

namespace App\common;

use DB;
use Mail;
use Sentinel;
use Config;
use Session;
use Carbon\Carbon;


use App\QuestionModel;
use App\QuestionOptionModel;
use App\ParagraphContainModel;



class Utils
{

	Public static function getReadModeStr($str=null)
	{

		mb_internal_encoding('UTF-8');
		$string = $str;
		$split_array = preg_split('//u', $string, -1, PREG_SPLIT_NO_EMPTY);

		$count_array = count($split_array);
		$readmore = '';
		if($count_array > 100)
		{
		$array_chunk_array = array_chunk($split_array,50);
			
		$show_srt[0] = implode("",$array_chunk_array[0]);
		$show_srt[1] = '...';

		unset($array_chunk_array[0]);
		$marge_array = array();

		foreach ($array_chunk_array as $key => $value) {
			$marge_array = array_merge($marge_array,$value);
		}


		$show_srt[2] =implode("",$marge_array);
		 
		$readmore = '--><a href="javascript:void(0)" onclick="myFunction()" class="myBtn">Read more</a>';
		}
		else
		{
	
		$show_srt[0] = implode("",$split_array);
		$show_srt[1] ='';
		$show_srt[2] ='';
		}
		return '<p>'.$show_srt[0].'<span class="dots">'.$show_srt[1].'</span><span class="more-12">'.$show_srt[2].'</span>'.$readmore.'</p>';

		//return '<div>'.$show_srt[0].'<span class="dots">'.$show_srt[1].'</span><span class="more-12">erisque enim ligula venenatis dolor. Maecenas nisl est, ultrices nec congue eget, auctor vitae massa. Fusce luctus vestibulum augue ut aliquet. Nunc sagittis dictum nisi, sed ullamcorper ipsum dignissim ac. In at libero sed nunc venenatis imperdiet sed ornare turpis. Donec vitae dui eget tellus gravida venenatis. Integer fringilla congue eros non fermentum. Sed dapibus pulvinar nibh tempor porta.</span></div><button  class="myBtn">Read more</button>';
		

	}


	Public static function getReadModeStrOnly($str=null)
	{

		mb_internal_encoding('UTF-8');
		$string = $str;
		$split_array = preg_split('//u', $string, -1, PREG_SPLIT_NO_EMPTY);

		$count_array = count($split_array);
		$readmore = '';
		if($count_array > 150)
		{
		$array_chunk_array = array_chunk($split_array,50);
			
		$show_srt[0] = implode("",$array_chunk_array[0]);
		$show_srt[1] = '...';

		unset($array_chunk_array[0]);
		$marge_array = array();

		foreach ($array_chunk_array as $key => $value) {
			$marge_array = array_merge($marge_array,$value);
		}


		$show_srt[2] =implode("",$marge_array);
		 
		$readmore = '...';
		}
		else
		{
	
		$show_srt[0] = implode("",$split_array);
		$show_srt[1] ='';
		$show_srt[2] ='';
		}
		return '<p>'.$show_srt[0].'<span class="dots">'.$show_srt[1].'</span><span class="more-12">'.$show_srt[2].'</span>'.$readmore.'</p>';

		//return '<div>'.$show_srt[0].'<span class="dots">'.$show_srt[1].'</span><span class="more-12">erisque enim ligula venenatis dolor. Maecenas nisl est, ultrices nec congue eget, auctor vitae massa. Fusce luctus vestibulum augue ut aliquet. Nunc sagittis dictum nisi, sed ullamcorper ipsum dignissim ac. In at libero sed nunc venenatis imperdiet sed ornare turpis. Donec vitae dui eget tellus gravida venenatis. Integer fringilla congue eros non fermentum. Sed dapibus pulvinar nibh tempor porta.</span></div><button  class="myBtn">Read more</button>';
		

	}


	Public static function getSmallReadModeStrOnly($str=null)
	{

		mb_internal_encoding('UTF-8');
		$string = $str;
		$split_array = preg_split('//u', $string, -1, PREG_SPLIT_NO_EMPTY);

		$count_array = count($split_array);
		$readmore = '';
		if($count_array > 25)
		{
		$array_chunk_array = array_chunk($split_array,15);
			
		$show_srt[0] = implode("",$array_chunk_array[0]);
		$show_srt[1] = '...';

		unset($array_chunk_array[0]);
		$marge_array = array();

		foreach ($array_chunk_array as $key => $value) {
			$marge_array = array_merge($marge_array,$value);
		}


		$show_srt[2] =implode("",$marge_array);
		 
		$readmore = '...';
		}
		else
		{
	
		$show_srt[0] = implode("",$split_array);
		$show_srt[1] ='';
		$show_srt[2] ='';
		}
		return $show_srt[0];

		//return '<div>'.$show_srt[0].'<span class="dots">'.$show_srt[1].'</span><span class="more-12">erisque enim ligula venenatis dolor. Maecenas nisl est, ultrices nec congue eget, auctor vitae massa. Fusce luctus vestibulum augue ut aliquet. Nunc sagittis dictum nisi, sed ullamcorper ipsum dignissim ac. In at libero sed nunc venenatis imperdiet sed ornare turpis. Donec vitae dui eget tellus gravida venenatis. Integer fringilla congue eros non fermentum. Sed dapibus pulvinar nibh tempor porta.</span></div><button  class="myBtn">Read more</button>';
		

	}

	public static function lastRemovePTag($string)
	{
		$inputString = $string;

		// Find the position of the last </p>
		$firstPos = strpos($inputString, '<p>');
	


		if ($firstPos !== false) {

			$inputString = substr_replace($inputString, '', $firstPos, strlen('<p>'));

			$lastPosition = strrpos($inputString, '</p>');


			if ($lastPosition !== false) {
			
				$outputString = substr_replace($inputString, '', $lastPosition, strlen('</p>'));

				return($outputString);

			} else {
			
				return ($inputString);
			}
		}

		 else {
		// No </p> found in the string
		return ($inputString);
		}
	}

  public static function removeSpanTagsFromParagraphs($string)
  {
      // Remove all <span> tags from within <p> tags
      $string = preg_replace('/<span.*?>(.*?)<\/span>/', '$1', $string);
      return preg_replace('/<p>(.*?)<span.*?>(.*?)<\/span>(.*?)<\/p>/', '<p>$1$2$3</p>', $string);
  }


	public static function replaceFirstAndLast($string) {
	    $firstPos = strpos($string, '<p>');
	   $lastPosition = strrpos($string, '</p>');


	    if ($firstPos !== false && $lastPosition !== false) {
	        // Replace the first occurrence
	        //$string = substr_replace($string, '', $firstPos, strlen('<p>'));


	        // Replace the last occurrence
	       // $string = substr_replace($string, '',3, strlen('</p>'));
	        //dd($string);
	        //$string = substr_replace($inputString, '', $lastPosition, strlen('</p>'));

	          $outputString = substr_replace($string, '', $lastPosition, strlen('</p>'));
	    }

	    return $outputString;
	}


	public static function base64_decode_image($data=null,$image_name=null)
	{


		if($data)
		{

			// dd($data);
			// $data ="";
			// Step 1: Retrieve CKEditor content from the form
			$ckeditorContent = $data;

			// Step 2: Parse the content to extract base64-encoded images
			preg_match_all('/<img[^>]+src="data:image\/([^";]+);base64,([^"]+)"/', $ckeditorContent, $matches, PREG_SET_ORDER);

			foreach ($matches as $match) {
			// Extract the image format and base64 data
			$imageFormat = $match[1];
			$base64Data = $match[2];

			$image_name = $image_name.'_'.rand(4,999999);
			$output_file=public_path()."/ckeditor/con-".$image_name.'.'.$imageFormat;
			$ifp = fopen( $output_file, "wb" );
			$data = base64_decode($base64Data);
			fwrite( $ifp, $data);
			fclose( $ifp );

			$url = asset('ckeditor/con-'.$image_name.'.'.$imageFormat);

			$ckeditorContent = str_replace($match[0], '<img src="' . $url . '"', $ckeditorContent);

			return($ckeditorContent);
			
			}





			/*
			$student_photo=base64_decode($data);
			$image_name = 1;
			$output_file=public_path()."/ckeditor/".$image_name."-tmp.png";
			$ifp = fopen( $output_file, "wb" );
			$data = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '',$data));
			fwrite( $ifp, $data);
			fclose( $ifp );

			dd('ok');*/
		}
		else
		{
			return true;
		}
	
	}


	public static function question_base64_imageconvert($question_id = null)
	{


	    if($question_id){

	    	$question_text = DB::select("SELECT * FROM `adm_tran_question` WHERE question_id = ".$question_id." and `question_txt` LIKE '%base64%'");



			foreach($question_text as $key=>$value)
			{

			/*question table base64 imge update*/
			$question_txt = Utils::base64_decode_image($value->question_txt,$value->question_id);



			QuestionModel::where('question_id',$value->question_id)->update(['question_txt'=>$question_txt]);

			}	

	    }
	  

	  

    	/*option table base64 imge update*/

	    if($question_id){

	    	$question_option_value = DB::select("SELECT * FROM `adm_tran_question_option` WHERE question_id = ".$question_id." and  `option_value` LIKE '%base64%'");

	    		foreach($question_option_value as $key1=>$value1)
    		{

				$question__option_txt = Utils::base64_decode_image($value1->option_value,$question_id.'_'.$value1->question_option_id);

				QuestionOptionModel::where('question_option_id',$value1->question_option_id)->update(['option_value'=>$question__option_txt]);
    		}

	    }
	   


    

    	/*contain table base64 imge update*/

    	$contain_value = array(); 

    	if($question_id){

    		$question_text = DB::select("SELECT * FROM `adm_tran_question` WHERE question_id = ".$question_id." and paragraph_contain_id is not null and `question_txt` LIKE '%base64%'");

    		foreach($question_text as $kk=>$question_text_val)
    		{
    			$contain_value =  DB::select("SELECT * FROM `adm_tran_paragraph_contain` WHERE paragraph_contain_id = ".$question_text_val->paragraph_contain_id." and `contain` LIKE '%base64%'");
    		}

    		foreach($contain_value as $key2=>$value2)
    		{

				$contain_txt = Utils::base64_decode_image($value2->contain,$value->question_id.'_'.$value2->paragraph_contain_id);

				ParagraphContainModel::where('paragraph_contain_id',$value2->paragraph_contain_id)->update(['contain'=>$contain_txt]);
    		}	

	    }
	  
    
	  	return true;

    
	} 


	public static function sendNotificationEmail($data){

		$email = $data['email_list'];
		$template_subject = $data['msg_title'];
		$values['message_body'] = $data['msg_body'];
		$filename = $data['filename'];
		//dd($filename);
		$result = Mail::send('email.notification-template', $values, function ($message) use ($email, $template_subject,$filename){
				$message->from(env('MAIL_USERNAME'), env('MAIL_FROM_NAME'));
				$message->bcc($email);
				$message->subject("$template_subject");
				if($filename != ''){
						$message->attach($filename);
				}					
		});

		return $result;

	}

	public static function sendRemainderNotificationEmail($data)
	{
		$email = $data['email_list'];
		$template_subject = $data['msg_title'];
		$values = [
			'message_body'    => $data['msg_body'],
			'logo_url'        => $data['logo_url'],
			'institution_name'  => $data['institution_name'],
			'help_email'      => $data['help_email'],
			'course_names'      => $data['course_names'],
		];

		$bccList = (array) $email;

		if (!empty($data['is_last_batch']) && $data['is_last_batch'] === true) {
			$bccList = array_merge($bccList, [
				'madhusudhan.hm@pisquaretech.com', 
				'Dasharatha.M@iset.academy',
				'alok1.ranjan@adamastech.in',
				'prashant.kumar1@adamastechconsulting.com',
				'himanshu1.pandit@adamastech.in',
				'mousumi1.dutta@adamastechconsulting.com',
			]);
		}

		$result = Mail::send('email.RemainderNotificationTemplate', $values, function ($message) use ($email, $template_subject, $bccList) {
			$message->from(env('MAIL_USERNAME'), env('MAIL_FROM_NAME'));
			$message->to(env('MAIL_USERNAME'))
							->bcc($bccList);
			$message->subject($template_subject);
		});
		
		return $result;
	}

	public static function sendRoutineNotificationEmail($data)
	{
		$email = $data['email_list'];
		$template_subject = $data['msg_title'];
		$values = [
			'message_body' 			=> $data['msg_body'],
			'logo_url'     			=> $data['logo_url'],
			'institution_name' 	=> $data['institution_name'],
			'help_email'   			=> $data['help_email'],
			'students'      		=> $data['students'],
    ];

		$result = Mail::send('email.RoutineNotificationTemplate', $values, function ($message) use ($email, $template_subject) {
			$message->from(env('MAIL_USERNAME'), env('MAIL_FROM_NAME'));
			$message->to(env('MAIL_USERNAME'))
							->bcc($email);
			$message->subject($template_subject);
		});
		
		return $result;
	}
}