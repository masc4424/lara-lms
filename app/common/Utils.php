<?php

namespace App\common;

use DB;
use Mail;
use Sentinel;
use Config;
use Session;
use Carbon\Carbon;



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

	

}