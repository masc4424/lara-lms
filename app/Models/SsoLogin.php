<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Carbon\Carbon;

class SsoLogin extends Model
{
    use HasFactory;

    public static function sso2ndstepvalidation($userDetails, $clientSecret, $clientId)
    {
        // Create a new Guzzle client
        $client = new Client();
        
        // Prepare the data to send
        $options = [
            'form_params' => [
                'user_details' => $userDetails,
            ],
            'headers' => [
                'x-api-key' => $clientSecret, // Using clientSecret as the x-api-key
                'Accept' => 'application/json',
                'Content-Type' => 'application/x-www-form-urlencoded',
            ]
        ];
    
        try {
            // Make the POST request using Guzzle
            $response = $client->request('GET', 'http://arivoo-local-prod.adamastech.in/api/arivoo-app/lmsssoTokenValidation', $options);
            // dd($response);  
            
            // Get response body and decode JSON
            $responseBody = $response->getBody()->getContents();
            $responseData = json_decode($responseBody, true);
            
            // For debugging
            \Log::info('API Response: ' . print_r($responseData, true));
            
            return [
                'status' => $responseData['status'] ?? false,
                'message' => $responseData['message'] ?? 'Unknown error'
            ];
        } catch (\GuzzleHttp\Exception\GuzzleException $e) {
            // Log the error for debugging
            \Log::error('Guzzle error: ' . $e->getMessage());
            
            return [
                'status' => false,
                'message' => 'Request to validation service failed: ' . $e->getMessage()
            ];
        }
    }
}