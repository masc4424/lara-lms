<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\ClientRepository;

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
            ->select(
                'amc.name as client_name',
                'ca.id', 
                'ca.name',
                'ca.lms_client_id',
                'ca.secret',
                'ca.redirect'
            )
            ->where('ca.lms_client_id', $clientId); // fixed chaining
    
        return \DataTables::of($apps)->make(true);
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
    
}
