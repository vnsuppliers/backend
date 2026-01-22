<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WebsiteAppearance;
use Illuminate\Http\Request;

class UserWebsiteAppreanceController extends Controller
{

    public function getAppearance()
    {
        return response()->json([
            'status' => true,
            'data' => [
                'website_logo'  => get_website_logo(),
                'favicon_icon'  => get_favicon_icon(),
                'website_name'  => get_website_name(),
            ]
        ]);
    }

}
