<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

use Schema;
use App\Setting;
use App\ClientSettingsValueModel;
use Session;
use App\Currency;
use App\InstructorSetting;
use Illuminate\Support\Facades\Validator;
use App\ColorOption;
use App\Helpers\SeoHelper;
use Tracker;
use Auth;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
      Paginator::useBootstrap();
      Schema::defaultStringLength(191);
      try {
        \DB::connection()->getPdo();
        $code = @file_get_contents(public_path() . '/code.txt');
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
          $ip_address = @$_SERVER['HTTP_CLIENT_IP'];
        }
        //whether ip is from proxy
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
          $ip_address = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        //whether ip is from remote address
        else {
          $ip_address = @$_SERVER['REMOTE_ADDR'];
        }
        $d = \Request::getHost();
        $domain = str_replace("www.", "", $d);
        if(\DB::connection()->getDatabaseName() && Schema::hasTable('settings')){
          SeoHelper::seosettings();
        }
        $data = array();
        if(\DB::connection()->getDatabaseName()){
          if (Schema::hasTable('settings')) {
            $project_title = Setting::first()->project_title;
            $cpy_txt = Setting::first()->cpy_txt;
            $gsetting = Setting::first();
            $currency = Currency::first();
            $zoom_enable = Setting::first()->zoom_enable;
            $data = array(
              'project_title' => $project_title ?? '',
              'cpy_txt' => $cpy_txt ?? '',
              'gsetting' => $gsetting ?? '',
              'currency' => $currency ?? '',
              'isetting' => $isetting ?? '',
              'zoom_enable' => $zoom_enable ?? '',
            );
            view()->composer('*', function ($view) use ($data){
              try {
                if(\DB::connection()->getDatabaseName()){
                  if(Schema::hasTable('settings')){
                    $view->with([
                        'project_title' => $data['project_title'],
                        'cpy_txt'=> $data['cpy_txt'],
                        'gsetting' => $data['gsetting'],
                        'currency' => $data['currency'],
                        'isetting' => $data['isetting'],
                        'zoom_enable' => $data['zoom_enable'],
                    ]);
                  }
                }
                if (Auth::check()) {
                  if (Schema::hasTable('adm_client_settings_value')) {
                    $client_settings = ClientSettingsValueModel::where('client_id',Auth::User()->client_id)->first();
                  }
                  if(Schema::hasTable('settings')) {
                    $gsetting = Setting::first();
                  }
                  $USE_S3 = $client_settings->enable_s3_configuration;
                  define('AWS_PATH', ($USE_S3 == 'y') ? $gsetting->aws_url : public_path('lms_media'));
                  define('AWS_PATH_SHOW', ($USE_S3 == 'y') ? $gsetting->aws_url : URL::to('lms_media'));
                  
                } else {
                  define('AWS_PATH', public_path('lms_media'));
                  define('AWS_PATH_SHOW', URL::to('lms_media'));
                }
              } catch (\Exception $e) {

              }
            });
            Config::set('filesystems.disks.s3.bucket', $gsetting->aws_bucket);
            Config::set('filesystems.disks.s3.url', $gsetting->aws_url);
          }
        }
      } catch(\Exception $ex){

        
      }
    }
}
