<?php

use Illuminate\Support\Facades\Storage;

use App\FaqStudent;
use App\FaqInstructor;
use App\User;
use App\Setting;
use App\CourseClass;
use App\Course;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::middleware(['web','track.visits'])->group(function () {

    
    

    require_once('common.php');

    require_once('admin.php');

    require_once('cron.php');


    Route::middleware(['ip_block'])->group(function () {

    require_once('student.php');

    require_once('teacher.php');

    });


});




Route::post('/twocheckout', 'TwoCheckoutPaymentController@twocheckout')->name('two.checkout');
Route::get('/twocheckout/callback', 'TwoCheckoutPaymentController@callback');


Route::get('view/verify','TwoFactorAuthController@view')->name('verify.view');

Route::get('/files/{path}', function ($path) {
  $url = Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(5));
  return redirect($url);
})->where('path', '.*')->name('files.proxy');

Route::get('/scorm-files/{path}', function ($path) {
    $disk = Storage::disk('s3');

    if (!$disk->exists($path)) {
        abort(404);
    }

    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $videoExts = ['mp4', 'webm', 'ogg', 'mp3'];

    if (in_array($extension, $videoExts)) {
        // Let S3 serve video/audio directly
        $url = $disk->temporaryUrl($path, now()->addMinutes(60));
        return redirect($url);
    }

    // For SCORM assets (HTML, JS, JSON, XML) → proxy via Laravel
    $mime = $disk->mimeType($path) ?? 'application/octet-stream';
    $stream = $disk->readStream($path);

    return response()->stream(function () use ($stream) {
        fpassthru($stream);
    }, 200, [
        'Content-Type' => $mime,
        'Cache-Control' => 'no-store, no-cache, must-revalidate',
    ]);
})->where('path', '.*')->name('files.proxy2');

// SSO Web Login
Route::middleware(['web'])->get('/sso/web-login', 'RestApi\ExternalSsoController@webLogin');














