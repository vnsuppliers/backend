<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;


class AuthController extends Controller
{

    public function login(){
        return view('auth.login');
    }

    public function dashboard(){
        return view('dashboard');
    }


    public function post_login(Request $request)
    {
       // Log::info('Login attempt', ['email' => $request->email]);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {

            $user = Auth::user();

           //Log::info('Login successful', ['user_id' => $user->id]);

            // Auto Sync users.role_id with Spatie roles
            if ($user->role_id) {
                $roleRecord = \Spatie\Permission\Models\Role::find($user->role_id);

                if ($roleRecord) {
                    $user->syncRoles([$roleRecord->name]);
                    // Log::info('Spatie role synced', [
                    //     'user_id' => $user->id,
                    //     'role' => $roleRecord->name
                    // ]);
                } else {
                    Log::error('Role ID in users table does not exist in Spatie table', [
                        'role_id' => $user->role_id
                    ]);
                }
            } else {
                Log::error('User has no role_id in users table', ['user_id' => $user->id]);
            }

            // Now get Spatie role
            $role = $user->roles()->first();

            if (!$role) {
                Auth::logout();
                Log::error('Login blocked: no Spatie role assigned', ['user_id' => $user->id]);
                return back()->with('error', 'No role assigned. Contact admin.');
            }

            if ($role->status != 1) {
                Auth::logout();
                Log::error('Login blocked: role inactive', ['user_id' => $user->id]);
                return back()->with('error', 'Your role is inactive.');
            }

            $prefix = strtolower(str_replace(' ', '_', $role->name));

            return redirect("$prefix/dashboard");
        }

        return back()->with('error', 'Invalid login credentials');
    }



    // manage profile.
    public function manage_profile(Request $request){
        return view('auth.manage_profile');
    }


    // Delete profile pic
    public function deleteProfilePic(Request $request){
        $user = Auth::user();

        // dd($user);

        if($user->profile_pic && file_exists(public_path('assets/images/product_images/'.$user->profile_pic))){
            unlink(public_path('assets/images/product_images/'.$user->profile_pic));
        }

        $user->profile_pic = null;
        $user->save();

        return response()->json(['success' => true]);
    }



    // Update profile
    public function update_profile(Request $request){

        $user = Auth::user();
        $user->name = $request->name;

        if($request->hasFile('profile_pic')){
            $file = $request->file('profile_pic');
            $filename = time() . '-' .rand(111111111, 99999999) . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/product_images'), $filename);
            $user->profile_pic = $filename;
        }

        if($request->password){
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully');
    }


    // logout.
    public function logout(Request $request)
    {
        Auth::logout(); // Log the user out
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

}
