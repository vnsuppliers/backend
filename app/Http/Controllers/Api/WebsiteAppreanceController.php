<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebsiteAppreanceController extends Controller
{
    public function getWebsiteInfo()
    {
        return response()->json([
            'success' => true,
            'website_name' => get_website_name(),
            'logo_url' => get_website_logo(),
            'favicon_url' => get_favicon_icon(),
        ]);
    }

}
