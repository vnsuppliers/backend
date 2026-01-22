<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WebsiteAppearance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;


class WebsiteAppearanceController extends Controller
{

    

    public function webiste_apperance(Request $request){
        $data = WebsiteAppearance::latest()->first();
        // dd($data);
        return view('site_settings.website_apperance.index', compact('data'));
    }


    public function store_website_appreance(Request $request)
    {
        // dd($request->all());
        $record = WebsiteAppearance::where('id', $request->id)->first();

        $rules = [
            'website_name' => 'required|max:255',
        ];

        // Conditional required for new files
        if (!$record || $request->hasFile('website_logo')) {
            $rules['website_logo'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        }
        if (!$record || $request->hasFile('favicon_icon')) {
            $rules['favicon_icon'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        }

        $validate = Validator::make($request->all(), $rules);

        if ($validate->fails()) {
            return back()->with('error', `Please fill required fields`);
        }

        // website logo
        if ($request->hasFile('website_logo')) {
            $file = $request->file('website_logo');
            $dir = public_path('assets/images/website_appearance/');
            if (!File::exists($dir)) File::makeDirectory($dir, 0777, true);
            $fileName = time() . '-' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $fileName);
            $logoPath = $fileName;
        }

        // favicon icon
        if ($request->hasFile('favicon_icon')) {
            $file = $request->file('favicon_icon');
            $dir = public_path('assets/images/website_appearance/');
            if (!File::exists($dir)) File::makeDirectory($dir, 0777, true);
            $fileName = time() . '-' . rand(111111111, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $fileName);
            $faviconPath =  $fileName;
        }

        if ($record) {
            // Update
            $record->update([
                'website_name' => $request->website_name,
                'user_id' => Auth::user()->id,
                'website_logo' => $logoPath ?? $record->website_logo,
                'favicon_icon' => $faviconPath ?? $record->favicon_icon,
            ]);
            return back()->with('success', 'Record updated successfully');
        } else {
            // Create
            WebsiteAppearance::create([
                'website_name' => $request->website_name,
                'user_id' => Auth::user()->id,
                'website_logo' => $logoPath,
                'favicon_icon' => $faviconPath,
            ]);
            return back()->with('success', 'Record created successfully');
        }
    }


   // ================= Controller Methods =================
    public function delete_website_logo($id)
    {
        $data = WebsiteAppearance::findOrFail($id);

        if(!empty($data->website_logo) && file_exists(public_path('assets/images/website_appearance/'.$data->website_logo))){
            unlink(public_path('assets/images/website_appearance/'.$data->website_logo)); // remove file from server
        }

        $data->website_logo = null; // remove from DB
        $data->save();

        return response()->json(['success' => true]);
    }

    public function delete_favicon_icon($id)
    {
        $data = WebsiteAppearance::findOrFail($id);

        if(!empty($data->favicon_icon) && file_exists(public_path('assets/images/website_appearance/'.$data->favicon_icon))){
            unlink(public_path('assets/images/website_appearance/'.$data->favicon_icon)); // remove file from server
        }

        $data->favicon_icon = null; // remove from DB
        $data->save();

        return response()->json(['success' => true]);
    }


}
