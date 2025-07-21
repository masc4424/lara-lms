<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\ClientRepository;
use Illuminate\Support\Facades\Validator;
use DataTables;

use GuzzleHttp;

class ClientAppController extends Controller
{
    /**
     * Display the development mode app list page
     */
    public function developmentAppList()
    {
        $title = 'Development Mode';
    
        // Fixed app types
        $appTypes = ['sso', 'rest_api', 'external_api'];
    
        // Always default to 'sso' and 's'
        $selectedAppType = 'sso';
        $selectedType = 's';
    
        // Title for display
        $defaultTitle = 'SSO App Credentials';

    
        // Fetch apps for default selection
        $apps = $this->getApps($selectedAppType, $selectedType);
    
        // Check if sender app exists (optional, used in the view)
        $hasSenderApp = DB::table('oauth_clients')
            ->where('lms_client_id', Auth::user()->client_id)
            ->where('app_type', $selectedAppType)
            ->where('type', 's')
            ->exists();
    
        return view(theme_admin . '.app_list.development_app', compact(
            'title', 'appTypes', 'selectedAppType', 'selectedType', 'apps', 'hasSenderApp', 'defaultTitle'
        ));
    }    

    /**
     * Fetch apps filtered by app_type and request type (AJAX)
    */
    public function fetchFilteredApps(Request $request)
    {
        $appType = $request->app_type;
        $type = $request->type;

        $apps = $this->getApps($appType, $type);

        if ($appType === 'external_api') {
            $apps = $apps->groupBy('external_api_header_id')->map(function ($group) {
                $first = $group->first();
                
                $parameters = $group->map(function ($item) {
                    return [
                        'param_key' => $item->param_key,
                        'param_value' => $item->param_value
                    ];
                })->toArray();
                
                $first->parameters = $parameters;
                
                return $first;
            })->values();
        }

        // $title = $appType === 'sso' ? 'SSO App Credentials' : 'REST API App Credentials';

        // dd($title);

        $hasSenderApps = DB::table('oauth_clients')
            ->where('lms_client_id', Auth::user()->client_id)
            ->where('app_type', $appType)
            ->where('type', 's')
            ->exists();
            
        return response()->json([
            'html' => view(theme_admin . '.app_list.app_cards', compact('apps', 'hasSenderApps', 'appType'))->render(),
            'hasSenderApps' => $hasSenderApps
        ]);
    }

    /**
     * Helper method to get apps
     */
    // private function getApps($appType, $type)
    // {
    //     $clientId = Auth::user()->client_id;
    
    //     return DB::table('oauth_clients as ca')
    //         ->join('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
    //         ->leftJoin('adm_mst_client as amr', 'ca.receiver_code', '=', 'amr.code') // Join for receiver client name
    //         ->selectRaw("
    //             amc.name as client_name,
    //             COALESCE(amr.name, 'NA') as receiver_client_name, -- Get receiver name or fallback to 'N/A'
    //             ca.id,
    //             ca.name,
    //             ca.lms_client_id,
    //             ca.secret,
    //             ca.app_type,
    //             ca.type,
    //             ca.reciver_secret,
    //             ca.reciever,
    //             CASE
    //               WHEN ca.type = 's' THEN amc.code
    //               WHEN ca.type = 'r' THEN COALESCE(ca.receiver_code, 'N/A')
    //               ELSE 'N/A'
    //             END as client_code,
    //             CASE 
    //               WHEN ca.redirect IS NULL OR ca.redirect = '' THEN 'N/A' 
    //               ELSE ca.redirect 
    //             END as redirect
    //         ")
    //         ->where('ca.lms_client_id', $clientId)
    //         ->where('ca.app_type', $appType)
    //         ->where('ca.type', $type)
    //         ->get()
    //         ->map(function ($app) {
    //             // Inject action buttons
    //             $app->actions = '
    //                 <div>
    //                     <a href="javascript:void(0)" class="dropdown-item test-api"
    //                         data-id="'.$app->id.'" data-secret="'.$app->secret.'" data-name="'.$app->name.'">
    //                         <i class="ti ti-api me-1"></i> Test API
    //                     </a>
    //                     <a href="javascript:void(0)" class="dropdown-item" 
    //                     data-id="'.$app->id.'" data-title="'.$app->name.'" data-app_type="'.$app->app_type.'" data-type="'.$app->type.'">
    //                         <i class="ti ti-edit me-1"></i> Edit
    //                     </a>
    //                     <a href="javascript:void(0)" class="dropdown-item text-danger delete-app"
    //                         data-id="'.$app->id.'" data-title="'.$app->name.'">
    //                         <i class="ti ti-trash me-1"></i> Delete
    //                     </a>
    //                 </div>
    //             ';
    //             return $app;
    //         });
    // }  
    
