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
    public function indexapplist()
    {
        $title = 'SSO App Credientials';
        return view(theme_admin . '.app_list.index_app_list', compact('title'));
    }
    public function fetchAppList(Request $request)
    {
        $clientId = Auth::user()->client_id;
    
        $apps = DB::table('oauth_clients as ca')
            ->join('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
            ->selectRaw("
              amc.name as client_name,
              ca.id,
              ca.name,
              ca.lms_client_id,
              ca.secret,
              CASE 
                  WHEN ca.redirect IS NULL OR ca.redirect = '' THEN 'N/A' 
                  ELSE ca.redirect 
              END as redirect
            ")
            ->where('ca.lms_client_id', $clientId)
            ->where('ca.app_type', 'sso')
            ->where('ca.type', 's');
    
        return \DataTables::of($apps)
            ->addColumn('action', function($row) {
                return '
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="ti ti-dots-vertical"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a href="javascript:void(0)" class="dropdown-item text-danger delete-app"
                               data-id="'.$row->id.'" data-title="'.$row->name.'">
                               <i class="ti ti-trash me-1"></i> Delete
                            </a>
                            <a href="javascript:void(0)" class="dropdown-item test-api"
                               data-id="'.$row->id.'" data-secret="'.$row->secret.'" data-name="'.$row->name.'">
                               <i class="ti ti-api me-1"></i> Test API
                            </a>
                        </div>
                    </div>
                ';
            })
            ->rawColumns(['action']) // Important: tells DataTables not to escape HTML
            ->make(true);
    }    
    
    public function create()
    {
        $title = 'Create SSO App';
        return view(theme_admin . '.app_list.create_app', compact('title'));
    }

    public function registerClientApp(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'callback_url' => 'nullable|url',
        ]);
    
        $lmsClientId = Auth::user()->client_id;
    
        $clientRepo = new ClientRepository();
    
        // Create a client (Passport will generate its own internal ID)
        $client = $clientRepo->create(
            Auth::id(),                    // user_id (owner)
            $validated['app_name'],       // client name
            $validated['callback_url'] ?? '',   // redirect URI
            null,                         // provider (null = default)
            false,                        // personal_access
            false                         // password_client
        );
    
        // Update the client record to include your custom LMS client ID
        $client->update([
            'lms_client_id' => $lmsClientId,
            'app_type' => 'sso',
            'type' => 's',
            'user_type' => 'd',
        ]);
    
        return response()->json([
            'client_id' => $client->id,
            'lms_client_id' => $client->lms_client_id,
            'client_secret' => $client->secret,
            'redirect_uri' => $client->redirect,
        ]);
    }

    public function deleteApp(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
        ]);
    
        $id = $validated['id'];
    
        // Check if the app exists
        $client = DB::table('oauth_clients')->where('id', $id)->first();
    
        if (!$client) {
            return response()->json([
                'error' => 'App not found.',
            ], 404);
        }
    
        // Delete the app
        DB::table('oauth_clients')->where('id', $id)->delete();
    
        return response()->json([
            'success' => 'App Deleted',
            'success_details' => 'The app has been successfully deleted.',
        ]);
    }

    public function indexreciverlist()
    {
        $title = 'Receiver SSO Key List';
        return view(theme_admin . '.app_list.index_reciver_secret', compact('title'));
    }

    public function fetchReceiverKeys(Request $request)
    {
        $clientId = Auth::user()->client_id;

        $receiverKeys = DB::table('oauth_clients as ca')
            ->join('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
            ->selectRaw("
                amc.name as client_name,
                ca.id,
                ca.name,
                ca.reciver_secret
            ")
            ->where('ca.lms_client_id', $clientId)
            ->where('ca.app_type', 'sso')
            ->where('ca.type', 'r');

        return \DataTables::of($receiverKeys)
            ->addColumn('action', function ($row) {
                return '
                    <button class="btn btn-sm btn-danger delete-reciver-key" data-id="' . $row->id . '" data-title="' . $row->name . '">
                        <i class="ti ti-trash"></i> Delete
                    </button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function registerreciverkey()
    {
        $title = 'Register SSO Receiver Key';
        return view(theme_admin . '.app_list.add_reciver_secret', compact('title'));
    }

    public function registerReceiverKey(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'register_key' => 'required|string|max:255',
        ]);

        $lmsClientId = Auth::user()->client_id;

        $clientRepo = new ClientRepository();

        // Create the client
        $client = $clientRepo->create(
            Auth::id(),
            $validated['app_name'],
            '', // redirect URI will be empty
            null,
            false,
            false
        );

        // Generate a new secret (override the default one)
        $newSecret = Str::random(40);

        // Update the client with LMS client ID and generated secret
        $client->update([
            'lms_client_id' => $lmsClientId,
            'secret' => $newSecret,
            'app_type' => 'sso',
            'type' => 'r',
            'reciver_secret' => $validated['register_key'],
        ]);

        return response()->json([
            'client_id' => $client->id,
            'lms_client_id' => $client->lms_client_id,
            'client_secret' => $newSecret,
            'redirect_uri' => 'N/A'
        ]);
    }

    public function deleteReceiverKey(Request $request)
    {
        $id = $request->input('id');
        $clientId = Auth::user()->client_id;

        $client = DB::table('oauth_clients')
            ->where('id', $id)
            ->where('lms_client_id', $clientId)
            ->where('app_type', 'sso')
            ->where('type', 'r')
            ->first();

        if (!$client) {
            return response()->json(['success' => false, 'message' => 'Receiver key not found or unauthorized.'], 404);
        }

        DB::table('oauth_clients')->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Receiver key deleted successfully.']);
    }

    public function restapiview()
    {
        $title = 'REST API Keys';
        return view(theme_admin . '.app_list.rest_api_index', compact('title'));
    }

    public function fetchRestApiKeys(Request $request)
    {
        $clientId = Auth::user()->client_id;

        $receiverKeys = DB::table('oauth_clients as ca')
            ->join('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
            ->selectRaw("
                amc.name as client_name,
                ca.id,
                ca.name,
                ca.secret
            ")
            ->where('ca.lms_client_id', $clientId)
            ->where('ca.app_type', 'rest_api')
            ->where('ca.type', 's');

        return \DataTables::of($receiverKeys)
            ->addColumn('action', function ($row) {
                return '
                    <button class="btn btn-sm btn-danger delete-reciver-key" data-id="' . $row->id . '" data-title="' . $row->name . '">
                        <i class="ti ti-trash"></i> Delete
                    </button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function addRestApiView()
    {
        $title = 'Add REST API Key';
        return view(theme_admin . '.app_list.add_rest_api', compact('title'));
    }

    public function generateRestApiKey(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            // 'reciver' => 'nullable|in:central,other',
        ]);
    
        $lmsClientId = Auth::user()->client_id;
        $userId = Auth::id();
    
        $clientRepo = new ClientRepository();
    
        // Create the base client using Passport
        $client = $clientRepo->create(
            $userId,
            $validated['app_name'],
            '',    // No callback URL
            null,
            false,
            false
        );
    
        // Update with additional fields
        $client->update([
            'lms_client_id' => $lmsClientId,
            'app_type' => 'rest_api',
            'type' => 's',
            'user_type' => 'd',
            // 'reciever' => $validated['reciver'] ?? null,
        ]);
    
        return response()->json([
            'client_id' => $client->id,
            'lms_client_id' => $client->lms_client_id,
            'client_secret' => $client->secret,
            'app_type' => $client->app_type,
            'type' => $client->type,
            'user_type' => $client->user_type,
            'reciver' => $client->reciver,
        ]);
    }

    public function restapiindexreciverlist()
    {
        $title = 'Receiver Rest Api Key List';
        return view(theme_admin . '.app_list.index_rest_api_reciver_secret', compact('title'));
    }

    public function restapifetchReceiverKeys(Request $request)
    {
        $clientId = Auth::user()->client_id;

        $receiverKeys = DB::table('oauth_clients as ca')
            ->join('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
            ->selectRaw("
                amc.name as client_name,
                ca.id,
                ca.name,
                ca.reciver_secret
            ")
            ->where('ca.lms_client_id', $clientId)
            ->where('ca.app_type', 'rest_api')
            ->where('ca.type', 'r');

        return \DataTables::of($receiverKeys)
            ->addColumn('action', function ($row) {
                return '
                    <button class="btn btn-sm btn-danger delete-reciver-key" data-id="' . $row->id . '" data-title="' . $row->name . '">
                        <i class="ti ti-trash"></i> Delete
                    </button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function restapiregisterreciverkey()
    {
        $title = 'Register Rest Api Receiver Key';
        return view(theme_admin . '.app_list.add_rest_api_reciver_secret', compact('title'));
    }

    public function restapiregisterReceiverKey(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'register_key' => 'required|string|max:255',
            'receiver' => 'nullable|string|in:central,others'
        ]);
    
        $lmsClientId = Auth::user()->client_id;
    
        $clientRepo = new ClientRepository();
    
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
            'user_type' => 'd',
            'reciver_secret' => $validated['register_key'],
            'reciever' => $validated['receiver'] ?? null,
        ]);
    
        return response()->json([
            'client_id' => $client->id,
            'lms_client_id' => $client->lms_client_id,
            'client_secret' => $newSecret,
            'redirect_uri' => 'N/A'
        ]);
    }    

    public function restapideleteReceiverKey(Request $request)
    {
        $id = $request->input('id');
        $clientId = Auth::user()->client_id;

        $client = DB::table('oauth_clients')
            ->where('id', $id)
            ->where('lms_client_id', $clientId)
            ->where('app_type', 'sso')
            ->where('type', 'r')
            ->first();

        if (!$client) {
            return response()->json(['success' => false, 'message' => 'Receiver key not found or unauthorized.'], 404);
        }

        DB::table('oauth_clients')->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Receiver key deleted successfully.']);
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
