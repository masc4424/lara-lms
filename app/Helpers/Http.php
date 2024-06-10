<?php

namespace App\Helpers;

use GuzzleHttp;

class Http
{
  public static function get($url) {
    $client = new GuzzleHttp\Client();
    $response = $client->get($url);
    return $response;
  }
  public static function post($url,$body) {
    $client = new GuzzleHttp\Client();
    $response = $client->post($url, ['form_params' => $body]);
    return $response;
  }
  public static function sendRawData($url,$body)
  {
    $client = new GuzzleHttp\Client();
    // Define the raw data you want to send
    $rawData = json_encode($body);
    // Send the POST request with raw data
    $response = $client->post($url, [
        'headers' => [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ],
        'body' => $rawData,
    ]);
    // Get the response body
    $responseBody = $response->getBody()->getContents();
    // Return the response body
    return response()->json(json_decode($responseBody));
  }
}