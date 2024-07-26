<?php

namespace App\Services;

use App\Models\Customize;

class ApplicationSettingsService
{
    protected $latestSetting;

    public function __construct()
    {
        // Récupérer le dernier paramètre d'application
        $this->latestSetting = Customize::latest()->first();
    }

    public function getAppName()
    {
        return $this->latestSetting ? $this->latestSetting->appName : 'Nom par défaut';
    }

    public function getAppLogo()
    {
        return $this->latestSetting ? $this->latestSetting->logo : 'Version par défaut';
    }

    public function getAppLoginBackground()
    {
        return $this->latestSetting ? $this->latestSetting->login_background : 'Description par défaut';
    }
}
