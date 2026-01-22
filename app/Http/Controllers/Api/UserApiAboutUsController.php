<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class UserApiAboutUsController extends Controller
{
    public function about_us(){

        $data = Cache::remember('about_us', 600, function(){
            return [
                'about_us' => DB::table('about_us as a')
                ->where('a.status', 1)
                ->select('a.title', 'a.icon', 'a.value')
                ->orderBy('a.id', 'desc')
                ->get(),

                'our_team' => DB::table('our_team as ot')
                ->where('ot.status', 1)
                ->select('ot.name', 'ot.profile', 'ot.designation', 'ot.description')
                ->orderBy('id', 'desc')
                ->get()

            ];
        });

        return response()->json($data);

    }


}
