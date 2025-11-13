<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use App\Setting;
use Illuminate\Http\Request;
use ZipArchive;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageHelper
{
  public static function file_upload($file,$folder,$unlink_filename=NULL) 
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

    if(!empty($unlink_filename))
    {
      if($use_s3=='y') {
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
          //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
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
    //dd($filename);
    // Upload file
    if($use_s3=='y') {
      Storage::disk('s3')->put($aws_sub_bucket.'/'.$folder.'/'.$filename, file_get_contents($file));
    } else {
      $location = public_path('lms_media').'/'.$folder.'/';
      if (!File::exists($location)) {
        File::makeDirectory($location, 0777, true, true);
      }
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
          //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$directory.'/'.$unlink_filename);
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
          //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$directory.'/'.$unlink_filename);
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
            //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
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
        //return AWS_PATH_SHOW . '/' . $folder . '/' . $filename;
        return Storage::disk('s3')->temporaryUrl(
          $aws_sub_bucket . '/' . $folder . '/' . $filename,
          now()->addMinutes(10)
      );
      } else {
        $location = public_path('ckeditor') . '/';          
        file_put_contents($location . $filename, $fileData);
        return URL::to('ckeditor') . '/' . $filename;    
      }
  }

  public static function getCkeditorFileUrl($filename, $client_id = null)
  {
      if (!$filename) {
          return null;
      }

      $filepath = 'ckeditor/' . $filename;

      // if (!self::file_exists_check($filepath, $client_id)) {
      //     \Log::warning("CKEditor file not found: " . $filepath);
      //     return null;
      // }

      $use_s3 = checkMailConfiguration('enable_s3_configuration', $client_id);
      $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket', $client_id);

      if ($use_s3 === 'y') {
          return Storage::disk('s3')->temporaryUrl(
              $aws_sub_bucket . '/' . $filepath,
              now()->addMinutes(10)
          );
      } else {
          return URL::to('ckeditor/' . $filename);
      }
  }


  public static function extractCKEditorFilenames($content)
  {
      $filepaths = [];
  
      //$pattern = '/src="[^"]*?(ckeditor\/cke-\d+\.[a-zA-Z0-9]+)"/';

      $pattern = '/ckeditor\/(cke-[^\/\?\"]+\.[a-zA-Z0-9]+)/';
  
      preg_match_all($pattern, $content, $matches);
  
      if (!empty($matches[1])) {
          $filepaths = array_unique($matches[1]); 
      }
  
      return $filepaths;
  }
  
  public static function regenerateCKEditorURLsInBlade($content, $client_id = null)
  {
      $filepaths = self::extractCKEditorFilenames($content);
  
      foreach ($filepaths as $filepath) {
          $filename = basename($filepath); 
  
          $signedUrl = self::getCkeditorFileUrl($filename, $client_id);
  
          if ($signedUrl) {
              $pattern = '/src="[^"]*?' . preg_quote($filepath, '/') . '(?:\?[^"]*)?"/';
              $replacement = 'src="' . $signedUrl . '"';
  
              $content = preg_replace($pattern, $replacement, $content);
          }
      }
  
      return $content;
  }
  

  public static function file_remove($folder,$unlink_filename) 
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');

    if(!empty($unlink_filename))
    {
      if($use_s3=='y') {
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
          //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
        }
      } else {
        if(file_exists(public_path('lms_media').'/'.$folder.'/'.$unlink_filename)){
          unlink(public_path('lms_media').'/'.$folder.'/'.$unlink_filename);
        }
      }
    }
  }

  public static function file_exists_check($filepath,$client_id=NULL) 
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration',$client_id);
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket',$client_id);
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

  public static function file_get_path($filepath = NULL, $client_id = NULL) 
  {
    if (!$filepath) {
        return null;
    }

    if (!self::file_exists_check($filepath, $client_id)) {
      return null;
    }

    $use_s3 = checkMailConfiguration('enable_s3_configuration', $client_id);
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket', $client_id);

    if ($use_s3 == 'y') {
      $fullpath = $aws_sub_bucket . '/' . $filepath;
      return route('files.proxy', ['path' => $fullpath]);
        // return Storage::disk('s3')->temporaryUrl(
        //     $aws_sub_bucket . '/' . $filepath,
        //     now()->addMinutes(10)
        // );
    } else {
        return AWS_PATH_SHOW . '/' . $filepath;
    }
  }

  public static function scorm_file_get_path($filepath = NULL, $client_id = NULL) 
  {
    if (!$filepath) {
        return null;
    }

    if (!self::file_exists_check($filepath, $client_id)) {
      return null;
    }

    $use_s3 = checkMailConfiguration('enable_s3_configuration', $client_id);
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket', $client_id);

    if ($use_s3 == 'y') {
      $fullpath = $aws_sub_bucket . '/' . $filepath;
      return route('files.proxy2', ['path' => $fullpath]);
        // return Storage::disk('s3')->temporaryUrl(
        //     $aws_sub_bucket . '/' . $filepath,
        //     now()->addMinutes(10)
        // );
    } else {
        return AWS_PATH_SHOW . '/' . $filepath;
    }
  }


  public static function file_get_content($folder,$filename=NULL) 
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
    if(!empty($filename))
    {
      if($use_s3=='y') {
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$filename)) {
          return Storage::disk('s3')->temporaryUrl($aws_sub_bucket.'/'.$folder.'/'.$filename, now()->addMinutes(10));
        }
      } else {
        if(file_exists(public_path('lms_media').'/'.$folder.'/'.$filename)){
          return AWS_PATH_SHOW.'/'.$folder.'/'. $filename;
        }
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
          //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$filename);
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

  public static function file_reupload_without_s3($file, $directory, $original_filename, $unlink_filename=NULL)
  {
    if(!empty($unlink_filename) && file_exists($directory . '/' . $unlink_filename)) {
      unlink($directory . '/' . $unlink_filename);
    }
    
    // File Name
    $filename = $original_filename;
    $location = public_path('lms_media').'/'.$directory.'/';
    $file->move($location,$filename);
    return $filename;
  }

  public static function remote_file_exists($url) 
  {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $http_code == 200;
  }

  // public function extractImages(Request $request)
  // {
  //     $request->validate([
  //         'zip_file' => 'required|mimes:zip',
  //     ]);

  //     $zipFile = $request->file('zip_file');
  //     $zipPath = $zipFile->storeAs('temp', $zipFile->getClientOriginalName());

  //     $zip = new ZipArchive;
  //     $fullPath = storage_path('app/' . $zipPath);
  //     $extractPath = storage_path('app/extracted_images/');

  //     if ($zip->open($fullPath) === TRUE) {
  //         // Extract only images
  //         for ($i = 0; $i < $zip->numFiles; $i++) {
  //             $filename = $zip->getNameIndex($i);
  //             $ext = pathinfo($filename, PATHINFO_EXTENSION);
              
  //             if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
  //                 $zip->extractTo($extractPath, $filename);
  //             }
  //         }
  //         $zip->close();
  //         return response()->json(['message' => 'Images extracted successfully!']);
  //     } else {
  //         return response()->json(['error' => 'Failed to open ZIP file'], 500);
  //     }
  // }

  public static function extractImages($file)
  {
    // Get the original filename and create a timestamp for unique storage
    $timestamp = time();
    $storedFilename = $timestamp . '.zip';
    
    // Store the ZIP file temporarily
    $zipPath = $file->storeAs('temp', $storedFilename);
    $fullPath = storage_path('app/' . $zipPath);
    
    // Set exact extraction path
    $extractPath = storage_path('app/temp/');
    
    $extractedFiles = [];
    
    $zip = new ZipArchive;
    if ($zip->open($fullPath) === TRUE) {
      for ($i = 0; $i < $zip->numFiles; $i++) {
        $filename = $zip->getNameIndex($i);
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (!empty($ext) && in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
          $fileContent = $zip->getFromIndex($i);
          $baseName = basename($filename);
          
          if (file_put_contents($extractPath . '/' . $baseName, $fileContent)) {
            $filenameWithoutExtension = pathinfo($baseName, PATHINFO_FILENAME);
            $extractedFiles[] = [
                'filename_without_ext' => $filenameWithoutExtension,
                'filename_with_ext' => $baseName
            ];
          }
        }
      }
        
      $zip->close(); 
      
      unlink($fullPath);

      return [
        'zip_filename' => $storedFilename,
        'extracted_files' => $extractedFiles
      ];
    } else {
        return false;
    }
  }

  public static function multiple_file_upload($files, $folder, $unlink_filenames = [])
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
    $uploaded_filenames = [];

    foreach ($files as $index => $file) {
        $unlink_filename = $unlink_filenames[$index] ?? null;

        // Delete old file
        if (!empty($unlink_filename)) {
            if ($use_s3 == 'y') {
                if (Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
                    //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
                }
            } else {
                $old_path = public_path('lms_media').'/'.$folder.'/'.$unlink_filename;
                if (file_exists($old_path)) {
                    unlink($old_path);
                }
            }
        }

        // Upload new file
        $filename = basename($file->getPathname());

        if ($use_s3 == 'y') {
            Storage::disk('s3')->put($aws_sub_bucket.'/'.$folder.'/'.$filename, file_get_contents($file));
        } else {
            $location = public_path('lms_media').'/'.$folder.'/';
            if (!file_exists($location)) {
                mkdir($location, 0777, true);
            }
            $file->move($location, $filename);
        }

        $uploaded_filenames[] = $filename;
    }

    return $uploaded_filenames;
  }


  // public static function extractCourseContent($file, $folder, $subfolder, $old_foldername = null)
  // {
  //   if($old_foldername)
  //   {
  //     $oldPath = public_path('lms_media/'.$folder.'/'.$old_foldername);
  //     if (File::exists($oldPath)) {
  //       File::deleteDirectory($oldPath);
  //     }
  //   }
    

  //   // Define the base public path
  //   $basePath = public_path('lms_media/'.$folder.'/'.$subfolder);

  //   // Create the directory if it doesn't exist
  //   if (!File::exists($basePath)) {
  //       File::makeDirectory($basePath, 0755, true);
  //   }

  //   // Generate a unique file name
  //   $zipFileName = time() . '_' . $file->getClientOriginalName();

  //   // Move the uploaded zip file to the destination folder
  //   $zipFilePath = $basePath . '/' . $zipFileName;
  //   $file->move($basePath, $zipFileName);

  //   // Extract the zip file
  //   $zip = new \ZipArchive;
  //   if ($zip->open($zipFilePath) === TRUE) {
  //       $zip->extractTo($basePath);
  //       $zip->close();

  //       // Optionally delete the original zip file after extraction
  //       if (File::exists($zipFilePath)) {
  //           File::delete($zipFilePath);
  //       }
  //   } else {
  //       throw new \Exception("Failed to open the zip file.");
  //   }

  //   // Return the relative path that can be stored in DB
  //   return $subfolder;
  // }

  public static function extractCourseContent($file, $subfolder, $old_foldername = null, $client_id = null)
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration', $client_id);
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket', $client_id);
    $scorm_folder = 'scorm_packages'; // NEW FOLDER OUTSIDE course_content

    if ($old_foldername) {
        // if ($use_s3 == 'y') {
        //     Storage::disk('s3')->deleteDirectory($aws_sub_bucket . '/' . $scorm_folder . '/' . $old_foldername);
        // } else {
            $oldPath = public_path('lms_media/' . $scorm_folder . '/' . $old_foldername);
            if (File::exists($oldPath)) {
                File::deleteDirectory($oldPath);
            }
        //}
    }

    if ($use_s3 == 'y') {
        $tempPath = storage_path('app/temp_scorm/' . uniqid());
        File::makeDirectory($tempPath, 0755, true);
        
        $zipFileName = time() . '_' . $file->getClientOriginalName();
        $file->move($tempPath, $zipFileName);
        $zipFilePath = $tempPath . '/' . $zipFileName;

        $zip = new \ZipArchive;
        if ($zip->open($zipFilePath) === TRUE) {
            $zip->extractTo($tempPath);
            $zip->close();
        } else {
            throw new \Exception("Failed to open zip file.");
        }
        File::delete($zipFilePath);

        $files = File::allFiles($tempPath);
        foreach ($files as $file) {
            $relativePath = str_replace($tempPath . '/', '', $file->getPathname());
            $s3Path = $aws_sub_bucket . '/' . $scorm_folder . '/' . $subfolder . '/' . $relativePath;
            Storage::disk('s3')->put($s3Path, File::get($file->getPathname()));
        }

        File::deleteDirectory($tempPath);
        return $subfolder;
    } else {
        $basePath = public_path('lms_media/' . $scorm_folder . '/' . $subfolder);
        if (!File::exists($basePath)) {
            File::makeDirectory($basePath, 0755, true);
        }

        $zipFileName = time() . '_' . $file->getClientOriginalName();
        $zipFilePath = $basePath . '/' . $zipFileName;
        $file->move($basePath, $zipFileName);

        $zip = new \ZipArchive;
        if ($zip->open($zipFilePath) === TRUE) {
            $zip->extractTo($basePath);
            $zip->close();
            File::delete($zipFilePath);
        } else {
            throw new \Exception("Failed to open zip file.");
        }

        return $subfolder;
    }
}


  // public static function extractCourseContent($file, $folder, $subfolder, $old_foldername = null)
  // {
  //   $use_s3 = checkMailConfiguration('enable_s3_configuration');
  //   $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
  //   $zipFileName = time() . '_' . $file->getClientOriginalName();

  //   if($old_foldername)
  //   {
  //     if($use_s3 == 'y') {
  //       $oldS3Path = $aws_sub_bucket.'/'.$folder.'/'.$old_foldername;
  //       if (Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
  //         //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
  //       }   
  //     } else {
  //       $oldPath = public_path('lms_media/'.$folder.'/'.$old_foldername);
  //       if (File::exists($oldPath)) {
  //         File::deleteDirectory($oldPath);
  //       }
  //     }
  //   }

  //   if($use_s3 == 'y') {
  //   // For S3: Store zip file temporarily in S3, extract, then upload extracted files
  //     $tempZipPath = $aws_sub_bucket.'/'.$folder.'/'.$subfolder.'/'.$zipFileName;
      
  //     // Upload zip file to S3
  //     Storage::disk('s3')->put($tempZipPath, file_get_contents($file));
      
  //     // Download zip file to temporary local location for extraction
  //     $tempLocalDir = storage_path('app/temp/');
  //     if (!File::exists($tempLocalDir)) {
  //       File::makeDirectory($tempLocalDir, 0755, true);
  //     }
      
  //     $tempLocalZipPath = $tempLocalDir . $zipFileName;
  //     file_put_contents($tempLocalZipPath, Storage::disk('s3')->get($tempZipPath));
      
  //     // Extract the zip file locally
  //     $tempExtractPath = $tempLocalDir . 'extracted_' . time() . '/';
  //     File::makeDirectory($tempExtractPath, 0755, true);
      
  //     $zip = new \ZipArchive;
  //     if ($zip->open($tempLocalZipPath) === TRUE) {
  //       $zip->extractTo($tempExtractPath);
  //       $zip->close();
        
  //       // Upload all extracted files to S3
  //       $extractedFiles = File::allFiles($tempExtractPath);
  //       foreach ($extractedFiles as $extractedFile) {
  //         $relativePath = str_replace($tempExtractPath, '', $extractedFile->getPathname());
  //         $s3Path = $aws_sub_bucket.'/'.$folder.'/'.$subfolder.'/'.$relativePath;
  //         Storage::disk('s3')->put($s3Path, file_get_contents($extractedFile->getPathname()));
  //       }
        
  //       // Clean up temporary files
  //       File::deleteDirectory($tempExtractPath);
  //       if (File::exists($tempLocalZipPath)) {
  //         File::delete($tempLocalZipPath);
  //       }
        
  //       // Delete the zip file from S3
  //       // Storage::disk('s3')->delete($tempZipPath);
        
  //     } else {
  //       // Clean up on failure
  //       if (File::exists($tempLocalZipPath)) {
  //         File::delete($tempLocalZipPath);
  //       }
  //       // Storage::disk('s3')->delete($tempZipPath);
  //       throw new \Exception("Failed to open the zip file.");
  //     }
  // } else {
  //     // Define the base public path
  //     $basePath = public_path('lms_media/'.$folder.'/'.$subfolder);

  //     // Create the directory if it doesn't exist
  //     if (!File::exists($basePath)) {
  //         File::makeDirectory($basePath, 0755, true);
  //     }

  //     // Move the uploaded zip file to the destination folder
  //     $zipFilePath = $basePath . '/' . $zipFileName;
  //     $file->move($basePath, $zipFileName);

  //     // Extract the zip file
  //     $zip = new \ZipArchive;
  //     if ($zip->open($zipFilePath) === TRUE) {
  //         $zip->extractTo($basePath);
  //         $zip->close();

  //         // Optionally delete the original zip file after extraction
  //         if (File::exists($zipFilePath)) {
  //             File::delete($zipFilePath);
  //         }
  //     } else {
  //         throw new \Exception("Failed to open the zip file.");
  //     }
  //   }

  //   // Return the relative path that can be stored in DB
  //   return $subfolder;
  // }

  // public static function extractCourseContent($file, $folder, $subfolder = null, $old_foldername = null)
  // {
  //     $use_s3 = checkMailConfiguration('enable_s3_configuration');
  //     $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
      
  //     if ($subfolder === null) {
  //         $fileName = 'SCORM' . rand();
  //         $originalFileName = $fileName . '_' . $file->getClientOriginalName();
          
  //         if($old_foldername) {
  //             if($use_s3 == 'y') {
  //                 if (Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$old_foldername)) {
  //                     Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$old_foldername);
  //                 }   
  //             } else {
  //                 $oldPath = public_path('lms_media/'.$folder.'/'.$old_foldername);
  //                 if (File::exists($oldPath)) {
  //                     File::delete($oldPath);
  //                 }
  //             }
  //         }
          
  //         if($use_s3 == 'y') {
  //             // Upload file directly to S3
  //             $s3Path = $aws_sub_bucket.'/'.$folder.'/'.$originalFileName;
  //             return Storage::disk('s3')->temporaryUrl(
  //               $aws_sub_bucket . '/' . $s3Path,
  //               now()->addMinutes(10)
  //             );
  //             //Storage::disk('s3')->put($s3Path, file_get_contents($file));
  //         } else {
  //             // Store file locally
  //             $basePath = public_path('lms_media/'.$folder);
              
  //             // Create the directory if it doesn't exist
  //             if (!File::exists($basePath)) {
  //                 File::makeDirectory($basePath, 0755, true);
  //             }
              
  //             // Move the file to the destination folder
  //             $file->move($basePath, $originalFileName);
  //         }
          
  //         // Return the filename in the original format (just 'SCORM' + random number)
  //         return $fileName;
  //     }
      
  //     // Original code for subfolder-based extraction (for other file types)
  //     $zipFileName = time() . '_' . $file->getClientOriginalName();

  //     if($old_foldername)
  //     {
  //       if($use_s3 == 'y') {
  //         $oldS3Path = $aws_sub_bucket.'/'.$folder.'/'.$old_foldername;
  //         if (Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$old_foldername)) {
  //           Storage::disk('s3')->deleteDirectory($aws_sub_bucket.'/'.$folder.'/'.$old_foldername);
  //         }   
  //       } else {
  //         $oldPath = public_path('lms_media/'.$folder.'/'.$old_foldername);
  //         if (File::exists($oldPath)) {
  //           File::deleteDirectory($oldPath);
  //         }
  //       }
  //     }

  //     if($use_s3 == 'y') {
  //     // For S3: Store zip file temporarily in S3, extract, then upload extracted files
  //       $tempZipPath = $aws_sub_bucket.'/'.$folder.'/'.$subfolder.'/'.$zipFileName;
        
  //       // Upload zip file to S3
  //       Storage::disk('s3')->put($tempZipPath, file_get_contents($file));
        
  //       // Download zip file to temporary local location for extraction
  //       $tempLocalDir = storage_path('app/temp/');
  //       if (!File::exists($tempLocalDir)) {
  //         File::makeDirectory($tempLocalDir, 0755, true);
  //       }
        
  //       $tempLocalZipPath = $tempLocalDir . $zipFileName;
  //       file_put_contents($tempLocalZipPath, Storage::disk('s3')->get($tempZipPath));
        
  //       // Extract the zip file locally
  //       $tempExtractPath = $tempLocalDir . 'extracted_' . time() . '/';
  //       File::makeDirectory($tempExtractPath, 0755, true);
        
  //       $zip = new \ZipArchive;
  //       if ($zip->open($tempLocalZipPath) === TRUE) {
  //         $zip->extractTo($tempExtractPath);
  //         $zip->close();
          
  //         // Upload all extracted files to S3
  //         $extractedFiles = File::allFiles($tempExtractPath);
  //         foreach ($extractedFiles as $extractedFile) {
  //           $relativePath = str_replace($tempExtractPath, '', $extractedFile->getPathname());
  //           $s3Path = $aws_sub_bucket.'/'.$folder.'/'.$subfolder.'/'.$relativePath;
  //           Storage::disk('s3')->put($s3Path, file_get_contents($extractedFile->getPathname()));
  //         }
          
  //         // Clean up temporary files
  //         File::deleteDirectory($tempExtractPath);
  //         if (File::exists($tempLocalZipPath)) {
  //           File::delete($tempLocalZipPath);
  //         }
          
  //         // Delete the zip file from S3
  //         Storage::disk('s3')->delete($tempZipPath);
          
  //       } else {
  //         // Clean up on failure
  //         if (File::exists($tempLocalZipPath)) {
  //           File::delete($tempLocalZipPath);
  //         }
  //         Storage::disk('s3')->delete($tempZipPath);
  //         throw new \Exception("Failed to open the zip file.");
  //       }
  //   } else {
  //       // Define the base public path
  //       $basePath = public_path('lms_media/'.$folder.'/'.$subfolder);

  //       // Create the directory if it doesn't exist
  //       if (!File::exists($basePath)) {
  //           File::makeDirectory($basePath, 0755, true);
  //       }

  //       // Move the uploaded zip file to the destination folder
  //       $zipFilePath = $basePath . '/' . $zipFileName;
  //       $file->move($basePath, $zipFileName);

  //       // Extract the zip file
  //       $zip = new \ZipArchive;
  //       if ($zip->open($zipFilePath) === TRUE) {
  //           $zip->extractTo($basePath);
  //           $zip->close();

  //           // Optionally delete the original zip file after extraction
  //           if (File::exists($zipFilePath)) {
  //               File::delete($zipFilePath);
  //           }
  //       } else {
  //           throw new \Exception("Failed to open the zip file.");
  //       }
  //     }

  //     // Return the relative path that can be stored in DB
  //     return $subfolder;
  // }

  public static function isBase64Image($base64) {
    // Check if it has the correct format: data URI with image mime type
    if (preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
        $base64 = substr($base64, strpos($base64, ',') + 1);
    } else {
        return false;
    }

    // Decode the base64 string
    $decoded = base64_decode($base64, true);
    if ($decoded === false) {
        return false;
    }

    // Check if the decoded string is a valid image
    $f = finfo_open();
    $mimeType = finfo_buffer($f, $decoded, FILEINFO_MIME_TYPE);
    finfo_close($f);

    return (strpos($mimeType, 'image/') === 0);
  }

  public static function getBase64Image($filename, $folder)
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
    if($filename)
    {
      if ($use_s3 == 'y') {
        $filePath = $aws_sub_bucket.'/'.$folder.'/'.$filename;
        if(Storage::disk('s3')->exists($filePath))
        {
          // Get the image content from S3
          $fileContent = Storage::disk('s3')->get($filePath);
          // Get the mime type
          $mimeType = Storage::disk('s3')->mimeType($filePath);
          // Encode the image content to base64
          $base64 = base64_encode($fileContent);
          // Return the full base64 image string
          return 'data:' . $mimeType . ';base64,' . $base64;
        }
      } else {
        $filePath = public_path('lms_media').'/'.$folder.'/'.$filename;
        if(file_exists($filePath)){
          // Get the file's content
          $fileContent = file_get_contents($filePath);

          // Get the mime type
          $mimeType = mime_content_type($filePath);

          // Encode to base64
          $base64 = base64_encode($fileContent);

          // Return base64 string with data URI scheme
          return 'data:' . $mimeType . ';base64,' . $base64;
        }
      }
    } else {
      return NULL;
    }
    
  }