    private function getApps($appType, $type)
    {
        $clientId = Auth::user()->client_id;
    
        if ($appType === 'external_api') {
            $apps = DB::table('adm_mst_external_api_header as aeh')
                ->leftjoin('adm_tran_external_api_details as atead', 'aeh.external_api_code', '=', 'atead.external_api_code')
                ->leftjoin('adm_tran_external_api_parameters as ateap', 'atead.external_api_details_id', '=', 'ateap.external_api_details_id')
                ->select(
                    'aeh.external_api_name',
                    'aeh.external_api_code',
                    'aeh.external_api_header_id',
                    'atead.api_domain_name',
                    'atead.api_endpoint',
                    'ateap.param_key',
                    'ateap.param_value'
                )
                ->get()
                ->map(function ($app) {
                    $app->actions = '
                        <a href="javascript:void(0);" class="dropdown-item item-edit form-open"
                            data-action="' . route("external_api.edit", $app->external_api_code) . '"
                            data-title="' . __('adminstaticword.Edit') . '">
                            <i class="ti ti-pencil text-primary me-1"></i> Edit
                        </a>
                        <a href="javascript:void(0);" class="dropdown-item form-delete"
                            data-action="' . route("external_api.delete", $app->external_api_code) . '"
                            data-title="' . __('adminstaticword.delete') . '"
                            data-code="' . $app->external_api_code . '">
                            <i class="ti ti-trash text-danger me-1"></i> Delete
                        </a>
                        <!--
                        <a href="' . route("external_api.logs", $app->external_api_code) . '" class="dropdown-item">
                            <i class="ti ti-api me-1"></i> API Log
                        </a>
                        -->
                        ';
                    return $app;
                });
            return $apps;
        } else {
            $query = DB::table('oauth_clients as ca')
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
                    ca.reciever,
                    CASE
                    WHEN ca.type = 's' THEN amc.code
                    WHEN ca.type = 'r' THEN COALESCE(ca.receiver_code, 'N/A')
                    ELSE 'N/A'
                    END as client_code,
                    CASE 
                    WHEN ca.redirect IS NULL OR ca.redirect = '' THEN 'N/A' 
                    ELSE ca.redirect 
                    END as redirect
                ");

            $query->where('ca.lms_client_id', $clientId)
                ->where('ca.app_type', $appType)
                ->where('ca.type', $type);

            $apps = $query->get()
                ->map(function ($app) {
                    // Inject action buttons
                    $app->actions = '
                        <div>
                            <a href="javascript:void(0)" class="dropdown-item test-api"
                                data-id="'.$app->id.'" data-secret="'.$app->secret.'" data-code="'.$app->client_code.'" data-name="'.$app->name.'">
                                <i class="ti ti-api me-1"></i> Test API
                            </a>
                            <a href="javascript:void(0)" class="dropdown-item edit-app-btn" 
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

            return $apps;
        }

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
            'callback_url' => 'nullable',
            'register_key' => 'nullable|string|max:255', // For receiver key when type = r
            'reciever' => 'nullable|string|in:central,others',
            'receiver_code' => 'nullable|string|max:255',
        ]);

        // Check for any required fields based on conditions
        $errors = [];

        // If app_type is missing or invalid
        if (!$request->has('app_type') || !in_array($request->input('app_type'), ['sso', 'rest_api'])) {
            $errors[] = 'The app type is required and must be either "sso" or "rest_api".';
        }

        // If type is missing or invalid
        if (!$request->has('type') || !in_array($request->input('type'), ['s', 'r'])) {
            $errors[] = 'The type is required and must be either "s" (sender) or "r" (receiver).';
        }

        // If receiver is required for certain app types
        if (
            $request->input('app_type') === 'rest_api' &&
            $request->input('type') === 'r' &&
            !$request->has('reciever')
        ) {
            $errors[] = 'The receiver field is required for REST API receiver apps.';
        }

        if ($request->input('type') == 'r' && $request->input('reciever') && !in_array($request->input('reciever'), ['central', 'others'])) {
            $errors[] = 'The receiver field must be either "central" or "others" when type is "r".';
        }

        if ($request->input('reciever') == 'others' && !$request->has('register_key')) {
            $errors[] = 'The register_key field is required when receiver is "others".';
        }

        if ($request->input('reciever') == 'others' && !$request->has('receiver_code')) {
            $errors[] = 'The receiver_code field is required when receiver is "others".';
        }

        if (count($errors) > 0) {
            return response()->json(['errors' => $errors], 422);
        }

        $lmsClientId = Auth::user()->client_id;
        $clientRepo = new ClientRepository();

        $appType = $request->input('app_type');  // Either 'sso' or 'rest-api'
        $type = $request->input('type');  // Either 's' for sender or 'r' for receiver
        $receiverType = $request->input('reciever');
        $receiverCode = ($type == 'r' && $receiverType == 'central') ? CENTRAL_DOMAIN_CODE : $request->input('receiver_code'); 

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

            // Fetch lms_client_code
            $lmsClientCode = DB::table('adm_mst_client')
            ->where('client_id', $lmsClientId)
            ->value('code');

            // Update the client record with specific fields
            $client->update([
                'lms_client_id' => $lmsClientId,
                'lms_client_code' => $lmsClientCode,
                'app_type' => 'sso',
                'type' => 's',
                'user_type' => 'd',  // assuming 'd' means the default user type for sender
            ]);

            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'lms_client_code' => $client->lms_client_code,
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

            // Fetch lms_client_code
            $lmsClientCode = DB::table('adm_mst_client')
            ->where('client_id', $lmsClientId)
            ->value('code');

            $newSecret = Str::random(40); // Generate a new secret for the sender

            $client->update([
                'lms_client_id' => $lmsClientId,
                'lms_client_code' => $lmsClientCode,
                'secret' => $newSecret,
                'app_type' => 'rest_api',
                'type' => 's',
            ]);

            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'lms_client_code' => $client->lms_client_code,
                'client_secret' => $newSecret,
                'redirect_uri' => 'N/A', // No redirect URI for REST API sender
            ]);
            
        } elseif ($appType == 'rest_api' && $type == 'r' && $receiverType == 'central') {
            // Check if a receiver with the same receiver_code or register_key already exists for central
            $existingCentralReceiver = DB::table('oauth_clients')
                                  ->where('app_type', 'rest_api')
                                  ->where('type', 'r')
                                  ->where(function ($query) use ($validated, $receiverCode, $lmsClientId) {
                                      $query->where(function ($q) use ($lmsClientId) {
                                          // Check for duplicate 'central' receiver for same client
                                          $q->where('reciever', 'central')
                                            ->where('lms_client_id', $lmsClientId);
                                      })
                                      ->orWhere('reciver_secret', $validated['register_key']) // duplicate register_key not allowed
                                      ->orWhere(function ($q) use ($receiverCode, $lmsClientId) {
                                          // receiver_code same for same lms_client_id not allowed
                                          $q->where('receiver_code', $receiverCode)
                                            ->where('lms_client_id', $lmsClientId);
                                      });
                                  })
                                  ->first();

            // $existingCentralReceiver = DB::table('oauth_clients')
            //     ->where('app_type', 'rest_api')
            //     ->where('type', 'r')
            //     ->where('reciever', 'central')
            //     ->where('receiver_code', $receiverCode)
            //     ->orWhere('reciver_secret', $validated['register_key'])
            //     ->first();

            // If such a receiver exists, return an error response
            if ($existingCentralReceiver) {
                return response()->json([
                    'error' => 'A central receiver with the same receiver code or register key already exists.'
                ], 422);
            }

            // Receiver (REST API - central) - Generate secret and register with receiver key
            $client = $clientRepo->create(
                Auth::id(),
                $validated['app_name'],
                '',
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
                'reciever' => 'central',
                'reciver_secret' => $validated['register_key'],
                'receiver_code' => $receiverCode,
            ]);
    
            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'client_secret' => $newSecret,
                'redirect_uri' => 'N/A', // No redirect URI for receiver
            ]);

        } else if ($appType == 'rest_api' && $type == 'r' && $receiverType == 'others') {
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
        
            // ✅ This part was missing: Now create the client
            $client = $clientRepo->create(
                Auth::id(),
                $validated['app_name'],
                '',
                null,
                false,
                false
            );
        
            $newSecret = Str::random(40);
        
            $client->update([
                'lms_client_id' => $lmsClientId,
                'secret' => $newSecret,
                'app_type' => 'rest_api',
                'type' => 'r',
                'reciever' => 'others',
                'reciver_secret' => $validated['register_key'],
                'receiver_code' => $receiverCode,
            ]);
        
            return response()->json([
                'client_id' => $client->id,
                'lms_client_id' => $client->lms_client_id,
                'client_secret' => $newSecret,
                'redirect_uri' => 'N/A',
            ]);
        }

        // If none of the conditions are met, return a bad request response
        return response()->json([
            'error' => 'Something went Wrong Invalid Credentials. Please check the data properly'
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
      $lmsClientId = Auth::user()->client_id;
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
    
        // Validation for 'central' and 'others'
        if ($request->input('reciever') === 'central') {
            // Ensure only one app with 'central' receiver exists
            $existingCentral = DB::table('oauth_clients')
                ->where('reciever', 'central')
                ->where('lms_client_id', $lmsClientId)
                ->first();
            
            if ($existingCentral && $existingCentral->id !== $appId) {
                return response()->json(['error' => 'Only one app with receiver type "central" is allowed.'], 400);
            }
        }
    
        if ($request->input('reciever') === 'others') {
            // Ensure unique receiver_code for "others"
            $receiverCode = $request->input('receiver_code');
            $existingReceiverCode = DB::table('oauth_clients')
                ->where('receiver_code', $receiverCode)
                ->where('reciever', 'others')
                ->where('id', '!=', $appId)
                ->exists();
    
            if ($existingReceiverCode) {
                return response()->json(['error' => 'Receiver code must be unique for "others".'], 400);
            }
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
        $receiver_code = $request->receiver_code ?? NULL; 
        try {
          $client = new GuzzleHttp\Client();
          $response = $client->get(URL::to('/'). '/api/arivoo-app/checkAppConfiguration', [
            'headers' => [
              'Accept' => 'application/json',
              'Content-Type' => 'application/json',
              'x-api-key' => $api_key,
              'receiver-code' => $receiver_code
            ],
          ]); 
          return response()->json($response->getBody()->getContents()); 
        } catch (\GuzzleHttp\Exception\RequestException $e) {
          return response()->json(['Error Message: ' . $e->getMessage(),'Response: ' . ($e->getResponse() ? $e->getResponse()->getBody()->getContents() : 'No response')]);
        }
      }
      
    }

    // public function update(Request $request, $external_api_code)
    // {

    //     if ($request->isMethod('post')) {
    //         $rules = [
    //             'api_domain_name' => 'required',
    //             'api_endpoint' => 'required',
    //             'param_key' => 'required|array',
    //             'param_value' => 'required|array',
    //             'param_key.*' => 'required',
    //             'param_value.*' => 'required',
    //         ];

    //         $validator = Validator::make($request->all(), $rules);

    //         if ($validator->fails()) {
    //             return \Response::json(['errors' => $validator->errors()]);
    //         }

    //         DB::beginTransaction();
    //         try {
    //             $detailsRow = DB::table('adm_tran_external_api_details')
    //                 ->where('external_api_code', $external_api_code)
    //                 ->first();

    //             if ($detailsRow) {
    //                 DB::table('adm_tran_external_api_details')
    //                     ->where('external_api_code', $external_api_code)
    //                     ->update([
    //                         'api_domain_name' => $request->api_domain_name,
    //                         'api_endpoint' => $request->api_endpoint,
    //                         'updated_by' => Auth::id()
    //                     ]);
    //                 $externalApiDetailsId = $detailsRow->external_api_details_id;
    //             } else {
    //                 $externalApiDetailsId = DB::table('adm_tran_external_api_details')->insertGetId([
    //                     'api_domain_name' => $request->api_domain_name,
    //                     'api_endpoint' => $request->api_endpoint,
    //                     'external_api_code' => $external_api_code,
    //                     'created_by' => Auth::id()
    //                 ]);
    //             }

    //             if (is_array($request->param_key)) {
    //                 foreach ($request->param_key as $index => $key) {
    //                     $value = $request->param_value[$index];

    //                     $existingParam = DB::table('adm_tran_external_api_parameters')
    //                         ->where('external_api_details_id', $externalApiDetailsId)
    //                         ->where('param_key', $key)
    //                         ->first();

    //                     if ($existingParam) {
    //                         DB::table('adm_tran_external_api_parameters')
    //                             ->where('external_api_details_id', $externalApiDetailsId)
    //                             ->where('param_key', $key)
    //                             ->update([
    //                                 'param_value' => $value,
    //                                 'updated_by' => Auth::id()
    //                             ]);
    //                     } else {
    //                         DB::table('adm_tran_external_api_parameters')->insert([
    //                             'external_api_details_id' => $externalApiDetailsId,
    //                             'param_key' => $key,
    //                             'param_value' => $value,
    //                             'created_by' => Auth::id()
    //                         ]);
    //                     }
    //                 }
    //             }

    //             DB::commit();

    //             return \Response::json([
    //                 'status' => true,
    //                 'redirect_url' => route('developmentAppList'),
    //                 'success' => trans('flash.Updated', ['module' => 'External API']),
    //                 'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $external_api_code])
    //             ]);
    //         } catch (\Exception $e) {
    //             DB::rollback();
    //             return response()->json([
    //                 'error' => true,
    //                 'message' => 'Something went wrong!',
    //                 'debug' => $e->getMessage()
    //             ], 500);
    //         }
    //     } else {
    //         $this->data['row'] = DB::table('adm_tran_external_api_details')
    //             ->where('external_api_code', $external_api_code)
    //             ->first();

    //         $this->data['param'] = [];

    //         if (!empty($this->data['row'])) {
    //             $this->data['param'] = DB::table('adm_tran_external_api_parameters')
    //                 ->where('external_api_details_id', $this->data['row']->external_api_details_id)
    //                 ->get();
    //         }

    //         $formHtml = view(theme_admin . '.app_list.external_api_edit_form', $this->data)->render();

    //         return \Response::json([
    //             'html' => $formHtml,
    //             'action' => route('external_api.edit', $external_api_code)
    //         ]);
    //     }
    // }

    public function update(Request $request, $external_api_code)
    {
        if ($request->isMethod('post')) {
            $rules = [
                'api_domain_name' => 'required',
                'api_endpoint' => 'required',
                'param_key' => 'required|array',
                'param_value' => 'required|array',
                'param_key.*' => 'required',
                'param_value.*' => 'required',
            ];

            $title = DB::table('adm_mst_external_api_header')->where('external_api_code', $external_api_code)->first();
            $externalApititle = $title->external_api_name;

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return \Response::json(['errors' => $validator->errors()]);
            }

            DB::beginTransaction();
            try {
                $detailsRow = DB::table('adm_tran_external_api_details')
                    ->where('external_api_code', $external_api_code)
                    ->first();

                if ($detailsRow) {
                    DB::table('adm_tran_external_api_details')
                        ->where('external_api_code', $external_api_code)
                        ->update([
                            'api_domain_name' => $request->api_domain_name,
                            'api_endpoint' => $request->api_endpoint,
                            'client_id' => Auth::user()->client_id,
                            'updated_by' => Auth::id()
                        ]);
                    $externalApiDetailsId = $detailsRow->external_api_details_id;
                } else {
                    $externalApiDetailsId = DB::table('adm_tran_external_api_details')->insertGetId([
                        'api_domain_name' => $request->api_domain_name,
                        'api_endpoint' => $request->api_endpoint,
                        'external_api_code' => $external_api_code,
                        'client_id' => Auth::user()->client_id,
                        'created_by' => Auth::id()
                    ]);
                }

                if (is_array($request->param_key)) {
                    $submittedParamIds = $request->param_id ?? [];
                    $submittedKeys = $request->param_key;
                    $submittedValues = $request->param_value;

                    $existingIds = DB::table('adm_tran_external_api_parameters')
                        ->where('external_api_details_id', $externalApiDetailsId)
                        ->pluck('external_api_parameters_id')
                        ->toArray();

                    $processedIds = [];

                    foreach ($submittedKeys as $index => $key) {
                        $value = $submittedValues[$index];
                        $paramId = $submittedParamIds[$index] ?? null;

                        if ($paramId) {
                            DB::table('adm_tran_external_api_parameters')
                                ->where('external_api_parameters_id', $paramId)
                                ->update([
                                    'param_key' => $key,
                                    'param_value' => $value,
                                    'updated_by' => Auth::id()
                                ]);

                            $processedIds[] = $paramId;
                        } else {
                            $newId = DB::table('adm_tran_external_api_parameters')->insertGetId([
                                'external_api_details_id' => $externalApiDetailsId,
                                'param_key' => $key,
                                'param_value' => $value,
                                'created_by' => Auth::id()
                            ]);
                            $processedIds[] = $newId;
                        }
                    }

                    $idsToDelete = array_diff($existingIds, $processedIds);
                    if (!empty($idsToDelete)) {
                        DB::table('adm_tran_external_api_parameters')
                            ->whereIn('external_api_parameters_id', $idsToDelete)
                            ->delete();
                    }
                }

                DB::commit();

                return \Response::json([
                    'status' => true,
                    'success' => trans('flash.Updated', ['module' => 'External API']),
                    'success_details' => trans('flash.UpdatedSuccessfully', ['title' => $externalApititle])
                ]);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'error' => true,
                    'message' => 'Something went wrong!',
                    'debug' => $e->getMessage()
                ], 500);
            }
        } else {
            $this->data['row'] = DB::table('adm_tran_external_api_details')
                ->where('external_api_code', $external_api_code)
                ->first();

            $this->data['param'] = [];

            if (!empty($this->data['row'])) {
                $this->data['param'] = DB::table('adm_tran_external_api_parameters')
                    ->where('external_api_details_id', $this->data['row']->external_api_details_id)
                    ->get();
            }

            $formHtml = view(theme_admin . '.app_list.external_api_edit_form', $this->data)->render();

            return \Response::json([
                'html' => $formHtml,
                'action' => route('external_api.edit', $external_api_code)
            ]);
        }
    }


    public function loadParamRow(Request $request)
    {
        $html = view(theme_admin . '.app_list.param')->render();
        return response()->json(['success' => true, 'html' => $html]);
    }

    public function delete(Request $request, $external_api_code)
    {
        if ($request->ajax()) {
            DB::beginTransaction();

            try {
                $details = DB::table('adm_tran_external_api_details')
                    ->where('external_api_code', $external_api_code)
                    ->first();

                if ($details) {
                    DB::table('adm_tran_external_api_parameters')
                        ->where('external_api_details_id', $details->external_api_details_id)
                        ->delete();

                    DB::table('adm_tran_external_api_details')
                        ->where('external_api_code', $external_api_code)
                        ->delete();

                    DB::commit();

                    return response()->json([
                        'status' => true,
                        'success' => trans('flash.Deleted', ['module' => 'External API']),
                        'success_details' => trans('flash.DeletedSuccessfully', ['title' => $external_api_code])
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'External API not found.'
                    ], 404);
                }
            } catch (\Exception $e) {
                DB::rollback();

                return response()->json([
                    'status' => false,
                    'message' => 'Error deleting External API.',
                    'debug' => $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'Invalid request type. Only AJAX requests are allowed.'
        ], 400);
    }

    public function logs(Request $request, $external_api_code)
    {
        if ($request->ajax()) {
            try {

                $logs = DB::table('adm_tran_external_api_calllog as eacl')
                    ->join('adm_tran_external_api_details as ead', 'ead.external_api_details_id', '=', 'eacl.external_api_details_id')
                    ->join('adm_mst_external_api_header as eah', 'eah.external_api_code', '=', 'ead.external_api_code')
                    ->join('users as u', 'u.id', '=', 'eacl.created_by')
                    ->where('eah.external_api_code', $external_api_code)
                    ->select(
                        'eacl.external_api_calllog_id',
                        'eacl.request_set',
                        'eacl.response_set',
                        'eacl.status',
                        'eacl.created_at',
                        'u.full_name',
                        'eah.external_api_name'
                    );

                return DataTables::of($logs)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        $btn = '<div class="d-inline-block">
                                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="text-primary ti ti-dots-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end m-0">';

                        $btn .= '<a href="javascript:void(0);" class="dropdown-item form-req-res"
                                    data-title="Request Set"
                                    data-action="' . route("external_api.request_set", $row->external_api_calllog_id) . '">
                                    Request Set
                                </a>';

                        $btn .= '<div class="dropdown-divider"></div>
                                <a href="javascript:void(0);" class="dropdown-item form-req-res" 
                                    data-title="Response Set"
                                    data-action="' . route("external_api.response_set", $row->external_api_calllog_id) . '">
                                    Response Set
                                </a>';

                        $btn .= '<div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_' . $row->external_api_calllog_id . '" 
                                    data-title="API Log ID ' . $row->external_api_calllog_id . '" 
                                    action="' . route("external_api.log_delete", $row->external_api_calllog_id) . '" method="post">
                                    '.csrf_field().'
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="ti ti-trash me-1"></i> Delete
                                    </button>
                                </form>';

                        $btn .= '</div></div>';
                        return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);

            } catch (Exception $e) {
                return response()->json(['error' => 'Server error.'], 500);
            }
        } else {
            $this->data['external_api_code'] = $external_api_code;
            $this->data['apiName'] = DB::table('adm_mst_external_api_header')->select('external_api_name')->where('external_api_code', $external_api_code)->first();
            return view(theme_admin . '.app_list.log', $this->data);
        }
    }

    public function request_set(Request $request, $id)
    {
        try {
            $logData = DB::table('adm_tran_external_api_calllog')->where('external_api_calllog_id', $id)->select('request_set')->first();
            $requestSet = $logData->request_set;

            if (is_string($requestSet)) {
                $decoded = json_decode($requestSet, true);
                $requestSet = $decoded ? json_encode($decoded, JSON_PRETTY_PRINT) : $requestSet;
            } elseif (is_object($requestSet) || is_array($requestSet)) {
                $requestSet = json_encode($requestSet, JSON_PRETTY_PRINT);
            }

            $this->data['request_set'] = $requestSet;

            $html = view(theme_admin . '.app_list.request_set', $this->data)->render();
            return response()->json(['success' => true, 'html' => $html]);

        } catch (Exception $e) {
            return response()->json(['error' => 'Server error.'], 500);
        }
    }

    public function response_set(Request $request, $id)
    {
        try {
            $logData = DB::table('adm_tran_external_api_calllog')->where('external_api_calllog_id', $id)->select('response_set')->first();
            $responseSet = $logData->response_set;

            if (is_string($responseSet)) {
                $decoded = json_decode($responseSet, true);
                $responseSet = $decoded ? json_encode($decoded, JSON_PRETTY_PRINT) : $responseSet;
            } elseif (is_object($responseSet) || is_array($responseSet)) {
                $responseSet = json_encode($responseSet, JSON_PRETTY_PRINT);
            }

            $this->data['response_set'] = $responseSet;

            $html = view(theme_admin . '.app_list.response_set', $this->data)->render();
            return response()->json(['success' => true, 'html' => $html]);

        } catch (Exception $e) {
            return response()->json(['error' => 'Server error.'], 500);
        }
    }

    public function logDelete(Request $request, $id)
    {
        if($request->ajax()) {
            DB::beginTransaction();
            try {
                $data = DB::table('adm_tran_external_api_calllog')->where('external_api_calllog_id', $id);
                $old_data = $data;
                $data->delete();
                DB::commit();
                return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'API Log']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'API Log'])]);
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
    }

    public function bulkDelete(Request $request)
    {
        try {
            $ids = $request->input('ids');
            if (empty($ids)) {
                return response()->json(['error' => 'No records selected.']);
            }
            DB::table('adm_tran_external_api_calllog')->whereIn('external_api_calllog_id', $ids)->delete();
            return response()->json(['success' => 'Selected records deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['error' => 'An error occurred while deleting.']);
        }
    }

    public function clearApiLog(Request $request)
    {
        DB::table('adm_tran_external_api_calllog')->truncate();
        return redirect()->back()->with('success', 'All records deleted successfully');
    }
}
