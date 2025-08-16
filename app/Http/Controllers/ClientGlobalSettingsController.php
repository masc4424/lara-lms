<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ClientSettingsValueModel;
use Auth;
use Validator;
use DB;
use Session;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

class ClientGlobalSettingsController extends Controller
{
      public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            
            $validatedData = $request->validate([
                'project_title' => 'nullable',
                'logo_class' => 'nullable',
                'logo' => 'nullable|image|mimes:png,jpeg,jpg,gif|max:2048',
                'bg_banner' => 'nullable|image|mimes:png,jpeg,jpg|max:2048',
                'footer_logo' => 'nullable|image|mimes:png,jpeg,jpg|max:2048',
                'favicon' => 'nullable|image|mimes:png,jpeg,jpg,gif,ico|max:2048',
                'google_login_enable' => 'nullable',
                'microsoft_login' => 'nullable',
                'ipblock' => 'nullable',
                'start_time' => 'nullable',
                'end_at' => 'nullable',
                'maintenance_mode' => 'nullable',
                'ipblock_enable' => 'nullable',
                'support_email' => 'nullable',
                'support_phone' => 'nullable',
                'aws_url' => 'nullable',
                'aws_bucket' => 'nullable',
                'footer_logo_inside_login' => 'nullable|image|mimes:png,jpeg,jpg,gif|max:2048',
                'is_footer_logo_inside' => 'nullable|in:1,0',
            ]);

            try {
                $settingsData = [];
                
                $textFields = [
                    'project_title', 'logo_class', 'ipblock', 'support_email', 
                    'support_phone', 'aws_url', 'aws_bucket'
                ];
                
                foreach ($textFields as $field) {
                    if ($request->has($field)) {
                        $settingsData[$field] = $request->input($field) ?: null;
                    }
                }

                $settingsData['is_footer_logo_inside'] = $request->has('is_footer_logo_inside') ? 'y' : 'n';
                $settingsData['google_login_enable'] = $request->has('google_login_enable') ? 1 : 0;
                $settingsData['microsoft_login'] = $request->has('microsoft_login') ? 1 : 0;
                $settingsData['maintenance_mode'] = $request->has('maintenance_mode') ? 'y' : 'n';
                $settingsData['ipblock_enable'] = $request->has('ipblock_enable') ? 1 : 0;

                if ($request->has('start_time')) {
                    if ($request->filled('start_time')) {
                        $settingsData['start_time'] = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->start_time)->format('Y-m-d H:i:s');
                    } else {
                        $settingsData['start_time'] = null;
                    }
                }
                
                if ($request->has('end_at')) {
                    if ($request->filled('end_at')) {
                        $settingsData['end_at'] = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->end_at)->format('Y-m-d H:i:s');
                    } else {
                        $settingsData['end_at'] = null;
                    }
                }

                $logoDimensions = [
                    'logomark' => 'client_logomark_dimension',
                    'logo_2' => 'client_logo_2_dimension',
                    'full_logo' => 'client_full_logo_dimension',
                    'fav_icon' => 'client_fav_icon_dimension',
                    'mobile_logo' => 'client_mobile_logo_dimension',
                ];

                foreach ($logoDimensions as $key => $dbColumn) {
                    $width = $request->input("{$key}_width");
                    $height = $request->input("{$key}_height");
                    if (!empty($width) && !empty($height)) {
                        $settingsData[$dbColumn] = "{$width}x{$height}";
                    }
                }

                $clientLogoDimensions = [
                    'client_logomark' => 'client_logomark_dimension',
                    'client_logo_2' => 'client_logo_2_dimension',
                    'client_full_logo' => 'client_full_logo_dimension',
                    'client_fav_icon' => 'client_fav_icon_dimension',
                    'client_mobile_logo' => 'client_mobile_logo_dimension',
                ];

                foreach ($clientLogoDimensions as $key => $dbColumn) {
                    $width = $request->input("{$key}_width");
                    $height = $request->input("{$key}_height");
                    if (!empty($width) && !empty($height)) {
                        $settingsData[$dbColumn] = "{$width}x{$height}";
                    }
                }

                $imageFields = ['logo', 'bg_banner', 'footer_logo', 'favicon', 'footer_logo_inside_login'];
                
                foreach ($imageFields as $field) {
                    if ($request->hasFile($field)) {
                        $file = $request->file($field);
                        if ($file->isValid()) {
                            $filename = $file->getClientOriginalName();
                            
                            $destinationPath = public_path('images/logo');
                            
                            if (!file_exists($destinationPath)) {
                                mkdir($destinationPath, 0755, true);
                            }
                            
                            $file->move($destinationPath, $filename);
                            
                            $settingsData[$field] = $filename;
                        }
                    }
                }

                $existingSettings = DB::table('settings')->first();
                
                if ($existingSettings) {
                    $settingsData['updated_at'] = now();
                    DB::table('settings')->where('id', $existingSettings->id)->update($settingsData);
                } else {
                    $settingsData = array_merge([
                        'project_title' => null,
                        'logo_class' => null,
                        'ipblock' => null,
                        'support_email' => null,
                        'support_phone' => null,
                        'aws_url' => null,
                        'aws_bucket' => null,
                        'logo' => null,
                        'bg_banner' => null,
                        'footer_logo' => null,
                        'favicon' => null,
                        'footer_logo_inside_login' => null,
                    ], $settingsData, [
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    DB::table('settings')->insert($settingsData);
                }

                return redirect()->back()->with('success', __('adminstaticword.SettingsSaved'));
                
            } catch (\Exception $e) {
                \Log::error('Settings update error: ' . $e->getMessage());
                return redirect()->back()->with('error', __('adminstaticword.SomethingWentWrong'))->withInput();
            }
            
        } else {
            $settings = DB::table('settings')->first();
        
            $dimensions = [];
            if ($settings) {
                $dimensions = [
                    'logo' => $settings->logo_dimension ?? '',
                    'bg_banner' => $settings->bg_banner_dimension ?? '',
                    'footer_logo' => $settings->footer_logo_dimension ?? '',
                    'favicon' => $settings->favicon_dimension ?? '',
                    'footer_logo_inside_login' => $settings->footer_logo_inside_login_dimension ?? '',
                ];
            }
            
            $this->data['title'] = __('adminstaticword.Settings');
            $this->data['dimensions'] = $dimensions;
            $this->data['settings'] = $settings;

            return view(theme_admin.'.client_global_settings.create', $this->data);
        }
    }
}