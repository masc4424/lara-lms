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
        $apps = DB::table('oauth_clients as ca')
            ->leftJoin('adm_mst_client as amc', 'ca.lms_client_id', '=', 'amc.client_id')
            ->select(
                'amc.name as client_name',
                'ca.name',
                'ca.lms_client_id',
                'ca.secret',
                'ca.redirect'
            );
    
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
            'callback_url' => 'url',
        ]);
    
        $lmsClientId = Auth::user()->client_id;
    
        $clientRepo = new ClientRepository();
    
        // Create a client (Passport will generate its own internal ID)
        $client = $clientRepo->create(
            Auth::id(),                    // user_id (owner)
            $validated['app_name'],       // client name
            $validated['callback_url'],   // redirect URI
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

    public function authenticateFromClient(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'client_secret' => 'required',
            'email' => 'required|email'
        ]);
    
        $app = ClientApp::where('client_id', $request->client_id)
                        ->where('client_secret', $request->client_secret)
                        ->first();
    
        if (!$app) return response()->json(['message' => 'Invalid client'], 401);
    
        $user = User::where('email', $request->email)->first();
        if (!$user) return response()->json(['message' => 'User not found'], 404);
    
        $token = Str::random(60); // OR JWT or signed URL
    
        // Store temporary token in DB or cache (like Redis)
        Cache::put("sso_token_{$token}", $user->id, now()->addMinutes(5));
    
        // Redirect back to UMS with token
        return response()->json([
            'redirect_url' => $app->callback_url . '?token=' . $token
        ]);
    }
}
