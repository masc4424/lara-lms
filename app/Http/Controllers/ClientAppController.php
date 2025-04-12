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
        $title = 'App List';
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
            ->where('ca.lms_client_id', $clientId);
    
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
        $title = 'Create App';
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
        ]);
    
        return response()->json([
            'client_id' => $client->id,              // Passport internal ID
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
