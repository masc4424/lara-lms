<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\ClientRepository;

use GuzzleHttp;

class ClientAppController extends Controller
{
    /**
     * Display the development mode app list page
     */
    public function developmentAppList()
    {
        $title = 'Development Mode';
        
        // Set the fixed app types (since they're enum values)
        $appTypes = ['sso', 'rest_api'];
        
        // Check if these app types exist for the current client
        $existingAppTypes = DB::table('oauth_clients')
            ->where('lms_client_id', Auth::user()->client_id)
            ->whereIn('app_type', $appTypes)
            ->whereIn('type', ['s', 'r'])
            ->select('app_type')
            ->groupBy('app_type')
            ->pluck('app_type')
            ->toArray();
        
        // Default to the first existing app type, or 'sso' if available
        $selectedAppType = in_array('sso', $existingAppTypes) ? 'sso' : ($existingAppTypes[0] ?? $appTypes[0]);
        
        // Default type (sender)
        $selectedType = 's';
        
        // Get apps for the selected app type and type
        $apps = $this->getApps($selectedAppType, $selectedType);

        $hasSenderApp = DB::table('oauth_clients')
            ->where('lms_client_id', Auth::user()->client_id)
            ->where('app_type', $selectedAppType)
            ->where('type', 's')
            ->exists();
        
        return view(theme_admin . '.app_list.development_app', compact('title', 'appTypes', 'selectedAppType', 'selectedType', 'apps', 'hasSenderApp'));
    }

    /**
     * Fetch apps filtered by app_type and request type (AJAX)
     */
    public function fetchFilteredApps(Request $request)
    {
        $appType = $request->app_type;
        $type = $request->type;
        
        $apps = $this->getApps($appType, $type);
        
        // Return HTML view partial
        return view(theme_admin . '.app_list.app_cards', compact('apps'))->render();
    }

