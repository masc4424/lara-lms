<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class ImageHelper
{
  public static function file_upload($file,$folder,$unlink_filename=NULL) 
  {
    $use_s3 = env('USE_S3');

    if(!empty($unlink_filename))
    {
      if($use_s3) {
        if(Storage::disk('s3')->exists($folder.'/'.$unlink_filename)) {
          Storage::disk('s3')->delete($folder.'/'.$unlink_filename);
        }
      } else {
        if(file_exists(public_path('lms_media').'/'.$folder.'/'.$unlink_filename)){
          unlink(public_path('lms_media').'/'.$folder.'/'.$unlink_filename);
        }
      }
    }

    $extension = $file->getClientOriginalExtension();
    // File Name
    $filename = time().'.'.$extension;
    // Upload file
    if($use_s3) {
      Storage::disk('s3')->put($folder.'/'.$filename, file_get_contents($file));
    } else {
      $location = public_path('lms_media').'/'.$folder.'/';
      $file->move($location,$filename);
    }
    return $filename;
  }

  public static function file_remove($folder,$unlink_filename=NULL) 
  {
    $use_s3 = env('USE_S3');

    if(!empty($unlink_filename))
    {
      if($use_s3) {
        if(Storage::disk('s3')->exists($folder.'/'.$unlink_filename)) {
          Storage::disk('s3')->delete($folder.'/'.$unlink_filename);
        }
        
      } else {
        if(file_exists(public_path('lms_media').'/'.$folder.'/'.$unlink_filename)){
          unlink(public_path('lms_media').'/'.$folder.'/'.$unlink_filename);
        }
      }
    }
  }

  public static function file_exists_check($filepath) 
  {
    $use_s3 = env('USE_S3');
    if(!$filepath)
    {
      return 0;
    }
    else
    {
      if($use_s3) {
        return Storage::disk('s3')->exists($filepath);
      } else {
        return file_exists(public_path('lms_media').'/'.$filepath);
      }
    }
  }
}
?>