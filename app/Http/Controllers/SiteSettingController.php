<?php

namespace App\Http\Controllers;

use App\Models\PageSection;
use Illuminate\Http\Request;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Facades\Validator;

class SiteSettingController extends Controller
{
    public function manage_sections(Request $request)
    {
        if ($request->ajax()) {
            $pages = PageSection::query()->orderBy('id', 'desc');
            return datatables()->eloquent($pages)
                ->addIndexColumn()
                ->addColumn('status', function($row){
                    return $row->status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row){
                    $toggleText = $row->status == 1 ? 'Make Inactive' : 'Make Active';
                    return '
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="btn btn-warning btn-sm open-edit" data-id="'.$row->id.'">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm open-delete" data-id="'.$row->id.'">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-sm fw-bold page_toggleStatus" data-id="'.$row->id.'">
                            '.$toggleText.'
                        </button>
                    </div>';
                })
                ->rawColumns(['status','action'])
             ->make(true);

        }

        return view('site_settings.manage_sections.index');
    }

    public function store_section(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'section_name' => 'required|max:255',
            'status' => 'required|int',
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Please fill required fields');
        }

        $data = [
            'user_id' => Auth::user()->id,
            'section_name' => $request->section_name,
            'status' => $request->status ?? 0,
        ];

        if ($request->id) {
            // Update existing section
            $section = PageSection::find($request->id);
            if ($section) {
                $section->update($data);
                return back()->with('success', 'Section updated successfully');
            } else {
                return back()->with('error', 'Section not found');
            }
        } else {
            // Create new section
            PageSection::create($data);
            return back()->with('success', 'Section created successfully');
        }
    }


    public function show_section_edit_modal(Request $request){
        $section = PageSection::where('id', $request->id)->first();

        return response()->json([
            'success' => true,
            'data' => $section
        ]);
    }


    public function show_section_delete_modal(Request $request){
        $section = PageSection::where('id', $request->id)->first();

        return response()->json([
            'success' => true,
            'data' => $section
        ]);
    }

    public function section_delete(Request $request)
    {
        $section = PageSection::where('id',$request->id)->first();
        $section->delete();

        return back()->with('success', 'Section deleted successfully');
    }



    public function page_status_change(Request $request)
    {
        try {
            $section = PageSection::where('id', $request->id)->first();

            if($section){
                // Toggle status using update
                $new_status = $section->status == 1 ? 0 : 1;

                PageSection::where('id', $request->id)->update(['status' => $new_status]);

                return response()->json([
                    'success' => true,
                    'new_status' => $new_status
                ], 200);
            }

            return response()->json(['success' => false], 404);
        } catch (\Exception $e) {
            \Log::error('Error changing section status: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }



}
