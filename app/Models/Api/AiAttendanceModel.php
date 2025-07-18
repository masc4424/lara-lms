<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Api\AiAuth\AiAuthClient;
use DB;
use GuzzleHttp;
use Mimey\MimeTypes;

class AiAttendanceModel extends Model
{
  public static function syncProfileImageToAI($ext_id,$file)
  {
    if(checkMailConfiguration('user_img_sync_with_ai') == 'y') {
      try {
        $ext_id = encodeIdentificationNumber($ext_id);
        $client = new GuzzleHttp\Client();
        $ai_client = AiAuthClient::find(1);
        $API_endpoint_pre = '/upload-files';
        $API_endpoint = '/validate-train-status?ExternalImageId='.$ext_id;
        $aws_sub_bucket = 'train-faces';
        $extension = $file->getClientOriginalExtension();
        // File Name
        $filenames[] = $ext_id.'.'.$extension;
        //Call API to get presigned_url
        $response = $client->post($ai_client->domain.$API_endpoint_pre, [
          'body' => json_encode(['prefix' => $aws_sub_bucket, 'filenames' => $filenames]),
          // Optional: Set headers if required
          'headers' => [
            'x-api-key' => $ai_client->api_key,
          ],
        ]);
        $responseJson = json_decode($response->getBody()->getContents(),true);
        if($responseJson && $responseJson['statusCode'] == 200) 
        {
          $urlMap = [];
          foreach($responseJson['presigned_urls'] as $presigned_urls)
          {
            $urlMap[$presigned_urls['file_name']] = $presigned_urls;
          }
          $filename = $ext_id.'.'.$extension;
          $presignedUrl = $urlMap[$filename]['presigned_url'] ?? null;
          if($presignedUrl) {
            //Upload image into presigned_url
            $response2 = $client->put($presignedUrl, [
              'body' => fopen($file->getPathname(), 'r'),  // Read file directly
              'headers' => [
                  'Content-Type' => $urlMap[$filename]['content_type']
              ],
            ]);
            $responseJson2 = json_decode($response2->getBody()->getContents(),true);
            for($i=1; $i<=5;$i++) 
            {
              if($i==5) {
                return ['success' => 0, 'msg' => 'Internal Server Error'];
              }
              sleep(1);
              //Get Response Status from AI s3
              $response3 = $client->get($ai_client->domain.$API_endpoint, [
                // Optional: Set headers if required
                'headers' => [
                  'x-api-key' => $ai_client->api_key,
                ],
              ]);
              $responseJson3 = json_decode($response3->getBody()->getContents(),true);
              if($responseJson3) {
                if($responseJson3['statusCode']==405) {
                  continue;
                } else if($responseJson3['statusCode'] == 200) {
                  return ['success' => 1, 'msg' => 'Profile Image Upload Successfully'];
                } else {
                  return ['success' => 0, 'msg' => $responseJson3['reason']];
                }
              } else {
                return ['success' => 0, 'msg' => 'Internal Server Error'];
              }
            }
          }
        }
        else
        {
          $responseBody = ['success' => 0, 'msg' => 'No presigned URL found from AI'];
          return $responseBody; // Output or handle the response as needed
        }
      } catch (\Exception $e) {
        // Handle exception
        $responseBody = ['success' => 0, 'msg' => $e->getMessage()];
        return $responseBody; // Output or handle the response as needed
      }
    } else {
      $responseBody = ['success' => 2, 'msg' => 'Sync with AI disabled'];
      return $responseBody;
    }
  }

