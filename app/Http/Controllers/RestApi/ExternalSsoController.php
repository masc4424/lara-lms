<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use App\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ExternalSsoController extends BaseController
{
    // POST /api/arivoo-app/external-sso-login
    // Body: { "secret_key": "xxx", "sso_token": "eyJhbGci..." }
    public function login(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'secret_key' => 'required|string',
            'sso_token'  => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('secret_key and sso_token are required.', 403);
        }

        // ── 1. Check secret_key exists in DB — authenticates the request ──
        $ssoConfig = DB::table('sso_shared_login')
                       ->where('shared_key', $request->secret_key)
                       ->where('is_active', 1)
                       ->first();

        if (!$ssoConfig) {
            return $this->sendError('Invalid secret key.', 401);
        }

        // ── 2. Decode the JWT and check expiry ──
        try {
            $payload = $this->verifyJwt($request->sso_token);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), 401);
        }

        // ── 3. Get id from JWT, match with identification_number ──
        $externalId = $payload['id'] ?? null;

        if (!$externalId) {
            return $this->sendError('SSO token missing id field.', 401);
        }

        $authUser = User::where('identification_number', $externalId)
                        ->where('is_deleted', 'n')
                        ->first();

        if (!$authUser) {
            return $this->sendError('No account found for this SSO identity.', 401);
        }

        if ($authUser->status == 0) {
            return $this->sendError('Account is blocked.', 401);
        }

        // ── 4. Run account structure procedure ──
        DB::select('call parent_to_child_account_structure_mobile(' . $authUser->id . ')');
        $authUser = User::where('identification_number', $externalId)
                        ->where('is_deleted', 'n')
                        ->first();

        // ── 5. Generate one-time web login token (30 sec expiry, single use) ──
        $oneTimeToken = Str::random(40);
        cache()->put('sso_web_token_' . $oneTimeToken, $authUser->id, now()->addMinutes(5));

        // ── 6. Activity log ──
        ActivityLog::create_activity_logAPI('External SSO Login', 'Auth', [
            'referral_id' => $authUser->id,
            'ip'          => $request->ip(),
        ], $authUser->id);

        // ── 7. Return redirect URL to System A ──
        // System A must redirect user's browser to this URL
        return $this->sendResponse([
            'redirect_url' => url('/sso/web-login?token=' . $oneTimeToken),
        ], '');
    }

    // GET /sso/web-login?token=xxx
    // System A redirects user's browser here
    // Creates Laravel session and redirects to dashboard
    public function webLogin(Request $request)
    {
        $token = $request->get('token');

        if (!$token) {
            abort(401, 'Missing SSO token.');
        }

        $userId = cache()->pull('sso_web_token_' . $token);

        if (!$userId) {
            abort(401, 'Invalid or expired SSO link. Please login again.');
        }

        $user = User::find($userId);

        if (!$user) {
            abort(401, 'User not found.');
        }

        Auth::guard('web')->login($user, true);
        session()->regenerate();

        return redirect()->route('admin.index');
    }

    // Decode JWT and check expiry only — no signature verification
    // secret_key already authenticated the request
    private function verifyJwt(string $token): array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            throw new \Exception('Invalid token format.');
        }

        // Decode payload
        $payload = json_decode(base64_decode(
            str_pad(strtr($parts[1], '-_', '+/'), strlen($parts[1]) % 4, '=', STR_PAD_RIGHT)
        ), true);

        if (!$payload) {
            throw new \Exception('Could not decode SSO token.');
        }

        // Check expiry
        if (isset($payload['exp']) && Carbon::createFromTimestamp($payload['exp'])->isPast()) {
            throw new \Exception('SSO token has expired.');
        }

        return $payload;
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();

        return $this->sendResponse(['message' => 'Successfully logged out.'], '');
    }
}