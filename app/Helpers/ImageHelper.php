<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use App\Setting;

class ImageHelper
{
  public static function file_upload($file,$folder,$unlink_filename=NULL) 
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

    if(!empty($unlink_filename))
    {
      if($use_s3=='y') {
        dd('Uploading to S3');
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
          Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
        }
      } else {
        dd('Uploading to local storage');
        if(file_exists(public_path('lms_media').'/'.$folder.'/'.$unlink_filename)){
          unlink(public_path('lms_media').'/'.$folder.'/'.$unlink_filename);
        }
      }
    }

    $extension = $file->getClientOriginalExtension();
    // File Name
    $filename = time().'.'.$extension;
    //dd($filename);
    // Upload file
    if($use_s3=='y') {
      Storage::disk('s3')->put($aws_sub_bucket.'/'.$folder.'/'.$filename, file_get_contents($file));
    } else {
      $location = public_path('lms_media').'/'.$folder.'/';
      $file->move($location,$filename);
    }

    //dd($filename);
    return $filename;
  }

  public static function file_upload_with_prefix($file, $directory, $prefix, $unlink_filename=NULL)
  {
    $use_s3 = 'n';//checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

    if(!empty($unlink_filename))
    {
    if($use_s3=='y') {
      if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$directory.'/'.$unlink_filename)) {
        Storage::disk('s3')->delete($aws_sub_bucket.'/'.$directory.'/'.$unlink_filename);
      }
    } else {
      if (file_exists($directory . '/' . $unlink_filename)) {
        unlink($directory . '/' . $unlink_filename);
      }
    }
    }
    // File extension
    $extension = $file->getClientOriginalExtension();
    // File Name
    $filename = time() . $prefix . rand(1, 99) . '.' . $extension;
    // File upload location
    if($use_s3=='y') {
      Storage::disk('s3')->put($aws_sub_bucket.'/'.$directory.'/'.$filename, file_get_contents($file));
    } else {
      $location = public_path('lms_media').'/'.$directory.'/';
      $file->move($location,$filename);
    }

    return $filename;
  }

  public static function copyDefaultFile($defaultFile, $directory, $prefix,$unlink_filename=NULL)
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

    if(!empty($unlink_filename))
    {
      if($use_s3=='y') {
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$directory.'/'.$unlink_filename)) {
          Storage::disk('s3')->delete($aws_sub_bucket.'/'.$directory.'/'.$unlink_filename);
        }
      } else {
        if (file_exists($directory . '/' . $unlink_filename)) {
          unlink($directory . '/' . $unlink_filename);
        }
      }
    }
    $filename = time() . $prefix . rand(1, 99) . '.png';
    if($use_s3=='y') {
      Storage::disk('s3')->put($aws_sub_bucket.'/'.$directory.'/'.$filename, file_get_contents($defaultFile));
    } else {
      $location = public_path('lms_media') . '/'.$directory;          
      File::copy($defaultFile, $location . $filename);
    }
    return $filename;
  }

  public static function ckeditorfile_upload($base64_string, $folder,$unlink_filename=NULL)//for base64 upload in s3 bucket //Sampurna 24-09-24
  {
      $use_s3 = checkMailConfiguration('enable_s3_configuration');
      $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

      if(!empty($unlink_filename))
      {
        if($use_s3=='y') {
          if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
            Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
          }
        } else {
          if (file_exists(public_path('ckeditor') . '/' . $unlink_filename)) {
            unlink(public_path('ckeditor') . '/' . $unlink_filename);
          }
        }
      }
      $extension = explode('/', mime_content_type($base64_string))[1]; 
      $filename = "cke-".time() . '.' . $extension;

      $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64_string));

      if ($use_s3=='y') {
        Storage::disk('s3')->put($aws_sub_bucket.'/'.$folder . '/' . $filename, $fileData);
        return AWS_PATH_SHOW . '/' . $folder . '/' . $filename;
      } else {
        $location = public_path('ckeditor') . '/';          
        file_put_contents($location . $filename, $fileData);
        return URL::to('ckeditor') . '/' . $filename;    
      }
  }

  // public static function ckeditorfile_upload1($base64_string, $folder, $unlink_filename = NULL)
  // {
  //     $use_s3 = checkMailConfiguration('enable_s3_configuration');
  
  //     // Delete existing file if necessary
  //     if (!empty($unlink_filename)) {
  //         if ($use_s3 == 'y') {
  //             if (Storage::disk('s3')->exists($folder . '/' . $unlink_filename)) {
  //                 Storage::disk('s3')->delete($folder . '/' . $unlink_filename);
  //             }
  //         } else {
  //             if (file_exists(public_path($folder) . '/' . $unlink_filename)) {
  //                 unlink(public_path($folder) . '/' . $unlink_filename);
  //             }
  //         }
  //     }
  
  //     // Generate filename and decode base64 string
  //     $extension = explode('/', mime_content_type($base64_string))[1];
  //     $filename = "cke-" . time() . '.' . $extension;
  //     $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64_string));
  
  //     // Upload to S3 or local server
  //     if ($use_s3 == 'y') {
  //         Storage::disk('s3')->put($folder . '/' . $filename, $fileData);
  //         $url = Storage::disk('s3')->url($folder . '/' . $filename); 
  //     } else {
  //         $location = public_path($folder) . '/';
  //         file_put_contents($location . $filename, $fileData);
  //         $url = AWS_PATH_SHOW . '/' . $folder . '/' . $filename; 
  
  //     return $url; 
  //   }
  // }
  


  public static function file_remove($folder,$unlink_filename) 
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

    if(!empty($unlink_filename))
    {
      if($use_s3=='y') {
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
          Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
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
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
    if(!$filepath)
    {
      return 0;
    }
    else
    {
      if($use_s3=='y') {
        return Storage::disk('s3')->exists($aws_sub_bucket.'/'.$filepath);
      } else {
        return file_exists(public_path('lms_media').'/'.$filepath);
      }
    }
  }


  public static function video_file_upload($file,$folder,$filename=NULL) 
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

    if(!empty($filename))
    {
      if($use_s3=='y') {
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$filename)) {
          Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$filename);
        }
      } else {
        if(file_exists(public_path('lms_media').'/'.$folder.'/'.$filename)){
          unlink(public_path('lms_media').'/'.$folder.'/'.$filename);
        }
      }
    }
   
    // Upload file
    if($use_s3=='y') {
      Storage::disk('s3')->put($aws_sub_bucket.'/'.$folder.'/'.$filename, $file);
    } else {
        $publicPath = public_path('lms_media').'/'.$folder.'/'.$filename; // Save in 'public/zoom_recordings'
        // Create the directory if it doesn't exist
        if (!file_exists(public_path('lms_media').'/zoom_recordings')) {
            mkdir(public_path('lms_media').'/zoom_recordings', 0755, true);
        }
        // Save the file
        file_put_contents($publicPath, $file);
    }
    return $filename;
  }
    
}
?>