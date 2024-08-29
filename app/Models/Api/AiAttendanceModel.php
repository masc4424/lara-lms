<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;
use GuzzleHttp;

class AiAttendanceModel extends Model
{
  protected static $AI_DOMAIN_URL = 'https://lms-attendance.adamastech.in';
  
  public static function syncProfileImageToAI($ext_id,$image)
  {
    if(checkMailConfiguration('user_img_sync_with_ai') == 'y') 
    {
      $client = new GuzzleHttp\Client();
      $API_endpoint = '/insert_into_collection';
      try {
        $response = $client->post(AiAttendanceModel::$AI_DOMAIN_URL.$API_endpoint, [
          'multipart' => [
            [
              'name'     => 'ext_id', // Text input name
              'contents' => $ext_id, // The text value for ext_id
            ],
            [
              'name'     => 'image', // The form field name expected by the API
              'contents' => fopen($image->getPathname(), 'r'), // Read the file content
              'filename' => $image->getClientOriginalName(), // Optional: set the file name
            ],
          ],
        ]);
        // Get the response body
        $responseBody = json_decode($response->getBody()->getContents(),true);
        return $responseBody; // Output or handle the response as needed
      } catch (\Exception $e) {
        // Handle exception
        $responseBody = ['success' => false, 'msg' => ''];
        return $responseBody; // Output or handle the response as needed
      }
    } else {
      $responseBody = ['success' => false, 'msg' => ''];
      return $responseBody; // Output or handle the response as needed
    }
  }
}