  public static function detectUserImageFromAI($batch_id,$files)
  {
    if(checkMailConfiguration('user_attendance_with_ai') == 'y') {
      $client = new GuzzleHttp\Client();
      $ai_client = AiAuthClient::find(1);
      $API_endpoint_pre = '/upload-files';
      $API_endpoint_post = '/start-attendance';
      $API_endpoint = '/show-result';
      $aws_sub_bucket = 'test-faces';
      try {
        if($files)
        {
          $random_num = rand(0,999);
          //Blank Array of FileName
          $filenames = [];
          foreach ($files as $key => $file) {
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filenames[] = ($key+1).$random_num.'.'.$extension;
          }
          //Call API to get presigned_url
          $response = $client->post($ai_client->domain.$API_endpoint_pre, [
            'body' => json_encode(['prefix' => $aws_sub_bucket.'/'.$batch_id, 'filenames' => $filenames]),
            // Optional: Set headers if required
            'headers' => [
              'x-api-key' => $ai_client->api_key,
            ],
          ]);
          $responseJson = json_decode($response->getBody()->getContents(),true);
          if($responseJson && $responseJson['statusCode'] == 200) 
          {
            $urlMap = [];
            foreach($responseJson['presigned_urls'] as $presigned_urls)
            {
              $urlMap[$presigned_urls['file_name']] = $presigned_urls;
            }
            foreach ($files as $key => $file) 
            {
              $extension = $file->getClientOriginalExtension();
              $filename = ($key+1).$random_num.'.'.$extension;
              $presignedUrl = $urlMap[$filename]['presigned_url'] ?? null;
              if($presignedUrl) {
                //Upload image into presigned_url
                $response2 = $client->put($presignedUrl, [
                  'body' => fopen($file->getPathname(), 'r'),  // Read file directly
                  'headers' => [
                      'Content-Type' => $urlMap[$filename]['content_type']
                  ],
                ]);
                $responseJson2[] = json_decode($response2->getBody()->getContents(),true);
              }  
            }
            //Start Attendance API
            $response3 = $client->get($ai_client->domain.$API_endpoint_post."?batch_id=".$batch_id, [
              // Optional: Set headers if required
              'headers' => [
                'Content-Type' => 'application/json',
                'x-api-key' => $ai_client->api_key,
              ],
            ]);
            $responseJson3 = json_decode($response3->getBody()->getContents(),true);
            if($responseJson3 && $responseJson3['statusCode'] == 200) 
            {
              //Get Response Status from AI s3
              for($i=1; $i<=60;$i++) 
              {
                $response = $client->post($ai_client->domain.$API_endpoint, [
                  //Set Body
                  'body' => json_encode(['batch_id' => $batch_id]),
                  // Optional: Set headers if required
                  'headers' => [
                    'x-api-key' => $ai_client->api_key,
                  ],
                ]);
                $responseJson = json_decode($response->getBody()->getContents(),true);
                if($responseJson && $responseJson['statusCode'] == 200) {
                  $msg = isset($responseJson['data']) ? $responseJson['data'] : [];
                  $responseBody = ['success' => 1, 'msg' => $msg];
                  return $responseBody;
                } else if($i==60) {
                  $responseBody = ['success' => 0, 'msg' => 'No Profile matched from our database records'];
                }
                sleep(1);
              }
              $responseBody = ['success' => 0, 'msg' => 'Maximum Time exceeded'];
              return $responseBody;
            }
            else
            {
              $responseBody = ['success' => 0, 'msg' => 'AI Attendance failed'];
              return $responseBody; // Output or handle the response as needed
            }
          }
          else
          {
            $responseBody = ['success' => 0, 'msg' => 'No presigned URL found from AI'];
            return $responseBody; // Output or handle the response as needed
          }
        } else {
          $responseBody = ['success' => 0, 'msg' => 'No file uploaded'];
          return $responseBody; // Output or handle the response as needed
        }
      } catch (\Exception $e) {
        // Handle exception
        $responseBody = ['success' => 0, 'msg' => $e->getMessage()];
        return $responseBody; // Output or handle the response as needed
      }
    }
  }

  // public static function syncProfileImageToAI_bkp($ext_id,$image)
  // {
  //   if(checkMailConfiguration('user_img_sync_with_ai') == 'y') {
  //     $client = new GuzzleHttp\Client();
  //     $ai_client = AiAuthClient::find(1);
  //     $API_endpoint = '/insert_into_collection';
  //     try {
  //       $response = $client->post($ai_client->domain.$API_endpoint, [
  //         'multipart' => [
  //           [
  //             'name'     => 'ext_id', // Text input name
  //             'contents' => $ext_id, // The text value for ext_id
  //           ],
  //           [
  //             'name'     => 'image_type', // Text input name
  //             'contents' => 'file', // The text value for ext_id
  //           ],
  //           [
  //             'name'     => 'image', // The form field name expected by the API
  //             'contents' => fopen($image->getPathname(), 'r'), // Read the file content
  //             'filename' => $image->getClientOriginalName(), // Optional: set the file name
  //           ],
  //         ],
  //         // Optional: Set headers if required
  //         'headers' => [
  //           'CLIENT-ID' => $ai_client->client_id,
  //           'AI-FACERECOG-KEY' => $ai_client->facerecog_key
  //         ],
  //       ]);
  //       // Get the response body
  //       $responseBody = json_decode($response->getBody()->getContents(),true);
  //       return $responseBody; // Output or handle the response as needed
  //     } catch (\Exception $e) {
  //       // Handle exception
  //       $responseBody = ['success' => false, 'msg' => 'Invalid API endpoint'];
  //       return $responseBody; // Output or handle the response as needed
  //     }
  //   }
  // }

  // public static function detectUserImageFromAI_bkp($images)
  // {
  //   if(checkMailConfiguration('user_attendance_with_ai') == 'y') {
  //     $client = new GuzzleHttp\Client();
  //     $ai_client = AiAuthClient::find(1);
  //     $API_endpoint = '/detect_and_search_image';
  //     try {
  //       // Prepare the multipart form data for the files
  //       $multipart = [];
  //       foreach ($images as $key => $image) {
  //           $multipart[] = [
  //               'name'     => 'target_image_or_video', // Name of the input field in the form
  //               'contents' => fopen($image->getPathname(), 'r'),
  //               'filename' => $image->getClientOriginalName(), // Optional: set a filename
  //           ];
  //       }
  //       $multipart[] = [
  //         'name'     => 'image_type', // Name of the input field in the form
  //         'contents' => 'file',
  //       ];
  //       $response = $client->post($ai_client->domain.$API_endpoint, [
  //         'multipart' => $multipart,
  //         // Optional: Set headers if required
  //         'headers' => [
  //           'CLIENT-ID' => $ai_client->client_id,
  //           'AI-FACERECOG-KEY' => $ai_client->facerecog_key
  //         ],
  //       ]);
  //       // Get the response body
  //       $responseBody = json_decode($response->getBody()->getContents(),true);
  //       return $responseBody; // Output or handle the response as needed
  //     } catch (\Exception $e) {
  //       // Handle exception
  //       $responseBody = ['success' => false, 'msg' => 'Invalid API endpoint'];
  //       return $responseBody; // Output or handle the response as needed
  //     }
  //   }
  // }
}