    /**
     * Helper method to get apps
     */
    private function getApps($appType, $type)
    {
        $clientId = Auth::user()->client_id;
    
        return DB::table('oauth_clients as ca')
            ->join('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
            ->selectRaw("
                amc.name as client_name,
                ca.id,
                ca.name,
                ca.lms_client_id,
                ca.secret,
                ca.app_type,
                ca.type,
                ca.reciver_secret,
                CASE 
                    WHEN ca.redirect IS NULL OR ca.redirect = '' THEN 'N/A' 
                    ELSE ca.redirect 
                END as redirect
            ")
            ->where('ca.lms_client_id', $clientId)
            ->where('ca.app_type', $appType)
            ->where('ca.type', $type)
            ->get()
            ->map(function ($app) {
                // Inject action buttons
                $app->actions = '
                    <div>
                        <a href="javascript:void(0)" class="dropdown-item test-api"
                            data-id="'.$app->id.'" data-secret="'.$app->secret.'" data-name="'.$app->name.'">
                            <i class="ti ti-api me-1"></i> Test API
                        </a>
                        <a href="javascript:void(0)" class="dropdown-item" 
                        data-id="'.$app->id.'" data-title="'.$app->name.'">
                            <i class="ti ti-edit me-1"></i> Edit
                        </a>
                        <a href="javascript:void(0)" class="dropdown-item text-danger delete-app"
                            data-id="'.$app->id.'" data-title="'.$app->name.'">
                            <i class="ti ti-trash me-1"></i> Delete
                        </a>
                    </div>
                ';
                return $app;
            });
    }

    public function registerApp(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'callback_url' => 'nullable|url',
            'register_key' => 'nullable|string|max:255', // For receiver key when type = r
        ]);

        $lmsClientId = Auth::user()->client_id;
        $clientRepo = new ClientRepository();

        $appType = $request->input('app_type');  // Either 'sso' or 'rest-api'
        $type = $request->input('type');  // Either 's' for sender or 'r' for receiver

        if ($appType == 'sso' && $type == 's') {
            // Sender (SSO) - Generate secret and register with callback_url
            $client = $clientRepo->create(
                Auth::id(),
                $validated['app_name'],
                $validated['callback_url'] ?? '', // Redirect URI if present
                null,
                false,
                false
            );

            // Update the client record with specific fields
            $client->update([
                'lms_client_id' => $lmsClientId,
                'app_type' => 'sso',
                'type' => 's',
                'user_type' => 'd',  // assuming 'd' means the default user type for sender
            ]);

            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'client_secret' => $client->secret,
                'redirect_uri' => $client->redirect,
            ]);

        } elseif ($appType == 'sso' && $type == 'r') {
            // Receiver (SSO) - Generate secret and register with receiver key
            $client = $clientRepo->create(
                Auth::id(),
                $validated['app_name'],
                '', // No redirect URL for receiver
                null,
                false,
                false
            );

            $newSecret = Str::random(40); // Generate a new secret for the receiver

            $client->update([
                'lms_client_id' => $lmsClientId,
                'secret' => $newSecret,
                'app_type' => 'sso',
                'type' => 'r',
                'reciver_secret' => $validated['register_key'], // Store the receiver's secret key
            ]);

            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'client_secret' => $newSecret,
                'redirect_uri' => 'N/A', // No redirect URI for receiver
            ]);

        } elseif ($appType == 'rest_api' && $type == 's') {
            // Sender (REST API) - Generate secret and register without callback URL
            $client = $clientRepo->create(
                Auth::id(),
                $validated['app_name'],
                '', // No redirect URL for REST API sender
                null,
                false,
                false
            );

            $newSecret = Str::random(40); // Generate a new secret for the sender

            $client->update([
                'lms_client_id' => $lmsClientId,
                'secret' => $newSecret,
                'app_type' => 'rest_api',
                'type' => 's',
            ]);

            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'client_secret' => $newSecret,
                'redirect_uri' => 'N/A', // No redirect URI for REST API sender
            ]);

        } elseif ($appType == 'rest_api' && $type == 'r') {
            // Receiver (REST API) - Register with receiver key and generate secret
            $client = $clientRepo->create(
                Auth::id(),
                $validated['app_name'],
                '', // No redirect URL for REST API receiver
                null,
                false,
                false
            );

            $newSecret = Str::random(40); // Generate a new secret for the receiver

            $client->update([
                'lms_client_id' => $lmsClientId,
                'secret' => $newSecret,
                'app_type' => 'rest_api',
                'type' => 'r',
                'reciver_secret' => $validated['register_key'], // Store the receiver's secret key
            ]);

            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'client_secret' => $newSecret,
                'redirect_uri' => 'N/A', // No redirect URI for REST API receiver
            ]);
        }

        // If none of the conditions are met, return a bad request response
        return response()->json([
            'error' => 'Invalid app_type or type specified.'
        ], 400);
    }

    public function deleteApp(Request $request)
    {
        $id = $request->id;

        $deleted = DB::table('oauth_clients')->where('id', $id)->delete();

        if ($deleted) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'App not found or already deleted.']);
        }
    }

    /**
     * Get app details for editing
    */
    public function getAppDetails(Request $request)
    {
        $id = $request->id;
        
        $app = DB::table('oauth_clients')
            ->where('id', $id)
            ->select('id', 'name', 'secret', 'redirect', 'app_type', 'type', 'reciver_secret')
            ->first();
        
        if (!$app) {
            return response()->json(['error' => 'App not found'], 404);
        }
        
        return response()->json($app);
    }

    /**
     * Update an existing app
     */
    public function updateApp(Request $request)
    {
        $validated = $request->validate([
            'app_id' => 'required|exists:oauth_clients,id',
            'app_name' => 'required|string|max:255',
            'callback_url' => 'nullable|url',
            'register_key' => 'nullable|string|max:255',
        ]);

        $appId = $validated['app_id'];
        $appName = $validated['app_name'];
        
        // Get the app to check its type
        $app = DB::table('oauth_clients')->where('id', $appId)->first();
        
        if (!$app) {
            return response()->json(['error' => 'App not found'], 404);
        }
        
        // Prepare update data based on app type and type
        $updateData = [
            'name' => $appName
        ];
        
        // Add specific fields based on app type and type
        if ($app->app_type === 'sso' && $app->type === 's') {
            $updateData['redirect'] = $request->input('callback_url') ?? '';
        } else if (($app->app_type === 'sso' || $app->app_type === 'rest_api') && $app->type === 'r') {
            $updateData['reciver_secret'] = $request->input('register_key');
        }
        
        // Update the app
        $updated = DB::table('oauth_clients')
            ->where('id', $appId)
            ->update($updateData);
        
        if ($updated) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'No changes made or update failed.']);
        }
    }

    
    public function checkApiConfiguration(Request $request)
    {
      if($request->ajax()) {
        $api_key = $request->api_key ?? NULL; 
        try {
          $client = new GuzzleHttp\Client();
          $response = $client->get(URL::to('/'). '/api/arivoo-app/checkAppConfiguration', [
            'headers' => [
              'Accept' => 'application/json',
              'Content-Type' => 'application/json',
              'x-api-key' => $api_key
            ],
          ]); 
          return response()->json($response->getBody()->getContents()); 
        } catch (\GuzzleHttp\Exception\RequestException $e) {
          return response()->json(['Error Message: ' . $e->getMessage(),'Response: ' . ($e->getResponse() ? $e->getResponse()->getBody()->getContents() : 'No response')]);
        }
      }
      
    }
    
}
