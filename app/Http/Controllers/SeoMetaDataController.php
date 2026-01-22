<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\SeoMetaData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class SeoMetaDataController extends Controller
{
  public function manage_seo_meta_data(Request $request)
{
    if ($request->ajax()) {
        $data = SeoMetaData::orderBy('id', 'DESC');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('status', function($row){
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('action', function($row){
                $toggleText = $row->status == 1 ? 'Make Inactive' : 'Make Active';

                return '
                <div class="d-flex gap-2">
                    <button class="open-edit btn btn-warning" data-id="'.$row->id.'">
                        <i class="fas fa-edit"></i>
                    </button>

                    <button class="open-delete btn btn-danger" data-id="'.$row->id.'">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
                ';
            })
            ->rawColumns(['status','action'])
            ->make(true);
    }

    return view('site_settings.manage_seo_meta_data.index');
}



    public function store_seo_meta_data(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'page_title' => 'required|max:255',
            'meta_title' => 'required|max:255',
            'meta_keywords' => 'required|string',
            'meta_description' => 'required|string',
        ]);

        if ($validate->fails()) {
            return back()->with('error', 'Please fill required fields');
        }

        $data = [
            'user_id'           => Auth::id(),
            'page_title'        => $request->input('page_title'),
            'meta_title'        => $request->input('meta_title'), // fixed
            'meta_keywords'     => $request->input('meta_keywords'),
            'meta_description'  => $request->input('meta_description')
        ];

        // check if id exists
        $metaData = DB::table('seo_meta_data')->where('id', $request->id)->first();

        if (!$metaData) {
            DB::table('seo_meta_data')->insert($data);
            return back()->with('success', 'Meta data created successfully');
        } else {
            DB::table('seo_meta_data')->where('id', $request->id)->update($data);
            return back()->with('success', 'Meta data updated successfully');
        }
    }


    public function show_edit_seo_meta_data_modal(Request $request){
        $seoMetaDataId = SeoMetaData::where('id' ,$request->id)->first();

        return response()->json([
            'success' => true,
            'data' => $seoMetaDataId
        ]);

    }


    public function show_delete_seo_meta_data_modal(Request $request){
        $seoMetaDataId = SeoMetaData::where('id', $request->id)->first();

        return response()->json([
            'success' => true,
            'data' => $seoMetaDataId
        ]);

    }


    public function delete_seo_meta(Request $request){
        $delete = SeoMetaData::where('id', $request->id)->first();
        $delete->delete();
        return back()->with('success', 'Record deleted successfully');
    }




}
