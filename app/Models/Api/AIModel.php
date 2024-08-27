<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Helpers\Http;

class AIModel extends Model
{
  protected $AI_DOMAIN_URL = 'http://arivoo-local.adamastech.in';
  protected $api_send_image = 'testImage';

  public static function sendImage($data=array())
  {
    $post_data = [
      'key'     =>  (string)$value
    ];
    $response = Http::post($this->AI_DOMAIN_URL.'/'.$this->api_send_image,$post_data);
    return $response;
  }
}
