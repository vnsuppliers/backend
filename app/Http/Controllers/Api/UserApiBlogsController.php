<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class UserApiBlogsController extends Controller
{
    public function get_blogs(Request $request){
      
        $data = Cache::remember('blogs', 600, function(){
            return [
                'blogs' => DB::table('blogs as b')
                ->where('b.status', 1)
                ->select('b.title', 'b.image', 'b.description', 'b.created_at')
                ->orderBy('b.id', 'desc')
                ->get()
            ];
        });

        return response()->json($data);
        
    }
}
