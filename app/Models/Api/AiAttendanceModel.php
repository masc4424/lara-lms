<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use App\Models\Api\AiAuth\AiAuthClient;
use DB;
use GuzzleHttp;

class AiAttendanceModel extends Model
{
  public static function syncProfileImageToAI($ext_id,$image)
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

  public static function detectUserImageFromAI($images)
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
