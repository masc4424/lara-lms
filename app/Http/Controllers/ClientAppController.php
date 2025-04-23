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

        // Change title based on selected app type
        $defaultTitle = $selectedAppType === 'sso' ? 'SSO App Credentials' : 'REST API App Credentials';
        
        // Default type (sender)
        $selectedType = 's';
        
        // Get apps for the selected app type and type
        $apps = $this->getApps($selectedAppType, $selectedType);

        $hasSenderApp = DB::table('oauth_clients')
            ->where('lms_client_id', Auth::user()->client_id)
            ->where('app_type', $selectedAppType)
            ->where('type', 's')
            ->exists();
        
        return view(theme_admin . '.app_list.development_app', compact('title', 'appTypes', 'selectedAppType', 'selectedType', 'apps', 'hasSenderApp', 'defaultTitle'));
    }

    /**
     * Fetch apps filtered by app_type and request type (AJAX)
     */
    public function fetchFilteredApps(Request $request)
    {
        $appType = $request->app_type;
        $type = $request->type;
        
        $apps = $this->getApps($appType, $type);

        $title = $appType === 'sso' ? 'SSO App Credentials' : 'REST API App Credentials';
        // dd($title);
        
        // Return HTML view partial
        return view(theme_admin . '.app_list.app_cards', compact('apps', 'title'))->render();
    }

    /**
     * Helper method to get apps
     */
    private function getApps($appType, $type)
    {
        $clientId = Auth::user()->client_id;
    
        return DB::table('oauth_clients as ca')
            ->join('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
            ->leftJoin('adm_mst_client as amr', 'ca.receiver_code', '=', 'amr.code') // Join for receiver client name
            ->selectRaw("
                amc.name as client_name,
                COALESCE(amr.name, 'NA') as receiver_client_name, -- Get receiver name or fallback to 'N/A'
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
                        data-id="'.$app->id.'" data-title="'.$app->name.'" data-app_type="'.$app->app_type.'" data-type="'.$app->type.'">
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

    public function getAppForm(Request $request)
    {
        $appType = $request->input('app_type');
        $type = $request->input('type');
        $app = null;

        if ($request->has('id')) {
            $app = DB::table('oauth_clients')->where('id', $request->input('id'))->first();
        }
        
        $data = [
            'appType' => $appType,
            'type' => $type,
            'app' => $app
        ];
        
        $formHtml = view(theme_admin.'.app_list.forms', $data)->render();
        
        return response()->json([
            'html' => $formHtml,
            'action' => route('registerApp'),
            'title' => 'Register ' . strtoupper($appType) . ' ' . ($type == 's' ? 'Sender' : 'Receiver') . ' App'
        ]);
    }

    public function registerApp(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'callback_url' => 'nullable|url',
            'register_key' => 'nullable|string|max:255', // For receiver key when type = r
            'receiver' => 'nullable|string|in:central,others',
            'receiver_code' => 'nullable|string|max:255',
        ]);

        $lmsClientId = Auth::user()->client_id;
        $clientRepo = new ClientRepository();

        $appType = $request->input('app_type');  // Either 'sso' or 'rest-api'
        $type = $request->input('type');  // Either 's' for sender or 'r' for receiver
        $receiverType = $request->input('receiver');
        $receiverCode = $request->input('receiver_code');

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
                'reciever' => 'others',
                'reciver_secret' => $validated['register_key'], // Store the receiver's secret key
                'receiver_code' => $receiverCode,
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

        } else if ($receiverType == 'others') {
            // Check if register_key is unique among Others
            $existingWithSameKey = DB::table('oauth_clients')
                ->where('app_type', 'rest_api')
                ->where('type', 'r')
                ->where('reciever', 'others')
                ->where('reciver_secret', $validated['register_key'])
                ->first();
        
            if ($existingWithSameKey) {
                return response()->json([
                    'error' => 'Register key must be unique among Others receivers.'
                ], 422);
            }
        
            // Check if receiver_code is unique among Others
            $existingWithSameCode = DB::table('oauth_clients')
                ->where('app_type', 'rest_api')
                ->where('type', 'r')
                ->where('reciever', 'others')
                ->where('receiver_code', $validated['receiver_code'])
                ->first();
        
            if ($existingWithSameCode) {
                return response()->json([
                    'error' => 'Receiver code must be unique among Others receivers.'
                ], 422);
            }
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
        $appId = $request->input('app_id') ?? $request->input('id');
        $appType = $request->input('app_type');
        $type = $request->input('type');
    
        if (!$appId) {
            return response()->json(['error' => 'App ID is required.'], 400);
        }
    
        $app = DB::table('oauth_clients')->where('id', $appId)->first();
    
        if (!$app) {
            return response()->json(['error' => 'App not found.'], 404);
        }
    
        $html = view(theme_admin . '.app_list.forms', compact('app', 'appType', 'type'))->render();
    
        return response()->json([
            'title' => 'Edit App - ' . $app->name,
            'html' => $html,
            'action' => route('app.update')
        ]);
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
            'reciever' => 'nullable|string|in:central,others',
            'receiver_code' => 'nullable|string|max:255',
        ]);
    
        $appId = $validated['app_id'];
        $appName = $validated['app_name'];
    
        // Get the app to check its type
        $app = DB::table('oauth_clients')->where('id', $appId)->first();
    
        if (!$app) {
            return response()->json(['error' => 'App not found'], 404);
        }
    
        // Prepare base update data
        $updateData = [
            'name' => $appName
        ];
    
        // Add specific fields based on app_type and type
        if ($app->app_type === 'sso' && $app->type === 's') {
            $updateData['redirect'] = $request->input('callback_url') ?? '';
        } elseif (($app->app_type === 'sso' || $app->app_type === 'rest_api') && $app->type === 'r') {
            $updateData['reciver_secret'] = $request->input('register_key');
            $updateData['reciever'] = $request->input('reciever');
            $updateData['receiver_code'] = $request->input('receiver_code');
        }
    
        // Perform the update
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