public static function UploadForm(array $options)
{
    $buttonText   = $options['button_text'];
    $helpText     = $options['help_text'];
    $inputId      = $options['input_id'];
    $inputName    = $options['input_name'];
    $acceptTypes  = $options['accept_types'];
    $resetText    = $options['reset_text'];
    $height       = $options['height'];
    $width        = $options['width'];
    $inputClass   = $options['input_class'];
    $resetClass   = $options['reset_class'];

    $html = '<div class="button-wrapper" data-height="' . $height . '" data-width="' . $width . '" data-input-class="' . $inputClass . '" data-reset-class="' . $resetClass . '">
        <label for="' . $inputId . '" class="btn btn-primary me-2 mb-3 waves-effect waves-light" tabindex="0">
            <span class="d-none d-sm-block">' . $buttonText . '</span>
            <i class="ti ti-upload d-block d-sm-none"></i>
            <input type="file" id="' . $inputId . '" name="' . $inputName . '" class="' . $inputClass . '" hidden accept="' . $acceptTypes . '">
        </label>
        <button type="button" class="btn btn-label-secondary ' . $resetClass . ' mb-3 waves-effect">
            <i class="ti ti-refresh-dot d-block d-sm-none"></i>
            <span class="d-none d-sm-block">' . $resetText . '</span>
        </button>
        <div class="text-muted">' . $helpText . '</div>
    </div>';

    return $html;
}

  public static function file_upload_with_OriginalName($file, $folder)
  {
    $destinationPath = public_path('lms_media/' . $folder);

    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    $extension = $file->getClientOriginalExtension();
    $filename = $originalName . '.' . $extension;

    $file->move($destinationPath, $filename);

    return $filename;
  }

  
  public static function base64convertTofile($base64_string, $folder,$unique_id,$unlink_filename=NULL,$client_id=NULL)//for base64 upload in s3 bucket //Sampurna 24-09-24
  {
    $use_s3 = checkMailConfiguration('enable_s3_configuration', $client_id);
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket', $client_id);

    if(!empty($unlink_filename))
    {
      if($use_s3=='y') {
        if(Storage::disk('s3')->exists($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename)) {
          //Storage::disk('s3')->delete($aws_sub_bucket.'/'.$folder.'/'.$unlink_filename);
        }
      } else {
        if(file_exists(public_path('lms_media').'/'.$folder.'/'.$unlink_filename)){
          unlink(public_path('lms_media').'/'.$folder.'/'.$unlink_filename);
        }
      }
    }
    $extension = explode('/', mime_content_type($base64_string))[1];
    if($unique_id) {
      $filename = encodeIdentificationNumber($unique_id).'.'.$extension;
    } else {
      $filename = time().'.'.$extension;
    }
    
    

    $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64_string));

    if ($use_s3=='y') {
      Storage::disk('s3')->put($aws_sub_bucket.'/'.$folder . '/' . $filename, $fileData);
      return $filename;
    } else {
      $location = public_path('lms_media/' . $folder . '/');      
      file_put_contents($location . $filename, $fileData);
      return $filename;
    }
  }

  public static function base64ToUploadedFile($base64String, $filenamePrefix = 'image')
  {
    // Extract base64 header
    if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
      $extension = strtolower($type[1]); // jpg, png, etc.
      $base64String = substr($base64String, strpos($base64String, ',') + 1);
    } else {
      throw new \Exception('Invalid base64 image string');
    }

    // Decode
    $binaryData = base64_decode($base64String);

    // Create temp file
    $tmpFilePath = sys_get_temp_dir() . '/' . Str::random(10) . '.' . $extension;
    file_put_contents($tmpFilePath, $binaryData);

    // Convert to UploadedFile instance
    return new UploadedFile(
      $tmpFilePath,
      $filenamePrefix . '.' . $extension,
      mime_content_type($tmpFilePath),
      null,
      true
    );
  }


  
}
?>