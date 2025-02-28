<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;

class DecryptEnvServiceProvider extends ServiceProvider
{
    public function register()
    {
      // Decrypt the value and set it in the configuration
      if (env('ENCRYPTED_AWS_KEY')) {
        Config::set('filesystems.disks.s3.key', Crypt::decryptString(env('ENCRYPTED_AWS_KEY')));
      }
      // Decrypt the value and set it in the configuration
      if (env('ENCRYPTED_AWS_SECRET')) {
          Config::set('filesystems.disks.s3.secret', Crypt::decryptString(env('ENCRYPTED_AWS_SECRET')));
      }
    }

    public function boot()
    {
        //
    }
}
