<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Api\AiAuth\AiAuthClient;
use DB;
use GuzzleHttp;

class AiAttendanceModel extends Model
{
  public static function syncProfileImageToAI($ext_id,$file)
  {
    if(checkMailConfiguration('user_img_sync_with_ai') == 'y') {
      try {
        $client = new GuzzleHttp\Client();
        $ai_client = AiAuthClient::find(1);
        $API_endpoint = '/validate-train-status?ExternalImageId='.$ext_id;
        $aws_sub_bucket = 'train-faces';
        $extension = $file->getClientOriginalExtension();
        // File Name
        $filename = $ext_id.'.'.$extension;
        //Upload Image on AI s3
        Storage::disk('s3_ai')->put($aws_sub_bucket.'/'.$filename, file_get_contents($file));

        for($i=1; $i<=5;$i++) 
        {
          if($i==5) {
            return ['success' => 0, 'msg' => 'Internal Server Error'];
          }
          sleep(1);
          //Get Response Status from AI s3
          $response = $client->get($ai_client->domain.$API_endpoint, [
            // Optional: Set headers if required
            'headers' => [
              'x-api-key' => $ai_client->api_key,
            ],
          ]);
          $responseJson = json_decode($response->getBody()->getContents(),true);
          if($responseJson) {
            if($responseJson['statusCode']==405) {
              continue;
            } else if($responseJson['statusCode'] == 200) {
              return ['success' => 1, 'msg' => 'Profile Image Upload Successfully'];
            } else {
              return ['success' => 0, 'msg' => $responseJson['reason']];
            }
          } else {
            return ['success' => 0, 'msg' => 'Internal Server Error'];
          }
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

  public static function syncProfileImageToAI_bkp($ext_id,$image)
  {
    if(checkMailConfiguration('user_img_sync_with_ai') == 'y') {
      $client = new GuzzleHttp\Client();
      $ai_client = AiAuthClient::find(1);
      $API_endpoint = '/insert_into_collection';
      try {
        $response = $client->post($ai_client->domain.$API_endpoint, [
          'multipart' => [
            [
              'name'     => 'ext_id', // Text input name
              'contents' => $ext_id, // The text value for ext_id
            ],
            [
              'name'     => 'image_type', // Text input name
              'contents' => 'file', // The text value for ext_id
            ],
            [
              'name'     => 'image', // The form field name expected by the API
              'contents' => fopen($image->getPathname(), 'r'), // Read the file content
              'filename' => $image->getClientOriginalName(), // Optional: set the file name
            ],
          ],
          // Optional: Set headers if required
          'headers' => [
            'CLIENT-ID' => $ai_client->client_id,
            'AI-FACERECOG-KEY' => $ai_client->facerecog_key
          ],
        ]);
        // Get the response body
        $responseBody = json_decode($response->getBody()->getContents(),true);
        return $responseBody; // Output or handle the response as needed
      } catch (\Exception $e) {
        // Handle exception
        $responseBody = ['success' => false, 'msg' => 'Invalid API endpoint'];
        return $responseBody; // Output or handle the response as needed
      }
    }
  }

  public static function detectUserImageFromAI($batch_id,$files)
  {
    if(checkMailConfiguration('user_attendance_with_ai') == 'y') {
      $client = new GuzzleHttp\Client();
      $ai_client = AiAuthClient::find(1);
      $API_endpoint1 = '/upload-files';
      $API_endpoint = '/show-result';
      $aws_sub_bucket = 'test-faces';
      $aws_sub_bucket2 = 'test-faces-pickle';
      try {
        if($files)
        {
          // Prepare the multipart form data for the files
          $filenames = [];
          foreach ($files as $key => $file) {
            $filename = $file['filename'];
            $data = base64_decode($file['data']);
            file_put_contents("$ai_client->domain.$API_endpoint1.'/'.$filename", $data);

            $filenames[] = [
              'name'     => 'file', // Name of the input field in the form
              'contents' => fopen($file->getPathname(), 'r'),
              'filename' => $file->getClientOriginalName(), // Optional: set a filename
            ];
          }
          $response = $client->post($ai_client->domain.$API_endpoint1, [
            'body' => json_encode(['prefix' => $aws_sub_bucket.'/'.$batch_id, 'filenames' => $filenames]),
            // Optional: Set headers if required
            'headers' => [
              'x-api-key' => $ai_client->api_key,
            ],
          ]);
          $responseJson = json_decode($response->getBody()->getContents(),true);
          dd($responseJson);


          foreach ($files as $key => $file) {
            // File Name
            $filename = $file->getClientOriginalName();
            //Upload Image on AI s3
            Storage::disk('s3_ai')->put($aws_sub_bucket.'/'.$batch_id.'/'.$filename, file_get_contents($file));
          }
          $filename2 = $batch_id.'.txt';
          // Upload the file to S3
          Storage::disk('s3_ai')->put($aws_sub_bucket2.'/'.$batch_id.'/'.$filename2, '');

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
        } else {
          $responseBody = ['success' => 0, 'msg' => 'No file uploaded'];
          return $responseBody; // Output or handle the response as needed
        }
      } catch (\Exception $e) {
        // Handle exception
        dd($e->getMessage());
        $responseBody = ['success' => 0, 'msg' => $e->getMessage()];
        return $responseBody; // Output or handle the response as needed
      }
    }
  }

  public static function detectUserImageFromAI_bkp($images)
  {
    if(checkMailConfiguration('user_attendance_with_ai') == 'y') {
      $client = new GuzzleHttp\Client();
      $ai_client = AiAuthClient::find(1);
      $API_endpoint = '/detect_and_search_image';
      try {
        // Prepare the multipart form data for the files
        $multipart = [];
        foreach ($images as $key => $image) {
            $multipart[] = [
                'name'     => 'target_image_or_video', // Name of the input field in the form
                'contents' => fopen($image->getPathname(), 'r'),
                'filename' => $image->getClientOriginalName(), // Optional: set a filename
            ];
        }
        $multipart[] = [
          'name'     => 'image_type', // Name of the input field in the form
          'contents' => 'file',
        ];
        $response = $client->post($ai_client->domain.$API_endpoint, [
          'multipart' => $multipart,
          // Optional: Set headers if required
          'headers' => [
            'CLIENT-ID' => $ai_client->client_id,
            'AI-FACERECOG-KEY' => $ai_client->facerecog_key
          ],
        ]);
        // Get the response body
        $responseBody = json_decode($response->getBody()->getContents(),true);
        return $responseBody; // Output or handle the response as needed
      } catch (\Exception $e) {
        // Handle exception
        $responseBody = ['success' => false, 'msg' => 'Invalid API endpoint'];
        return $responseBody; // Output or handle the response as needed
      }
    }
  }
}
