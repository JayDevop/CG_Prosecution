<?php

namespace App\Http\Controllers;

use App\Rules\NoHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\FuncCall;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    public function dash()
    {
        return view('admin.dashboard');
    }
    public function filterForm()
    {
        return view('admin.filter-form');
    }

    public function manageInnovationDashboard()
    {
        // session('user_level_name');
        switch (session('user_level_name')) {
            case 'cm':
                return redirect()->route('admin.dashboardState');
                break;

            case 'admin':
                return redirect()->route('admin.dashboardState');
                break;

            case 'state':
                return redirect()->route('admin.dashboardState');
                break;

            case 'circle':
                return redirect()->route('admin.dash');
                break;

            case 'district':
                return redirect()->route('admin.dash');
                break;

            case 'department':
                return redirect()->route('admin.dash');
                break;

            default:
                // return redirect()->route('admin.form');
                // return back()->withErrors(['error_message' => 'Invalid Username Or Password.']);
                return redirect()->route('admin.dash');
                // return back()->withErrors(['error' => 'Unauthorized access.']);
                break;
        }
    }
    public function dashStateLanding()
    {
        return view('admin.dashboard-state');
    }

    // for district, department, circle
    public function dashDistrictDepartmentCircle()
    {
        $districtFilter = "";
        $departmentFilter = "";
        $circleFilter = "";

        // user_level = 4,5,6  circle, district, department
        $userLevelId = session('user_level_id');
        $roleId = session('user_role_id');

        if (session('district_lgd_code') != null && $userLevelId == 5) {
            $districtFilter = " AND d.district_id = " . session('district_lgd_code') . " AND d.user_level = " . $userLevelId . " AND d.role_id = " . $roleId;
        }

        if (session('department_id') != null && $userLevelId == 6) {
            $departmentFilter = " AND d.department_id = " . session('department_id') . " AND d.user_level = " . $userLevelId . " AND d.role_id = " . $roleId;
        }

        if (session('circle_id') != null && $userLevelId == 4) {
            $circleFilter = " AND d.circle_id = " . session('circle_id') . " AND d.user_level = " . $userLevelId . " AND d.role_id = " . $roleId;
        }


        $dash = DB::select("SELECT COUNT(1) AS total_innovation
                                FROM tbl_innovation_data d where 1=1 ".$districtFilter.$departmentFilter.$circleFilter);

        //dd($dash);
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $dashChart = DB::select("select mc.category_id, mc.category_name_en, ifnull(d.total_group_innovation, 0) as total_group_innovation from master_category as mc
                        left join
                        (select d.category_id, count(1) as total_group_innovation
                            from tbl_innovation_data d where 1=1 ".$districtFilter.$departmentFilter.$circleFilter."
                            GROUP by d.category_id) as d on d.category_id = mc.category_id
                        group by mc.category_id;");

        $dashData = $dash[0];
        $dashChartData = $dashChart;

        // dd($dashData,$dashChartData );
        return view('admin.dashboard-district', [
            'dashData' => $dashData,
            'dashChartData' => $dashChartData,
        ]);
    }
    public function form()
    {
        if(session('district_lgd_code')!=null){
            $dist_lgd_code = session('district_lgd_code');
            $masterDistrict  =   DB::table('master_district as md')->where('district_lgd_code', $dist_lgd_code)->orderBy('district_name_en','asc')->get();
        }else{
            $masterDistrict  =   DB::table('master_district as md')->orderBy('district_name_en','asc')->get();
        }

        if(session('circle_id')!=null){
            $circle_id = session('circle_id');
            $masterCircle  =   DB::table('master_circle')->where('circle_id', $circle_id)->orderBy('circle_id','asc')->get();
        }else{
            $masterCircle =  DB::table('master_circle')->orderBy('circle_id','asc')->get();
        }

        if(session('department_id')!=null){
            $department_id = session('department_id');
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
                            ->where('department_id', $department_id)
                            ->where('is_deleted','N')
                            ->orderBy('department_name_en','asc')->get();
        }else{
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
                            ->where('is_deleted','N')
                            ->orderBy('department_name_en','asc')->get();
        }

        $masterCategory =  DB::table('master_category')->where('is_active','Y')->orderBy('category_id','asc')->get();
        $masterOfficer =  DB::select("SELECT
                            MOL.officer_id, MOL.name_en, MOL.offical_id, MOL.batch, MUR.user_role_name
                            FROM master_officer_list MOL
                            INNER JOIN master_user_roles MUR ON MOL.user_role_id = MUR.user_role_id
                            ORDER BY MOL.batch ASC");
        // return view('admin.maintainance-form');
        return view('admin.innovation-form',[
            'masterDepartment'   => $masterDepartment,
            'masterCircle'   => $masterCircle,
            'masterDistrict'     => $masterDistrict,
            'masterCategory'       => $masterCategory,
            'masterOfficer'       => $masterOfficer,
        ]);
    }

    public function toggleEditPermission($id)
    {
        if (session('user_level_id') > 3) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $item = DB::table('tbl_innovation_data')->where('id', $id)->first();

        if(!$item) {
            return redirect()->back()->with('error', 'Innovation not found.');
        }

        $newPermission = $item->edit_permission ? 0 : 1;

        DB::table('tbl_innovation_data')
            ->where('id', $id)
            ->update([
                    'edit_permission' => $newPermission,
                    'updated_by' => session('user_id'),
                    'updated_datetime' => date('Y-m-d H:i:s'),
                    'updated_ip'=> request()->ip()
            ]);

        return redirect()->back()->with('success', 'Edit permission updated.');
    }

    public function edit_innovation(Request $request, $id)
    {
        if ($request->isMethod('post')) {

            $validated = $request->validate([
                // 'innovation_district_id' => ['required', new NoHtml()],
                'innovation_title_en' => ['required', new NoHtml()],
                'nodal_officer_name' => ['required', new NoHtml()],
                'innovation_department_id' => ['required','integer'],
                'category_id' => 'required|integer',
                'presentation' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048',
                'other_docs' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048'
            ],[
                // 'innovation_district_id.required' => 'Select District',
                'innovation_title_en.required' => 'Innvoation Title is required',
                'nodal_officer_name.required' => '',
                'presentation.file' => 'Uploaded content must be a file.',
                'presentation.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
                'presentation.max' => 'File size must not exceed 2MB.',
                'other_docs.file' => 'Uploaded content must be a file.',
                'other_docs.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
                'other_docs.max' => 'File size must not exceed 2MB.'
            ]);

            try{

                DB::beginTransaction();

                //lms - get innovation info
                $row =  DB::select("SELECT innovation_code FROM tbl_innovation_data WHERE id = $id")[0];
                //lms - check edit access
                if($row)
                {
                    //lms - upload file if replaced
                    $presentationFile = null;$fileSizeKb = null; $extension_file =null; $presentationFilePath = null;
                    if ($request->hasFile('presentation')) {
                        $file = $request->file('presentation');
                        $fileSize = $file->getSize();

                        // Convert bytes to kilobytes (optional)
                        $fileSizeKb = round($fileSize / 1024, 2);
                        $extension_file =  $file->getClientOriginalExtension();

                        $presentationFile = 'presentation_'.$row->innvoation_code.'_'. time() . '.' . $file->getClientOriginalExtension();
                        $folderPath = 'Innovation_doc/' . $row->innvoation_code;
                        $presentationFilePath = $file->storeAs($folderPath, $presentationFile, 'custom_private');
                    }

                    $other_doc_file = null; $fileSizeKb_other_file =null; $extension_other_file=null; $otherDocFilePath = null;
                    if ($request->hasFile('other_docs')) {
                        $file = $request->file('other_docs');
                        $fileSize = $file->getSize();

                        // Convert bytes to kilobytes (optional)
                        $fileSizeKb_other_file = round($fileSize / 1024, 2);
                        $extension_other_file =  $file->getClientOriginalExtension();

                        $other_doc_file = 'other_'.$row->innvoation_code.'_'. time() . '.' . $file->getClientOriginalExtension();
                        $folderPath = 'Innovation_doc/' . $row->innvoation_code;
                        $otherDocFilePath = $file->storeAs($folderPath, $other_doc_file, 'custom_private');
                    }

                    //lms - update data to tbl_innovation_data
                    $affectedRows = DB::table('tbl_innovation_data')
                    ->where('id', $id)
                    ->update([
                        'innovation_title_en'           => $request->input('innovation_title_en'),
                        'innovation_title_hi'           => $request->input('innvoation_title_hi'),
                        'category_id'                   => $request->input('category_id'),

                        // 'officer_id'                    => session('officer_id'),
                        // 'role_id'                       => session('user_role_id'),
                        // 'user_level'                    => session('user_level_id'),
                        // 'district_id'                   => session('district_lgd_code'),
                        // 'department_id'                 => session('department_id'),
                        // 'circle_id'                     => session('circle_id'),
                        // 'designation'                   => session('user_designation'),

                        'innovation_district_id'        => $request->input('innovation_district_id'),
                        'innovation_department_id'      => $request->input('innovation_department_id'),
                        'innovation_circle_id'          => $request->input('innovation_circle_id'),

                        'nodal_officer_name'            => $request->input('nodal_officer_name'),
                        'nodal_officer_contact'         => $request->input('nodal_officer_contact'),
                        'nodal_officer_designation'     => $request->input('nodal_officer_designation'),

                        'innovation_start_date'         => $request->input('innovation_start_date'),
                        'innovation_end_date'           => $request->input('innovation_end_date'),
                        'innovation_status'             => $request->input('innovation_status'),

                        'problem_addressed'             => $request->input('problem_addressed'),
                        'existing_situation'            => $request->input('existing_situation'),
                        'innovation_details'            => $request->input('innovation_details'),
                        'legal_changes'                 => $request->input('legal_changes'),
                        'legal_changes_details'         => $request->input('legal_changes_details'),
                        'outcomes'                      => $request->input('outcomes'),
                        'citizen_centricity'            => $request->input('citizen_centricity'),
                        'financial_outlay'              => $request->input('financial_outlay'),
                        'cost_saving'                   => $request->input('cost_saving'),
                        'lesson_learnt'                 => $request->input('lesson_learnt'),
                        'is_replicable'                 => $request->input('is_replicable'),
                        'replicable_details'            => $request->input('replicable_details'),
                        'replication_strategy'          => $request->input('replication_strategy'),
                        'other_information'             => $request->input('other_information'),
                        'other_info_details'            => $request->input('other_info_details'),
                        'key_achievements'              => $request->input('key_achievements'),
                        'individual_case_study'         => $request->input('case_study'),
                        'is_chargenote_handed_over'     => $request->input('charge_note'),
                        'remarks'                       => $request->input('remark'),
                        'video'                         => $request->input('video_url'),

                        'presentation'                  => $presentationFile ?? DB::raw('presentation'), // Preserve old file if new one is not uploaded
                        'presentation_file_size'        => $fileSizeKb ?? DB::raw('presentation_file_size'),
                        'presentation_file_type'        => $extension_file ?? DB::raw('presentation_file_type'),

                        'other_documents'               => $other_doc_file ?? DB::raw('other_documents'),
                        'other_documents_file_size'     => $fileSizeKb_other_file ?? DB::raw('other_documents_file_size'),
                        'other_documents_file_type'     => $extension_other_file ?? DB::raw('other_documents_file_type'),

                        'edit_permission'               => 0, //lms - close edit permission after update

                        'updated_by'                    => session('user_id'),
                        'updated_datetime'              => date('Y-m-d H:i:s'),
                        'updated_ip'                    => $request->ip()
                    ]);

                }

                DB::commit();
                session()->flash('status','success');
                session()->flash('statusMsg', 'डेटा सफलतापूर्वक संपादित कर लिया गया है|');
                // return redirect()->back();
                return redirect()->route('rpt.innovationAllList');
            }
            catch(Execption $e){
                DB::rollBack();
                // Delete uploaded files if DB operation fails
                if($presentationFilePath && Storage::disk('custom_private')->exists($presentationFilePath)) {
                    Storage::disk('custom_private')->delete($presentationFilePath);
                }
                if($otherDocFilePath && Storage::disk('custom_private')->exists($otherDocFilePath)) {
                    Storage::disk('custom_private')->delete($otherDocFilePath);
                }
                // dd($e->getMessage());
                session()->flash('status','danger');
                session()->flash('statusMsg', 'somthing went wrong please try again letter');
                return redirect()->back();
            }
        }

        if(session('district_lgd_code')!=null){
            $dist_lgd_code = session('district_lgd_code');
            $masterDistrict  =   DB::table('master_district as md')->where('district_lgd_code', $dist_lgd_code)->orderBy('district_name_en','asc')->get();
        }else{
            $masterDistrict  =   DB::table('master_district as md')->orderBy('district_name_en','asc')->get();
        }

        if(session('circle_id')!=null){
            $circle_id = session('circle_id');
            $masterCircle  =   DB::table('master_circle')->where('circle_id', $circle_id)->orderBy('circle_id','asc')->get();
        }else{
            $masterCircle =  DB::table('master_circle')->orderBy('circle_id','asc')->get();
        }

        if(session('department_id')!=null){
            $department_id = session('department_id');
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
                            ->where('department_id', $department_id)
                            ->where('is_deleted','N')
                            ->orderBy('department_name_en','asc')->get();
        }else{
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
                            ->where('is_deleted','N')
                            ->orderBy('department_name_en','asc')->get();
        }

        $masterCategory =  DB::table('master_category')->where('is_active','Y')->orderBy('category_id','asc')->get();
        $masterOfficer =  DB::select("SELECT
                            MOL.officer_id, MOL.name_en, MOL.offical_id, MOL.batch, MUR.user_role_name
                            FROM master_officer_list MOL
                            INNER JOIN master_user_roles MUR ON MOL.user_role_id = MUR.user_role_id
                            ORDER BY MOL.batch ASC");

        $innovationData = DB::select("
                            SELECT TID.*
                            FROM tbl_innovation_data TID
                            INNER JOIN master_category CAT ON TID.category_id = CAT.category_id
                            WHERE TID.id = ?", [$id]);


        // dd($innovationData);

        return view('admin.edit-innovation-form',[
            'masterDepartment'   => $masterDepartment,
            'masterCircle'       => $masterCircle,
            'masterDistrict'     => $masterDistrict,
            'masterCategory'       => $masterCategory,
            'masterOfficer'       => $masterOfficer,
            'innovationData'       => $innovationData,
        ]);
    }

    public function formOldEntry()
    {
        if(session('district_lgd_code')!=null){
            $dist_lgd_code = session('district_lgd_code');
            $masterDistrict  =   DB::table('master_district as md')->where('district_lgd_code', $dist_lgd_code)->orderBy('district_name_en','asc')->get();
        }else{
            $masterDistrict  =   DB::table('master_district as md')->orderBy('district_name_en','asc')->get();
        }
        $masterDepartment =  DB::table('master_department')->where('is_active','Y')
        ->where('is_deleted','N')
        ->orderBy('department_name_en','asc')->get();

        $masterCategory =  DB::table('master_category')->where('is_active','Y')->orderBy('category_id','asc')->get();
        $masterUserLevel =  DB::table('master_user_level')->where('is_public', 1)->orderBy('user_level_id','asc')->get();
        $masterCircle =  DB::table('master_circle')->orderBy('circle_id','asc')->get();
        $masterRole =  DB::table('master_user_roles')->orderBy('user_role_id','asc')->get();

        // return view('admin.maintainance-form');
        return view('admin.old-innovation-form',[
            'masterDepartment'   => $masterDepartment,
            'masterDistrict'     => $masterDistrict,
            'masterCategory'       => $masterCategory,
            'masterUserLevel'       => $masterUserLevel,
            'masterCircle'       => $masterCircle,
            'masterRole'       => $masterRole,
        ]);
    }

    // public function save_innovation(Request $request)  // lms - old code
    // {
    //     if($request->method()=="POST"){

    //         $validated = $request->validate([
    //             // 'innovation_district_id' => ['required', new NoHtml()],
    //             'innovation_title_en' => ['required', new NoHtml()],
    //             'nodal_officer_name' => ['required', new NoHtml()],
    //             'innovation_department_id' => ['required','integer'],
    //             'category_id' => 'required|integer',
    //             'presentation' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048',
    //             'other_docs' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048'
    //         ],[
    //             // 'innovation_district_id.required' => 'Select District',
    //             'innovation_title_en.required' => 'Innvoation Title is required',
    //             'nodal_officer_name.required' => '',
    //             'presentation.file' => 'Uploaded content must be a file.',
    //             'presentation.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
    //             'presentation.max' => 'File size must not exceed 2MB.',
    //             'other_docs.file' => 'Uploaded content must be a file.',
    //             'other_docs.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
    //             'other_docs.max' => 'File size must not exceed 2MB.'
    //         ]);

    //         try{
    //             DB::beginTransaction();

    //             $yearSuffix = date('y');
    //             $row =  DB::select("SELECT  CONCAT('INV{$yearSuffix}', LPAD(COALESCE(MAX(id) + 1, 1), 4, '0')) AS innvoation_code
    //                     FROM tbl_innovation_data")[ 0];

    //             $presentationFile = null;$fileSizeKb = null; $extension_file =null;
    //             if ($request->hasFile('presentation')) {
    //                 $file = $request->file('presentation');
    //                 $fileSize = $file->getSize();

    //                 // Convert bytes to kilobytes (optional)
    //                 $fileSizeKb = round($fileSize / 1024, 2);
    //                 $extension_file =  $file->getClientOriginalExtension();

    //                 $presentationFile = 'presentation_'.$row->innvoation_code.'_'. time() . '.' . $file->getClientOriginalExtension();
    //                 $folderPath = 'Innovation_doc/' . $row->innvoation_code;
    //                 $file->storeAs($folderPath, $presentationFile, 'custom_private');
    //             }

    //             $other_doc_file = null; $fileSizeKb_other_file =null; $extension_other_file=null;
    //             if ($request->hasFile('other_docs')) {
    //                 $file = $request->file('other_docs');
    //                 $fileSize = $file->getSize();

    //                 // Convert bytes to kilobytes (optional)
    //                 $fileSizeKb_other_file = round($fileSize / 1024, 2);
    //                 $extension_other_file =  $file->getClientOriginalExtension();

    //                 $other_doc_file = 'other_'.$row->innvoation_code.'_'. time() . '.' . $file->getClientOriginalExtension();
    //                 $folderPath = 'Innovation_doc/' . $row->innvoation_code;
    //                 $file->storeAs($folderPath, $other_doc_file, 'custom_private');
    //             }

    //             $ins_id =  DB::table('tbl_innovation_data')->insertGetId([
    //                 'innovation_code'               => $row->innvoation_code,
    //                 'innovation_title_en'           => $request->input('innovation_title_en'),
    //                 'innovation_title_hi'           => $request->input('innvoation_title_hi'),
    //                 'category_id'                   => $request->input('category_id'),

    //                 'officer_id'                    => session('officer_id'),
    //                 'role_id'                       => session('user_role_id'),
    //                 'user_level'                    => session('user_level_id'),
    //                 'district_id'                   => session('district_lgd_code'),
    //                 'department_id'                 => session('department_id'),
    //                 'circle_id'                     => session('circle_id'),
    //                 'designation'                   => session('user_designation'),

    //                 'innovation_district_id'        => $request->input('innovation_district_id'),
    //                 'innovation_department_id'      => $request->input('innovation_department_id'),
    //                 'innovation_circle_id'          => $request->input('innovation_circle_id'),

    //                 'nodal_officer_name'            => $request->input('nodal_officer_name'),
    //                 'nodal_officer_contact'         => $request->input('nodal_officer_contact'),
    //                 'nodal_officer_designation'     => $request->input('nodal_officer_designation'),

    //                 'innovation_start_date'         => $request->input('innovation_start_date'),
    //                 'innovation_end_date'           => $request->input('innovation_end_date'),
    //                 'innovation_status'             => $request->input('innovation_status'),

    //                 'problem_addressed'             => $request->input('problem_addressed'),
    //                 'existing_situation'            => $request->input('existing_situation'),
    //                 'innovation_details'            => $request->input('innovation_details'),
    //                 'legal_changes'                 => $request->input('legal_changes'),
    //                 'legal_changes_details'         => $request->input('legal_changes_details'),
    //                 'outcomes'                      => $request->input('outcomes'),
    //                 'citizen_centricity'            => $request->input('citizen_centricity'),
    //                 'financial_outlay'              => $request->input('financial_outlay'),
    //                 'cost_saving'                   => $request->input('cost_saving'),
    //                 'lesson_learnt'                 => $request->input('lesson_learnt'),
    //                 'is_replicable'                 => $request->input('is_replicable'),
    //                 'replicable_details'            => $request->input('replicable_details'),
    //                 'replication_strategy'          => $request->input('replication_strategy'),
    //                 'other_information'             => $request->input('other_information'),
    //                 'other_info_details'            => $request->input('other_info_details'),
    //                 'key_achievements'              => $request->input('key_achievements'),
    //                 'individual_case_study'         => $request->input('case_study'),
    //                 // 'is_chargenote_handed_over'     => $request->input('charge_note'),
    //                 'remarks'                       => $request->input('remark'),
    //                 'video'                         => $request->input('video_url'),
    //                 'presentation'                  => $presentationFile,
    //                 'presentation_file_size'        => $fileSizeKb,
    //                 'presentation_file_type'        => $extension_file,
    //                 'other_documents'               => $other_doc_file,
    //                 'other_documents_file_size'     => $fileSizeKb_other_file,
    //                 'other_documents_file_type'     => $extension_other_file,
    //                 'created_by'                    => session('user_id'),
    //                 'created_datetime'              => date('Y-m-d H:i:s'),
    //                 'created_ip'                    => $request->ip()
    //             ]);

    //             DB::commit();
    //             session()->flash('status','success');
    //             session()->flash('statusMsg', 'Data Saved Successfully..!!');
    //             return redirect()->back();

    //         }catch(Execption $e){
    //             DB::rollBack();
    //             session()->flash('status','danger');
    //             session()->flash('statusMsg', 'somthing went wrong please try again letter');
    //             return redirect()->back();
    //         }

    //     }
    // }

    public function save_innovation(Request $request)
    {
        if ($request->isMethod("POST")) {

            $validated = $request->validate([
                'innovation_title_en' => ['required', new NoHtml()],
                'nodal_officer_name' => ['required', new NoHtml()],
                'innovation_department_id' => ['required', 'integer'],
                'category_id' => 'required|integer',
                'presentation' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048',
                'other_docs' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048'
            ], [
                'innovation_title_en.required' => 'Innovation Title is required',
                'presentation.file' => 'Uploaded content must be a file.',
                'presentation.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
                'presentation.max' => 'File size must not exceed 2MB.',
                'other_docs.file' => 'Uploaded content must be a file.',
                'other_docs.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
                'other_docs.max' => 'File size must not exceed 2MB.'
            ]);

            try {
                DB::beginTransaction();

                // lms - insert data and get id
                $id = DB::table('tbl_innovation_data')->insertGetId([
                    'innovation_title_en'           => $request->input('innovation_title_en'),
                    'innovation_title_hi'           => $request->input('innvoation_title_hi'),
                    'category_id'                   => $request->input('category_id'),
                    'officer_id'                    => session('officer_id'),
                    'role_id'                       => session('user_role_id'),
                    'user_level'                    => session('user_level_id'),
                    'district_id'                   => session('district_lgd_code'),
                    'department_id'                 => session('department_id'),
                    'circle_id'                     => session('circle_id'),
                    'designation'                   => session('user_designation'),
                    'innovation_district_id'        => $request->input('innovation_district_id'),
                    'innovation_department_id'      => $request->input('innovation_department_id'),
                    'innovation_circle_id'          => $request->input('innovation_circle_id'),
                    'nodal_officer_name'            => $request->input('nodal_officer_name'),
                    'nodal_officer_contact'         => $request->input('nodal_officer_contact'),
                    'nodal_officer_designation'     => $request->input('nodal_officer_designation'),
                    'innovation_start_date'         => $request->input('innovation_start_date'),
                    'innovation_end_date'           => $request->input('innovation_end_date'),
                    'innovation_status'             => $request->input('innovation_status'),
                    'problem_addressed'             => $request->input('problem_addressed'),
                    'existing_situation'            => $request->input('existing_situation'),
                    'innovation_details'            => $request->input('innovation_details'),
                    'legal_changes'                 => $request->input('legal_changes'),
                    'legal_changes_details'         => $request->input('legal_changes_details'),
                    'outcomes'                      => $request->input('outcomes'),
                    'citizen_centricity'            => $request->input('citizen_centricity'),
                    'financial_outlay'              => $request->input('financial_outlay'),
                    'cost_saving'                   => $request->input('cost_saving'),
                    'lesson_learnt'                 => $request->input('lesson_learnt'),
                    'is_replicable'                  => $request->input('is_replicable'),
                    'replicable_details'            => $request->input('replicable_details'),
                    'replication_strategy'          => $request->input('replication_strategy'),
                    'other_information'             => $request->input('other_information'),
                    'other_info_details'            => $request->input('other_info_details'),
                    'key_achievements'              => $request->input('key_achievements'),
                    'individual_case_study'         => $request->input('case_study'),
                    'remarks'                       => $request->input('remark'),
                    'video'                         => $request->input('video_url'),
                    'created_by'                    => session('user_id'),
                    'created_datetime'              => now(),
                    'created_ip'                    => $request->ip()
                ]);

                // lms - generating innovation code
                $yearSuffix = date('y');
                $innovationCode = 'INV' . $yearSuffix . str_pad($id, 4, '0', STR_PAD_LEFT);

                // lms - file upload
                $presentationFile = null;
                $fileSizeKb = null;
                $extension_file = null;

                if ($request->hasFile('presentation')) {
                    $file = $request->file('presentation');
                    $fileSizeKb = round($file->getSize() / 1024, 2);
                    $extension_file = $file->getClientOriginalExtension();
                    $presentationFile = 'presentation_' . $innovationCode . '_' . time() . '.' . $extension_file;
                    $folderPath = 'Innovation_doc/' . $innovationCode;
                    $file->storeAs($folderPath, $presentationFile, 'custom_private');
                }

                $other_doc_file = null;
                $fileSizeKb_other_file = null;
                $extension_other_file = null;

                if ($request->hasFile('other_docs')) {
                    $file = $request->file('other_docs');
                    $fileSizeKb_other_file = round($file->getSize() / 1024, 2);
                    $extension_other_file = $file->getClientOriginalExtension();
                    $other_doc_file = 'other_' . $innovationCode . '_' . time() . '.' . $extension_other_file;
                    $folderPath = 'Innovation_doc/' . $innovationCode;
                    $file->storeAs($folderPath, $other_doc_file, 'custom_private');
                }

                // lms - update record with innovation_code and file details
                DB::table('tbl_innovation_data')->where('id', $id)->update([
                    'innovation_code'               => $innovationCode,
                    'presentation'                  => $presentationFile,
                    'presentation_file_size'        => $fileSizeKb,
                    'presentation_file_type'        => $extension_file,
                    'other_documents'               => $other_doc_file,
                    'other_documents_file_size'     => $fileSizeKb_other_file,
                    'other_documents_file_type'     => $extension_other_file
                ]);

                DB::commit();
                session()->flash('status', 'success');
                session()->flash('statusMsg', 'Data Saved Successfully..!!');
                return redirect()->back();

            } catch (\Exception $e) {
                DB::rollBack();
                session()->flash('status', 'danger');
                session()->flash('statusMsg', 'Something went wrong, please try again later.');
                return redirect()->back();
            }
        }
    }

    /**
     * Get designation prefix for filename
     */
    private function getDesignationPrefix($designation)
    {
        $designation = strtolower(trim($designation));

        // Common designations
        if (strpos($designation, 'minister') !== false) {
            return 'MIN';
        } elseif (strpos($designation, 'governor') !== false) {
            return 'GOV';
        } elseif (strpos($designation, 'cm') !== false || strpos($designation, 'chief minister') !== false) {
            return 'CM';
        } elseif (strpos($designation, 'secretary') !== false) {
            return 'SEC';
        } elseif (strpos($designation, 'director') !== false) {
            return 'DIR';
        } elseif (strpos($designation, 'commissioner') !== false) {
            return 'COM';
        } elseif (strpos($designation, 'deputy') !== false) {
            return 'DEP';
        } elseif (strpos($designation, 'assistant') !== false) {
            return 'AST';
        } elseif (strpos($designation, 'officer') !== false) {
            return 'OFF';
        } else {
            // For custom designations, use first 3 characters
            return strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $designation), 0, 3));
        }
    }

    public function save_old_innovation(Request $request)
    {
        if($request->method()=="POST"){

            // $validated = $request->validate([
            //     'innovation_district_id' => 'required',
            //     'innovation_title_en' => ['required', new NoHtml()],
            //     'nodal_officer_name' => ['required', new NoHtml()],
            //     'innovation_department_id' => 'required|integer',
            //     'category_id' => 'required|integer',
            //     'presentation' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048',
            //     'other_docs' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048'
            // ],[
            //     'innovation_district_id.required' => 'Select District',
            //     'innovation_title_en.required' => 'Innvoation Title is required',
            //     'nodal_officer_name.required' => '',
            //     'presentation.file' => 'Uploaded content must be a file.',
            //     'presentation.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
            //     'presentation.max' => 'File size must not exceed 2MB.',
            //     'other_docs.file' => 'Uploaded content must be a file.',
            //     'other_docs.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
            //     'other_docs.max' => 'File size must not exceed 2MB.'
            // ]);

            $validator = Validator::make($request->all(), [
            'innovation_district_id' => 'required',
            'innovation_title_en' => ['required', new NoHtml()],
            'nodal_officer_name' => ['required', new NoHtml()],
            'innovation_department_id' => 'required|integer',
            'category_id' => 'required|integer',
            'presentation' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048',
            'other_docs' => 'nullable|file|mimes:pdf,png,doc,jpg|max:2048'
        ], [
            'innovation_district_id.required' => 'Select District',
            'innovation_title_en.required' => 'Innovation Title is required',
            'nodal_officer_name.required' => 'Nodal officer name is required',
            'presentation.file' => 'Uploaded content must be a file.',
            'presentation.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
            'presentation.max' => 'File size must not exceed 2MB.',
            'other_docs.file' => 'Uploaded content must be a file.',
            'other_docs.mimes' => 'Only PDF, PNG, DOC, JPG files are allowed.',
            'other_docs.max' => 'File size must not exceed 2MB.'
        ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput(); // keeps old input data
            }

            try{
                DB::beginTransaction();
                $yearSuffix = date('y');
                $row =  DB::select("SELECT  CONCAT('INV{$yearSuffix}', LPAD(COALESCE(MAX(id) + 1, 1), 4, '0')) AS innvoation_code
                        FROM tbl_innovation_data")[ 0];

                $presentationFile = null;$fileSizeKb = null; $extension_file =null;
                if ($request->hasFile('presentation')) {
                    $file = $request->file('presentation');
                    $fileSize = $file->getSize();

                    // Convert bytes to kilobytes (optional)
                    $fileSizeKb = round($fileSize / 1024, 2);
                    $extension_file =  $file->getClientOriginalExtension();

                    $presentationFile = 'presentation_'.$row->innvoation_code.'_'. time() . '.' . $file->getClientOriginalExtension();
                    $folderPath = 'Innovation_doc/' . $row->innvoation_code;
                    $file->storeAs($folderPath, $presentationFile, 'custom_private');
                }

                $other_doc_file = null; $fileSizeKb_other_file =null; $extension_other_file=null;
                if ($request->hasFile('other_docs')) {
                    $file = $request->file('other_docs');
                    $fileSize = $file->getSize();

                    // Convert bytes to kilobytes (optional)
                    $fileSizeKb_other_file = round($fileSize / 1024, 2);
                    $extension_other_file =  $file->getClientOriginalExtension();

                    $other_doc_file = 'other_'.$row->innvoation_code.'_'. time() . '.' . $file->getClientOriginalExtension();
                    $folderPath = 'Innovation_doc/' . $row->innvoation_code;
                    $file->storeAs($folderPath, $other_doc_file, 'custom_private');
                }

                $ins_id =  DB::table('tbl_innovation_data')->insertGetId([
                    'innovation_code'               => $row->innvoation_code,
                    'innovation_title_en'           => $request->input('innovation_title_en'),
                    'innovation_title_hi'           => $request->input('innvoation_title_hi'),
                    'category_id'                   => $request->input('category_id'),

                    'officer_id'                    => $request->input('officer_id'),
                    'role_id'                       => $request->input('officer_role_id'),
                    'user_level'                    => $request->input('officer_level_id'),
                    'district_id'                   => $request->input('officer_district_id'), //lgd code
                    'department_id'                 => $request->input('officer_department_id'),
                    'circle_id'                     => $request->input('officer_circle_id'),
                    'designation'                   => $request->input('officer_designation'),

                    'innovation_district_id'        => $request->input('innovation_district_id'),
                    'innovation_department_id'      => $request->input('innovation_department_id'),
                    // 'innovation_circle_id'          => $request->input('innovation_circle_id'),

                    'nodal_officer_name'            => $request->input('nodal_officer_name'),
                    'nodal_officer_contact'         => $request->input('nodal_officer_contact'),
                    'nodal_officer_designation'     => $request->input('nodal_officer_designation'),

                    'innovation_start_date'         => $request->input('innovation_start_date'),
                    'innovation_end_date'           => $request->input('innovation_end_date'),
                    'innovation_status'             => $request->input('innovation_status'),

                    'problem_addressed'             => $request->input('problem_addressed'),
                    'existing_situation'            => $request->input('existing_situation'),
                    'innovation_details'            => $request->input('innovation_details'),
                    'legal_changes'                 => $request->input('legal_changes'),
                    'legal_changes_details'         => $request->input('legal_changes_details'),
                    'outcomes'                      => $request->input('outcomes'),
                    'citizen_centricity'            => $request->input('citizen_centricity'),
                    'financial_outlay'              => $request->input('financial_outlay'),
                    'cost_saving'                   => $request->input('cost_saving'),
                    'lesson_learnt'                 => $request->input('lesson_learnt'),
                    'is_replicable'                 => $request->input('is_replicable'),
                    'replicable_details'            => $request->input('replicable_details'),
                    'replication_strategy'          => $request->input('replication_strategy'),
                    'other_information'             => $request->input('other_information'),
                    'other_info_details'            => $request->input('other_info_details'),
                    'key_achievements'              => $request->input('key_achievements'),
                    'individual_case_study'         => $request->input('case_study'),
                    'is_chargenote_handed_over'     => $request->input('charge_note'),
                    'remarks'                       => $request->input('remark'),
                    'video'                         => $request->input('video_url'),
                    'presentation'                  => $presentationFile,
                    'presentation_file_size'        => $fileSizeKb,
                    'presentation_file_type'        => $extension_file,
                    'other_documents'               => $other_doc_file,
                    'other_documents_file_size'     => $fileSizeKb_other_file,
                    'other_documents_file_type'     => $extension_other_file,
                    'created_by'                    => session('user_id'),
                    'created_datetime'              => date('Y-m-d H:i:s'),
                    'created_ip'                    => $request->ip(),
                    'is_old_entry'                  => 'Y',
                ]);

                DB::commit();
                session()->flash('status','success');
                session()->flash('statusMsg', 'Data Saved Successfully..!!');
                return redirect()->back();

            }catch(Execption $e){
                DB::rollBack();
                session()->flash('status','danger');
                session()->flash('statusMsg', 'somthing went wrong please try again letter');
                return redirect()->back();
            }

        }
    }

    public function innovationList()
    {
        if(session('user_level_id')>3) // for circle, district and dept
        {
            $user_id = session('user_id');
            $condition = " WHERE TID.created_by = '$user_id'";
        }
        else //for state,cm and admin
        {
            $condition = "";
        }
        $list = DB::select("SELECT
                TID.id, TID.innovation_code, TID.innovation_title_en, TID.video, TID.is_old_entry,
                TID.presentation, TID.presentation_file_size, TID.other_documents, TID.other_documents_file_size,
                MD.district_name_en,
                DEPT.department_name_en,
                MC.circle_name_en
            FROM
                tbl_innovation_data TID
            LEFT JOIN master_district MD ON TID.innovation_district_id = MD.district_lgd_code
            LEFT JOIN master_circle MC ON TID.innovation_circle_id = MC.circle_id
            LEFT JOIN master_department DEPT ON TID.innovation_department_id = DEPT.department_id".$condition);

        $master_layout = session('user_level_id')>3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout' ;

        return view('admin.innovation-list', [
            'rsInnovationList' => $list,
            'layout' => $master_layout,
        ]);
    }

    public function getInnovationDetails(Request $request)
    {
        // if(session('user_level_id')>3) // for circle, district and dept
        // {
        //     $innovationData = DB::table('tbl_innovation_data as TID')
        //     ->leftJoin('master_department as MDEPT', 'TID.innovation_department_id', '=', 'MDEPT.department_id')
        //     ->leftJoin('master_district as MD', 'TID.innovation_district_id', '=', 'MD.district_lgd_code')
        //     ->select('TID.*', 'MDEPT.department_name_en', 'MD.district_name_en')
        //     ->where('TID.id',$request->input('innovation_id'))
        //     ->where('TID.created_by', session('user_id'))
        //     ->get()
        //     ->first();
        // }
        // else //for state,cm and admin
        // {
            $innovationData = DB::table('tbl_innovation_data as TID')
            ->leftJoin('master_department as MDEPT', 'TID.innovation_department_id', '=', 'MDEPT.department_id')
            ->leftJoin('master_district as MD', 'TID.innovation_district_id', '=', 'MD.district_lgd_code')
            ->leftJoin('master_circle as MC', 'TID.innovation_circle_id', '=', 'MC.circle_id')
            ->select('TID.*', 'MDEPT.department_name_en', 'MD.district_name_en', 'MC.circle_name_en')
            ->where('TID.id',$request->input('innovation_id'))->get()->first();
        // }


        return response()->json(['status'=>'success','innovationData' =>  $innovationData]);
    }

    public function report()
    {
        $data =
        '[
            {
                "Innovation_Title": "लखपति दीदी उद्दमिता विकास से ग्रामीण महिलाओं का आर्थिक स्वाबलंबन",
                "Nodal_Officer_for_Innovation": "CEO Zila Panchayat",
                "Nodal_Dept_of_Innovation": "पंचायत एवं ग्रामीण विकास विभाग जिला पंचायत कोरिया छ. ग.",
                "Category": "NA",
                "Problem_Addressed": "जिले के ग्रामीण क्षेत्रों में निवासरत ग्रामीण महिलाओं के पास आजीवका के साधन न होने के कारण उनका सामाजिक और आर्थिक विकास नहीं हो पा रहा था | जबकि महिलाएं समाज विकास कि अहम् कड़ी है, जिंके विकास के बिना एक विकसित समाज कि कल्पना नहीं कि जा सकती है |",
                "Existing_situation_before_the_innovation": "जिले में लगभग 33529 महिलाये है, जिनके पास घर कि खेती बाड़ी और गृह कार्य के आलावा अन्य कोई भी काम नहीं था | जिससे सामान्य रूप से महिलाये अपनी आर्थिक जरूरतों के लिए पुरुषों पर ही आधारित  रहती थी | और समाज कि मुख्य धरा से अलग रहती थी |",
                "Innovation_Detail": "कोरिया जिले में दीन-दयाल अन्त्योदय योजना राष्ट्रीय ग्रामीण आजिविका मिशन बिहान योजना अंतर्गत महिला स्व-सहायता समूहों को विभिन्न आजीविका गतिविधियों से जोड़ कर उनको  आर्थिक रूप से शसक्त बनाया गया है | जिससे समाज में महिलाओं का सम्मान तो बढ़ा ही है साथ ही एक नयी पहचान मिली है जिसे लखपति दीदी कहते है |\nलखपति दीदी से तात्पर्य है कि महिला कि आय वार्षिक 1 लाख रूपये या उससे अधिक हो एवं महिला के द्वारा की जा रही आजीविका गतिविधि समाज के लिए प्रेरणा बने जिससे और भी महिलाएं प्रेरित होकर आगे आये और अपना जीवन सवाँरे | कोरिया जिले में मुख्यमंत्री जी के प्रयासों को साकार रूप देने के लिए भरसक प्रयास किये जा रहे है | महिला स्व-सहायता समूहों के संस्थागत विकास के साथ उनको बैंक से अधिक ऋण दिलवाना, आजीविका मूलक प्रसिक्षण करवाना, और नए-नए आजीविका संसाधनों  से जोड़ने का कार्य जारी है | गत एक वर्ष में कुल 1760 समूहों का बैंक लिंकेज कर 43 करोड़ से अधिक की लोन राशि समूहों को बैंक द्वारा प्रदाय प्रदाय कि गयी है, जिससे अब तक 5970 महिलाओं को सीधे रोजगार से जोड़कर लखपति दीदी कि श्रेणी में लाया गया है | समूह कि महिलाये जिले में बढचढ कर उद्दमिता को प्रदर्शित कर रही है, उदाहरण स्वरुप कोरिया मिल्लेट्स कैफ़े सञ्चालन, बाज़ार सञ्चालन, प्रोसेसिंग सेण्टर का सञ्चालन, टेराकोटा उत्पाद निर्माण, मशाला उत्पादन, सुगन्धित चावल प्रोसेसिंग आदि कई गतिविधियों का क्रियान्वयन सफलता पूर्वक किया जा रहा है |",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "Yes",
                "Details": "दीन-दयाल अन्त्योदय योजना राष्ट्रीय ग्रामीण आजिविका मिशन बिहान योजना का मुख्य उद्देश्य है कि महिलाओं का संस्थागत विकास् करके उन्हें वित्तीय सहायता प्रदाय कर आजीविका से जोड़ना है | आजीविका से जोड़ने हेतु योजना के अन्दर ही विभिन्न मदों से ऋण सुविधा प्रदाय कि जाती है जिसमे चक्रीय निधि RF , सामुदायिक निवेश निधि CIF, बैंक लोन, Start-up Village entrepreneurship (SVEP), मुद्रा लोन आदि है | साथ ही आजीविका मूलक प्रसिक्षण जैसे मशरूम उत्पादन, मशाला आचार, बड़ी पापड, ब्यूटी पार्लर, बकरी पालन , मुर्गी पालन आदि प्रदाय किये जाते है जिससे महिलाये कौशल में दक्ष होकर आजीविका गतिविधियाँ कर रही है |",
                "Outcomes": "कोरिया जिले में गत एक वर्ष में  387 समूहों को 2 करोड़ 32 लाख से अधिक राशि सामुदायिक निवेश निधि के रूप में लोन एवं SVEP योजना से 1159 समूह सदस्यों को 60 लाख से अधिक राशि का ऋण प्रदाय किया गया है | इसके आलावा बैंकों से 1797 समूहों को 43 करोड़ से अधिक कि राशि का लोन प्रदाय किया गया है जिससे महिलाये विभिन्न प्रकार कि आजीविका गतिविधयां कर रही है | बैंक से लोन कि प्रक्रिया को आसन बनाने के लिए जिला प्रशासन कि मदद से जिला स्तरीय मेगा बैंक लिंकेज कैंप को भी आयोजित किया गया जिसमे शासन के सभी योजनाओं अंतर्गत वित्तीय सहायता परदान की गयी |",
                "Citizen_Centricity": "समूह कि महिलाएं आगे आ कर अपनी आर्थिक स्थिति को मजबूत बन सके इसके लिए उनका कौशल प्रसिक्षण होना अनिवार्य है इसी तर्ज पर इस वर्ष विभिन्न प्रकार के आजीविका मूलक प्रसिक्षण का आयोजन किया गया | कुल 200 से अधिक महिलाओं को विभिन्न क्षेत्रों जैसे बकरी पालन , मुर्गी पालन, मशरूम उत्पादन, सिलाई मशीन , वित्तीय साक्षरता , कृषि उद्दमी आदि प्रसिक्षण RSETI, KVK, और लाइवलीहुड कॉलेज के माध्यम से करवाए गए है",
                "Financial_outlay": 7820,
                "Cost_Saving_from_the_project": 4856,
                "Lesson_Learnt": "महिला स्व-सहायता समूह कि महिलाओं के सर्वांगीण विकास करने में सक्षम है | योजना में ज्यादा से ज्यादा आर्थिक सहायता प्रदान की जा रही है, परिणाम स्वरूप महिलाये अब लखपति दीदी के नाम से समाज में जानी जा रही है | और उनका मान सम्मान बढ़ता जा रहा है",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "उक्त कार्य को देश के सभी ग्रामीण क्षेत्रों में किया जाना चाहिए जिससे महिलाओं का आर्थिक विकास हो सके",
                "Replication_Strategy_for_state": "आजीविका से जोड़ने हेतु योजना के अन्दर ही विभिन्न मदों से ऋण सुविधा प्रदाय कि जाती है जिसमे चक्रीय निधि RF , सामुदायिक निवेश निधि CIF, बैंक लोन, Start-up Village entrepreneurship (SVEP), मुद्रा लोन आदि है | साथ ही आजीविका मूलक प्रसिक्षण जैसे मशरूम उत्पादन, मशाला आचार, बड़ी पापड, ब्यूटी पार्लर, बकरी पालन , मुर्गी पालन आदि प्रदाय किये जाते है जिससे महिलाये कौशल में दक्ष होकर आजीविका गतिविधियाँ कर सकती है",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": ".",
                "Individual_case_study": "जिले में बिहान योजना से वर्तमान 1 वर्ष में आजीविका के क्षेत्र में बहुत ही सफल कार्य किये गए है | प्रमुख कार्यों में समूह कि महिलाओं द्वारा कोरिया मिलेट्स कैफ़े का सञ्चालन सफलता की नयी उचाईयों को छू रहा है | कैफ़े में काम करने वाली सभी 37 दीदियाँ लखपति कि श्रेणी में आ चुकी है | कैफ़े कि प्रमुख संचालनकर्ता हीना खान केंद्र स्तर पर माननीय प्रधानमंत्री जी से भेट कर अपना अनुभव साझा कर चुकी है | वर्तमान में कैफ़े के द्वारा 1 करोड़ 20 लाख से अधिक का ब्योसाय किया जा चूका है, जिसमे 30 लाख से अधिक का लाभ महिलाओं द्वारा गत एक वर्ष में अर्जित किया गया है | इसके आलावा बिहान दीदियों द्वारा विभिन्न प्रकार की आजीविका गतिविधियों का सञ्चालन किये जा रहा है जिसमे माशाला, आचार, बड़ी,पापड, चावल, दाल, टेराकोटा, सब्जी उत्पादन आदि कार्य किये जा रहे है",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Balod",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Sampark",
                "Nodal_Officer_for_Innovation": "Abhishek Gupta (Additional collector )",
                "Nodal_Dept_of_Innovation": "Department of Administrative Reforms and Public Grievances",
                "Category": "NA",
                "Problem_Addressed": "When many common people and citizens in the district used to come to the district office with their problems, their problems were being resolved through Jandarshan. Many rural people in the district used to come to the district office from far and wide with their problems, which used to cost the villagers time as well as money. With a view to providing convenience to the villagers/citizens, a platform was considered, in which the villagers and citizens could make their demands / problems from their panchayat/their village known to the district administration and departments and their problem could be resolved immediately. In this sequence, the Sampark Kendra was started in District Balodabazar from 08 August 2024.",
                "Existing_situation_before_the_innovation": "1. Villagers come to the district office themselves. 2. Application for the problem had to be submitted physically.3.  After resolving the problem, information was sent through letter. The whole process took 15-20 days. 4. Villagers had to spend money in travelling.",
                "Innovation_Detail": "01.Under the Sampark in the district, a Sampark Kendra was established in the District Collectors Office.\n\n2. The Sampark Kendra number 92018-99925 was issued, where any citizen can contact from 10.00 am to 5.30 pm.\n\n3. In the Sampark Kendra, 10 Gram Panchayats are contacted daily, in which the citizens of the village tell their problems/other issues.\n\n4. All the problems that we receive through phone or from the Sampark Kendra are being resolved within 48 hours. Till date, out of 985 problems, 872 problems have been resolved by the district through the Sampark Kendra.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "01. Villagers do not have to come in person.\n\n2. Villagers/citizens tell their problems through phone/ through the Sampark Kendra.\n\n3. Problems are resolved within 48 hours and information is provided directly to the concerned.\n\n4. Villagers/citizens from the entire village connect to their Sampark Kendra through phone. Hence, they do not have to bear any expenses in travelling.\n\n5. All the departments of the district are assigned a roster for communication in the Sampark Kendra. The Sampark Kendra asks the villagers for communication in 2 time every day. They provide information about the departmental schemes. This helps the villagers to know about the irregularities in the government schemes.\n\n6. Information regarding the approval of new housing of the district during communication in the Sampark Kendra.\n\n7. Taking a review of the departmental schemes.\n\n8. Resolving issues by discussing with people at the ground level. A kind of “social audit” has become possible.\n\nIn this way, the problems of the villagers/citizens are being resolved while staying at home/village. This is an effective method because the officers of the district administration are directly listening to the problems and communicating with them and also informing the villagers about the solutions through contact, which has increased the sense of trust in the government administration among the villagers.",
                "Citizen_Centricity": "A telephone number has been made available in the district for the complaints and demands of the general public, and to connect with the general public on all working days, 10-10 Gram Panchayats are connected through video conferencing, due to which citizens are taking advantage of the facility and taking advantage of the schemes of the administration and other departments.\n\n All the problems that we receive through phone or from the Sampark Kendra are being resolved within 48 hours. Till date, out of 985 problems, 872 problems have been resolved by the district through the Sampark Kendra.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Centralized grievance redressal system improved communication between the public and administration.\n\nEffective use of technology can enhance administrative efficiency and transparency.\n\nCoordination among multiple departments leads to better decision-making and faster issue resolution.\n\nRegular monitoring and review ensure timely grievance resolution.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "This model can be implemented in other districts as it is cost-effective and resource-efficient.\n\nThe state government should maximize the use of existing resources, reducing the need for additional manpower costs.\n\nA technology-driven approach should be adopted to shift the grievance redressal process to a digital platform.\n\nA state-level monitoring cell should be established to oversee the implementation and impact of Sampark Kendra across all districts.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "1. Quick resolution of problems\n2. Saving of time\n3. Saving of money\n4. Direct contact with officials\n5. Information about government schemes and their review\n6. Information about approval of new housing for the district during communication at the Sampark Kendra.\n7. Taking review of the schemes of the department.\n8. Resolving issues by discussing with people at the grassroots level. A kind of “social audit” has become possible.\n9. Monitoring of departmental schemes at the ground level",
                "Individual_case_study": "1. 45 year old Mrs. Mongra Sahu, resident of village Odan who was missing for four years, has been brought back safely from Rajasthan through Sampark Kendra. On 17th September, through Sampark Kendra established in the district, people of Apna Ghar Ashram Bharatpur gave information about the woman to Sampark Kendra District BalodabazarBhatapara. As soon as Sampark Kendra got the information, under the direction of Collector Balodabazar, district officials did trekking and contacted the woman and arrangements were made to bring her back safely and after coming back after 4 years, the woman expressed her gratitude to the district administration.\n\n2. In Maharashtras Beed district, 27 laborers, including women and children, who were victims of human trafficking, were rescued within 4 days and sent back to their homes. Additionally, 3 children and 11 bonded laborers were repatriated from Karnataka.\n3.  Resolution of Paddy Bonus Amount Dispute in Bank Account\nGram Panchayat: Borsi, Residents: Shri Tilakram Verma and Shri Ramprasad Verma In December 2023, the government credited the paddy bonus amount for the years 2014-15 and 2015-16 into the bank account of Shri Tilakram Verma. However, his younger brother, Shri Ramprasad Verma, was not receiving his rightful share of the amount. As soon as the matter was reported to the Sampark Kendra, the administration intervened and mediated between the two brothers. With coordination from other departments, a resolution was reached, and ₹70,000 was provided to the younger brother. Satisfied with the resolution, Shri Ramprasad Verma expressed his gratitude to the administration.\n\n4.  Resolution of Farmers Issues at Paddy Procurement Centers\nAddressing Farmers Concerns at Paddy Procurement Centers\nDuring the paddy procurement process in the district, several farmers reported their grievances. Through the Sampark Kendra, direct communication was established with 166 paddy procurement centers.\nThe Collector and relevant department officials personally interacted with farmers to ensure prompt resolution of their issues. Based on real-time reporting, problems related to procurement centers were resolved immediately. Similarly, grievances related to the Pradhan Mantri Awas Yojana (PMAY) and the Mahtari Vandan Yojana were also addressed through organized discussions.\n\n5. Participation and Real-Time Reporting in Three-Tier Panchayat Elections\nSmooth Monitoring and Transparency in Panchayat Elections\nThe Sampark Kendra played an administrative role during the three-tier Panchayat elections by ensuring real-time reporting. Information received from various Gram Panchayats during the election process was analyzed, and immediate action was taken. The Sampark Kendra effectively monitored the smooth functioning of polling stations, security arrangements, and other administrative matters.\n\n6. \t Coordination with Committees and VLEs in Farmer Registration\nDigital and Administrative Support for Agricultural Interests\nThe Sampark Kendra coordinated with committees and Village Level Entrepreneurs (VLEs) to make the farmer registration process more seamless and transparent. A strong communication system was established to resolve issues faced by farmers during registration. With the support of VLEs and committees, the digital registration process for farmers was simplified.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Baloda Bazar",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "Augmented Take-Home Ration (A-THR) for children with SAM by District Administration of Mohla-Manpur- Ambagadh Chowki (MMAC)",
                "Nodal_Officer_for_Innovation": "Chandra Shekhar Mishra, District Women and Child Development Officer",
                "Nodal_Dept_of_Innovation": "Women and Child Development Department",
                "Category": "NA",
                "Problem_Addressed": "Healthy nutrition is pivotal to childrens survival, growth, development, learning, and participation in society. Malnutrition threatens childrens futures, with nutrition-related factors contributing to about 69% of deaths in children under five in India (Lancet, 2017). Stunting, wasting, and underweight are key indicators of malnutrition. Stunting (low height for age) results from chronic malnutrition, while wasting (low weight for height) indicates recent rapid weight loss. Wasted children have compromised immunity, developmental delays, and a higher risk of mortality. Stunting is irreversible, leading to lifelong economic and productivity losses.\nAccording to NFHS-5 (2019-21), 19.3% of Indian children under five are wasted, with 7.7% severely wasted. In Chhattisgarh, a Scheduled V state, 18.9% of children are wasted, and 7.5% are severely affected. Some of the worst-hit districts coincide with socio-economic and governance challenges, especially in Left Wing Extremist (LWE) areas, where welfare schemes underperform.\nDespite progress in tackling malnutrition, undernutrition remains high among children under five. Stunting has reduced from 37.6% to 34.6%, and underweight cases have dropped from 37.7% to 31.3%. However, wasting persists at 18.9%, with 7.5% of children severely wasted, affecting approximately 3,96,000 children, including 1,57,000 with severe wasting.\nSituation in MMAC \nMMAC was originally part of Rajnandgaon district which was carved out into a new district in Sept 2022. \nAs per September 2023 Poshan Tracker data, with the measuring efficiency of 99.58%, only 264 (1.2%) children were identified with severe acute malnutrition (SAM) and 1425 (6.49%) were identified with moderate acute malnutrition (MAM). While September 2024 POSHAN Tracker data showed minimal decline in prevalence of SAM with 217 (1%) and increase in MAM prevalence to 1851 (8.55%)",
                "Existing_situation_before_the_innovation": "Before the innovation of ATHR and the synergetic implementation with other partners  (UNICEF, ABIS Group -CSR, and AIIMS Raipur) of the District Administration, MMAC, the Department of Women and Child Development provided a 1200-gram Take-Home Ration (THR) packet for malnourished children covering children with SAM. However, the recovery rate was slower and poorer. \nNutrient Profile of THR \n100 gm of regular THR provides 12.75 proteins and 410 calories per 100 gm.\nWhile the appetite of children with malnutrition is already compromised, they need to consume a larger quantity of  regular THR to bridge the calorie and nutrient gap.\n\n \nThe District Administration was swift to realise that the “one size fits all” strategy of THR is insufficient in mitigating the high burden of SAM in the district and swiftly planned a strategic pilot project to address the issue. \nThe high prevalence of malnutrition (SAM and MAM) prompted the district administration to design a strategic coercion of pilot projects which potentially provides evidence-based corrective action for mitigation and alleviation of malnutrition (particularly SAM) among children. Thus, through subsequent brainstorming with the Department of Women and Child Development and the Department of Health and Family Welfare along with technical assistance from UNICEF Chhattisgarh, the innovative idea of Augmented Take Home Ration (ATHR) was conceived.\nFurthermore, for implementation of the pilot project, ABIS Group extended its support under its CSR initiatives. The ATHR was designed and developed by UNICEF Chhattisgarh and wetted by National Institute of Nutrition (NIN), Hyderabad in subsequent months in the initial days. As knowledge partner, AIIMS Raipur was on board which played a crucial role in understanding the palate of children and prevalent food forms in  this region and further developing and diversifying food products from basic powder form. \nThe project was launched on October 4, 2024. A bilateral agreement was signed between ABIS group and District Administration of MMAC with UNICEF as technical partner for implementation of Poth Laikha Pehel as initially known in Rajnandgaon since MMAC was earlier part of Rajnandgaon and was bifurcated on 22nd September 2022. Further, as part of CSR strategy, ABIS Group distributed approx. 800 digital weighing machines across MMAC for the project which aided in effective weight gain monitoring for the project.",
                "Innovation_Detail": "Augmented Take Home Ration\nComposition, Calorie, Protein and Dosage\nComposition \nThe core of the project is Augmented Take Home Ration (ATHR) which was conceptualised and curated for household based treatment of SAM children. The Take Home Ration (THR) which is a supplementary Nutrient recommendation by the Central government is administered across the country in various forms based on locally available food sources, was used as a standard for comparison for developing better and effective ATHR. \nThe components of the product were drawn from the study of prevailing food ingredients, keeping in mind the cost effective nature of the product. The underlying rationale were:\n-\tEasily available and procured \n-\tPalatable to children \n-\tEasily digestible \n-\tContains nutrients and calories as per the MWCD guidance in protocols for management of children with malnutrition and National Food Security Act Schedule II.\n-\tEasily scalable \n-\tEasy consumption mechanism as the product was to be administered to children with SAM condition or otherwise\nHowever, on the technical lines major criteria were: \n-\tHigh nutrient density\n-\tMajor priority to be given to protein and calorie gain\nCalorie, Protein and Nutrient Profile \n\nThe main highlights of the product are : \n-\tProvides 456 calories and 16.7 gm protein per 100 gm of serving.\n-\tContains milk powder for quality proteins with high Protein digestibility - corrected amino acid score (PDCAAS) \n-\tCan be easily diversified into palatable products like laddu, kheer, halwa, chikki, paige, dalia, roti, shakkar-para etc.\n-\tCan be easily consumed in its raw form which corresponds to the highest amount of calories and nutrient  gain against its transformed form viz roti, laddu, paige, kheer etc.\n \nATHR’s ability to be moulded into various dishes provide an experimental edge to mothers in the rural-tribals parts of our project areas. \n  \n   \nGuidelines for consumption\nThe product is specifically developed to cater to the nutrient requirements of SAM children.\nProduct specifications \nThe ATHR packets are available in majorly 2 versions based on quantity.\n1.\tFor 6 months to 1 Year : 600 gms ; consumption is 100 gms per day. Hence, lasts for a week\n2.\tFor 1 Year to 3 Years : 1000 gms ; consumption is 150 gms to 175 gms per day. Hence lasts for a week. \n3.\tFor 3 - 5 years : attending AWC and Receiving Hot cooked meal ( THR 600gms; consumption 100-150 gms per day)\n4.\tFor 3-5 years ( not attending AWC) :  1000 gms ; consumption is 150 gms to 175 gms per day. Hence lasts for a week. \nFinancial Details \nCost of Augmented THR: To provide better quality proteins with PDCAAS of more than 0.8 by as per MWCD guidelines, addition of milk powder to the recipe was essential. This resulted in an increase in per day per child cost as under.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "As per the data analysis of the October enrollments, the following are the concluding remarks :\n●\tThe product has shown weight management in a short period of 16 weeks among children with SAM. Children with SAM have shown to gain 1.92 gm/ Kg/ day in the initial week to 1.24 gm/Kg/day by 16 weeks to steadily follow the natural growth curve as per WHO Growth Standards.\n●\tAmong a total of 271 enrolled children with SAM, 147 recovered from SAM to MAM while 113 recovered from SAM to normalcy and around 23% showed a slow weight gain due to growth faltering influenced by factors such as parental negligence in compliance to feeding frequency, feeding proportion and feed type. Other confounding reasons were clinical lapse due to NRC treatment, disease burden and sanitation issues.\n●\tDue to diverse monitoring and counselling techniques, the compliance to ATHR was ensured and awareness regarding diet diversity of children among parents and wards was enhanced.\n●\tThe product provides 17 grams of protein covering 56% of daily requirements and 22 grams of fats derived from milk which covers 54% of daily requirements per 100 grams of ATHR for children between 2-5 years of age. This helps in mitigation of rapid wasting among children.\nConclusion \n●\tAs weeks progressed, the weight gain among children with SAM (per kg per day) who were administered ATHR is better compared to regular THR. \n●\tOne needs to study the sustenance of the weight gain among the children for a longer period (say 6 months) to conclusively derive an understanding of sustainable weight gain, sustainable muscle mass retention and effective mitigation of weight loss.  \n●\tThe assessment has provided scalable results and a framework for effective mitigation of Children with SAM in Chhattisgarh. Although, there is a cost difference as compared to regular THR administration as per the guidelines but the results shown by the pilot project in short duration of time makes a strong case for adoption and further scale up across Chhattisgarh which otherwise has been recording a consistently slow recovery in malnutrition statistics compared to other states across the nation. \n●\tThe ATHR pilot project of MMAC District Administration has successfully presented a convergence practice wherein the efforts, priorities and aims of District Administration is shouldered by CSR interventions. This provides a best case scenario of CSR collaboration with District Administration. \n●\tThe innovation of ATHR has proved in a short span of time that innovative nutrition products and strategies are needed for addressing various prevalent nutritional issues across the country.",
                "Citizen_Centricity": "Citizen Centricity in the Augmented Take-Home Ration (A-THR) Initiative\nCitizen centricity is at the heart of the Augmented Take-Home Ration (A-THR) initiative implemented by the District Administration of Mohla-Manpur-Ambagadh Chowki (MMAC). The project, designed to address severe acute malnutrition (SAM) among children, embodies a participatory and need-based approach to governance, ensuring that solutions are tailored to the specific requirements of vulnerable communities.\nUnderstanding the Needs of the Citizens:\nThe inception of A-THR stemmed from the realization that the conventional Take-Home Ration (THR) was insufficient in addressing the high burden of malnutrition in MMAC. The administration, in collaboration with key stakeholders such as the Department of Women and Child Development, UNICEF Chhattisgarh, AIIMS Raipur, and ABIS Group (under CSR initiatives), undertook a comprehensive assessment of the nutritional needs of children with SAM. This initiative directly responded to the needs of the community by developing a product that was palatable, nutrient-dense, and scalable for effective household-based treatment.\nParticipatory Approach and Community Engagement:\nA critical element of citizen centricity in A-THR is its participatory approach. The formulation of the A-THR was influenced by local dietary preferences, ensuring higher acceptance and adherence among families. Mothers and caregivers were engaged in understanding how the product could be diversified into culturally accepted food forms like laddus, halwa, and kheer. Furthermore, ABIS Group s provision of 800 digital weighing machines facilitated community-driven monitoring of children’s weight gain, empowering caregivers to actively track progress.\nImpact-Oriented Implementation:\nThe implementation of A-THR prioritizes efficiency and effectiveness in service delivery. The initiative was designed with clear guidelines for consumption across different age groups, ensuring tailored nutritional interventions. The results of the pilot phase demonstrated a significant increase in recovery rates—77.5% of children with SAM recovered within 16 weeks under A-THR compared to 56.7% under regular THR. This outcome underscores the citizen-centric nature of the program, as it directly improves health outcomes for the most vulnerable children in MMAC.\nTransparent Monitoring and Accountability:\nTo maintain transparency and accountability, the project employs robust monitoring mechanisms. The POSHAN Tracker data provides real-time insights into the nutritional status of enrolled children, allowing for timely interventions. Additionally, continuous assessments and evaluations ensure that the initiative remains aligned with its objectives and adapts to emerging challenges.\nSustainability and Scalability\nCitizen-centric governance is incomplete without sustainability. The A-THR model is designed for scalability across other districts with similar nutritional challenges. The collaboration between government agencies and corporate entities through CSR initiatives provides a blueprint for public-private partnerships in addressing malnutrition. By demonstrating the efficacy of A-THR in MMAC, the initiative lays the groundwork for broader policy adoption and replication across Chhattisgarh and beyond.\nConclusion\nThe A-THR initiative exemplifies citizen centricity by addressing the specific needs of malnourished children, involving the community in its design and implementation, and ensuring measurable, impactful results. By leveraging local resources, partnerships, and evidence-based interventions, the District Administration of MMAC has set a precedent for citizen-focused nutrition programs that can transform lives and foster sustainable development.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Lessons Learnt from the Augmented Take-Home Ration (A-THR) Pilot Project\n1.\tTargeted Nutritional Interventions Yield Better Outcomes\nThe pilot project demonstrated that a tailored approach to addressing Severe Acute Malnutrition (SAM) is more effective than a generalized nutritional strategy. The augmented nutritional profile of ATHR led to significantly improved recovery rates compared to regular THR.\n2.\tHigh Nutrient Density is Crucial for Recovery\nThe ATHR formulation, enriched with milk powder and high-quality proteins, provided better calorie and protein intake per serving. This contributed to an accelerated weight gain and better overall recovery in children with SAM.\n3.\tPalatability and Acceptability are Key Factors\nThe ability of ATHR to be transformed into multiple locally accepted food forms (laddu, kheer, roti, etc.) increased compliance and consumption rates among children. This highlights the importance of culturally and regionally appropriate food innovations.\n4.\tCommunity Awareness and Parental Involvement Influence Compliance\nDespite the improved nutritional composition of ATHR, compliance challenges were observed due to parental negligence in feeding frequency, portion sizes, and diet diversity. Enhanced awareness campaigns and counseling efforts are necessary to improve adherence to feeding recommendations.\n5.\tMonitoring and Evaluation are Essential for Success\nThe introduction of digital weighing scales for continuous weight monitoring enabled better tracking of child growth and timely interventions. Real-time monitoring systems improve program efficacy by identifying cases that require additional support.\n6.\tPublic-Private Partnerships Enhance Program Feasibility\nCollaboration with UNICEF, ABIS Group (CSR partner), and AIIMS Raipur played a crucial role in conceptualizing, funding, and refining ATHR. This underscores the importance of multi-sectoral partnerships in addressing complex public health challenges.\n7.\tShort-Term Improvements Require Long-Term Sustainability Plans\nWhile the pilot project showed a higher recovery rate (77.5% vs. 56.7% for regular THR), further studies are needed to assess the long-term sustainability of weight gain and health improvements. A follow-up mechanism is necessary to ensure sustained nutritional benefits.\n8.\tCost Considerations Must Be Addressed for Scale-Up\nThe higher cost per child for ATHR compared to regular THR poses a financial challenge for wider implementation. Strategies for cost optimization, subsidy support, or phased scaling up should be explored to ensure affordability and sustainability.\n9.\tIntegrated Governance and Coordination Improve Implementation\nThe convergence of the District Administration, the Department of Women and Child Development, and the Department of Health and Family Welfare facilitated smooth implementation. Strong governance structures and coordination mechanisms are vital for program success.\n10.\tInnovative Nutrition Strategies are Necessary to Combat Malnutrition\nThe ATHR initiative demonstrated that standard nutrition programs may not be sufficient for addressing high-burden malnutrition. Developing and implementing innovative, evidence-based nutritional interventions can drive better health outcomes at scale.\nConclusion\nThe A-THR pilot project in MMAC has provided crucial insights into the effectiveness of specialized nutritional interventions for SAM. While the results are promising, further research, long-term monitoring, and financial planning are necessary for scaling up the initiative across Chhattisgarh and other high-burden regions.",
                "Replicable": "No",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "Replication Strategy for Scaling Augmented Take-Home Ration (ATHR) Across the State\n1. Strategic Planning and Policy Integration\n1.1 Government Endorsement and Policy Adoption\n•\tSeek formal approval from the state government to integrate ATHR into existing nutrition programs.\n•\tAlign ATHR with state nutrition policies and guidelines issued by the Ministry of Women and Child Development (MWCD) and National Nutrition Mission.\n•\tDevelop Standard Operating Procedures (SOPs) to guide district-level implementation.\n1.2 Budget Allocation and Funding Strategy\n•\tAllocate dedicated funds within the Integrated Child Development Services (ICDS) and Poshan Abhiyaan.\n•\tEngage with CSR initiatives and donor agencies to co-fund the project.\n•\tExplore Public-Private Partnerships (PPP) for sustainable financing and operational support.\n2. Phased Rollout and District Selection\n2.1 Pilot Expansion in High-Burden Districts\n•\tIdentify districts with the highest prevalence of Severe Acute Malnutrition (SAM) and Moderate Acute Malnutrition (MAM) based on NFHS-5 and Poshan Tracker data.\n•\tImplement the program in a phased manner, prioritizing Left Wing Extremism (LWE)-affected areas and Scheduled Tribe (ST) dominant regions.\n2.2 Gradual Scale-Up Approach\n•\tPhase 1 (First 6 Months): Expand to five high-burden districts based on learnings from MMAC.\n•\tPhase 2 (Next 6-12 Months): Cover an additional 10 districts while refining operational mechanisms.\n•\tPhase 3 (12-24 Months): Statewide expansion with real-time monitoring and impact evaluation.\n3. Product Standardization and Supply Chain Management\n3.1 Product Optimization and Scalability\n•\tEnsure the ATHR formulation is standardized based on National Institute of Nutrition (NIN) guidelines.\n•\tAdapt locally available and cost-effective food ingredients to maintain affordability.\n•\tConduct periodic evaluations for possible improvements in nutritional efficacy and taste acceptability.\n3.2 Strengthening Procurement and Distribution Networks\n•\tCollaborate with local Self-Help Groups (SHGs), Farmer Producer Organizations (FPOs), and private manufacturers to ensure a steady supply.\n•\tEstablish decentralized production units in each district to reduce logistics costs.\n•\tStrengthen storage and distribution mechanisms through the existing Anganwadi Centre (AWC) network.\n4. Capacity Building and Community Engagement\n4.1 Training and Capacity Enhancement\n•\tTrain Anganwadi workers, ASHAs, and auxiliary nurse midwives (ANMs) on ATHR administration, monitoring, and counseling.\n•\tDevelop IEC (Information, Education, and Communication) materials for effective dissemination.\n•\tConduct workshops for district-level officials, Block level officials and supervisors and field workers including from DWCD, Health & SRLM.\n4.2 Behavioral Change Communication (BCC) and Community Participation\n•\tOrganize awareness campaigns on the importance of ATHR and diet diversity.\n•\tEngage mothers  groups, SHGs, and community influencers to ensure compliance and proper feeding practices.\n•\tUtilize digital platforms and social media for broader outreach and feedback collection.\n5. Monitoring, Evaluation, and Data-Driven Decision Making\n5.1 Real-Time Monitoring and Impact Assessment\n•\tImplement digital tracking through the Poshan Tracker app to monitor weight gain and nutritional progress.\n•\tConduct periodic anthropometric assessments to evaluate program effectiveness.\n•\tEstablish a grievance redressal mechanism for beneficiaries to report issues.\n5.2 Research and Continuous Improvement\n•\tCollaborate with research institutions like AIIMS Raipur and UNICEF for impact studies.\n•\tUse data analytics to refine strategies and ensure program sustainability.\n•\tConduct annual reviews and adapt policies based on findings.\n6. Institutionalizing ATHR within State Nutrition Programs\n•\tAdvocate for state-wide policy adoption and inclusion of ATHR within ICDS supplementary nutrition programs.\n•\tDevelop a sustainability plan ensuring long-term integration into existing health and nutrition schemes.\n•\tStrengthen interdepartmental collaboration (Health, WCD, Education, Rural Development) to create a holistic nutrition framework.\nConclusion\nThe success of ATHR in MMAC provides a strong foundation for state-wide replication. By implementing a structured, data-driven, and community-centric approach, the initiative can significantly contribute to reducing malnutrition across Chhattisgarh, improving child health outcomes, and setting a precedent for national adoption.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "The period of evaluation with ATHR : October 2024 to January 2025 \nCompared to period before ATHR - January to September 2024 \n\nPeriod\tNo. of children with SAM treated\tNo. of children with SAM discharged from the program registered in this period\tNo. of SAM recovered with Percent\tNo. of children continued to be SAM after 16 weeks with Percent\nJanuary to September 2024\t\n339\t\n260\t\n147 (56.7%)\t\n113 (43.3%)\nOctober 2024 to Jan 2025\t140\t121\t94 (77.5%)\t27 (22.5%)\n\nAs per the analysis, the recovery rate observed over 16 weeks for ATHR administered children stands at 77.5% compared to 56.7% among regular THR administered children. The percentage of children who continued to persist in SAM even after 16 weeks of THR is higher (43.3%) compared to those under ATHR (22.5%) which strongly advocates for a good recovery rate of ATHR. Hence, the pilot project of ATHR has shown better recovery rate, discharges among children with SAM in a short effective duration of 4 months along with less children with slow recovery rate pool. \nThe Case provides evidence of a reliable and effective product which successfully reduces SAM among children and advocates for scale up across the state and other regions of need.",
                "Individual_case_study": "The Power of Balanced Nutrition: Gargi’s Remarkable RecoveryName of the child \tGargi\nMother’s Name \tJaya\nD.O.B \t5th January 2022\nAge \t2 Years 11 Months\nDate of admission \t11TH October 2024\nWeight at the time of admission \n\t8.0 Kg\nHeight at the time of admission \t79 cm\nAnganwadi centre\tKhadgaon - 01\nWeight at the time of discharge\t8.7 Kg\nBackground \nSevere Acute Malnutrition (SAM) affects many children, impacting their growth and health. Gargi’s story shows how timely support and family dedication can change lives. Born in Khadgaon village, Gargi had a healthy birth weight of 3.2 kg. However, during her first year, her weight did not increase as expected, and she often fell sick with colds, coughs, and fevers due to weather changes. \n\nHeadlines/Highlights\nGargi’s family introduced nutritious complementary foods like dal water, mashed bananas, and boiled potatoes at the right time, but her weight gain remained low. Concerned, they visited a doctor who recommended Proteinex powder to supplement her milk. Although this improved her weight by 25%, it wasn’t enough. Soon, her growth stalled again, and her health worsened.\nIn October 2024, an Anganwadi worker identified Gargi as severely malnourished during a routine screening. She was enrolled in the Community-Based Management of Acute Malnutrition (C-SAM) program. Gargi started receiving Augmented Take-Home Ration (ATHR), a nutrient-rich food designed to help malnourished children. Within 15-20 days of consuming ATHR, her weight began to improve steadily.\n\nFamily Interview\nGargi’s parents shared their struggles, explaining how they tried everything to help her, including taking her to the doctor and following all advice. They spoke about the emotional toll of seeing her frequently sick and weak. Despite these challenges, they remained determined to do everything possible for her recovery.\n\nCommunity Efforts\nThe C-SAM program and community support were essential to Gargi’s progress. The Anganwadi worker and field investigator played a vital role. They visited Gargi’s home weekly to monitor her health, check her diet, and guide her family on feeding practices and hygiene. Community-Based Events (CBEs) also helped educate families about malnutrition and how to prevent it.\n\nHealth Professional Insights\nHealthcare workers explained that Gargi’s malnutrition was caused by her low weight gain as a baby, frequent illnesses, and a lack of sufficient nutrients in her diet. She was given a SAM medicine kit containing albendazole, amoxicillin, zinc, IFA syrup, multivitamins, and ORS to treat her illnesses and improve her nutrition.\nWeekly follow-ups ensured that Gargi’s progress was closely monitored. During home visits, I worked with the family to provide counselling, monitor her weight, and encourage consistent use of ATHR. These efforts, along with her parents’ commitment, helped her steadily gain weight.\n\nPersonal Testimonies\nGargi’s parents expressed happiness and relief as they saw her recover. They credited the Anganwadi worker, the healthcare team, and the C-SAM program for supporting them in their difficult journey. Their determination to follow the advice and provide the recommended care made all the difference.\n\n\nConclusion\nGargi’s journey from severe malnutrition to health is a story of hope and teamwork. The C-SAM program, ATHR, regular follow-ups, and her family’s dedication all played a key role in her recovery. Her story shows how timely care and proper support can save lives and ensure a brighter future for children like Gargi.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Mohla-Manpur- Ambagarh Chowki",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "Universal Egg and Organic Millet",
                "Nodal_Officer_for_Innovation": "Mr. Varun Singh Nagesh",
                "Nodal_Dept_of_Innovation": "Women and Child Development Department Dantewada",
                "Category": "NA",
                "Problem_Addressed": "High prevalence of malnutrition and anemia among children and mothers.\nDifficulties in accessing remote tribal villages due to lack of infrastructure and LWE-related challenges.\nInefficiency in existing government nutrition schemes in reducing Severe Acute Malnutrition (SAM) and Moderate Acute Malnutrition (MAM).\nLack of awareness about proper nutrition and dietary needs.",
                "Existing_situation_before_the_innovation": "Malnutrition Rates: In 2018, 40% of children were malnourished in Dantewada; in 2022, the SAM rate in Chhattisgarh was 17.4%.\nChallenges with Previous Schemes: Despite the presence of ICDS, Mid-Day Meal, and Suposhan Chaupal programs, malnutrition persisted due to inaccessibility, poor awareness, and cultural dietary habits.\nGeographical and Logistical Barriers: Hilly terrains, poor road connectivity, and Naxalite influence restricted smooth implementation of government nutrition programs.",
                "Innovation_Detail": "Universal Egg Scheme (Launched on July 1, 2024):\nProvides one boiled egg daily along with hot cooked meals to children (1-6 years) and pregnant/lactating mothers across 1,057 Anganwadi centers.\nEggs are supplied by CMart, ensuring timely delivery even in remote LWE villages like Burgum, Nahadi, Kakadi, and Potali.\nFunded through District Mineral Foundation (DMF) to cover logistical costs.\nImplemented in three phases from July 2024 to March 2025.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "Improvement in Nutritional Levels:\n216 children moved out of the severely malnourished category between July and November 2024.\nReduction in anemia rates and malnutrition among beneficiaries.\nIncreased Outreach & Accessibility:\nSuccessfully reached 31,360 beneficiaries, including 12,614 children (1-3 years), 12,630 children (3-6 years), 3,273 lactating mothers, and 2,843 pregnant women.\nData-Driven Success:\nSAM cases decreased from 8.01% (June 2023) to 4.08% (December 2024).\nMAM cases saw fluctuations but showed improvement post-intervention.\nInfrastructure & Stakeholder Engagement:\nLeveraged ICDS, CMart, and Niyad Nella Nar schemes to streamline supply and logistics.",
                "Citizen_Centricity": "Community-Based Approach: Eggs are delivered to Anganwadis, ensuring accessibility in the most remote areas.\nHealth and Awareness Integration: Nutrition education campaigns were conducted to improve food habits and maternal-child health awareness.\nSustainability & Scalability: Plans for future expansion by introducing multi-grain millet porridge alongside eggs to further improve dietary diversity.",
                "Financial_outlay": 12623582,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Targeted nutritional interventions are effective – Direct food supplementation (like eggs) leads to rapid nutritional improvements compared to general dietary recommendations.\nLogistical efficiency is critical – Partnering with CMart for distribution ensured uninterrupted supply even in LWE-affected villages.\nCommunity participation improves acceptance – Educating mothers on egg nutrition helped overcome cultural dietary resistance.\nMulti-stakeholder collaboration enhances success – The ICDS, DMF, and CMart collaboration streamlined funding, procurement, and supply.\nData-driven decision-making works – Using Nutrition Tracker Reports enabled real-time monitoring and timely course corrections.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Yes, the scheme is replicable across other districts and states, especially in regions facing malnutrition, poverty, and logistical challenges.\n\n1. Essential Components for Replication\nTo successfully replicate the Universal Egg Scheme, the following key elements must be ensured:\n\n Target Population\n\nChildren (1-6 years), pregnant women, and lactating mothers in malnutrition-prone areas.\n Supply Chain & Logistics\n\nA centralized procurement system (like CMart) to source and distribute eggs.\nDistrict-level cold storage and transportation planning to prevent spoilage.\n Implementation Model\n\nAnganwadi-based distribution to ensure accessibility.\nDaily monitoring of food distribution through digital tracking tools.\n Multi-Sector Collaboration\n\nICDS & Midday Meal Scheme for seamless integration into existing nutrition programs.\nState Nutrition Mission & District Mineral Funds (DMF) for financial support.\nCommunity involvement to ensure acceptance and engagement.\nMonitoring & Evaluation\n\nGrowth tracking of beneficiaries using digital records.\nBaseline and periodic impact assessments to measure progress.\n2. Cost Estimation for Scale-Up\nCost per egg: ₹6 (as per Dantewada model).\nDaily requirement: 1 egg per child/mother.\nAnnual cost per beneficiary: ₹2,190 (365 eggs per year).\nState-Level Scaling: Requires an assessment of the number of malnourished children & women and appropriate funding allocation.\n3. State-Wide Replication Feasibility\nIdeal for states with high malnutrition rates, such as Jharkhand, Madhya Pradesh, Odisha, Bihar, and Chhattisgarh.\n Can be adapted for tribal regions, drought-affected areas, and conflict zones.\n\n4. Customization for Different States\nEach state can adapt the scheme based on local needs:\n\nOdisha & Chhattisgarh: Add locally available millets alongside eggs for a more sustainable nutrition approach.\nMadhya Pradesh & Jharkhand: Integrate with existing Poshan Abhiyan & THR programs to strengthen last-mile delivery.\nBihar: Implement through self-help groups (SHGs) for decentralized procurement.",
                "Replication_Strategy_for_state": "Phase 1: Pilot in High-Burden Districts\n\nIdentify malnutrition hotspots through district-level nutrition data.\nStart in 5-10 priority districts with high SAM & MAM cases.\nPhase 2: Integration with Existing Schemes\n\nAlign with ICDS, Midday Meals, and CMAM (Community-Based Management of Acute Malnutrition) programs.\nUse CMart or a similar model to ensure supply chain efficiency.\nPhase 3: Sustainable Expansion & Diversification\n\nScale across all high-risk districts, integrating multi-grain millet porridge with eggs for nutrient diversity.\nConduct community sensitization campaigns to increase program adoption.\nEstablish digital monitoring tools like Nutrition Trackers for real-time data assessment.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "Direct Nutrition Impact:\n\n216 children moved out of SAM (July-Nov 2024).\nAnemia and malnutrition rates declined significantly in Dantewada.\n35,000+ daily beneficiaries received eggs through 1,057 Anganwadis.\nStrengthening Remote Nutrition Services:\n\nSuccessfully reached LWE-affected villages like Burgum, Nahadi, Kakadi, and Potali.\nCMart ensured uninterrupted egg supply despite logistical barriers.\nData-Driven Policy Impact:\n\nReal-time Nutrition Tracker Reports enabled targeted interventions.\nSignificant drop in SAM from 8.01% to 4.08% (June 2023 - Dec 2024).",
                "Individual_case_study": "Background\nRenu, a 3-year-old girl from Burgum, was identified as Severely Malnourished (SAM) in May 2024. Her weight was critically low at 7.2 kg, far below the expected weight for her age.\n\nIntervention\nRenu was enrolled in the Universal Egg Scheme in July 2024.\nShe received one boiled egg daily along with multi-grain millet porridge.\nHer mother was educated on proper feeding practices and hygiene.\nRegular growth monitoring was done by Anganwadi workers.\nOutcome\nBy November 2024, Renu s weight increased to 9.5 kg, moving her out of the SAM category.\nHer appetite and activity levels improved, and she showed better immunity against infections.\nHer mother is now a local advocate for the program, encouraging other mothers to participate.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Dantewada",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Organic Farming Dantewada",
                "Nodal_Officer_for_Innovation": "Mr. Suraj pansari",
                "Nodal_Dept_of_Innovation": "Agriculture Department Dantewada",
                "Category": "NA",
                "Problem_Addressed": "Dantewada district, located in Chhattisgarh, has a predominantly tribal population, with 83% of the rural population belonging to communities such as Madia, Muria, and Halba. The livelihoods of these communities heavily depend on forest resources and subsistence agriculture. However, the region faces several challenges that impact the sustainability of its agricultural practices and economic stability:\n\nDeclining Soil Health and Biodiversity: Traditional farming practices in Dantewada have largely avoided chemical inputs, yet in recent years, there has been an increasing influence of modern agricultural techniques that rely on chemical fertilizers and pesticides. Farmers who experimented with chemical inputs observed the disappearance of earthworms and other beneficial organisms, leading to soil hardening and degradation. This was evident in 2013 when the fertilizer consumption in Chhattisgarh was 92 kg/ha, while in Dantewada, it remained at a mere 4 kg/ha.\n\nLoss of Traditional Crops and Knowledge: The region has a rich history of cultivating traditional paddy varieties, millets, pulses, and oilseeds. These crops are climate-resilient, pest-resistant, and nutritionally superior. However, due to a lack of formal recognition and market access, farmers were gradually shifting away from these varieties, leading to an erosion of indigenous agricultural knowledge.\n\nVulnerability of Farmers to Market Fluctuations: Agriculture in Dantewada has been primarily for subsistence, with limited access to organized markets. The lack of market linkages for organic and traditional crops discouraged farmers from transitioning to sustainable agricultural practices, trapping them in cycles of low productivity and income instability.\n\nChallenges in Promoting Organic Farming: Although organic farming aligns with the traditional practices of Dantewada s farmers, a structured approach was needed to ensure widespread adoption. Certification processes like Participatory Guarantee System (PGS-India) required significant documentation and time, creating barriers for farmers. Additionally, the promotion of chemical fertilizers through government schemes made it difficult to transition to organic farming at scale.\n\nEnvironmental and Health Concerns: The introduction of chemical-based farming posed risks to soil fertility, water quality, and overall ecosystem health. Given the reliance of tribal communities on natural resources, the degradation of the environment directly affected their well-being and food security. Rising health issues linked to agrochemicals further emphasized the need for a sustainable, chemical-free farming approach.",
                "Existing_situation_before_the_innovation": "Before the implementation of Large Area Certification (LAC) and the promotion of organic farming, the agricultural landscape in Dantewada faced several systemic challenges:\n\nTraditional Farming with Limited Market Access\nThe tribal communities of Dantewada relied on age-old farming methods, growing indigenous crops such as millets, pulses, and traditional paddy varieties. However, due to a lack of formal market channels, these crops were primarily cultivated for self-consumption, with little commercial viability. Farmers struggled to generate income from their produce, leaving them economically vulnerable.\n\nEmerging Influence of Chemical Farming\nWhile most farmers in Dantewada historically avoided chemical fertilizers and pesticides, exposure to modern agricultural techniques led some to experiment with these inputs. The adverse effects—such as soil degradation, loss of earthworms, and declining biodiversity—became noticeable, discouraging further use but leaving some land in poor condition.\n\nGovernment Schemes Favoring Chemical Agriculture\nVarious government agricultural schemes promoted chemical fertilizers, making it easier for farmers to access subsidized inputs. However, there were no equivalent incentives for natural farming, making the transition to organic methods challenging without additional support.\n\nLack of Awareness and Institutional Support for Organic Certification\nWhile organic farming aligned with traditional practices, most farmers were unaware of certification benefits or the process involved. The existing Participatory Guarantee System (PGS-India) required detailed documentation and cooperative group participation, making it difficult for small and marginalized farmers to comply.\n\nEnvironmental and Health Concerns\nThe adoption of chemical farming practices, even on a small scale, posed long-term risks to soil health, water quality, and human health. With Dantewada’s heavy dependence on natural resources, any environmental degradation directly impacted food security and livelihoods.",
                "Innovation_Detail": "To address the challenges faced by tribal farmers in Dantewada and promote sustainable agricultural practices, the district administration introduced Large Area Certification (LAC) under the Paramparagat Krishi Vikas Yojana (PKVY). This initiative provides an innovative, structured approach to transitioning Dantewada’s farming community towards certified organic agriculture at scale.\n\nKey Features of the Innovation\nLarge Area Certification (LAC) for Entire Blocks\nInstead of certifying individual farms through time-consuming and resource-intensive organic certification processes, the Large Area Certification (LAC) model was applied at the block level. This allowed thousands of farmers to receive organic certification collectively, reducing bureaucratic hurdles and costs.\n\nRecognition of Traditional Organic Practices\nThe innovation capitalized on Dantewada’s historical reliance on natural farming methods. Since the majority of farmers had never used chemical fertilizers or pesticides, they could achieve organic certification faster under LAC without undergoing a multi-year transition period.\n\nInstitutional Support for Farmers\nThe district administration, with the support of Krishi Vigyan Kendra (KVK), Agricultural Department, and Local Cooperatives, facilitated the certification process. Farmers were guided on documentation, compliance with organic farming standards, and best practices for soil and crop management.\n\nMarket Linkages and Branding of Organic Produce\nTo ensure economic benefits, the initiative introduced dedicated market linkages for organic products. Millets, traditional paddy, pulses, and oilseeds grown in Dantewada were branded under organic labels, increasing their value and opening up new commercial opportunities in premium markets.\n\nIntegration of Farmer Producer Organizations (FPOs)\nExisting and newly formed FPOs were engaged in procurement, processing, and distribution, ensuring that farmers received fair prices for their organic produce. These organizations also played a crucial role in aggregating produce and negotiating better market deals.\n\nPromotion of Natural Inputs and Biofertilizers\nThe initiative emphasized the use of Jeevamrit, Beejamrit, and other biofertilizers prepared from local resources, reducing dependency on external inputs. Farmers were trained in soil enrichment techniques, composting, and integrated pest management to sustain productivity.\n\nSustainable Model for Other Tribal Regions\nDantewada became one of the pioneering districts in India to implement LAC at a large scale, demonstrating a replicable model for other tribal and LWE areas. The approach combined traditional wisdom with modern organic farming principles, making it both culturally appropriate and economically viable.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "1. Dantewada Declared as a Fully Organic District\nWith successful certification under LAC, Dantewada has officially become an organic district.\nThousands of farmers across multiple blocks have received organic certification without the burden of complex and expensive individual certification processes.\n2. Increased Farmer Income and Market Access\nOrganic certification has enhanced the marketability of traditional crops like millets, pulses, and indigenous paddy varieties.\nFarmers are now earning 20-30% higher prices for their organic produce due to premium branding and dedicated market linkages.\nThe establishment of Farmer Producer Organizations (FPOs) has empowered farmers to collectively negotiate better deals and eliminate middlemen.\n3. Revival of Traditional Crops and Indigenous Knowledge\nThe initiative has encouraged farmers to return to cultivating climate-resilient and nutrient-rich indigenous crops, ensuring food security and preserving biodiversity.\nTraditional agricultural knowledge, which was fading due to modern chemical-based farming, has been revived and documented.\n4. Improved Soil Health and Environmental Benefits\nFarmers have reported better soil fertility and increased microbial activity, reversing the negative effects of chemical fertilizers.\nWater retention capacity of soil has improved, reducing dependence on irrigation.\nThe use of biofertilizers and natural pest control methods has eliminated chemical contamination, promoting ecological balance.\n5. Recognition and Expansion of Organic Farming Practices\nDantewada’s success has set a precedent for other tribal and LWE districts to adopt large-scale organic farming models.\nThe district has gained national recognition for its innovative approach, attracting interest from policymakers and agricultural experts.\nThe model is now being replicated in nearby districts, expanding the reach of sustainable agriculture.\n6. Strengthening of Community-Led Farming Initiatives\nWomen’s Self-Help Groups (SHGs) and tribal cooperatives have been actively involved in organic farming, promoting rural entrepreneurship.\nFarmers have gained greater self-reliance, reducing dependence on external agricultural inputs.",
                "Citizen_Centricity": "1. Community-Driven Approach\nThe transition to organic farming was implemented in consultation with local farmers, respecting their indigenous knowledge and traditions.\nGram Sabha participation ensured that decisions were made collectively, fostering ownership and local governance.\nFarmer Producer Organizations (FPOs) and Self-Help Groups (SHGs) were involved in planning, implementation, and market access, ensuring economic benefits reach grassroots levels.\n2. Direct Benefits to Farmers\nZero-cost certification under LAC eliminated financial barriers, making organic certification accessible to all.\nTraining programs were conducted to educate farmers on organic farming techniques, equipping them with the skills needed for sustainable agriculture.\nAssured market linkages and premium pricing for organic produce increased farmer incomes and financial stability.\n3. Women Empowerment and Livelihood Generation\nWomen-led SHGs were actively engaged in organic farming, seed preservation, and value-added processing, creating new sources of income.\nThe initiative provided training in organic composting, seed banks, and natural pest control, enabling women to take leadership roles in agriculture.\nSpecial focus was given to enhancing food security for households, ensuring nutritional benefits for families.\n4. Accessibility and Inclusivity\nThe program prioritized marginal and small farmers, ensuring they received equal opportunities and support.\nSimplified certification processes made it easy for illiterate and elderly farmers to participate.\nThe initiative was implemented across remote and LWE-affected areas, ensuring that even the most isolated villages benefitted from organic farming.\n5. Transparency and Accountability\nA real-time monitoring system was set up to track progress, ensuring farmers were continuously supported.\nGovernment schemes were integrated, ensuring that organic farmers received benefits like subsidies, financial aid, and technical support.\nRegular farmer feedback sessions were conducted to refine strategies based on community needs.",
                "Financial_outlay": 110.14,
                "Cost_Saving_from_the_project": 1,
                "Lesson_Learnt": "The implementation of Large Area Certification (LAC) in Dantewada provided valuable insights into the challenges and best practices of transitioning an entire district to organic farming. The key lessons learnt from this initiative include:\n\n1. Leveraging Traditional Knowledge is Crucial\nTribal farmers in Dantewada already followed natural and chemical-free farming practices. Recognizing and integrating their indigenous knowledge with modern organic certification processes helped ensure smooth adoption.\nCommunity-led awareness campaigns were more effective than top-down approaches.\n2. Certification Processes Need Simplification\nParticipatory Guarantee System (PGS-India) certification requires extensive documentation, which posed challenges for farmers with limited literacy levels.\nA decentralized support system with trained facilitators helped in overcoming procedural barriers.\n3. Market Linkages are Essential for Sustainability\nWithout assured markets, farmers remain hesitant to shift fully to organic production. Establishing dedicated organic markets and partnerships with retailers helped in securing fair prices.\nBranding and digital marketing of Dantewada’s organic produce proved beneficial in expanding outreach.\n4. Community Involvement Strengthens Impact\nEngaging Self-Help Groups (SHGs), Farmer Producer Organizations (FPOs), and local cooperatives led to better acceptance and adoption of organic farming practices.\nInvolving women farmers in organic input production (e.g., vermicomposting, bio-pesticides) created additional livelihood opportunities.\n5. Policy Alignment and Administrative Support are Key\nAligning the initiative with existing government schemes (such as Paramparagat Krishi Vikas Yojana - PKVY) reduced financial constraints.\nContinuous engagement with the district administration ensured better monitoring, resource mobilization, and long-term sustainability.\n6. Awareness and Capacity Building Need to be Continuous\nInitial training programs were useful, but regular refresher training and farmer-to-farmer learning models ensured sustained impact.\nExposure visits to successful organic farming regions motivated farmers and built confidence in the approach.\n7. Technology and Data-Driven Monitoring Enhance Effectiveness\nA digital farmer database helped track progress and identify challenges at an early stage.\nUsing remote sensing and GIS mapping for organic farm monitoring improved transparency and compliance verification.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "1. Contextual Understanding of Local Communities:\nTribal Communities: The focus on tribal communities, with their deep-rooted agricultural practices and traditional knowledge, plays a significant role. Other regions with indigenous populations that have low chemical usage and preserved ecosystems can adopt this approach.\nTraditional Knowledge: The use of traditional farming techniques and crops that are climate-resilient, pest-resistant, and require minimal chemical inputs can be replicated. This can also involve leveraging community knowledge to manage pests using locally available resources.\n2. Use of Large Area Certification (LAC):\nSimplified Certification Process: The introduction of LAC has made it possible for entire regions to be certified as organic, bypassing the need for individual farmers to go through lengthy certification processes. This could be replicated in other regions with a high degree of chemical-free farming. The approach is scalable and can be applied to regions that already have a low use of chemicals, or where organic farming is being practiced informally.\n3. Community Resource Persons (CRPs):\nJaivik Karyakartas: The creation of community-based resource persons trained in organic farming is a crucial element. These individuals, who understand local dialects, culture, and practices, can provide ongoing support to farmers. This model of CRP training and deployment is replicable in other districts or states aiming to promote organic farming.\nPeer Inspection Committees: Involving local community members in the certification process ensures transparency and trust. The formation of peer inspection committees can be replicated in other regions to maintain vigilance and ensure compliance with organic practices.\n4. Incentivizing Farmers and Creating Model Farmers:\nModel Farmer Creation: Encouraging farmers to adopt organic practices by creating models and providing incentives such as infrastructure support is a proven method. This has been done in Dantewada by providing farmers with fencing, irrigation facilities, and other necessary infrastructure, which can be replicated in other areas.\nExposure Visits: Sending farmers on exposure visits to successful organic farms allows them to learn first-hand, making this an effective strategy for promoting organic farming practices. This model can be replicated in other regions by organizing exposure trips to different parts of the country where organic farming is successfully practiced.\n5. Women’s Involvement and SHG Engagement:\nSelf-Help Groups (SHGs): Involving women through SHGs in organic farming initiatives and production of organic inputs has been a significant factor in success. Other districts can replicate this by incorporating SHGs into the farming value chain, where women are trained to produce organic inputs and assist in farming activities.\n6. Market Linkage and FPO (Farmer Producer Organization):\nBhoomgaadi Organic Farmer’s Producer Company: The establishment of Bhoomgaadi, an FPO for organic farmers, has allowed farmers to come together for better market access. By facilitating tie-ups with retailers and consumer groups, Bhoomgaadi has created a model for market linkage that can be replicated in other areas to promote organic farming and ensure fair prices for farmers’ produce.\nCafé Aadim: The promotion of local, organic products through outlets like Café Aadim can serve as a replicable model for marketing organic products in local urban settings. It helps build demand for organic products and enhances the economic viability of organic farming.\n7. Government Support and Policy Integration:\nGovernment Buy-in and Policy Alignment: The administration s support, including banning chemical inputs in the district and integrating various government schemes, has been crucial. This model can be replicated by advocating for government policies that align with organic farming practices, such as banning or regulating chemical input sales in areas transitioning to organic farming.\nSeed-to-Market Eco-System: The development of a comprehensive support system that connects farmers with the necessary inputs, technical assistance, and market linkages has been central to the success of this initiative. This integrated approach can be adopted by other districts aiming to develop sustainable organic farming systems.\n8. Training and Capacity Building:\nExtensive Training Programs: The capacity-building initiatives in Dantewada, including field-level training by experts and creating a network of resource persons, can be replicated. Farmers should receive continuous, localized training with hands-on support from community-based experts to build long-term adoption of organic practices.\n9. Environmental and Economic Benefits:\nCost Reduction and Improved Productivity: The shift to organic farming in Dantewada resulted in reduced costs for farmers and improved crop productivity.",
                "Replication_Strategy_for_state": "Policy Support: Develop state-level policies supporting organic farming, tribal empowerment, and climate-resilient agriculture. Establish a dedicated agency to oversee implementation.\n\nTarget Areas: Identify regions with active farming, especially tribal or marginalized communities, and map existing farmer groups.\n\nCapacity Building: Train agricultural officers, community leaders, and farmers through workshops and practical demonstrations, adapting materials to local cultures and languages.\n\nCertification: Set up a state organic certification body, simplify the process for small-scale farmers, and monitor compliance.\n\nMarket Linkages: Create state-run platforms for direct sales, strengthen cooperatives, and foster partnerships with agro-industries for value-added products.\n\nFinancial Support: Offer subsidies for certification and infrastructure, provide low-interest loans, and introduce revenue-generating models for farmers.\n\nTechnology Integration: Use mobile apps, drones, and remote monitoring to support farmers with real-time information and track progress.\n\nCommunity Engagement: Involve local communities, especially women and youth, in all stages of the program and encourage the use of traditional knowledge.\n\nMonitoring and Feedback: Implement regular monitoring systems and collect feedback to adjust the program as needed. Conduct impact evaluations to measure progress.\n\nAwareness Campaigns: Raise awareness through media and local leaders, collaborate with NGOs to extend outreach, and promote organic products.\n\nTimeline\n0-6 Months: Develop policies, identify target regions, and begin training.\n6-12 Months: Launch certification, market linkages, and financial support.\n1-2 Years: Scale up certification and expand market access.\n2-5 Years: Full state-level implementation.\nChallenges & Solutions\nResistance: Provide training and incentives to encourage adoption.\nSupply Chain: Strengthen local storage and transportation.\nFinancial Sustainability: Secure funding through partnerships and government support.\nThis approach ensures sustainable, scalable organic farming adoption across the state.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "Increased Organic Farming Adoption:\n\nA significant rise in the number of farmers transitioning to organic farming, particularly in tribal and marginalized areas, leading to improved soil health and sustainability.\n\nImproved Livelihoods for Farmers:\n\nEnhanced income generation for farmers through better market access, premium prices for organic produce, and direct sales platforms.\nIntroduction of low-interest loans and subsidies led to higher adoption rates.\n\nWomen Empowerment:\n\nEmpowered women farmers and youth through active involvement in organic farming and cooperative models, increasing their role in local agricultural economies.\n\nEnhanced Environmental Sustainability:\n\nReduction in chemical pesticide and fertilizer usage, contributing to healthier ecosystems, water conservation, and biodiversity preservation.\n\nLocal Communities’ Engagement:\n\nStronger community ties through cooperative societies and art clubs promoting local culture and sustainable farming practices.\n\nCertification Success:\n\nSuccessful implementation of organic certification processes, with many farmers obtaining certification and enhancing their marketability and reputation.\nCapacity Building and Training:\n\nTrained agricultural officers, community leaders, and farmers, increasing local expertise in organic practices and enhancing knowledge of sustainable farming techniques.\n\nMarket Linkages and Value Chains:\n\nDevelopment of state-run platforms, strengthening of cooperatives, and partnerships with agro-industries to create sustainable value chains for organic products.\nEconomic Growth in Rural Areas:\n\nThe creation of local jobs and income through farming, processing, and direct sales, which boosted rural economies.",
                "Individual_case_study": "Background:\nIn Village Barsoor, located in the Dantewada district, a group of local farmers transitioned from conventional farming to organic practices under the guidance of the district’s organic farming initiative. The farmers, primarily from tribal communities, had been struggling with low yields and high input costs due to the use of chemical fertilizers and pesticides.\n\nInitiative:\nThe initiative, part of the larger organic farming program supported by the District Administration, provided training, resources, and certification for organic farming. Through the program, farmers were introduced to sustainable farming techniques, including crop rotation, composting, and the use of bio-pesticides.\n\nImplementation:\nTraining and Workshops: Farmers received hands-on training from experts in organic farming. They were taught about soil health, natural fertilizers, and pest management strategies.\nCommunity Support: The initiative also involved forming local cooperatives to pool resources, market products collectively, and ensure fair pricing.\nCertification: A key component was the support in obtaining organic certification, enabling farmers to access better markets and higher prices for their produce.\nChallenges:\nInitial resistance to change due to traditional farming practices.\nLimited access to organic seeds and high-quality bio-inputs.\nLow literacy levels among some farmers, which made it difficult for them to fully grasp the technical aspects of organic farming.\nResults:\nIncreased Yield and Profit: After the first year of adopting organic farming, the farmers saw a 30% increase in crop yield. The reduction in input costs due to the absence of chemical fertilizers and pesticides also increased their profit margins.\nMarket Access: With the organic certification, the group was able to sell their produce at a premium price in regional markets, which provided them with a more stable income.\nEnvironmental Impact: The soil quality improved, with better moisture retention and fewer pest problems, contributing to long-term sustainability.\nCommunity Empowerment: Women farmers in the group gained confidence and were active participants in the transition. The formation of a cooperative allowed them to better negotiate prices and work together on marketing efforts.\nSocial Change: The initiative led to increased awareness in the community about the benefits of organic farming. It also revived interest in traditional farming knowledge, with elders in the community mentoring younger generations.\nConclusion:\nThe case study of Village of Dantewada highlights the success of organic farming in not only improving farmers  livelihoods but also empowering women, preserving the environment, and reviving traditional knowledge. Through the concerted efforts of the local administration, community support, and training, organic farming has proven to be a sustainable and profitable alternative for smallholder farmers in the region.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Dantewada",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Integrating AI Tool in Health",
                "Nodal_Officer_for_Innovation": "Dr. Ajay Ramteke",
                "Nodal_Dept_of_Innovation": "District Health Department",
                "Category": "NA",
                "Problem_Addressed": "Shortage of Healthcare Professionals\n\nMany Sub Health Centers (SHCs) and Primary Health Centers (PHCs) operate with limited medical staff, especially in remote areas.\nOnly 37 Community Health Officers (CHOs) or Rural Medical Assistants (RMAs) are available for 67 operational SHCs.\n\nLimited Access to Specialist Care\n\nSHCs are located in hard-to-reach villages where MBBS doctors and specialists are unavailable.\nPatients often face delays in treatment due to the lack of expert guidance.\n\nChallenges in Medical Decision-Making\n\nCHOs and RMAs struggle with interpreting test reports and making accurate diagnoses.\nTimely and informed decision-making is crucial to improving patient outcomes.\n\nHigh Patient Load and Resource Constraints\n\nHealthcare workers manage multiple patients daily, often without adequate support tools.\nAI integration can help streamline diagnosis and treatment recommendations, improving efficiency.\n\nLack of Real-Time Medical Guidance\n\nRural healthcare providers lack access to instant medical references or second opinions.\nAI-based assistance bridges this gap by offering immediate guidance on diagnostics, treatment, and referrals.",
                "Existing_situation_before_the_innovation": "Before the integration of ChatGPT as an AI Health Assistant, the healthcare system in Dantewada, particularly in Primary Health Centers (PHCs) and Sub Health Centers (SHCs), faced several critical challenges:\n\n1. Shortage of Healthcare Professionals\nDantewada has 73 SHCs, with only 67 operational, but only 37 CHOs/RMAs are available.\nMany healthcare facilities lacked specialists (MBBS doctors), forcing CHOs and RMAs to manage complex cases without expert guidance.\n2. Lack of Real-Time Medical Support\nCHOs and RMAs often had limited access to medical guidelines, relying on outdated books or prior experience.\nIn emergency cases, delayed decision-making due to lack of immediate expert consultation led to higher risks for patients.\n3. Difficulty in Interpreting Lab Reports & Diagnoses\nHealthcare workers struggled with analyzing lab results, leading to delayed or incorrect diagnoses.\nMany critical conditions went unnoticed due to a lack of proper decision-support systems.\n4. Remote Location Challenges\nSHCs are located in LWE-affected and hard-to-reach villages, where patient referrals to higher facilities were time-consuming and costly.\nPatients often had to travel long distances for minor treatments that could have been managed locally with proper guidance.\n5. High Workload & Inefficient Consultations\nWith limited staff, PHCs and SHCs faced a high patient load, leading to long waiting times and rushed consultations.\nNo structured digital support was available to assist in diagnosis or treatment recommendations.\n6. Dependence on External Referrals\nIn the absence of an MO, CHOs and RMAs had no choice but to refer patients to District Hospitals (DHs) or Community Health Centers (CHCs), even for minor treatable conditions.\nThis led to unnecessary patient transfers, increasing the burden on higher healthcare facilities.",
                "Innovation_Detail": "Innovation Detail: AI Health Assistant for PHCs & SHCs\nTo bridge healthcare gaps in LWE-affected Dantewada, a ChatGPT-powered AI Health Assistant was introduced for Primary Health Centers (PHCs) and Sub Health Centers (SHCs). This innovative approach leverages AI-driven medical support to assist Community Health Officers (CHOs), Rural Medical Assistants (RMAs), and Medical Officers (MOs) in real-time clinical decision-making.\n\nKey Features of the Innovation\n1. AI-Powered Medical Guidance\nChatGPT was customized to support Indian medical guidelines, ensuring relevant and structured diagnostic suggestions for PHCs and SHCs.\nIt provides instant decision support for CHOs and RMAs in remote areas, reducing dependency on specialists.\nThe tool helps in interpreting lab reports, recommending treatments, and suggesting referrals based on patient symptoms.\n2. Centralized AI System with Dedicated Access\nTwo dedicated ChatGPT subscriptions were created:\nOne for PHCs (used by MOs).\nOne for SHCs (used by CHOs and RMAs).\nAccess is managed through two email IDs, allowing structured monitoring and supervision of AI usage.\nThe system operates at a cost of ₹6,235/month, covering unlimited voice access for real-time AI assistance.\n3. Integration of AI into Healthcare Workflow\nHealthcare professionals input patient symptoms, test reports, and medical history into ChatGPT.\nThe AI system analyzes the data and provides differential diagnoses, medication suggestions, and referral recommendations.\nIt helps in handling emergency cases, chronic disease management, and lifestyle-based interventions.\n4. Enhanced Efficiency in Rural Healthcare\nAI supports CHOs/RMAs in managing high patient loads and critical cases, especially in doctor-scarce zones.\nVoice interaction feature enables quick queries and hands-free assistance.\nReduces unnecessary patient referrals to higher centers by guiding on-site treatment decisions.\n5. Rural & Cultural Adaptation\nAI suggests traditional home remedies and lifestyle changes, making it more acceptable for rural populations.\nLocal case-based training was provided to CHOs and RMAs to improve AI adoption and effectiveness.\n6. Privacy & Data Security\nNo patient names or village details are stored to ensure confidentiality.\nA structured monitoring system ensures ethical and secure use of AI recommendations.\nImplementation & Monitoring\nA Google Sheet monitoring system tracks daily AI usage, common queries, and feedback from healthcare workers.\nMedical professionals log their experience through a structured feedback form, improving AI model customization.\nThe initiative is supervised by the Dantewada District Administration, led by IAS Mayank Chaturvedi, CEO Jayant Nahata, and CMHO Dr. Ajay Ramteke, with Alka Mahobia overseeing execution and evaluation.\nImpact & Future Scope\nAI-powered healthcare has already assisted 24,390 – 39,600 patients in 3 months across PHCs & SHCs.\nFuture enhancements include multi-language support (Gondi, Halbi), offline AI functionality, and expanded AI training for healthcare workers.\nThis innovative AI-driven initiative is revolutionizing rural healthcare delivery in Dantewada, ensuring timely, efficient, and AI-assisted medical care where traditional healthcare infrastructure struggles.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "1. Improved Decision-Making for Healthcare Professionals\nCHOs, RMAs, and MOs now receive AI-driven guidance for medical diagnosis and treatment plans.\nThe AI aids in emergency case handling, helping CHOs stabilize critical patients before referrals.\nReduces unnecessary patient transfers to CHCs or DHs by offering on-site treatment guidance.\n2. Increased Patient Coverage in Remote Areas\nAI assistance has helped healthcare workers manage 24,390 – 39,600 patients in just 3 months.\nThe response time for patient queries reduced, leading to quicker diagnoses and treatment plans.\nPatients in LWE areas receive timely medical advice, reducing dependency on distant health facilities.\n3. Reduction in Doctor Overload & Support for Non-Specialist Staff\nRural medical assistants (RMAs) and CHOs can confidently handle more cases with AI-backed insights.\nAI supports primary healthcare providers in making informed treatment decisions, even in the absence of specialists.\nMOs at PHCs have more structured patient referrals, reducing unnecessary OPD burden at higher centers.\n4. Enhanced Efficiency Through Voice-Based AI Assistance\nThe voice-enabled AI system allows hands-free interaction, especially useful in busy rural health centers.\nMedical staff can quickly seek AI recommendations, improving patient consultation speed and accuracy.\n5. Structured Monitoring & Continuous Improvement\nA Google Sheet monitoring system tracks daily AI usage, common medical queries, and AI effectiveness.\nFeedback from healthcare workers is collected to fine-tune AI responses and expand its capabilities.\nPrivacy is maintained, as no patient-specific information is stored.\n6. Strengthened Healthcare in LWE-Affected Areas\nThe AI initiative has improved healthcare accessibility in remote villages where specialist doctors are unavailable.\nMore cases are being treated at SHCs and PHCs, reducing the need for patients to travel to distant CHCs or DHs.\n7. Future Expansion & Scalability\nBased on success, plans are in place to scale AI support to all PHCs and SHCs across Dantewada.\nUpcoming AI upgrades include multilingual support (Gondi, Halbi) and an offline AI module for areas with poor internet.\nThe initiative serves as a scalable model for AI integration in rural healthcare, with potential replication in other districts.",
                "Citizen_Centricity": "1. Accessibility for Remote & Vulnerable Populations\nPatients in LWE areas now receive timely medical advice, reducing the need to travel long distances.\nAI assists Community Health Officers (CHOs) and RMAs in managing cases locally, minimizing unnecessary referrals.\nHealthcare services reach underserved communities, addressing critical gaps in rural health infrastructure.\n2. Faster & More Efficient Patient Care\nAI enables quick medical consultations, reducing waiting time at PHCs & SHCs.\nCitizens receive immediate health guidance, improving early disease detection and timely treatment.\nEmergency cases are managed more effectively, increasing survival rates in critical situations.\n3. Citizen Awareness & Health Education\nThe AI tool provides lifestyle recommendations for managing hypertension, diabetes, maternal health, and nutrition.\nPregnant women, elderly patients, and those with chronic conditions receive personalized health advice.\nCitizens are empowered with knowledge about common illnesses, prevention, and available treatment options.\n4. Reduced Financial Burden on Patients\nPatients save travel costs as many health issues are addressed locally at PHCs and SHCs.\nAI minimizes unnecessary referrals to higher centers, reducing out-of-pocket expenses.\nCitizens avoid expensive private consultations, as government healthcare becomes more robust and reliable.\n5. Language & Cultural Inclusivity\nFuture AI versions will include multilingual support (Gondi, Halbi), ensuring better communication with tribal communities.\nThe voice-enabled AI assistant accommodates citizens who may have low literacy levels, making medical guidance more inclusive.\n6. Strengthened Trust in Public Healthcare System\nPatients experience improved service quality at local PHCs and SHCs, increasing confidence in government healthcare.\nMedical staff can provide better guidance, enhancing patient satisfaction and engagement.\nThe initiative bridges the gap between rural citizens and modern healthcare advancements, ensuring equity in service delivery.",
                "Financial_outlay": 2.5,
                "Cost_Saving_from_the_project": 1.5,
                "Lesson_Learnt": "AI Can Enhance, But Not Replace Human Judgment\nWhile AI supports clinical decision-making, healthcare professionals must validate its recommendations.\nSome cases require human intuition and experience, especially in complex or ambiguous medical situations.\n2. Training & Digital Literacy Are Essential\nInitial hesitation among healthcare workers due to unfamiliarity with AI tools was observed.\nContinuous training and capacity-building helped CHOs, RMAs, and MOs confidently use AI in patient care.\n3. Internet & Infrastructure Challenges Need to Be Addressed\nSome SHCs faced internet connectivity issues, limiting AI access in real-time.\nOffline AI solutions or integration with SMS-based assistance could enhance accessibility.\n4. AI Helps Reduce Patient Referrals & Travel Burden\nAI-enabled PHCs and SHCs could handle more cases locally, reducing unnecessary referrals to district hospitals.\nPatients saved travel costs and received timely care, leading to higher satisfaction with government health services.\n5. AI Strengthens Emergency & Critical Care in Rural Areas\nCases like bee stings, allergic reactions, infections, and stroke symptoms were managed more efficiently.\nAI helped healthcare workers make timely decisions, preventing complications and saving lives.\n6. Continuous Feedback Is Key to AI Improvement\nThe structured feedback system helped refine AI recommendations based on real-world medical cases.\nRegular updates to AI ensured accuracy in medical guidelines and improved decision support.\n7. Cultural & Language Adaptation Increases AI Adoption\nRural populations often prefer home remedies, so AI’s inclusion of lifestyle-based interventions increased trust.\nFuture expansion should support regional languages like Gondi and Halbi to make AI more user-friendly.\n8. AI Lowers Workload & Improves Efficiency\nAI reduced time spent on diagnosis and treatment planning, allowing healthcare professionals to handle more patients.\nIt also streamlined test report analysis, enabling faster and more confident decision-making.\n9. Privacy & Ethical Considerations Must Be Prioritized\nEnsuring no patient names or village details are shared helped maintain confidentiality.\nFuture expansion should comply with data security regulations to build trust and long-term sustainability.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Institutional Support & Government Collaboration\nStakeholder Engagement: Partner with district administration, health departments, and funding agencies (e.g., DMF) to ensure policy alignment.\nApproval & Integration: Secure necessary approvals from health authorities and integrate AI tools within existing healthcare workflows.\n2. AI Tool Selection & Customization\nUse AI models like ChatGPT with medical knowledge integration for healthcare professionals.\nCustomize AI to support regional languages and local healthcare protocols.\nEnsure AI provides evidence-based and up-to-date medical recommendations.\n3. Training & Capacity Building\nOrganize structured training programs for CHOs, RMAs, and MOs on using AI effectively.\nConduct regular refresher sessions to improve AI adoption and digital literacy.\nProvide demo sessions and real-case practice to build user confidence.\n4. Infrastructure & Connectivity\nEnsure PHCs and SHCs have stable internet connectivity for AI-powered assistance.\nConsider offline AI solutions or SMS-based AI access for areas with poor connectivity.\nProvide tablets or mobile devices for seamless AI access.\n5. Implementation & Monitoring System\nEstablish a Google Sheet-based monitoring system to track AI usage, queries, and feedback.\nAppoint nodal officers for technical support and issue resolution.\nUse ChatGPT owner ID to monitor activity and identify areas for improvement.\n6. Community Awareness & Engagement\nConduct awareness campaigns for rural communities to build trust in AI-supported healthcare.\nEducate patients on how AI enhances decision-making for their treatment.\nInvolve local influencers or healthcare volunteers to encourage AI adoption.\n7. Feedback Loop & Continuous Improvement\nCollect structured feedback from healthcare professionals on AI s effectiveness.\nRegularly update AI guidelines based on real-world case experiences.\nCollaborate with medical experts to refine AI responses and ensure accuracy.\n8. Funding & Scalability Plan\nSecure funding through government schemes, CSR initiatives, or district-level grants (e.g., DMF).\nStart with a pilot phase, analyze impact, and gradually expand to all PHCs and SHCs.\nDocument key learnings to assist other districts or states in replicating the model.",
                "Replication_Strategy_for_state": "The AI integration model successfully implemented in Dantewada’s PHCs and SHCs can be scaled across the state through a structured statewide replication strategy. Below are the key steps for effective implementation:\n\n1. State-Level Policy & Institutional Support\nSecure approval from the State Health Department and NHM (National Health Mission) to integrate AI assistance into healthcare delivery.\nIdentify nodal officers at the state, district, and block levels to oversee implementation.\nAlign with state digital health initiatives (such as Ayushman Bharat Digital Mission) for seamless integration.\n2. Pilot Expansion in Select Districts\nImplement a Phase-1 expansion by selecting 5-10 high-priority districts, especially in remote and LWE-affected areas.\nChoose districts with active PHCs, SHCs, and CHCs that can serve as pilot sites.\nUse the Dantewada model as a template, adapting it to local challenges and requirements.\n3. AI Tool Standardization & Customization\nDevelop statewide AI training datasets based on local healthcare needs and disease patterns.\nEnsure AI tools support regional languages for better accessibility.\nIntegrate AI assistance with existing telemedicine platforms and e-Sanjeevani services.\n4. Healthcare Workforce Training & Capacity Building\nOrganize statewide training workshops for CHOs, RMAs, and MOs on AI-powered assistance.\nDevelop standardized AI training modules for healthcare professionals, incorporating best practices.\nLeverage medical colleges and training institutions to conduct AI skill-building programs.\n5. Strengthening Digital & Infrastructure Readiness\nEnsure PHCs, CHCs, and DHs have internet access and digital devices for AI integration.\nProvide offline AI solutions or SMS/IVR-based AI access for low-connectivity areas.\nEstablish district-level AI support teams for technical troubleshooting and implementation support.\n6. Statewide Monitoring & Evaluation System\nImplement a centralized dashboard to track AI usage, impact, and feedback from healthcare workers.\nMonitor AI effectiveness using data analytics, focusing on response accuracy, user engagement, and patient outcomes.\nRegularly evaluate pilot districts, addressing challenges before full-scale rollout.\n7. Public Awareness & Stakeholder Engagement\nConduct statewide awareness campaigns to educate healthcare professionals and communities about AI benefits.\nEngage local influencers, ASHA workers, and NGOs to promote AI-assisted healthcare.\nAddress misconceptions and ethical concerns through interactive community sessions.\n8. Phased Statewide Rollout & Sustainability Plan\nAfter successful pilot evaluation, expand AI-assisted healthcare to all districts in phases.\nIntegrate AI with existing state health schemes for sustainability.\nExplore funding through DMF, CSR, NHM, and state budget allocations to support long-term adoption.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "1. Improved Decision-Making for Healthcare Professionals\n90% accuracy in AI-generated medical suggestions, reducing errors in diagnosis and treatment.\nFaster decision-making for doctors, CHOs, and RMAs in PHCs and SHCs, especially in emergency cases.\nExpanded access to evidence-based guidelines for healthcare workers with limited specialist support.\n2. Enhanced Healthcare Delivery in Remote Areas\nAI-powered tools assist healthcare staff in LWE areas, reducing dependency on referral hospitals.\nImmediate response to patient queries regarding lifestyle diseases, maternal health, and emergency conditions.\nCHOs and RMAs can handle more cases independently, reducing patient burden on district hospitals.\n3. Capacity Building of Healthcare Workforce\nOver 50+ healthcare professionals trained in Dantewada in AI-driven medical assistance.\nAI serves as a continuous learning tool, keeping healthcare staff updated with the latest medical knowledge.\nReduction in hesitation among CHOs in making medical decisions, improving confidence.\n4. Efficient Monitoring & Real-Time Data Utilization\nAI usage and effectiveness are monitored through Google Sheets & ChatGPT owner ID tracking.\nRegular data analysis identifies common health concerns in the region, allowing proactive interventions.\nTransparent reporting system, ensuring accountability in AI-assisted decision-making.\n5. Citizen-Centric Impact & Community Benefits\nFaster consultations at PHCs and SHCs, reducing waiting times for patients.\nBetter patient education on disease management and lifestyle improvements.\nAI-driven responses in local languages, making healthcare more accessible.\n6. Scalable & Replicable Model for Statewide Expansion\nThe Dantewada model serves as a pilot case for other districts in Chhattisgarh.\nThe initiative has gained interest from state health officials for potential expansion.\nThe AI framework is easily adaptable to other public health programs (e.g., maternal health, tuberculosis).",
                "Individual_case_study": "In a remote village under the jurisdiction of PHC Pondum, a 16-year-old boy presented with severe swelling after being stung by a bee. The Community Health Officer (CHO) on duty was facing a staffing shortage and had no Medical Officer (MO) available for consultation. Given the urgency of the situation, the CHO turned to the newly implemented AI-powered health assistant (ChatGPT) for assistance.\n\nChallenges Faced:\nLack of Specialist Support: The CHO had limited experience in handling emergency cases like bee stings, especially without an on-site doctor.\nHigh Patient Load: Due to the isolated location, PHC Pondum handles a large number of patients daily, and CHOs often need to manage multiple emergencies.\nTime Sensitivity: In cases of allergic reactions or anaphylaxis, immediate medical intervention is required to prevent serious complications, including shock or death.\nAI Assistance Process:\nData Entry: The CHO entered the patient s age, gender, and symptoms (swelling and pain from bee sting) into the system.\n\nAI Response: The AI health assistant (ChatGPT) provided the following key recommendations:\n\nImmediate First Aid: Suggested applying a cold compress to reduce swelling.\nMedication Guidance: Recommended antihistamine and pain relief options to counter allergic reactions and inflammation.\nReferral: Advised referring the patient to a higher medical facility if the swelling worsened or if the patient showed signs of severe allergic reactions, such as difficulty breathing.\nFollow-up: The CHO administered the AI-suggested treatment, observing the patient for any signs of further complications. The patient s condition stabilized, and there were no signs of anaphylaxis.\n\nOutcome: The patient was able to receive prompt treatment, preventing further complications and the need for an external referral.\n\nImpact of AI in This Case:\nImmediate Decision Support: The AI tool provided the CHO with step-by-step guidance, which helped in delivering accurate care without delay.\nImproved Confidence: The CHO felt empowered by the AI assistance, as it reduced uncertainty and increased confidence in decision-making.\nPatient Outcome: The timely intervention likely prevented a more serious reaction, highlighting the critical role AI can play in emergency situations.\nOperational Efficiency: AI-enabled the CHO to continue treating other patients while managing the emergency case effectively, without the need for a referral or external consultation.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Dantewada",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Blockchain-Based Land Record Digitization for Transparent and Efficient Governance in Dantewada",
                "Nodal_Officer_for_Innovation": "District Collector of Dantewada",
                "Nodal_Dept_of_Innovation": "Revenue and Land Records Department",
                "Category": "NA",
                "Problem_Addressed": "Manual Land Records Management – Land records in Dantewada were maintained on paper, making them prone to loss, damage, and inefficiencies in retrieval.\n\nDelays in Land Transactions – Traditional processes for property verification, ownership transfers, and legal verifications were time-consuming, often taking weeks due to bureaucratic red tape.\n\nFraudulent Alterations & Encroachments – Manual records were vulnerable to tampering, illegal modifications, and encroachments, leading to disputes and land-related corruption.\n\nLack of Accessibility for Citizens – Landowners, farmers, and marginalized communities struggled to access verified land documents, affecting their ability to secure loans, claim government benefits, and establish legal ownership.\n\nLack of Transparency in Public Service Delivery – The absence of digital verification mechanisms resulted in multiple visits to government offices, reliance on intermediaries, and increased opportunities for corruption.\n\nDisaster Vulnerability – Paper-based records were at risk of destruction due to natural disasters such as floods and fires, leading to the permanent loss of crucial land ownership data.\n\nInefficient Government Processes – Revenue department officers faced challenges in processing applications, verifying ownership, and addressing disputes due to fragmented and unstructured record-keeping.",
                "Existing_situation_before_the_innovation": "Manual and Paper-Based Land Records\n\nLand records were stored in physical registers, making them vulnerable to damage, loss, and manipulation.\nCitizens had to visit tehsil and district offices multiple times for document retrieval and verification.\nLengthy and Inefficient Land Transactions\n\nProperty transfers, ownership verification, and legal clearances took weeks to months due to bureaucratic delays.\nFarmers and landowners struggled to get timely approvals for government schemes and bank loans.\nRisk of Fraud and Corruption\n\nManual records were susceptible to tampering, illegal modifications, and fraudulent land ownership claims.\nEncroachments went unnoticed due to lack of digital tracking mechanisms.\nLimited Accessibility for Citizens\n\nCitizens, especially those from remote tribal areas, found it difficult to access their land documents.\nMany landowners lacked proper documentation due to record mismanagement.\nDelays in Government Service Delivery\n\nIssuance of caste certificates, land-related legal documents, and tax filings was delayed due to slow verification processes.\nOfficials spent excessive time manually searching and verifying records, reducing administrative efficiency.\nVulnerability to Natural Disasters\n\nLand records were stored in physical files, making them prone to destruction by floods, fires, or other disasters.\nThere was no disaster-proof backup system for record retrieval.\nPoor Monitoring and Enforcement\n\nTracking illegal land transactions and encroachments was challenging due to lack of digital monitoring tools.\nRevenue officers had no real-time access to land records for policy enforcement.",
                "Innovation_Detail": "The Dantewada district administration implemented India’s first blockchain-based land record system, digitizing 7.16 lakh land records to ensure tamper-proof, instantly verifiable, and digitally accessible documentation. This innovation eliminates fraud, delays, and inefficiencies, making land transactions transparent and secure. Unlike traditional paper-based record-keeping, where data was susceptible to tampering, loss, and bureaucratic delays, the blockchain system permanently logs every transaction, preventing unauthorized modifications and enabling instant verification by banks, courts, and revenue officers.\n\nThis initiative digitized 16 types of records dating from the 1950s to 2024, covering ownership documents, revenue maps, tax filings, and caste certificates. Citizens can now access their land records remotely within 15 minutes through village/tehsil offices, significantly reducing the need for multiple visits to district headquarters. The system is API-driven, allowing real-time integration with government departments and financial institutions, thereby expediting property transfers, legal verifications, and loan approvals for farmers and landowners. By reducing processing time from weeks to minutes, the initiative enhances governance, stimulates economic activity, and promotes financial inclusion.\n\nA key feature is its disaster-proof digital repository, ensuring that land records remain secure even during floods, fires, or natural disasters. This initiative also strengthens land rights enforcement by preventing encroachments, streamlining government service delivery, and making caste certificate issuance faster (reduced from 20–30 days to just 1–2 days). Additionally, women-led scanning teams were engaged in uploading land records, promoting community participation and employment.\n\nThis innovation is designed for long-term sustainability and scalability. The blockchain framework ensures security, periodic updates maintain efficiency, and API integration allows for easy replication in other states. The Dantewada model sets a national benchmark for land governance, proving that blockchain technology can transform public service delivery, eliminate corruption, and enhance citizen trust in government processes.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "Yes",
                "Details": "NA",
                "Outcomes": "The implementation of blockchain-based land record digitization in Dantewada has resulted in significant improvements in governance, transparency, efficiency, and economic empowerment. The key outcomes of the initiative are as follows:\n\nDrastic Reduction in Land Record Retrieval Time\n\nBefore: Citizens had to wait 2-3 weeks and visit multiple offices to access land records.\nAfter: Records are now available within 15 minutes through village and tehsil offices, reducing bureaucratic delays and physical visits.\nFaster Issuance of Caste Certificates and Property Documents\n\nBefore: Caste certificates and property ownership documents took 20–30 days to process.\nAfter: The process now takes just 1–2 days, enhancing service delivery and governance efficiency.\nElimination of Fraud and Land Encroachments\n\nBefore: Land records were vulnerable to tampering, unauthorized modifications, and encroachments due to paper-based inefficiencies.\nAfter: Blockchain ensures tamper-proof security, preventing fraudulent land transactions and encroachments.\nImproved Access to Loans and Government Schemes for Farmers\n\nBefore: Farmers faced difficulties in securing loans and government benefits due to delays in land verification.\nAfter: Instant land verification enables faster loan approvals and easier access to agricultural and rural development schemes.\nTransparency and Corruption-Free Governance\n\nBefore: Land transactions often involved middlemen, bribery, and delays due to manual verification.\nAfter: Blockchain removes intermediaries, ensuring real-time verification and corruption-free processes.\nDisaster-Proof Digital Repository\n\nBefore: Paper-based records were at risk of being lost or damaged due to floods, fires, and natural disasters.\nAfter: The digital blockchain repository ensures secure storage, making records accessible even in emergencies.\nEnhanced Efficiency in Government Service Delivery\n\nBefore: Government officials had to manually search and verify land records, slowing down processes.\nAfter: Automated API-driven verification has drastically reduced processing time for land transactions and related services.\nCitizen-Centric and Paperless Service Delivery\n\nBefore: Landowners had to visit multiple offices for physical copies of records.\nAfter: Citizens can now remotely access their verified land records without the need for physical paperwork.\nIncreased Economic Activity and Land Market Efficiency\n\nBefore: Unverified and disputed land records slowed down property sales, investments, and agricultural productivity.\nAfter: Faster and transparent transactions have boosted land-related economic activities, encouraging local investments.\nScalability and Replicability for Other Districts\n\nDantewada is the first district in India to implement blockchain for land records at scale.\nThe success of the initiative has been recognized at the National Good Governance Conference, making it a replicable model for land governance reforms across other districts and states.",
                "Citizen_Centricity": "The blockchain-based land record digitization initiative in Dantewada is designed to make land governance transparent, accessible, and citizen-friendly. The initiative directly benefits citizens by reducing bureaucratic hurdles, eliminating fraud, and ensuring faster, tamper-proof access to land records. Key aspects of citizen-centricity in the initiative are:\n\nInstant and Hassle-Free Access to Land Records\n\nCitizens can retrieve land records within 15 minutes from village/tehsil offices instead of waiting for weeks.\nA user-friendly digital portal enables easy self-service access without reliance on middlemen.\nFaster Issuance of Caste Certificates and Property Documents\n\nBefore: Obtaining caste certificates and legal land ownership documents took 20–30 days.\nAfter: The processing time has been reduced to just 1–2 days, making public service delivery faster.\nTamper-Proof and Transparent Land Ownership\n\nBlockchain ensures land records cannot be altered, reducing disputes and fraudulent transactions.\nCitizens have legal protection over their land, safeguarding their property rights.\nElimination of Middlemen and Corruption\n\nPreviously, middlemen and bribes were common in land transactions.\nNow, direct and digital access to records removes intermediaries, ensuring corruption-free processes.\nFinancial Empowerment of Farmers and Landowners\n\nFaster loan approvals: Banks can verify land ownership instantly, helping farmers secure loans without delays.\nQuick access to government schemes: Farmers and rural families can now apply for subsidies and welfare programs without document-related delays.\nInclusivity and Accessibility for Marginalized Communities\n\nSpecial efforts were made to digitize records of tribal and rural communities, ensuring land rights for all.\nWomen-led teams helped scan and upload records, promoting gender inclusion and employment.\nReduced Physical Travel and Bureaucratic Visits\n\nCitizens can access documents from local tehsil offices, avoiding long-distance travel to district headquarters.\nThe system is paperless and digital, reducing manual paperwork for citizens.\nDisaster-Proof Security for Citizen Records\n\nNo risk of document loss due to floods, fires, or natural disasters.\nCitizens can retrieve documents anytime, anywhere, ensuring long-term data security.\nCitizen Awareness and Capacity Building\n\nAwareness campaigns at Gram Panchayats and Tehsil offices educate citizens on digital land record access.\nWorkshops and community meetings ensure citizens understand how to use the digital system.\nScalability for Future Citizen Services\n\nThe blockchain-based system can be expanded to integrate other citizen services such as property tax payments, land mortgage approvals, and legal dispute resolution.",
                "Financial_outlay": 2,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Digital Transformation Requires Strong Leadership and Policy Support\nThe success of this initiative was driven by proactive leadership from the district administration and strong collaboration with the Revenue Department.\nPolicy alignment with DILRMP (Digital India Land Records Modernization Program) ensured institutional support for scaling the project.\n2. Blockchain is a Game-Changer for Governance and Public Trust\nUnlike conventional digital record-keeping, blockchain technology eliminated the risk of tampering, ensuring trust and transparency in land ownership records.\nCitizens now have permanent, secure, and easily accessible land documents, reducing disputes and corruption.\n3. Citizen-Centric Approach is Key to Adoption\nSimple user interfaces and API-driven access made the system citizen-friendly, reducing dependency on intermediaries.\nGram Sabha meetings and awareness campaigns helped citizens understand the new system, increasing trust in the digital land records.\n4. Capacity Building is Essential for Smooth Implementation\nRevenue officers, tehsil staff, and Gram Panchayats needed training to effectively use the blockchain-based system.\nWomen-led data entry teams played a crucial role in scanning and uploading documents, promoting digital literacy and inclusion.\n5. Digital Infrastructure Must Be Robust and Scalable\nA strong IT backbone (servers, storage, and security protocols) was essential for seamless access and real-time verification of records.\nAPI integration with banks and government offices enabled faster loans, property transactions, and service delivery.\n6. Eliminating Bureaucratic Delays Increases Efficiency\nEarlier, land record retrieval took weeks, causing frustration and inefficiencies. With real-time blockchain access, processing time reduced to minutes, drastically improving governance efficiency.\n7. Transparency and Accountability Reduce Corruption\nThe removal of manual processes and middlemen ensured that land transactions were secure and tamper-proof, reducing fraud and bribery.\nEvery transaction is permanently logged, making officials accountable for service delays or mismanagement.\n8. Disaster-Proof Land Record Management is Essential\nDigital records on blockchain eliminate the risk of document loss due to floods, fires, or disasters, ensuring continuity of governance.\n9. Public-Private Collaboration Enhances Execution\nTechnical partnerships helped in implementing secure blockchain protocols and ensuring smooth system integration.\nFuture collaborations with fintech firms and banks can further improve service efficiency and loan disbursement for landowners.\n10. Scalability and Replicability Should Be Built-In\nThe Dantewada model sets a benchmark for other districts and states to implement similar blockchain-based land record management systems.\nA replication toolkit has been created, making it easier for other governments to adopt and scale this initiative.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Yes, the blockchain-based land record digitization initiative in Dantewada is highly replicable and can be scaled across other districts and states. The model ensures tamper-proof, transparent, and efficient land governance while eliminating fraud and bureaucratic delays.\n\n1. Key Factors Enabling Replication\nA. Technology Framework\nBlockchain Integration: Provides tamper-proof and secure digital records, eliminating fraudulent land transactions.\nAPI-Driven System: Enables seamless verification of land records by banks, courts, and revenue offices, improving financial inclusion.\nAutomated Record Retrieval: Citizens can access land records in under 15 minutes, reducing dependency on intermediaries.\nB. Implementation Toolkit for Other Districts\nStep-by-Step Digitization Workflow for scanning and storing historical land records on blockchain.\nGuidelines for API Integration to enable banks, revenue offices, and public departments to access records securely.\nStandard Operating Procedures (SOPs) for capacity building, training government officials, and citizen awareness campaigns.\nC. Financial Model for Replication\nThe project was funded under Digital India Land Records Modernization Program (DILRMP) with state revenue modernization support.\nOther districts can adopt a similar funding structure by integrating District Mineral Foundation (DMF) or state e-governance grants.\nD. Institutional Collaboration\nRevenue and Land Records Department: Core implementing agency.\nTechnical Partners (NIC, IT Agencies): Providing blockchain infrastructure and API setup.\nGram Panchayats & Local Governance Bodies: Ensuring citizen engagement and accessibility.\nWomen-Led Data Entry Teams: Scanning and digitizing historical land records.",
                "Replication_Strategy_for_state": "Implementation Roadmap for State-Wide Replication\nPhase 1: Planning & Policy Alignment (3-6 Months)\nState-Level Policy Framework\n\nAlign with Digital India Land Records Modernization Program (DILRMP) and state revenue modernization policies.\nIssue state-level government orders (GOs) for blockchain integration in land records.\nStakeholder Consultation & Institutional Setup\n\nForm a State Blockchain Land Record Task Force (Revenue Department, NIC, IT Experts, and District Administrations).\nIdentify pilot districts (starting with tribal/rural areas where land disputes are common).\nTechnology Infrastructure Planning\n\nDefine state-level blockchain framework (on-premise vs. cloud-based blockchain servers).\nDevelop a unified API-driven system for bank, revenue, and tehsil office integration.\n Funding Allocation & Budget Planning\n\nSecure funding from DILRMP, DMF, and state e-governance funds.\nExplore public-private partnerships (PPPs) for advanced blockchain security features.\nPhase 2: Pilot Implementation in Select Districts (6-12 Months)\nDigitization of Land Records in Pilot Districts\n\nPrioritize districts with high land disputes, slow processing, and frequent manual errors.\nDeploy women-led data entry teams for scanning, encryption, and blockchain embedding of records.\n Capacity Building & Training for Government Officials\n\nConduct state-wide training programs for revenue officers, tehsil staff, and Gram Panchayat officials.\nDeploy district IT task forces to support training and implementation.\n Develop & Test State-Wide Citizen Portal\n\nIntegrate a state-wide land record portal with 24/7 citizen access to land records.\nConduct public awareness campaigns through Gram Sabhas, radio, and print media.\nGrievance Redressal Mechanism Establishment\n\nLaunch state-wide land record grievance redressal helpline for issue resolution.\nSet up district-level blockchain land record helpdesks.\nPhase 3: Full-Scale State Implementation (12-24 Months)\n Expansion to All Districts\n\nScale blockchain-based digitization across all revenue villages and tehsils in the state.\nEnable real-time API verification for all state revenue offices, banks, and legal institutions.\nIntegration with Government Schemes & Services\n\nLink blockchain land records with state welfare schemes, loan approvals, and financial institutions.\nEnable property tax automation and faster caste certificate issuance.\nMonitoring, Evaluation & Scalability Assessment\n\nEstablish real-time dashboards for monitoring blockchain land transactions.\nConduct third-party audits to ensure system security and efficiency.\nDisaster-Proofing and Continuous System Updates\n\nEnsure secure cloud-based backups for disaster resilience.\nPlan periodic updates and security patches for blockchain system integrity.\n2. Key Enablers for State-Wide Success\n🔹 Legal and Policy Reforms: Amend state land record policies to include blockchain security as a mandate.\n🔹 Technical Infrastructure: Deploy state-level blockchain servers and a scalable API-driven architecture.\n🔹 Capacity Building: Conduct state-wide training for revenue officials, Gram Panchayats, and IT personnel.\n🔹 Public Awareness & Digital Literacy: Ensure citizens are educated on accessing their land records digitally.\n🔹 Financial Sustainability: Secure long-term government funding and explore PPP models for blockchain maintenance.\n\n3. Expected State-Level Outcomes\nTamper-Proof Land Records: 100% secured land records, eliminating fraud and disputes.\nFaster Service Delivery: Land record retrieval time reduced from weeks to minutes.\nImproved Financial Inclusion: Farmers and landowners get instant verification for loans and government schemes.\nCorruption-Free Land Transactions: Eliminates middlemen and manual record manipulation.\nDisaster-Resilient Governance: Secure land records even in floods, fires, or natural disasters.",
                "Any_other_information_relevant_to_the_innovation": "Yes",
                "Other_Information": "NA",
                "Key_achievements_impact": "100% Digitization of 7.16 Lakh Land Records (1950s–2024) – Instant, secure access to historical land documents.\n\n Faster Land Record Processing – Retrieval time reduced from 2-3 weeks to 15 minutes, caste certificate issuance cut from 20-30 days to 1-2 days.\n\nCorruption-Free Transactions – Eliminated middlemen and fraud, ensuring transparent, accountable land governance.\n\n Faster Loan Approvals & Financial Inclusion – Banks can instantly verify land ownership, boosting farmer access to credit and subsidies.\n\nLand Dispute Reduction & Encroachment Prevention – Secure blockchain authentication ensures ownership protection and faster resolution.\n\nDisaster-Proof Land Records – Records remain intact and accessible during floods, fires, and other calamities.\n\nScalable & Replicable Model – Recognized as a best practice for national-level adoption in land governance reforms.",
                "Individual_case_study": "Ramesh Sahu, a 42-year-old farmer from Dantewada, struggled for years due to delays in land record retrieval and loan approval issues. His land documents were stored in manual records at the tehsil office, and he often had to make multiple visits, wait for weeks, and pay intermediaries just to access them.\n\nChallenges Before Blockchain Implementation\nLost Time & Delays: Land record retrieval took over 3 weeks, delaying his Kisan Credit Card loan.\nDependence on Middlemen: He had to bribe agents to speed up the document verification process.\nLoan Rejection: The bank rejected his loan application due to lack of quick land ownership proof.\nFear of Encroachment: With no easy access to his land title, he faced disputes with neighbors over boundary claims.\nImpact of Blockchain Land Record Digitization\nInstant Land Record Retrieval: Ramesh accessed his digital land record in 15 minutes from the nearest Gram Panchayat office.\nFaster Loan Approval: The bank instantly verified his ownership using the blockchain portal, approving his Kisan Credit Card loan within 2 days.\nNo Middlemen, No Bribes: The tamper-proof system eliminated the need for agents, saving him time and money.\nLegal Protection Against Encroachment: With a secure digital proof of ownership, he legally resolved his land dispute without court delays.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Dantewada",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Balmitra",
                "Nodal_Officer_for_Innovation": "District Mission Coordination",
                "Nodal_Dept_of_Innovation": "Samagra Shiksha",
                "Category": "NA",
                "Problem_Addressed": "The Bala Mitra Program addresses critical challenges in child literacy, governance participation, and community-driven education, particularly in rural and tribal areas. Many children struggle with foundational learning gaps due to limited access to quality educational resources and lack of structured after-school support. The absence of safe and engaging learning spaces further restricts their academic growth. Additionally, children’s voices are often missing from local governance, resulting in inadequate prioritization of their educational needs in village development plans. Low community involvement, especially among parents with limited literacy, further exacerbates the problem, leading to high dropout rates and poor school retention. To tackle these issues, the Bala Mitra Program establishes Bala Mitra Library cum Activity Centers (BLCACs) as safe learning hubs, engages local youth as mentors through the Bala Mitra Fellowship, and institutionalizes Bala Gram Sabhas to integrate children into governance discussions. Additionally, the program leverages digital tracking tools to monitor school attendance and literacy progress while fostering parental and community engagement through structured initiatives. This multi-layered approach ensures a sustainable, child-friendly ecosystem that enhances literacy, strengthens governance participation, and builds a community-driven education model at the grassroots level.",
                "Existing_situation_before_the_innovation": "Before the introduction of the Bala Mitra Program, children in rural and tribal areas faced significant challenges in accessing quality education and participating in governance. Foundational learning gaps were prevalent due to inadequate teaching resources, lack of after-school support, and limited exposure to books and engaging learning materials. The absence of dedicated learning spaces meant that children had no safe environment for educational activities outside school hours, leading to declining interest in academics and higher dropout rates.\nFurthermore, children s voices were largely unheard in local governance structures, and their educational needs were often overlooked in village development planning. The lack of structured platforms for child participation resulted in minimal community awareness and engagement in their holistic development. Parents, especially those with limited literacy, had little involvement in their children s learning journey, leading to weak accountability in education. Additionally, school attendance was inconsistent, and there was no systematic mechanism to track literacy progress, making it difficult to address learning gaps effectively.\nOverall, the pre-existing situation was characterized by low literacy levels, minimal child participation in governance, and weak community engagement in education, creating a cycle of educational deprivation and missed opportunities for children’s empowerment.",
                "Innovation_Detail": "The Bala Mitra Program is a community-driven initiative designed to bridge foundational learning gaps and enhance child participation in local governance. It introduces village-level learning centers, where children receive academic support, engage in interactive activities, and develop leadership skills in a structured yet informal environment.\n\nKey features of the innovation include:\n\nVillage-Based Learning Centers – Each village establishes a Bala Mitra Kendra, operated by trained volunteers or community educators. These centers provide after-school support, helping children strengthen their literacy and numeracy skills through engaging methods such as storytelling, activity-based learning, and digital resources.\n\nChild Participation in Governance – The program creates Bala Sabha (Children’s Assemblies), where children discuss local issues, propose solutions, and present their perspectives in Gram Sabha meetings. This fosters early leadership and civic awareness.\n\nCommunity Involvement & Ownership – Parents, local youth, and village leaders are actively involved in monitoring and supporting the centers, ensuring sustainability and local accountability. The initiative also aligns with existing government programs to maximize impact.\n\nMentorship & Volunteer Engagement – The program recruits Bala Mitras (peer mentors or local volunteers) who assist children in their learning journey, creating a supportive peer-learning ecosystem.\n\nIntegration with Government Initiatives – The program aligns with national education missions such as NIPUN Bharat, reinforcing foundational learning goals and improving school retention rates.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "Yes",
                "Details": "NA",
                "Outcomes": "The Bala Mitra Program has led to significant improvements in both education and child participation in governance. The key outcomes observed include:\n\nEnhanced Foundational Learning – Children attending the Bala Mitra Kendras have shown notable improvements in literacy and numeracy skills. The use of interactive learning methods has made education more engaging, leading to better retention and comprehension.\n\nIncreased School Attendance & Retention – By providing additional learning support, the program has helped reduce dropout rates and improve regular school attendance, particularly in LWE areas where educational challenges are more pronounced.\n\nEmpowered Child Leadership – Through Bala Sabhas, children actively participate in local governance by voicing concerns and proposing solutions. This has fostered early civic engagement, leadership skills, and a sense of responsibility among young participants.\n\nGreater Community Involvement – The initiative has strengthened community participation in children s education, with parents, local youth, and village leaders taking an active role in monitoring and supporting learning centers.\n\nSustainability & Local Ownership – The involvement of local Bala Mitras (volunteers and peer mentors) has ensured that the program remains community-driven and self-sustaining, reducing dependency on external resources.\n\nAlignment with Government Education Initiatives – The program complements NIPUN Bharat and other national education policies, helping villages meet foundational learning goals and bridging gaps in early education.\n\nPositive Behavioral & Social Impact – Children enrolled in the program have shown increased confidence, communication skills, and problem-solving abilities, preparing them for higher education and future responsibilities.",
                "Citizen_Centricity": "The Bala Mitra Program adopts a citizen-centric approach by actively involving children, parents, and the local community in its implementation and decision-making. It empowers children through Bala Sabhas (Children’s Assemblies), where they can voice their concerns and contribute to solutions. The program ensures localized and culturally relevant education, making learning more engaging and effective. Parental involvement is emphasized through regular meetings, fostering awareness and long-term impact. Collaboration with Gram Panchayats, School Management Committees (SMCs), and Anganwadis strengthens integration with government initiatives. By being flexible, inclusive, and responsive to real-time feedback, the program ensures that every child, including first-generation learners and working children, has access to quality education, promoting sustainable community-driven transformation.",
                "Financial_outlay": 2465800,
                "Cost_Saving_from_the_project": 1,
                "Lesson_Learnt": "The Bala Mitra Program has provided valuable insights into implementing community-driven educational initiatives. One key lesson is the importance of stakeholder engagement, where active participation from children, parents, teachers, and local governance ensures sustainability. The program highlighted the need for contextualized learning, demonstrating that education tailored to local culture and language significantly improves engagement and retention. Another takeaway is the power of decentralized decision-making, allowing communities to take ownership and drive impactful changes. The initiative also reinforced that continuous monitoring and adaptability are essential for long-term success, as real-time feedback helps refine strategies. Lastly, it underscored the role of technology and innovation in bridging learning gaps, proving that structured interventions can bring measurable improvements in education for marginalized communities.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "Government Support: Secure approval from state education and child development departments.\nPilot Expansion: Start in selected districts with similar challenges, expanding gradually.\nTraining: Develop standardized training for teachers and local facilitators.\nCustomization: Adapt materials to local languages and contexts, involving communities for ownership.\nTechnology Use: Implement digital tools for monitoring and evaluation.\nCollaboration: Partner with NGOs and community leaders for support.\nMonitoring & Evaluation: Set up performance indicators for tracking progress and making improvements.\nSustainability: Integrate the program into the state curriculum and secure funding for long-term impact.",
                "Any_other_information_relevant_to_the_innovation": "Yes",
                "Other_Information": "NA",
                "Key_achievements_impact": "Improved Access to Education: Increased enrollment and participation of children in learning activities, particularly in underserved and remote areas.\nEnhanced Learning Outcomes: Students demonstrated improved academic performance, particularly in foundational subjects like literacy and numeracy.\nCommunity Engagement: The program fostered strong community involvement, with parents and local leaders actively supporting education initiatives.\nTeacher Empowerment: Teachers received specialized training, enhancing their skills and confidence in delivering quality education.\nIncreased Awareness of Child Rights: The program raised awareness about child rights, safety, and welfare, contributing to a better understanding of the importance of education.\nSustainability: With the integration of technology and community-based approaches, the program has set a foundation for long-term sustainability and expansion.\nInclusive Education: The program promoted inclusivity by reaching marginalized and vulnerable children, ensuring equal learning opportunities.\nReplication Readiness: The success of the program in initial districts has paved the way for potential statewide and national scaling.",
                "Individual_case_study": "In one of Dantewada s remote villages, 10-year-old Aarti faced significant barriers to education due to a lack of infrastructure and teaching resources. Through the Bala Mitra Program, mobile learning units and digital platforms were introduced, along with teacher training to improve pedagogical methods. Aarti s academic performance improved, and she became more engaged in her studies and extracurricular activities. Her parents, now educated about their child s educational rights, became more supportive of her learning. Aarti is now on track to complete her education and dreams of becoming a teacher, showing the transformative impact of the program on her and her community.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Dantewada",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "Mobile Veterinary Unit",
                "Nodal_Officer_for_Innovation": "CEO-Zila Panchayat, Balrapur",
                "Nodal_Dept_of_Innovation": "पशुधन विकास विभाग, बलरामपुर-रामानुजगंज (छ.ग.)",
                "Category": "NA",
                "Problem_Addressed": "Before the implementation of the Mobile Veterinary Unit, livestock owners in remote areas faced significant challenges in accessing veterinary services due to:\n•\tLack of transportation facilities, making it difficult for poor farmers to reach veterinary hospitals.\n•\tAbsence of doorstep treatment, leading to delays in critical care and higher livestock mortality.\n•\tLimited awareness of government schemes, resulting in low utilization of available benefits.\n•\tInfrequent vaccination and deworming, increasing the spread of preventable diseases among livestock.\nThe lack of timely treatment was causing economic losses to farmers and negatively impacting livestock health and productivity.",
                "Existing_situation_before_the_innovation": "•\tVeterinary hospitals were primarily located in urban or semi-urban areas, making access difficult for farmers in remote villages.\n•\tFarmers had to travel long distances for treatment, leading to delays in care.\n•\tDue to cost constraints, many farmers did not seek medical attention for their livestock.\n•\tThe absence of regular vaccination, deworming, and disease surveillance led to high disease prevalence.",
                "Innovation_Detail": "The Mobile Veterinary Unit (डटन) was launched on 10/09/2023 to provide doorstep veterinary services in remote areas of Balrampur-Ramanujganj district. Each unit conducts three camps daily in different villages, offering:\n•\tOn-the-spot veterinary treatment\n•\tFree medicine distribution\n•\tSterilization and artificial insemination\n•\tDisease sample collection and testing\n•\tVaccination and deworming\n•\tAwareness and promotion of government livestock schemes\nKey Achievements:\nSince its launch, the initiative has provided:\n•\t89,870 treatments\n•\t56,740 medicine distributions\n•\t199 artificial inseminations\n•\t5,394 sterilizations\n•\t28,389 sample tests\n•\t59,516 vaccinations\n•\t7,059 village-level camps conducted\nThis proactive, mobile approach has significantly improved livestock health, reduced disease burden, and enhanced farmer participation in government programs.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "•\tImproved access to veterinary care, reducing livestock mortality in remote areas.\n•\tCost savings for farmers, as they no longer need to travel long distances for veterinary services.\n•\tIncreased vaccination coverage, reducing the prevalence of livestock diseases.\n•\tHigher awareness and adoption of government livestock schemes.\n•\tImproved productivity and economic stability for livestock farmers.",
                "Citizen_Centricity": "•\tProvides free veterinary services at the doorstep of marginalized farmers.\n•\tEnsures timely treatment, preventing economic losses due to livestock deaths.\n•\tEmpowers rural communities by promoting disease prevention and livestock management best practices.\n•\tHelps increase livestock productivity, contributing to rural economic development.",
                "Financial_outlay": 9673000,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "•\tMobile veterinary services effectively bridge the healthcare gap in rural areas.\n•\tNeed for alternative transport solutions (bikes, cycles, or community-supported animal carts) in non-motorable areas.\n•\tCommunity involvement and trained local volunteers can help expand outreach.\n•\tGPS tracking and SMS alerts can improve service efficiency and scheduling.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "•\tExpansion to other districts with similar geographical and socio-economic challenges.\n•\tIntegration with digital platforms for tracking, telemedicine, and appointment booking.\n•\tCollaboration with panchayats and farmer cooperatives for local support.\n•\tCustomized mobile units (bikes, smaller vehicles) for non-motorable areas.",
                "Replication_Strategy_for_state": "•\tExpansion to other districts with similar geographical and socio-economic challenges.\n•\tIntegration with digital platforms for tracking, telemedicine, and appointment booking.\n•\tCollaboration with panchayats and farmer cooperatives for local support.\n•\tCustomized mobile units (bikes, smaller vehicles) for non-motorable areas.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "•\t7,059 village camps organized, reaching thousands of farmers.\n•\tImproved livestock health and disease prevention through large-scale vaccination drives.\n•\tIncreased awareness and participation in government livestock schemes.\n•\tPositive economic impact on rural farmers due to better livestock productivity.",
                "Individual_case_study": "Beneficiary Profile\nName: Kalmol Kaushik\nVillage: Bada\nBlock: Rajpur\nLivelihood: Small-scale dairy farming\nBackground\nKalmol Kaushik, a dairy farmer from Bada village in Rajpur block, depends on cattle rearing as a primary source of income. Like many farmers in remote areas, he faced challenges in accessing veterinary services, particularly advanced reproductive technologies like artificial insemination. Limited access to quality breeding facilities often resulted in low-productivity livestock, affecting milk yield and income.\n\nIntervention by Mobile Veterinary Unit (MVU)\nOn February 19, 2024, Kalmol availed the artificial insemination service provided by the Mobile Veterinary Unit (MVU). Veterinary experts visited his farm, examined his cow for suitability, and performed artificial insemination using high-quality Sahiwal crossbred semen.\n\nThe MVU team also provided guidance on:\n\nPost-insemination care, including proper nutrition and monitoring.\nRegular health check-ups to ensure a successful pregnancy.\nVaccination and deworming to prevent infections and support fetal growth.\nOutcome\nAfter a healthy gestation period, Kalmol s cow gave birth to a strong and healthy male calf of the Sahiwal crossbreed on November 28, 2024. The improved breed is known for its higher milk productivity and better adaptability to local conditions.\n\nImpact on Farmer’s Livelihood\nBetter Livestock Quality: The Sahiwal crossbred calf is expected to grow into a high-yielding dairy animal.\nIncreased Income Potential: Improved breed quality will contribute to higher milk production in the future.\nAccess to Advanced Veterinary Services: Kalmol now has greater awareness of government veterinary programs and intends to continue using these services for his livestock.\nConclusion\nKalmol Kaushik’s case highlights the significant impact of Mobile Veterinary Units in improving livestock productivity through modern breeding techniques. By bringing veterinary services to the doorstep of rural farmers, the MVU initiative is helping enhance income opportunities and strengthen the rural dairy sector.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Balrampur",
                "Video": "",
                "Presentation": "NA",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "Door-to-Door Health Checkups & Health Camps for Particularly Vulnerable Tribal Groups (PVTGs)",
                "Nodal_Officer_for_Innovation": "CEO- Zila Panchayat, Balrampur",
                "Nodal_Dept_of_Innovation": "Department of Health & Family Welfare, Balrampur (Chhattisgarh)",
                "Category": "NA",
                "Problem_Addressed": "Balrampur district is home to Particularly Vulnerable Tribal Groups (PVTGs) such as the Pando and Pahadi Korwa tribes, who have limited access to healthcare services due to:\n•\tGeographically inaccessible villages with no health infrastructure.\n•\tLack of awareness about modern healthcare facilities, leading to reliance on traditional healing practices (witch doctors, faith healing, etc.).\n•\tHigh prevalence of communicable diseases due to inadequate medical intervention.\n•\tDelayed treatment of serious illnesses, resulting in increased mortality rates.",
                "Existing_situation_before_the_innovation": "•\tIn Ramanujganj block, 2 villages were completely inaccessible, and 12 villages were high-risk areas for epidemics.\n•\tIn Wadrafnagar block, 3 villages were inaccessible, and 7 villages were epidemic-prone.\n•\tDue to lack of awareness and limited health infrastructure, tribal communities relied on traditional healing methods, which often worsened health conditions rather than improving them.\n•\tMortality rates remained high, as people were reluctant to visit health centers and relied on unscientific treatment methods.",
                "Innovation_Detail": "To address these challenges, the Door-to-Door Health Checkup Initiative and Mobile Health Camps were launched across Balrampur district.\n•\tHealth workers conduct home visits in tribal villages to provide basic health checkups and treatment.\n•\tHealth camps are organized in remote locations to provide free medical consultation, screening, and medicine distribution.\n•\tPatients requiring advanced care are referred to Ambikapur Medical College for specialized treatment.\n•\tKey achievements (01.04.2024 - 23.02.2025): \no\t2,087 health camps were organized.\no\t79,851 individuals were screened and treated.\no\t126 critical patients were referred for advanced diagnosis and treatment.\no\tA dedicated lab technician was appointed at Ambikapur Medical College to ensure seamless treatment for referred patients.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "•\tSignificant improvement in access to healthcare for vulnerable tribal communities.\n•\tReduction in dependency on traditional healing practices, leading to better health outcomes.\n•\tIncreased early detection and treatment of serious diseases, reducing mortality rates.\n•\tEnhanced health awareness, encouraging people to avail of government healthcare services.\n•\tSuccessful implementation of the Ayushman Bharat scheme, providing free treatment for critical patients.",
                "Citizen_Centricity": "•\tFree healthcare services are now available at the doorstep of marginalized tribal communities.\n•\tHealth camps have provided timely diagnosis and treatment, reducing preventable illnesses.\n•\tIncreased health literacy, encouraging people to seek professional medical help instead of relying on superstitions.\n•\tBetter referral system, ensuring critical patients receive specialized care.",
                "Financial_outlay": 600000,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "•\tDoor-to-door healthcare services are highly effective in reaching underserved communities.\n•\tMore awareness campaigns are required to educate people about modern healthcare.\n•\tDedicated infrastructure for referred patients is necessary to ensure timely treatment.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "•\tScaling the initiative to other districts with similar geographical and socio-economic conditions.\n•\tDeploying mobile health teams in remote areas for regular health checkups.\n•\tStrengthening referral networks and lab facilities at medical colleges.\n•\tExpanding awareness campaigns about government health schemes.",
                "Replication_Strategy_for_state": "•\tScaling the initiative to other districts with similar geographical and socio-economic conditions.\n•\tDeploying mobile health teams in remote areas for regular health checkups.\n•\tStrengthening referral networks and lab facilities at medical colleges.\n•\tExpanding awareness campaigns about government health schemes.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "•\t2,087 health camps conducted, benefiting thousands of people.\n•\t79,851 individuals received medical checkups and treatment.\n•\t126 critical patients were referred for specialized care, all receiving free treatment.\n•\tTribal communities are now more aware of government healthcare services, reducing their reliance on traditional healers.",
                "Individual_case_study": "NA",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Balrampur",
                "Video": "",
                "Presentation": "NA",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "E-Awas Sangwari",
                "Nodal_Officer_for_Innovation": "Miss Divya Agarwal",
                "Nodal_Dept_of_Innovation": "Zila Panchayat, Mining , Revenue Department",
                "Category": "NA",
                "Problem_Addressed": "At present, under Chhattisgarh Rural Mineral Rules 2015 and Chhattisgarh Rural      Mineral General Sand Excavation and Business Rules 2019, there is no provision regarding providing rural mineral sand and other necessary materials to the beneficiaries of Pradhan Mantri Awas Yojana.\nThe beneficiaries were obtaining sand supply at their own level from the approved sandmines operating in the district.\nSince the beneficiary of the house did not have a formal letter for sand extraction, he was facing action from the Mineral/ Revenue/ Forest Department for illegal transportation and excavation.\nDue to non-completion of housing construction of beneficiaries on time, widespread difficulties are arising.\nThe state government is not successfully implementing the instructions to provide royalty free sand to the beneficiaries of the housing scheme.\nThe beneficiary had to purchase sand through a sand supplier due to which he had to buy sand at a higher price",
                "Existing_situation_before_the_innovation": "Pradhan Mantri awas yojana gamin houses where not construct at prescribed time, beneficiaries were facing problems to get raw materials for house construction.\nIllegal sand mining were taken place at river, haphazardly process were adopted local suppliers  were facing unwanted consequences with hand and accendibilities.",
                "Innovation_Detail": "Under Pradhan Mantri Awas Yojana Gramin, the beneficiaries were facing problems in housing construction due to non-availability of construction material, masons and centering plate, at the same time they were available at higher prices. Due to which Awas construction was not being completed on time. Also, the actual physical condition of the houses under construction was not available on time.\nE-Awas Sangwari app was created by the district administration with the aim of providing construction materials to the housing beneficiaries at reasonable prices and easily. Through the e-Awas Sangwari app, slips generated for sand excavation for house construction for the beneficiaries. Also, the beneficiaries get information about masons, self-help groups having centering plates, vendors and material suppliers available in their village or nearby villages.\nInformation about the actual physical condition of the houses under construction under the Pradhan Mantri Awas Yojana (Rural) becomes available through the e-Awas Sangwari app.\nBeneficiaries were facing problem to construct their houses under the Pradhanmantri Awas yojana gramin and the houses were not constructing at pace manner, no real time data was uploading to the implementing agencies. District Authority plane to facilitate the beneficiaries in all necessary aspect. Then district authority mapped traders, sand mines, local suppliers, beneficiaries, awas mitra, rojgar sahayak as stake holder to construct the houses of beneficiaries. \nProcess Flow and data flow of the initiative in e-Governance may be elaborated Beneficiary Data upload,Mason data upload,Traders data upload Centering providers data upload User details upload Login created Permission generation Checking permission by mining department, Beneficiary Data upload,Mason data upload ,Traders data upload \nCentering providers data upload User details upload.\nFeatures Of Application\nTo make e-ret Sangwari Mobile Application 1.0 more accessible and to get the materials required for building construction, e-Awas Sangwari Mobile Application 2.0 app has been implemented.\nUnder Awas Sangwari Mobile Application 2.0, information about bricks/centering along with information about local mason traders and fly ash brick manufacturers is being made available through women self-help groups.\nThrough this application, information about the service providers and local traders required to complete the construction work at the Gram Panchayat  level is being available to the beneficiary at a single click.\nUnder this mobile application, the employment assistant of the Gram Panchayat and the technical assistant of the district are registering the desired information regarding the beneficiary and providing sand as per the requirement.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "The E-Awas Sangwari Mobile Application 2.0 in Baloda Bazar-Bhatapara district, Chhattisgarh, is part of a digital initiative aimed at improving transparency, accessibility, and efficiency in the implementation of the Pradhan Mantri Awas Yojana (PMAY) and other housing schemes in rural areas. The outcomes of this application in the district have been significant in various ways:\n1.Improved Accessibility: The app has made it easier for residents in rural areas of Baloda Bazar-Bhatapara to apply for government housing schemes, track the progress of their housing applications, and stay updated on the status of their houses under the PMAY.\n2.Real-time Updates: Beneficiaries can receive real-time updates about their applications and construction progress, which has enhanced transparency and reduced misinformation about the status of their housing construction.\n3.Simplified Application Process: The application process for housing schemes has been simplified, allowing people to easily submit their documents, check eligibility, and monitor progress through their mobile phones, reducing the need for physical visits to government offices.\n4.Reduced Corruption: By offering a transparent and digital platform, the app has minimized the chances of corruption and middlemen involvement, ensuring that the benefits of the housing schemes reach the intended beneficiaries.\n5.Community Engagement: The mobile app also fosters greater engagement with the local community, as residents can quickly address queries or concerns through the platform, leading to better communication between the administration and the public.\n6.Timely Disbursement of Funds: The app has enabled quicker processing and disbursement of funds for housing construction, ensuring that the beneficiaries can start and complete their housing projects on time.\nOverall, the implementation of the E-Awas Sangwari Mobile Application 2.0 in Baloda Bazar-Bhatapara has contributed significantly to improving the delivery of government housing schemes and has helped in achieving the goals of providing affordable housing for all.",
                "Citizen_Centricity": "The initiative \"\"Citizen Centricity for E Awas Sangwari 2.0\"\" in Baloda Bazar-Bhatapara, Chhattisgarh, likely refers to an upgraded phase of the E Awas Sangwari Scheme, which is focused on providing affordable housing to the residents, particularly targeting economically weaker sections and low-income groups. This program is an effort to ensure housing for all citizens in the region, in line with national and state-level policies.\nKey Points of Citizen-Centric Approach in E Awas Sangwari 2.0:\n1.User-Friendly Online Platform:\nE Awas Sangwari 2.0 introduces an accessible, online application process that allows citizens to apply for housing from the comfort of their homes. This digital platform ensures transparency and quicker processing of applications.\n2.Inclusion of Citizen Feedback-\nThe initiative emphasizes the inclusion of community members  needs and preferences during the design and planning stages. Citizens are encouraged to provide feedback, making the program more responsive to local needs.\n3.Simplified Application Process-\nThe process is designed to be straightforward, with clear instructions and simplified documentation requirements. This ensures that even people with limited knowledge of digital platforms can successfully apply for the housing scheme.\n4.Transparency and Monitoring-\nThrough the citizen-centric model, regular updates and progress reports about the status of applications, allotments, and construction are made available online. This helps build trust and accountability in the program.\n5.Affordable Housing for All-\nThe program specifically targets low-income groups, aiming to provide them with affordable housing solutions. The cost is kept within the reach of economically disadvantaged citizens, ensuring that no one is left behind.\n6.Capacity Building and Awareness:\nLocal residents are made aware of the program and provided with the necessary skills to navigate online applications, making the system more inclusive.\nSteps to Participate:\n1.Check Eligibility:\nInterested individuals need to ensure they meet the eligibility criteria set by the program.\n2.Register Online:\nEligible applicants can fill out an online application on the official Chhattisgarh Housing Board (CGHB) portal.\n3.Document Submission-\nAfter registration, necessary documents (such as income proof, Aadhar card, and residence proof) need to be submitted.\n4.Selection and Allotment-\nOnce the applications are processed, housing units are allotted based on a transparent selection system.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "The E-Awas Sangwari Mobile Application 2.0 in Baloda Bazar-Bhatapara district, Chhattisgarh has provided valuable insights and lessons that can be applied to similar digital initiatives in other regions. Here are the key lessons learned from the implementation of this mobile application:\n1. Importance of Accessibility and Inclusivity\n•Lesson: Making government services accessible through mobile applications can significantly improve service delivery, especially in rural areas where traditional access to government offices might be limited. However, it s crucial to ensure that the app is user-friendly for all populations, including those with limited tech literacy or access to smartphones.\n•Outcome: The app has been effective in allowing users to apply, track, and manage their housing applications from their smartphones, but training programs for rural users on how to use such apps effectively could further increase their reach and success.\n2. Enhancing Transparency and Reducing Corruption\n•Lesson: Digital platforms can reduce corruption by providing a transparent system for processing applications and tracking funds. With clear, real-time updates, the platform ensures that beneficiaries are aware of every stage of the housing process.\n•Outcome: The E-Awas Sangwari app has minimized the role of middlemen and reduced corruption, ensuring that the benefits directly reach the intended beneficiaries, without the interference of external parties.\n3. Real-Time Communication and Monitoring\n•Lesson: Real-time updates about application statuses and progress can significantly increase beneficiary satisfaction. This also allows for quick resolution of issues and prevents delays.\n•Outcome: Through the app, users received continuous updates on their applications, which led to increased trust and reduced the need for beneficiaries to make repeated visits to government offices for status checks.\n4. Streamlined Process and Reduced Bureaucracy\n•Lesson: Digitizing the application and approval processes reduces delays and bureaucratic bottlenecks that often occur in manual systems.\n•Outcome: The digital transformation simplified the application process, allowing people to apply from their homes, reducing paperwork and waiting times. It also enabled faster approvals and construction disbursements, making the system more efficient.\n5. Training and Capacity Building Are Essential\n•Lesson: To ensure the app is fully utilized, training sessions for both beneficiaries and government staff on how to use the app effectively are necessary.\n•Outcome: Although the app is beneficial, some users, particularly in rural areas, initially faced difficulties in using the app due to limited exposure to technology. Training sessions for both beneficiaries and local officials helped overcome this barrier.\n6. Customization to Local Needs\n•Lesson: Tailoring digital solutions to local contexts and challenges is vital for their success. The app was specifically designed to meet the unique needs of the rural population in Baloda Bazar-Bhatapara, such as low internet bandwidth, rural infrastructure challenges, and diverse literacy levels.\n•Outcome: The app included features such as offline accessibility and simplified interfaces to cater to the local context, enhancing its effectiveness in rural settings.\n7. Community Engagement and Feedback\n•Lesson: Continuous engagement with the local community and collecting feedback on the app s performance can improve its features and ensure it meets the needs of users. Regular feedback mechanisms also help in addressing any grievances and improving the system over time.\n•Outcome: The app included feedback options that allowed beneficiaries to raise concerns or suggest improvements. The local administration used this feedback to refine the app and resolve any issues promptly.\n8. Scalability and Replicability\n•Lesson: A well-designed app can be scaled and replicated in other districts or states with minor customizations. The success of the E-Awas Sangwari Mobile Application 2.0 in one district proves that such digital solutions can be expanded across different regions.•\tOutcome: The success of this app in Baloda Bazar-Bhatapara has paved the way for similar initiatives in other districts of Chhattisgarh and can serve as a model for other states in India looking to improve government service delivery through technology.\n9. Challenges in Digital Infrastructure\nLesson: While digital platforms are effective, there must be a reliable digital infrastructure to support them, especially in rural and remote areas. Issues like network connectivity, electricity outages, and device availability can hinder the effective use of mobile applications.\nOutcome: Despite improvements in technology, some rural areas still face challenges like poor internet connectivity and power issues, which occasionally impacted app usage. Addressing these infrastructure gaps is essential for broader adoption.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "To replicate the success of the E-Awas Sangwari Mobile Application 2.0 from Baloda Bazar-Bhatapara district in other districts or states, a well-structured Replication Strategy must be designed. This strategy should focus on scaling the app s features, ensuring its effectiveness, and overcoming challenges related to infrastructure, technology adoption, and user engagement.\nReplication Strategy for E-Awas Sangwari Mobile Application 2.0\n1. Assessment of Local Needs and Context\n•Action: Conduct a detailed assessment of the needs and challenges in different districts or states. This includes understanding the local population’s access to mobile phones, internet connectivity, and digital literacy.\n•Goal: Customize the application to meet the unique needs of each region (e.g., rural or urban settings, local languages, or specific infrastructure challenges).\n2. Infrastructure Readiness\n•Action: Assess the digital infrastructure in the target regions. This includes evaluating internet connectivity, mobile network coverage, and the availability of smartphones.\n•Goal: Ensure that the required digital infrastructure is in place, and if necessary, improve connectivity in remote or underserved areas (e.g., through mobile network providers or partnerships with tech companies).\n•Support: Partner with telecom providers to offer solutions for improved internet access in rural areas.\n3. Localized App Design\n•Action: Localize the app to ensure it is culturally relevant and user-friendly for diverse populations. This could involve: \nMultilingual support to cater to different regional languages.\nCustomizing the user interface to meet the literacy levels of the target population.\n•Goal: Ensure accessibility and ease of use, particularly for people who might not be familiar with digital platforms.\n4. Training and Capacity Building\n•Action: Implement training programs for both beneficiaries and government staff to ensure effective use of the app. \nBeneficiaries: Conduct workshops in rural areas to teach people how to use the app for application submissions, progress tracking, and other functionalities.\nGovernment Officials: Train officials in the use of the app to manage applications, track progress, and address beneficiary concerns.\nGoal: Ensure that users, especially in rural or underserved areas, can effectively use the app, maximizing its benefits.\n5. Pilot Project and Feedback Mechanism\nAction: Launch a pilot phase in selected districts or regions before full-scale deployment. This will allow for real-world testing of the app’s effectiveness and identify any issues early on. \nImplement a feedback mechanism within the app to capture user experiences, complaints, and suggestions for improvement.\nGoal: Use pilot results to refine the app, address issues, and ensure it meets the needs of the community.\n6. Collaboration with Local Government and Stakeholders\nAction: Work closely with local governments, district officials, and other stakeholders such as NGOs and community organizations to promote the app and ensure its successful implementation.\nGoal: Garner support from local governments for the app’s rollout and encourage trust and cooperation among beneficiaries.\n7. Digital Literacy Campaign\nAction: Launch campaigns to raise awareness about the app and its benefits, focusing on improving digital literacy among rural communities. \nUtilize existing platforms like community centers, local NGOs, and mobile vans to spread awareness.\nConduct public demonstrations and hands-on training to ensure people understand how to access and use the app.\nGoal: Encourage widespread adoption of the app and overcome potential barriers related to digital illiteracy.\n8. Monitoring and Evaluation\nAction: Establish a robust system for monitoring the app’s use and impact. This includes tracking key performance indicators such as the number of successful applications, progress updates, and user engagement levels.\nGoal: Ensure continuous improvement and alignment with the objectives of the program. This system will also allow for identifying gaps in service delivery and resolving them quickly.\n9. Sustainability and Scalability Plan\nAction: Design a long-term sustainability plan that ensures the app remains functional and beneficial in the long run. \nSecure ongoing funding and resources for maintenance, updates, and user support.\nWork on expanding the app s features, such as integration with other government schemes or payment systems for faster fund transfers.\nGoal: Ensure that the app continues to deliver services effectively after the initial launch phase and can be scaled to other regions.\n10. Data Security and Privacy\nAction: Ensure the app is compliant with data protection regulations and that users  privacy is safeguarded. This includes encrypted data transfer and secure user authentication mechanisms.\nGoal: Build trust among users by ensuring their personal information and application data is port",
                "Replication_Strategy_for_state": "To replicate the success of the E-Awas Sangwari Mobile Application 2.0 from Baloda Bazar-Bhatapara district in other districts or states, a well-structured Replication Strategy must be designed. This strategy should focus on scaling the app s features, ensuring its effectiveness, and overcoming challenges related to infrastructure, technology adoption, and user engagement.\nReplication Strategy for E-Awas Sangwari Mobile Application 2.0\n1. Assessment of Local Needs and Context\n•Action: Conduct a detailed assessment of the needs and challenges in different districts or states. This includes understanding the local population’s access to mobile phones, internet connectivity, and digital literacy.\n•Goal: Customize the application to meet the unique needs of each region (e.g., rural or urban settings, local languages, or specific infrastructure challenges).\n2. Infrastructure Readiness\n•Action: Assess the digital infrastructure in the target regions. This includes evaluating internet connectivity, mobile network coverage, and the availability of smartphones.\n•Goal: Ensure that the required digital infrastructure is in place, and if necessary, improve connectivity in remote or underserved areas (e.g., through mobile network providers or partnerships with tech companies).\n•Support: Partner with telecom providers to offer solutions for improved internet access in rural areas.\n3. Localized App Design\n•Action: Localize the app to ensure it is culturally relevant and user-friendly for diverse populations. This could involve: \nMultilingual support to cater to different regional languages.\nCustomizing the user interface to meet the literacy levels of the target population.\n•Goal: Ensure accessibility and ease of use, particularly for people who might not be familiar with digital platforms.\n4. Training and Capacity Building\n•Action: Implement training programs for both beneficiaries and government staff to ensure effective use of the app. \nBeneficiaries: Conduct workshops in rural areas to teach people how to use the app for application submissions, progress tracking, and other functionalities.\nGovernment Officials: Train officials in the use of the app to manage applications, track progress, and address beneficiary concerns.\nGoal: Ensure that users, especially in rural or underserved areas, can effectively use the app, maximizing its benefits.\n5. Pilot Project and Feedback Mechanism\nAction: Launch a pilot phase in selected districts or regions before full-scale deployment. This will allow for real-world testing of the app’s effectiveness and identify any issues early on. \nImplement a feedback mechanism within the app to capture user experiences, complaints, and suggestions for improvement.\nGoal: Use pilot results to refine the app, address issues, and ensure it meets the needs of the community.\n6. Collaboration with Local Government and Stakeholders\nAction: Work closely with local governments, district officials, and other stakeholders such as NGOs and community organizations to promote the app and ensure its successful implementation.\nGoal: Garner support from local governments for the app’s rollout and encourage trust and cooperation among beneficiaries.\n7. Digital Literacy Campaign\nAction: Launch campaigns to raise awareness about the app and its benefits, focusing on improving digital literacy among rural communities. \nUtilize existing platforms like community centers, local NGOs, and mobile vans to spread awareness.\nConduct public demonstrations and hands-on training to ensure people understand how to access and use the app.\nGoal: Encourage widespread adoption of the app and overcome potential barriers related to digital illiteracy.\n8. Monitoring and Evaluation\nAction: Establish a robust system for monitoring the app’s use and impact. This includes tracking key performance indicators such as the number of successful applications, progress updates, and user engagement levels.\nGoal: Ensure continuous improvement and alignment with the objectives of the program. This system will also allow for identifying gaps in service delivery and resolving them quickly.\n9. Sustainability and Scalability Plan\nAction: Design a long-term sustainability plan that ensures the app remains functional and beneficial in the long run. \nSecure ongoing funding and resources for maintenance, updates, and user support.\nWork on expanding the app s features, such as integration with other government schemes or payment systems for faster fund transfers.\nGoal: Ensure that the app continues to deliver services effectively after the initial launch phase and can be scaled to other regions.\n10. Data Security and Privacy\nAction: Ensure the app is compliant with data protection regulations and that users  privacy is safeguarded. This includes encrypted data transfer and secure user authentication mechanisms.\nGoal: Build trust among users by ensuring their personal information and application data is port",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "Till  11/11/2024, 105 beneficiaries have easily received sand through e-ret Sangwari Mobile Application 1.0.\nTill today 12/02/2025, 6400 beneficiaries have easily received sand through e-Awas Sangwari Mobile Application 2.0.\nUnder the e-Awas Sangwari Mobile Application 2.0, information about masons, women s health groups and local traders/brick manufacturers is being available to the beneficiaries at the local/gram panchayat level.\nAt the local level, employment assistants/technical assistants at Gram Panchayat level have been provided the facility to provide permission for sand excavation to the beneficiaries through this mobile application.\nSelf-employment opportunities are becoming available to local masons and women self-help groups.\nUnder Pradhan Mantri Awas Yojana, construction of houses is being completed on time.\nTill  11/11/2024, 105 beneficiaries have easily received sand through e-ret Sangwari Mobile Application 1.0.\nTill today 12/02/2025, 6400 beneficiaries have easily received sand through e-Awas Sangwari Mobile Application 2.0.\nUnder the e-Awas Sangwari Mobile Application 2.0, information about masons, women s health groups and local traders/brick manufacturers is being available to the beneficiaries at the local/gram panchayat level\nAt the local level, employment assistants/technical assistants at Gram Panchayat level have been provided the facility to provide permission for sand excavation to the beneficiaries through this mobile application.\nSelf-employment opportunities are becoming available to local masons and women self-help groups.\nUnder Pradhan Mantri Awas Yojana, construction of houses is being completed on time.",
                "Individual_case_study": "NA",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Baloda Bazar",
                "Video": "",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Sampark Kendra",
                "Nodal_Officer_for_Innovation": "Abhishek Gupta (Additional Collector)",
                "Nodal_Dept_of_Innovation": "Department of Administrative Reforms and Public Grievances",
                "Category": "NA",
                "Problem_Addressed": "When many common people and citizens in the district used to come to the district office with their problems, their problems were being resolved through Jandarshan. Many rural people in the district used to come to the district office from far and wide with their problems, which used to cost the villagers  time as well as money. With a view to providing convenience to the villagers/citizens, a platform was considered, in which the villagers and citizens could make their demands / problems from their panchayat/their village known to the district administration and departments and their problem could be resolved immediately. In this sequence, the Sampark Kendra was started in District Balodabazar from 08 August 2024.",
                "Existing_situation_before_the_innovation": "1. Villagers come to the district office themselves. 2. Application for the problem had to be submitted physically.3.  After resolving the problem, information was sent through letter. The whole process took 15-20 days. 4. Villagers had to spend money in travelling.",
                "Innovation_Detail": "01.Under the Sampark in the district, a Sampark Kendra was established in the District Collector s Office.\n\n2. The Sampark Kendra number 92018-99925 was issued, where any citizen can contact from 10.00 am to 5.30 pm.\n\n3. In the Sampark Kendra, 10 Gram Panchayats are contacted daily, in which the citizens of the village tell their problems/other issues.\n\n4. All the problems that we receive through phone or from the Sampark Kendra are being resolved within 48 hours. Till date, out of 985 problems, 872 problems have been resolved by the district through the Sampark Kendra.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "01. Villagers do not have to come in person.\n\n2. Villagers/citizens tell their problems through phone/ through the Sampark Kendra.\n\n3. Problems are resolved within 48 hours and information is provided directly to the concerned.\n\n4. Villagers/citizens from the entire village connect to their Sampark Kendra through phone. Hence, they do not have to bear any expenses in travelling.\n\n5. All the departments of the district are assigned a roster for communication in the Sampark Kendra. The Sampark Kendra asks the villagers for communication in 2 time every day. They provide information about the departmental schemes. This helps the villagers to know about the irregularities in the government schemes.\n\n6. Information regarding the approval of new housing of the district during communication in the Sampark Kendra.\n\n7. Taking a review of the departmental schemes.\n\n8. Resolving issues by discussing with people at the ground level. A kind of “social audit” has become possible.\n\nIn this way, the problems of the villagers/citizens are being resolved while staying at home/village. This is an effective method because the officers of the district administration are directly listening to the problems and communicating with them and also informing the villagers about the solutions through contact, which has increased the sense of trust in the government administration among the villagers.",
                "Citizen_Centricity": "A telephone number has been made available in the district for the complaints and demands of the general public, and to connect with the general public on all working days, 10-10 Gram Panchayats are connected through video conferencing, due to which citizens are taking advantage of the facility and taking advantage of the schemes of the administration and other departments.\n\n All the problems that we receive through phone or from the Sampark Kendra are being resolved within 48 hours. Till date, out of 985 problems, 872 problems have been resolved by the district through the Sampark Kendra.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Centralized grievance redressal system improved communication between the public and administration.\n\nEffective use of technology can enhance administrative efficiency and transparency.\n\nCoordination among multiple departments leads to better decision-making and faster issue resolution.\n\nRegular monitoring and review ensure timely grievance resolution.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "This model can be implemented in other districts as it is cost-effective and resource-efficient.\n\nThe state government should maximize the use of existing resources, reducing the need for additional manpower costs.\n\nA technology-driven approach should be adopted to shift the grievance redressal process to a digital platform.\n\nA state-level monitoring cell should be established to oversee the implementation and impact of Sampark Kendra across all districts.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "1. Quick resolution of problems\n2. Saving of time\n3. Saving of money\n4. Direct contact with officials\n5. Information about government schemes and their review\n6. Information about approval of new housing for the district during communication at the Sampark Kendra.\n7. Taking review of the schemes of the department.\n8. Resolving issues by discussing with people at the grassroots level. A kind of “social audit” has become possible.\n9. Monitoring of departmental schemes at the ground level",
                "Individual_case_study": "1. 45 year old Mrs. Mongra Sahu, resident of village Odan who was missing for four years, has been brought back safely from Rajasthan through Sampark Kendra. On 17th September, through Sampark Kendra established in the district, people of Apna Ghar Ashram Bharatpur gave information about the woman to Sampark Kendra District BalodabazarBhatapara. As soon as Sampark Kendra got the information, under the direction of Collector Balodabazar, district officials did trekking and contacted the woman and arrangements were made to bring her back safely and after coming back after 4 years, the woman expressed her gratitude to the district administration.\n\n2. In Maharashtra s Beed district, 27 laborers, including women and children, who were victims of human trafficking, were rescued within 4 days and sent back to their homes. Additionally, 3 children and 11 bonded laborers were repatriated from Karnataka.\n3.  Resolution of Paddy Bonus Amount Dispute in Bank Account\nGram Panchayat: Borsi, Residents: Shri Tilakram Verma and Shri Ramprasad Verma In December 2023, the government credited the paddy bonus amount for the years 2014-15 and 2015-16 into the bank account of Shri Tilakram Verma. However, his younger brother, Shri Ramprasad Verma, was not receiving his rightful share of the amount. As soon as the matter was reported to the Sampark Kendra, the administration intervened and mediated between the two brothers. With coordination from other departments, a resolution was reached, and ₹70,000 was provided to the younger brother. Satisfied with the resolution, Shri Ramprasad Verma expressed his gratitude to the administration.\n\n4.  Resolution of Farmers  Issues at Paddy Procurement Centers\nAddressing Farmers  Concerns at Paddy Procurement Centers\nDuring the paddy procurement process in the district, several farmers reported their grievances. Through the Sampark Kendra, direct communication was established with 166 paddy procurement centers.\nThe Collector and relevant department officials personally interacted with farmers to ensure prompt resolution of their issues. Based on real-time reporting, problems related to procurement centers were resolved immediately. Similarly, grievances related to the Pradhan Mantri Awas Yojana (PMAY) and the Mahtari Vandan Yojana were also addressed through organized discussions.\n\n5. Participation and Real-Time Reporting in Three-Tier Panchayat Elections\nSmooth Monitoring and Transparency in Panchayat Elections\nThe Sampark Kendra played an administrative role during the three-tier Panchayat elections by ensuring real-time reporting. Information received from various Gram Panchayats during the election process was analyzed, and immediate action was taken. The Sampark Kendra effectively monitored the smooth functioning of polling stations, security arrangements, and other administrative matters.\n\n6. \t Coordination with Committees and VLEs in Farmer Registration\nDigital and Administrative Support for Agricultural Interests\nThe Sampark Kendra coordinated with committees and Village Level Entrepreneurs (VLEs) to make the farmer registration process more seamless and transparent. A strong communication system was established to resolve issues faced by farmers during registration. With the support of VLEs and committees, the digital registration process for farmers was simplified.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Baloda Bazar",
                "Video": "",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "HUM HONGE KAMYAAB",
                "Nodal_Officer_for_Innovation": "Sumit Kumar Maravi 9434151270",
                "Nodal_Dept_of_Innovation": "District and Statistics Department, Skill Development, and  Employment Officer",
                "Category": "NA",
                "Problem_Addressed": "There was a lack of information related to career counseling among the youth and students in the district. While trying to improve their careers, they were turning towards drug abuse. To keep such youth away from drug abuse and give them the right direction in their career and life ,a district level platform was considered.\n    \n   Where the youth can be free from drug abuse.\nStay mentally healthy.\n     Get career related information.\n             Keep getting employment related information continuously\n\n1. Lack of career related information among the youth.\n2. Lack of information about jobs based on demand in the present times.\n3. Excessive addiction to drugs and unawareness of their ill effects.\n4. Lack of information about self-employment.\n5. Lack of awareness.",
                "Existing_situation_before_the_innovation": "Before the innovation at Hum Honge Kaamyaab  and the establishment of the Carrier Counselling Center the situation likely involved challenges related to career guidance, job placement, and educational advancement for students and job seekers in the area. Here are some probable aspects of the existing situation\nLack of Career Guidance\n               Students and job seekers in Baloda Bazar might have faced difficulties in making informed decisions about their career paths due to a lack of professional career counseling services.\n              They may have lacked access to updated information regarding various career opportunities, courses, and skills in demand.\nLimited Access to Resources\n               There could have been a scarcity of resources such as workshops, seminars, or expert guidance on the selection of career paths.\n               Local students might not have had access to information about employment opportunities beyond their immediate region, leading to limited career options\nLack of Skill Development Programs\n              There may have been fewer platforms for skill development that aligned with the needs of the modern job market. As a result, many people might have struggled to find well-paying jobs or suitable employment.\nUnemployment or Underemployment\n               Due to the lack of proper guidance and skill-building initiatives, there could have been a higher unemployment rate or instances of underemployment, where people are working jobs below their qualifications.\nLimited Networking Opportunities\n               People may have lacked the opportunity to connect with industry professionals, recruiters, or others in their fields of interest. This could have made it harder for individuals to network and explore job    opportunities.\nThe introduction of the Carrier Counselling Centre would have been an attempt to address these issues, providing targeted career guidance, job placement services, skill development workshops, and networking opportunities to improve the overall career prospects for individuals in the region.",
                "Innovation_Detail": "The district administration is implementing a comprehensive strategy for career counselling, skill development, and employment generation to empower the youth in Balodabazar-Bhatapara.\n\nInitial Assessment-Understanding skills, interests, and aptitudes.\n\nIndividual Profiling-SWOT analysis and tracking career progress.\nSchool and College Programs: Integrating counselling into education.\nCommunity Outreach- Workshops and awareness campaigns.\nGroup Workshops-Resume writing, interview skills, and job search strategies.\n\nInformation Resources and Mentorship Programs\n Career Guide Book- Essential career paths.\n Digital Platforms-Online resources for career planning.\nMentorship Guidance from experienced professionals.\nCareer Information Centers- Access to information on career options.\nAlumni Networks-Guidance from successful individuals.\n\nSkill Development-Competitive Preparation\nExam Preparation- Coaching and guidance for government,public,private sector exams.\nCustomized Training- Skilling programs based on market demand.\n Partnerships-Collaborate with industries for practical training.\nITIs, Livelihood College, NRLM Training Centers: Skill development infrastructure.\n\nEmployment- Job Placement and Entrepreneurial Support\n Job Fairs- Connect job seekers with employers.\nPlacement Cells- Assist students in finding job opportunities.\nOnline Job Portals- District-specific job portals.\n Incubation Centre- Support for start-ups and entrepreneurs.\nImplementation Plan\n Phase 1- Planning and Setup - Core team, career centres, digital platforms.\nPhase 2- Training and Capacity Building - Train counsellors, partner with industries.\n Phase 3- Program Rollout - Launch counselling services and skill programs.\nPhase 4- Monitoring and Evaluation - Track progress and gather feedback",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "The Hum Honge Kamyaab initiative, specifically in the Baloda Bazar-Bhatapara district, has brought notable improvements, particularly focusing on counselling, awareness programs, and skill development. Here are some outcomes-\n1. Increased Awareness on Women s Safety and Empowerment:\nWomen’s safety has been a core focus of the program. The awareness campaigns held in Baloda Bazar-Bhatapara have led to greater community involvement and recognition of the importance of safe spaces for women.\nThese programs have empowered women, educating them on their rights and providing avenues for reporting issues related to domestic violence, harassment, and other gender-related crimes.\n2. Youth Engagement in Skill Development-\nA major aspect of the initiative is vocational and skill training aimed at enhancing employability for youth in the region.\nLocal training centers have facilitated workshops and counseling sessions for career guidance, helping individuals identify their potential and gain the necessary skills to secure jobs.\nAs a result, a number of participants have successfully entered the workforce, especially in sectors such as agriculture, construction, and textiles.\n3. Support for Counseling and Mental Health Awareness-\nThe program has facilitated mental health counseling to those in need, especially for individuals who have faced emotional distress or trauma.\nThrough awareness programs, individuals have become more comfortable seeking help for mental health issues and personal struggles.\n4. Community Building and Collaborative Efforts-\nThere has been improved community cooperation, as various stakeholders (local authorities, NGOs, community leaders) have come together to address pressing issues such as women’s safety, mental health, and youth employment.\n5. Positive Impact on Local Economy-\nThe skill development component of the program has played a role in boosting local employment and entrepreneurship, contributing to a more self-sufficient economy in the district.\nParticipants in these programs have started small businesses and entered sectors with high demand in the region.\nWhile specific quantitative outcomes are not always available, these efforts have led to a better-informed community and empowered individuals, resulting in a tangible positive impact on the district’s development",
                "Citizen_Centricity": "The district of Baloda Bazar-Bhatapara in Chhattisgarh has implemented several citizen-centric initiatives to enhance public welfare and service delivery. Here is an overview of the key programs -\n1. Hum Honge Kaamyaab\nHum Honge Kaamyaab is a Hindi rendition of the song \"\"We Shall Overcome, which has been adapted to inspire and motivate individuals towards success and resilience. The song emphasizes unity, peace, and the collective strength of the community. Its adoption in various programs aims to foster a spirit of determination and collective progress among citizens. \n2. Nayi Disha Abhiyaan\nThe Nayi Disha Abhiyaan New Direction Campaign is an initiative designed to provide guidance and support to individuals, particularly in rural areas, to improve their social, economic, and educational opportunities. The campaign focuses on creating new avenues for growth and development, empowering communities to achieve sustainable progress.\n3. Sakhi One Stop Center\nThe Sakhi One Stop Centre is a government initiative aimed at providing comprehensive support to women who are victims of violence or abuse. These centres offer a range of services, including legal aid, counselling, medical assistance, and police support, all under one roof. The objective is to create a safe and supportive environment for women, enabling them to seek help and rebuild their lives.\n4. Citizen Centricity\nCitizen-centricity focuses on making government services more accessible and responsive to the needs of citizens. In Baloda Bazar-Bhatapara, this approach involves streamlining administrative processes, improving service delivery, and ensuring that programs like Hum Honge Kaamyaab, Nayi Disha Abhiyaan, and Sakhi One Stop Center are effectively implemented to reach all sections of society, particularly the underprivileged.\nThese initiatives collectively aim to empower individuals, promote social welfare, and enhance the quality of life in the district. By focusing on education, women safety, and community development, Baloda Bazar-Bhatapara is working towards creating a more inclusive and progressive society.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "The lessons learned from Hum Honge Kamyaab in the context of District Baloda Bazar Bhatapara—especially when it comes to career counseling, skill development, and related fields—can be profound and motivational. Here are some key takeaways-\n1. Empowerment through Education and Skills\nThe message of the song emphasizes perseverance and the idea that success is possible through collective effort. When applied to career counseling and skill development, it underscores the importance of empowering individuals through education and practical skills. By providing proper counseling and skill-building opportunities, youth in Baloda Bazar Bhatapara can break through barriers and achieve their career goals.\nLesson- Education and skill development are foundational in empowering people. Ensuring access to career counseling and vocational training helps individuals build better futures, much like the hope and perseverance in Hum Honge Kamyaab.\n2. Navigating Career Paths with Hope\nCareer counseling can play a pivotal role in guiding students and young professionals in making informed decisions about their future. Like the theme of overcoming challenges in the song, career counselors can inspire students to keep going even when the future seems uncertain.\nLesson- Career counselors act as guides who can help individuals identify their strengths, navigate career paths, and choose suitable professions, offering them hope and direction. Just as the song inspires persistence, counselors help people persist in their career goals.\n3. Building Resilience and Self-Belief\nThe core message of song is about believing in one ability to succeed, even when things seem difficult. This is particularly relevant in career counseling and skill development, where individuals may doubt their abilities or face challenges in finding jobs or building a career. Through guidance and encouragement, individuals can build the confidence to keep striving towards their goals.\nLesson-Career counseling provides the much-needed emotional support and direction, helping people to build resilience and believe in their capabilities, just like the persistence depicted in the song.\n4. Access to Skill Development for All\nSkill development plays a significant role in increasing employability, particularly in rural areas. In places like Baloda Bazar Bhatapara, where access to resources may be limited, skill development programs offer people practical knowledge that can lead to better employment opportunities. The key message from Hum Honge Kamyaab is that everyone can achieve success, regardless of background or resources, as long as they are given the right tools and opportunities.\nLesson Initiatives focused on vocational training, technical skills, or entrepreneurship development can provide people with the practical skills needed to succeed in the job market. This creates opportunities for growth and employment, lifting individuals and communities out of poverty.\n5. Collective Effort and Community Support\nLike the collective spirit in the song, career counseling and skill development programs work best when the community comes together. Local governments, educational institutions, NGOs, and the private sector must collaborate to create opportunities for youth. A well-rounded approach to skill development that involves community and institutional support will allow for a stronger, more united district.\nLesson- Success is a result of collective effort. Career guidance and skill development programs need the involvement of multiple stakeholders, including the community, educational institutions, and the government, working together for the benefit of individuals.\n6. Diversity in Career Choices\nHum Honge Kamyaab also reflects diversity in achieving success, meaning that different paths can lead to success. In career counseling, it is important to emphasize a variety of career options, whether in agriculture, entrepreneurship, technology, arts, or skilled trades, to help individuals in Baloda Bazar Bhatapara find the right fit for their skills and interests.\nLesson Career counseling should showcase diverse career paths and allow individuals to explore different industries. This diversity of choices helps people realize that there are many ways to succeed, no matter their background or interests.\n7. Overcoming Barriers to Education and Employment\nBarriers such as financial constraints, lack of infrastructure, and limited awareness of opportunities can hold back many individuals in rural districts. Hum Honge Kamyaab teaches that perseverance and solidarity can help overcome these barriers. By providing proper career counseling and skill development programs, these challenges can be addressed, helping people access opportunities that they might not have thought possible.\nLesson- Overcoming obstacles such as financial constraints and lack of awareness is essential in creating equal opportunities for all. Career counseling and skill development",
                "Replicable": "No",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "A Replication Strategy for skill development and career counseling programs in the state, inspired by lessons from Hum Honge Kamyaab in District Baloda Bazar Bhatapara, aims to scale successful initiatives to other districts across the state. The strategy should be designed to create a sustainable and impactful model that can be adapted to different contexts while maintaining core principles of empowerment, collaboration, and resilience.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "So far, more than 750 youth have been registered under the Hum Honge Kamyab scheme and employment has been provided to about 210 youth so far.\n\nCertificates were distributed to 210 candidates under the Hum Honge Kamyab scheme by Chief Minister (Shri Vishnu Dev Sai Ji).",
                "Individual_case_study": "One of the success stories from the initiative is the case of a rural boy named Ravi from a small village in Baloda Bazar. Ravi is an educated and highly qualified boy but due to lack of guidelines and right knowledge and confidence, he was facing difficulty in finding a job and improving his skills. He was not able to understand how he would do a job in future as per his qualifications. After participating in the Hum Honge Kamyaab initiative and receiving support from community Ravi developed his personality, learned the right way to face interviews, acquired perfect communication skills and Get himself to involved in a skill training to further improve their skills. Enrol Him to make it easier for them to get a job and also offer them a job after completing the skill training. This not only changed his life but also inspired other boys in her village to pursue their education.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Baloda Bazar",
                "Video": "",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "आचार्य विनोबा भावे शिक्षक सहायक कार्यक्रम - Acharya Vinoba Bhave Sikshak Sahayak Karyakram",
                "Nodal_Officer_for_Innovation": "Namrata Gandhi",
                "Nodal_Dept_of_Innovation": "Collector, Dhamtari",
                "Category": "NA",
                "Problem_Addressed": "The challenges facing education system in India are well understood. Even after 8-10 years of education children lack basic literacy and numeracy skills. There is severe lack of holistic education and there are mental health issues.\n\nGovernment of India spends over 900,000 crore on education. This amount of about Rs 55,000 per child per annum is significant. Government school teachers are paid much higher salaries compared to teachers in private school. They are generally well qualified as they come after qualifying tough selection test. \n\nAdditionally, compared to the private schools (who have “highly fragmented” ownership) – the government education system has scale to drive change. On average there are about 1500-2000 schools in each district – under leadership of ZP CEO or collector – who can drive change in this large mass of schools. \n\nThe government school system is well positioned to transform the Indian education system and transform India into Viksit Bharat.\n\nSo what is holding it back the government schools ?\n\n1.\t“How to support and motivate teachers ?”  – There are many good government schools. These are good because of one motivated teacher – who has taken it upon himself/ herself to dedicate themselves for the students. Despite all the odds – which are also faced by other teachers - these motivated teachers have transformed the schools into an oasis of excellence. Our observation is that 5-15% of the teachers show extra ordinary motivation – despite circumstances. Further – we guess that additional 70-80% of the teachers are flowing with mood – but their passion can be ignited – with the right environment, support and motivation. So the problem and challenge is – how does one support and motivate teachers to perform at their highest potential.\n\n2.\t“Struggles in implementation” - Government launches many programs with good intentions (e,g. Nipun Bharat, NEP 2020, Atal Tinkering lab etc..) – but these struggle in implementation. The large and complex, multi-level, matrix government structure with contextual nuances and competing priorities – contribute to friction and challenges. The education programs are best led (and energized) by the district administrator (e.g. collector, ZP CEO) – who are closest to the ground and have best chance of highest impact. However, education programs are generally announced by the education department of state administration. The ownership of the programs at the district administration level is limited – as they have not been involved in program design (in the objective setting, goal setting, design and development of the programs) nor have the programs considered the contextual nuances and complexities in the district.  If the district administration wants to take some initiatives – they lack requisite IT tools and platforms to rollout and monitor programs in the district. An average district has teacher strength of over 5,000. In today’s fast paced world - It is difficult to imagine any organization – which has workforce of over 5,000 – and has limited access to IT tools and platforms. Considering that over 50% of the workforce in the district is in the education department – they should be made most efficient.",
                "Existing_situation_before_the_innovation": "1.\tAny program in the district is initiated after a “circular” is issued by district administration.  Today all circulars are relayed to the teachers (and chain of Block education officers, cluster officers and CAC)  – over whatsapp groups. Further training material, teaching learning material – is communicated over whatsapp. Teachers often do not download these – as these are large documents – and teachers feel – it clogs their phone memory. Further – it becomes very difficult to search these documents on whatsapp after a few days. So for important programs – large part of the effort goes in reminding and resending the important circulars – by the cluster heads and block officers. In meetings – when administration asks teachers – if they have seen a particular circular (related to an important topic like say G20) – very often teachers are unsure – and the administer instructs the officers to send the circular again. \n\n2.\tThere is no good way of collecting data. The best way could be Google form – but that does not work. The teachers or cluster heads entering data are not authenticated. Further how does a cluster head know – which of his school has entered data and which has not. They have no admin rights to the form. There are duplicate data entry by teachers in school. Data filled is often erroneous and needs correction. Cluster heads and Block heads spend over 50% of their time in data collection activities and yet the data quality is poor. It takes long time to collect data. As such it is very difficult to collect data about student performance for FLN or any other practice exams or other things like caste certificate etc.. \n\n3.\tIt is well known that “practice leads to perfection”. If students are given regular practice for exams like 10th, 12th, NMMSE, NAS, JNV etc.. and with feedback on performance - the students will do well. Teachers do not like correcting papers or compiling data – as it is time consuming and tedious. Some teachers who are self-motivated take the effort of setting the paper and doing the hard work of corrections, identifying areas for improvement – but for most schools and students it is left out. \n\n4.\tLeading from above – district administration has very low organizational capacity – to run and monitor programs to – (a) give quick feedback on improvement areas.  (b) recognize and motivate teachers who are doing well to show that good work matters (c) reprimand those who are constantly failing. \n\n5.\tMost government schools in district are in remote rural areas – with 2-5 teachers. These teachers are likely to be posted in the school for 10-25 years. They have limited opportunities of sharing their work and experiences – or learning from others. There are very limited opportunities of acknowledgement of their effort or recognition of their work. They can feel quite isolated and lonesome.\n\n6.\tConsidering a workforce of 5,000 in the district – acknowledgement of effort and recognition for  3-10% teachers/officers should be actively done – in creative ways to motivate them and build team spirit - but is missing. \nSuch unstructured access to information, poor alignment and execution of programs, lack of recognition – leads to demotivation and poor output.",
                "Innovation_Detail": "Vinoba program aims to improve quality of education in government schools by\n-\tSupporting and motivating teachers\n-\tImproving program implementation efficiency of educational programs at district level\n\nThe program uses technology and behaviour science for large scale impact. The program supports data driven methods for objective and transparent decision making and feedback loops.\n\nVinoba app is the backbone of the program. It has rich features – evolved from implementation in 23 districts over 3 years. It maps the Public education ecosystem in the district/state for e.g. all teachers are associated with a school, the schools are linked to clusters and clusters to block. So when a teacher enters data or post – it is easily associated with a school, cluster or block. It has high localization. Each district can put its own circulars, training materials, academic and life skill programs. It is available in regional languages. It is intuitive and easy to use like common social media like facebook etc.. and has strong bottom up adoption by over 130,000 teachers. It leverage Behavioral science technologies for adoption. The app is developed and maintained by Open Links Foundation – whose founders have large experience in creating large scale enterprise systems. \n\nThe app implementation is backed by strong on field team from partner NGO (Open Links Foundation). The field team works loosely with district administrators (e.g. collectors, ZP CEO) to plan the programs for the district and help their rollout. \n\n1)\tAll the circulars, TLM and training material of the programs are communicated and evangelized on the Vinoba app. Teachers and officers can find the resources in a centralized repository easily and do not waste time in searching. District can advertise the programs on the app. Such periodic communication creates alignment and helps team work.\n\n2)\tData required from programs (academic like 10th practice test or non-academic like caste certificate) is easily collected on Vinoba forms. The cluster heads and block head spend zero time on data collection, aggregation or cleaning. Reports and analysis is available online to them for their respective clusters or blocks. Monitoring of schools by CAC and other officers is a powerful lever to strengthen the performance of the schools by providing oversight. Schools visits can be recorded and monitored – thus making the CAC role more accountable and efficient. \n\n3)\tOMR sheets are used to give students practice for exams like NMMS, JNV etc.. Teacher spend zero time on paper setting – as this is done centrally in the district. Teachers also spend zero time on paper correction and data compilation. The results are analysis are provided to them – alongwith improvement areas. FLN related data is also collected on OMR sheets. This helps to easily track performance and progress. Further images of these scanned OMR sheets are easily used by CAC for verifying student performance in a school – during their school visits – thus creating a feedback loop and building alignment in the system.\n\n4)\tDistrict Administrators are able to plan programs for the month and year and execute them with confidence – as the information rollout and data collection / analysis cycles are short and quick. Administrators are able to use the data to devise corrective measures and feedback loop. Well performing schools/clusters/blocks are recognized. \n\n5)\tVinoba app provides social media type of platform for teachers to share their work an also learn from each other (peer learning). This helps in systematic knowledge creation and sharing. It is a common human need to share our work and experiences and get acknowledgement and recognition from peers and seniors. Vinoba app supports peer appreciation which motivates the teachers. This also helps in executing life skill programs like Poetry recitation, story telling, reading etc..\n\n6)\tThis helps to create an objective and transparent leader board of performance for teachers/schools/cluster and blocks. Each district generates its own leaderboard – depending on the programs that are operational in the district. This helps the administrators to recognize the teachers and officers – without getting complaints/aspersions about favouritism or caste. Monthly recognition programs are held at Block and District level to felicitate teachers and officers using this data. The partner NGO facilitates these functions, events (e.g. tea with CEO etc..)  to ensure that this is done on a regular basis to build motivation and team spirit.    \n\nAll this work helps to motivate teachers and officers, save time and plan and run programs efficiently.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "•\tBlocks: 4\n•\tSchools: 1,491\n•\tRegistered Teachers: 5,576 (100%)\n•\tRegistered Education Officers and CACs: 18 + 168 (100%)\n\nPrograms:\nThe Vinoba Application has significantly contributed to the development of academic and life skill programs, capacity building, and monitoring mechanisms. The district has successfully conducted practice exams using Vinoba forms and OMR sheets for data collection for the Mission Avvals exams has been streamlined through Forms.\n\n•\tFLN Program: Conducted FLN Baseline and Midline assessments for all primary schools (classes 1-3), analyzed the reports, and shared the findings with the district.\n\n•\tMission Avval (Classes 1-12): Conducted 5 monthly practice tests, along with quarterly and half-yearly exams. Supported the district in data collection, analysis, and sharing of findings, aiding data-driven decision-making\n\n•\tOMR Practice Tests: Conducted OMR-based practice tests for respective class students, including 2 JNV practice tests, 2 NAS + Parakh practice tests, and 3 NMMSE practice tests. These tests aim to familiarize students with the respective entrance exams. The analysis was completed, and findings were shared with the district.\n\n•\tLife Skills Program: Teachers have consistently participated in life skill programs such as \no\tBolega Bachpan (Bagless Saturday Activities), \no\tRachnatmak Lekhan, \no\tYouth and Eco Club activities\no\tShadow Officer initiative\no\tCareer counselling\n\nThese programs primarily focus on building students  confidence. Teachers also engage in activities such as Rubaroo events, which enhance students  community skills and confidence.\n\n•\tMonitoring Program: Launched various monitoring forms to oversee the ongoing programs in the district, such as CAC and above official monitoring, and the Caste Certificate form.\n\n•\tSMC programs: About 44% of the SMC members have registered on Vinoba platform. We are ready to start programs for SMC.",
                "Citizen_Centricity": "The youth are the future of our country. Education is the core for development, knowledge and growth for the country and for a peaceful and fulfilling life and society.\n\nApproximately 6,100 teachers, SMC  from 1,492 schools, along with the administration, School Management Committees (SMCs), and parents, are stakeholders, benefiting 102,404 students.\n\nThe Vinoba app gives reach for communication and alignment to each and every village - student and families through the teachers in remote rural areas.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 6800000,
                "Lesson_Learnt": "•\tEmpowerment of administration with tools and platform: When the District Magistrate is empowered with tools – they are able to design and execute programs relevant to their context. \nThe district administration launched the \"Jal Jagar\" water conservation program and awareness about saving water and the Gangrel dam in Dhamtari. This academic year 91,650 Students visited Jal Shakti Kendra in development blocks to learn water conservation techniques. They conveyed the importance of conserving water through various activities including carnivals, recycling, mock village water assemblies, and mock parliaments.\nHigh school students were encouraged to motivate farmers to undertake crop rotation instead of summer paddy cultivation and deter stubble burning in the fields. This was floated as a competition on Vinoba platform to collect entries (113 schools participated).\nMay academic programs were executed to boost the academic performance of students. Many lifeskills programs were successfully executed. These programs were supported by the Vinoba platform.\n\n•\tGetting attention of District administrator - When the district administration takes initiative and interest - the program implementation becomes smoother and outcomes improve significantly. The academic programs like Class 10th and 12th had over 95% schools participating because of interest taken by administration.\n\n•\tMotivation and Recognition: Motivation and recognition from department heads can significantly enhance program adoption within the community, ensuring assured improvement.\n\n•\tRegular Practice and feedback on improvement areas: Regular practice helps to consistently improve their performance. With regular practice tests and also for life skills activities – we have seen improvement in academic scores and confidence and communication of students. \n\n•\tMonitoring : Monitoring is important to create alignment in the teams. It also helps to improve performance. The administration and the CAC actively monitored the programs to improve adoption of the program and improve the quality of outcomes.",
                "Replicable": "No",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "Open Links foundation’s Acharya Vinoba Bhave Shikshak Shayak Karyakram is backed by  Vinoba App and strong on field team – and is currently functional in the 9 district in Chhattisgarh. \n\nThe program has achieved high level of localization by working in districts for 3 years. \n\nThe app has matured to address the deep field level requirements of various teachers, officers and administrators. The features also address the requirements of state level programs (like FLN) and also programs originated in the districts. \n\nFurther, the program has evolved well by working in multiple districts and with different administrators – in slightly different contexts. The data analysis required to make the administrators and program effective has strengthened over time. The field team have developed relationship and understanding for working smoothly with the system. \n\nState can implement  this program in all the districts of the state.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "•\tPosts: Approximately 24,000\n•\tPractice Rounds: 16 practice rounds for various exams and feedback given for improvement areas for each\n•\tTeacher Recognition events : 42\n•\tNumber of Teachers Recognized : 210\n•\tTime Saved for Teachers and Administrators : about 23,000 hours\nUnder the “Mission Avval” monthly practice test - the pass percentage of students has increased in the respective classes:\no\tClass 1-5: 90% to 96%\no\tClass 6-8: 81% to 91%\no\tClass 9-10: 73% to 70%\no\tClass 11-12: 83% to 88%\nWe have conducted In 02 OMR based practice Exams for NAS, JNV, NMMSE and Parakh assessment. In this practice exams over 25,000 students have been participated. Additionally just before the main entrance exam we have conducted 3rd practice tests for 2,200 students who have applied for NMMSE.\nThe Vinoba program has facilitated the development of academic and life skill programs, - with data driven feedback and monitoring.\nSome key accomplishments which were supported by Vinoba program are:\n\n•\tEstablished Poshan Vatika in 968 district schools, these gardens provide seasonal vegetables for mid-day meals.\n\n•\tYouth and Eco Club Activities: Initiatives include \"Best out of E-Waste\" and \"Crop Rotation.\"\n\n•\tThe district administration launched the \"Jal Jagar\" water conservation program. 91,650 Students visited Jal Shakti Kendra in development blocks to learn water conservation techniques. They conveyed the importance of conserving water through various activities including carnivals, recycling, mock village water assemblies, and mock parliaments.\n\n•\tHigh school students were encouraged to motivate farmers to undertake crop rotation instead of summer paddy cultivation and deter stubble burning in the fields. This was floated as a competition on Vinoba platform to collect entries (113 schools \nparticipated).\n\n•\tA career counselling initiative has been launched across all four blocks in the district, involving 168 high and higher secondary schools. \n\n•\tThe \"Shadow Officers\" initiative involved 960 application from the students and out of them 200 students experiencing a day as shadow officers – by accompanying district leaders and education officers in field.. \n\n•\tIssuing 47,980 caste certificates proactively covering all primary schools.\n\n•\tMission Avval started off as monthly practice test to improve 10 & 12 board performance. In 2024-25, it was expanded to improve learning outcomes of all classes from class 1-12.",
                "Individual_case_study": "Vinoba App: A Ray of Hope for Teachers and Administrators\nIn the government school of Bothli (Dhamtari), teacher and Assistant Program Coordinator (APC) N.K. Sahu is not only responsible for teaching but also for the district s monthly examinations. He oversees 168 clusters in four blocks, encompassing 877 primary and 447 upper primary schools.\n\nPreviously, each school and block had its own examination schedule. Mr. Sahu explains, \"Ensuring that all schools conducted exams was a challenge. Some schools often postponed them, and data collection and analysis would take months.\"\n\nWith the advent of the Vinoba App, the situation has completely changed. Now, examinations are conducted simultaneously across the entire district. Within three days, all data is collected on the app, and evaluations are completed within a week. Mr. Sahu notes, \"Now, with just one click, we can see which schools are performing well and where improvements are needed.\"\n\nUploading data has become a matter of minutes for teachers, as the app pre-fills much of the required information. Mr. Sahu remarks, \"This not only saves our time but also allows teachers to focus on teaching.\"\n\n\"The Vinoba App has alleviated our difficulties,\" Mr. Sahu says emotionally. \"It not only saves time but also helps us improve the future of our children.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Dhamtari",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Mawa Kondanaar",
                "Nodal_Officer_for_Innovation": "Mr Hemant Bhagat, DIO, NIC",
                "Nodal_Dept_of_Innovation": "General Administration, Kondagaon",
                "Category": "NA",
                "Problem_Addressed": "Kondagaon is a geographically remote and predominantly tribal district where citizens face significant challenges in accessing grievance redressal mechanisms.\nLong distances (80-100 km) from district headquarters made grievance submission difficult.\nLimited digital access and awareness among rural and tribal populations.\nInefficient manual grievance handling caused delays and a lack of accountability.\nThe Mawa Kondanaar app & Sampark Cell were developed to provide a digital grievance redressal system, making it easy for citizens to submit complaints, track their status, and get faster resolutions without travelling long distances.",
                "Existing_situation_before_the_innovation": "Offline grievance redressal was slow and inefficient, causing frustration among citizens.\nCitizens had to visit multiple offices, leading to delayed resolutions and administrative burden.\nLack of tracking mechanisms made it difficult to monitor pending grievances.\nThere was no single-window system for grievance resolution, demands, and feedback.\nTrust deficit between citizens and administration due to unresolved complaints.",
                "Innovation_Detail": "The Mawa Kondanaar Mobile App & Sampark Cell streamlined grievance redressal, public feedback, and service requests:\nMobile & Web-Based Grievance System: Citizens can submit complaints, demands, and feedback via photos, videos, voice messages, or documents.\nSampark Cell (24x7 helpline) (7786299028) : Citizens can call or use WhatsApp to submit grievances without requiring a smartphone.\nIntegrated Dashboard: Department Heads track, review, and resolve grievances in real time, ensuring accountability and transparency.\nPublic Service Monitoring: Citizens can track development projects, government schemes, and application processes in their area.\nSelf-registration: Users can create an account and submit their grievances.\nMultiple submission options: Complaints can be submitted directly by users or through intermediaries.\nApplication status tracking: Users can check the status of their grievance (registered, in-progress, resolved).\nReal-time notifications: Users receive SMS or notifications when their grievance is registered and resolved.\nDirect grievance forwarding: Complaints are sent directly to the relevant department for quick resolution.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "Yes",
                "Details": "Yes, the initiative involved:\nDigitization of grievance redressal processes, eliminating manual inefficiencies.\nInstitutional restructuring, creating a dedicated Sampark Cell for 24x7 grievance handling.\nReal-time grievance tracking, enabling instant reporting and follow-up.\nMulti-departmental integration, ensuring faster resolution and inter-agency coordination.\nDigital Submission, Citizens submit grievances directly via the app, reducing dependency on physical visits.\nReal-time Tracking, Officers and citizens can track grievance status, ensuring transparency.\nWhatsApp integration in the app, allows citizens to submit and track grievances conveniently.\nData-Driven TL Meetings, Every week, the collector (or DM) reviews grievance reports in TL meetings and directs departments for timely resolution..\nPerformance Monitoring, Metrics help assess officer efficiency in grievance handling.\nFeedback Mechanism, Citizens can rate grievance resolution, improving accountability.",
                "Outcomes": "Total grievances received: 58,203 .\nGrievances resolved: 57,700 (98.3% resolution rate).\nImproved government responsiveness, reducing delays in service delivery.\nEnhanced trust in the administration, leading to higher citizen participation.\nTransparent and efficient governance with real-time monitoring.",
                "Citizen_Centricity": "Citizens no longer need to travel long distances for grievance submission.\nSampark Cell ensures inclusion of people without smartphones.\nReal-time updates keep citizens informed about their grievance status.\nCitizen feedback mechanism ensures continuous improvement of the system.\nIntegration with government schemes helps citizens access welfare benefits faster.",
                "Financial_outlay": 350000,
                "Cost_Saving_from_the_project": 5000000,
                "Lesson_Learnt": "Digital literacy remains a challenge in remote areas.\nMultilingual interfaces are essential for better engagement in tribal regions.\nA hybrid model (app + helpline) ensures maximum outreach.\nReal-time grievance tracking significantly improves response time.\nRegular monitoring & feedback loops are necessary for continuous improvement.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Yes, the Mawa Kondanaar Mobile Application & Sampark Cell is a highly replicable model that can be implemented in other districts and states, particularly in rural and tribal regions facing similar challenges in grievance redressal and public service delivery.\nWhy is it Replicable?\nThe initiative is designed to be flexible, scalable, and adaptable across different regions with minimal modifications. The following key factors make it easily replicable:\n1. Scalable Digital Framework\nThe Mawa Kondanaar mobile app and dashboard can be easily replicated and customized for different districts or states.\nThe backend system is built on scalable technology, allowing multiple districts to integrate their grievance redressal systems into a statewide portal.\nMultilingual Support: The app can be adapted to regional languages, ensuring accessibility in different linguistic regions.\n2. Universal Grievance Redressal Need\nEvery district requires a fast, transparent, and efficient grievance redressal system.\nThe app’s digital grievance tracking system can be integrated into existing administrative structures.\nIt removes bureaucratic delays and ensures real-time resolution of complaints, making it beneficial for state-wide expansion.\n3. Minimal Financial & Resource Investment\nNo major infrastructure changes are needed; the app works with existing district administration resources.\nThe cost of development and implementation is relatively low, making it financially viable for replication.\nUses existing government IT infrastructure, reducing the need for additional investments.\n4. Multi-Departmental Integration\nCan be easily replicated in other districts by linking it with different departments (Health, Education, Revenue, Rural Development, etc.).\nThe app allows multiple departments to work together, ensuring faster resolution of public grievances.\nEnsures direct accountability of department heads, making the system efficient and transparent.\n5. Hybrid Model for Maximum Outreach\nThe Sampark Cell (24x7 helpline) ensures inclusion of citizens without smartphones, making the initiative equally effective in digitally backward areas.\nThe model’s combination of digital + offline solutions ensures that both tech-savvy and digitally illiterate citizens can benefit.\n6. Easy Customization for Local Needs\nThe grievance categories can be modified based on the needs of different districts (e.g., urban districts may focus on traffic and sanitation, while rural areas may focus on water supply and land records).\nState-level adaptation can be done by adding district-specific schemes, services, and languages.\n7. Alignment with Digital Governance Initiatives\nThe initiative aligns with national e-governance policies, such as Digital India, e-District Mission Mode Project, and Grievance Redressal Mechanisms under Smart Cities.\nState and Central government funding for digital governance can be leveraged for expansion",
                "Replication_Strategy_for_state": "To replicate the Mawa Kondanaar model across other districts of Chhattisgarh, the following step-by-step approach can be adopted:\n1. State-Level Integration & Policy Adoption\nOfficial adoption of the Mawa Kondanaar model under State e-Governance Policy.\nEstablish a State-Level Grievance Monitoring Dashboard for cross-district tracking.\nAllocate funding through DMF, and e-Governance budgets.\n2. District-Wise Implementation\nDevelop localized mobile applications for different districts (integrated with state-level dashboard).\nSet up Sampark Cells in each district collectorate for offline grievance reporting.\nTrain district officers, panchayat officials, and SHGs to support app adoption.\n3. Digital Infrastructure & Capacity Building\nProvide smartphones & internet access to Panchayat & SHG representatives.\nTrain ASHA workers & local NGOs to help digitally illiterate citizens use the app.\n4. Community Awareness & Publicity\nConduct village workshops & digital literacy drives.\nUse radio, local TV, and social media for mass awareness.\nDeploy mobile vans with demo kiosks in remote villages.\n5. Monitoring & Continuous Improvement\nEstablish District-Level Review Committees to track grievances and response times.\nUse AI-based analytics to detect recurring issues and service gaps.\nIntegrate feedback loops to continuously improve service delivery.",
                "Any_other_information_relevant_to_the_innovation": "Yes",
                "Other_Information": "Yes, the Mawa Kondanaar app has been recognized as a model for Digital Governance in tribal districts and can be scaled up to other states.",
                "Key_achievements_impact": "98.3% grievance resolution rate.\nOver 58,203 applications have been processed since launch.\nDirect citizen engagement with administration without middlemen.\nSignificant reduction in grievance resolution time.\nIntegration with Sampark Cell ensures inclusivity for those without smartphones.",
                "Individual_case_study": "Mawa Kondanar: Jaysingh Netam’s Success Story\nJaysingh Netam, a resident of Lihagaon, faced difficulties in receiving the Pradhan Mantri Kisan Samman Nidhi Yojana payment for the financial year 2023-24. Despite being an eligible beneficiary, the amount had not been credited to his bank account.\nWhen Jaysingh submitted his grievance through the Mawa Kondanar on 3rd December 2024, he received an Application Number: BRP-C-507. His application was routed to the Agriculture Department, where it was reviewed by the Deputy Director of Agriculture, Shri Damrudhar Prasad Tande, and assigned for further action on the same day at 10:31 AM.\nUpon receiving the case, the Agriculture Department verified Jaysingh’s bank details and scheme eligibility. After review, he was provided with a resolution letter on 6th December 2024 at 05:06 PM, outlining the necessary steps to claim his PM Kisan Samman Nidhi amount. As per the letter, he was advised to submit the required documents at the Senior Agriculture Development Officer’s office in Baderajpur or through the citizen service center.\nJaysingh was instructed to visit the office within two days for document submission and further processing.\nThanks to Mawa Kondanar, Jaysingh s grievance was addressed efficiently, ensuring transparency and accountability. Many farmers like him are now benefiting from this streamlined system, making governance more effective and accessible.\nMawa Kondanar - Ensuring Faster Resolutions for a Better Tomorrow!",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Kondagaon",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Anemia Mukt Kondagaon",
                "Nodal_Officer_for_Innovation": "Dr RK Singh, CMHO",
                "Nodal_Dept_of_Innovation": "Health & Family Welfare Department",
                "Category": "NA",
                "Problem_Addressed": "The Anemia Mukt Kondagaon initiative was launched to combat the high prevalence of anemia in Kondagaon district, where 79.5% of non-pregnant women and 87.6% of pregnant women (NFHS-5, 2019-21) were found anemic. Poor dietary diversity, reliance on rice and pulses, and limited intake of iron-rich foods have contributed to the problem. The initiative aims to improve anemia screening, treatment, and awareness among adolescent girls, women, and vulnerable groups.",
                "Existing_situation_before_the_innovation": "High anemia prevalence among adolescent girls and women (79.5%–87.6%).\nLow awareness about anemia and reluctance to consume Iron-Folic Acid (IFA) tablets.\nLimited access to screening and treatment, especially in remote tribal areas.\nLack of monitoring and follow-up on IFA consumption and anemia treatment.\nPoor dietary diversity with minimal intake of iron and vitamin-rich foods.",
                "Innovation_Detail": "The Anemia Mukt Kondagaon (AMK) initiative introduced a three-pronged approach (Test, Treat, Tell) to improve anemia management:\nTest: Regular Hb testing in schools, Anganwadi centers, and health sub-centers (SHCs/PHCs).\nTreat: IFA supplementation, dietary interventions, and referrals for severe anemia.\nTell: Awareness campaigns through Maya Mandai village meetings, Yuvoday volunteers, school-based nutrition education, and SBCC activities in local markets.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "Yes",
                "Details": "Yes, the initiative involved:\nIntegration of mobile and web-based tracking systems to monitor anemia cases.\nPolicy-level inclusion of anemia prevention discussions in village meetings and schools.\nDistrict-level convergence between Health, WCD, and Education Departments to ensure comprehensive outreach.",
                "Outcomes": "Phase 1 (Baseline, Midline, Endline Surveys):\n22.5% had normal Hb levels initially, increasing to 42.14% at the endline.\nSevere anemia cases reduced from 3.46% to 0.34%.\nPhase 2 (Ongoing - March 2024 Onwards):\n2,35,492 beneficiaries tested, with 51% reporting no anemia.\nOver 43,000 school/college girls are included in the program.\nCommunity acceptance improved, with increased IFA compliance and dietary diversity.",
                "Citizen_Centricity": "The initiative focused on community-led engagement through:\n\"Maya Mandai\" groups for women-led discussions on anemia.\n\"Yuvoday\" volunteers engaging youth in anemia awareness.\nVillage-level nutrition champions promoting local iron-rich diets.\nSchool-based interventions like the “Neeli Goli Khayi Kya” (Did you take the blue pill?) campaign.\nTechnology-driven tracking for ASHA workers to ensure timely follow-up and accountability.",
                "Financial_outlay": 400000,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Localized approaches (community meetings, youth engagement) work better in tribal areas.\nBehavior change is crucial; direct IFA distribution alone is ineffective.\nMobile tracking and dashboards significantly improve monitoring and follow-up.\nIncentivizing local champions helps sustain participation.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Yes, the Test, Treat, Tell model is scalable for other districts.\nthe Anemia Mukt Kondagaon (AMK) initiative is highly replicable across other districts in Chhattisgarh and beyond, especially in tribal and rural areas where anemia is prevalent.\nThe success of AMK lies in its multi-sectoral convergence, community-driven approach, and technology integration for monitoring and follow-up. These components make it adaptable to various demographic and geographic conditions with minor modifications based on local challenges and resources.",
                "Replication_Strategy_for_state": "To replicate the AMK model across Chhattisgarh, the state must adopt a structured and phased approach. Below are the key steps for scaling up the initiative across other districts: \n1.     Institutionalization at the State Level\n1.1.  Policy Integration & Directives:\nIncorporate AMK into existing health and nutrition programs under NHM, POSHAN Abhiyaan, and Anemia Mukt Bharat.\nIssue state-wide guidelines based on the \"Test, Treat, Tell\" approach.\nEnsure budgetary allocation for anemia prevention under Health, WCD, and Education Departments.\n1.2.  Formation of State-Level Task Force:\nEstablish a State-Level Anemia Task Force under the Health & Family Welfare Department.\nInclude NHM officials, ICDS representatives, education department members, and civil society partners.\nAppoint district nodal officers to oversee implementation and monitoring.\n1.3.  Digital Integration for Statewide Monitoring:\nExpand the AMK mobile app & dashboard for state-wide tracking of anemia prevalence and treatment progress.\nProvide training to ASHA workers and health officials on using the mobile application for real-time reporting.\nDevelop an integrated online system where district-level data can be aggregated for decision-making.\n2.     District-Level Implementation Strategy\n2.1.  Step 1: Baseline Anemia Survey in Each District\nConduct Hemoglobin (Hb) testing for adolescent girls, pregnant & lactating women, and children (6 months–18 years).\nCategorize beneficiaries into normal, mild, moderate, and severe anemia cases.\nIdentify high-risk villages and tribal areas for targeted intervention.\n2.2.  Step 2: Community-Based Implementation Using the “Maya Mandai” Model\nSet up village-level women’s groups (Maya Mandai) to:\nConduct anemia screening and awareness.\n Promote nutrition education on local iron-rich foods.\n Monitor IFA tablet consumption and follow-up.\n2.3.  Step 3: School-Based IFA Distribution and Awareness Campaigns\nAdopt the “Neeli Goli Khayi Kya?” school model for IFA consumption tracking.\nImplement interactive learning sessions:\n “Iron Class” discussions\nSpecial reminder bell for IFA intake\nCompetitions & debates on nutrition\nMonthly school anemia check-ups by ANMs\n2.4.  Step 4: Mobilizing Local Volunteers (Yuvoday Model)\nTrain local youth as “Yuvoday” volunteers in anemia prevention and nutrition.\nDeploy them to schools, colleges, and village sabhas for peer-led awareness sessions.\nEngage NSS, NCC, and Nehru Yuva Kendra volunteers for SBCC (Social Behavior Change Communication) activities.\n2.5.  Step 5: Strengthening Healthcare Infrastructure\n Ensure an uninterrupted supply of IFA tablets, iron syrups, and testing kits at:\nAnganwadi centers (for children & lactating mothers)\nPrimary Health Centers (PHCs)\nSchools & hostels\nCreate Anemia Treatment Centers at the block level for severe cases.\n Provide special training for ASHAs and ANMs to track and counsel anemic patients.\n2.6.  Step 6: Multi-Sectoral Convergence & Accountability\nEstablish monthly review meetings at the district and block levels with:\nHealth & Family Welfare Department\nWomen & Child Development (WCD) Department\nEducation Department\nRural Development & Panchayat Raj Department\nUse the Anemia Dashboard to monitor district-wise progress and identify low-performing areas. \n3.     Capacity Building & Behavior Change Communication (BCC)\n3.1.  Training of Health & ICDS Staff:\nCapacity-building sessions for:\nASHA, ANM, and Anganwadi workers\nSchool teachers and hostel wardens\nSHG members & PRI representatives\nUse IEC materials, flip charts, and local language videos for easy knowledge transfer.\n3.2.  Community Engagement Strategies:\nSabzi Mandi Outreach: Awareness sessions in local vegetable markets to promote iron-rich diets.\nVillage Swasthya Sabhas: Regular village meetings where women can share their health concerns.\nAnemia-Free Village Certification: Introduce an incentive-based program for villages achieving anemia reduction targets.\n3.3.  Media & Technology for Awareness Campaigns:\nLocal radio and AIR FM campaigns with jingles and anemia awareness messages.\nWhatsApp & Social Media Messaging for targeted information dissemination.\nCommunity posters and wall paintings promoting iron-rich diets and IFA benefits. \n4.     Monitoring, Evaluation & Scaling Up\n4.1.  Real-Time Monitoring via AMK Dashboard\nScale the AMK mobile app & dashboard to monitor:\nHb testing coverage\nFA tablet distribution & consumption\nSevere anemia referrals & treatment outcomes\nGenerate district-wise anemia performance reports to guide policy decisions.\n4.2.  Impact Assessment & Scale-Up\nConduct quarterly evaluations to measure progress.\nIdentify successful strategies and challenges in each district.\nScale up best practices to other high-burden districts.\n4.3.  Funding & Sustainability Strategy\nEnsure funding through NHM, POSHAN Abhiyaan, and District Mineral Funds (DMF).\nMobilize CSR funds and partnerships with NGOs and academic institutions.\nEncourage local SHGs to take ownership of anemia",
                "Any_other_information_relevant_to_the_innovation": "Yes",
                "Other_Information": "Yes. The AMK mobile app & dashboard provides real-time anemia tracking and helps prioritize high-risk cases.",
                "Key_achievements_impact": "Anemia reduced significantly in Phase 1 (normal Hb levels increased to 42.14%).\nIntegration of technology for anemia tracking.\nCommunity-driven interventions (Maya Mandai, Yuvoday) gained high public participation.\nSchool-based IFA distribution and awareness programs ensured higher compliance.\nMarket-based awareness sessions in sabzi mandis improved dietary habits.",
                "Individual_case_study": "Anemia-Mukt Kondagaon: Akanksha Mandavi s Success Story\n\nAkanksha Mandavi, an 18-year-old student at Government Higher Secondary School, Tehsilpara, Kondagaon, was suffering from severe anemia i.e Hb level 5.3 grams/deciliter. Weakness, dizziness, and fatigue had become a part of her daily life, hindering her studies and normal activities.\n\nWhen she was screened under the \"Anemia-Mukt Kondagaon\" campaign, her hemoglobin level was found to be very low. Doctors immediately started her treatment and administered iron sucrose injections. Along with this, she was advised to eat a diet rich in iron and nutrients.\nAfter a few weeks of treatment and proper nutrition, Akanksha s condition improved rapidly. She now feels as energetic as before, her weakness is gone, her Hb level in endline survey was 10.1 grams/deciliter and she is once again living a completely healthy life.\nThe \"Anemia-Mukt Kondagaon\" campaign has given a new lease of life to many girls like Akanksha. This initiative is proving to be an important step towards improving the health of girls and women.\nA meaningful effort towards a \"Healthy Daughter, Educated Society\"!\n\n\n\nAnemia-Mukt Kondagaon: Smt. Ganeshi s Success Story\nMrs. Ganeshi, a 42-year-old resident of Badko village in Kondagaon, and her husband, Mr. Sundar, were facing a serious health crisis during her pregnancy. A routine home health check-up revealed her hemoglobin level was a dangerously low 6.5 grams/deciliter, indicating severe anemia. This posed a significant threat to both her health and the unborn child.\nUnder the \"Anemia-Mukt Kondagaon\" campaign, the health department team immediately intervened. Mrs. Ganeshi was given iron sucrose injections and iron-folic acid tablets, along with dietary advice emphasizing nutritious food. Thanks to the regular treatment and improved nutrition, her hemoglobin levels returned to normal within weeks with Hb level 10.8 grams/deciliter.  She is now healthy, and her pregnancy is progressing safely.\nThe \"Anemia-Mukt Kondagaon\" campaign has not only helped Mrs. Ganeshi but also paved the way for a healthier life for many other women in the region. This initiative is a crucial step towards improving the health of women and children.\nA meaningful step towards \"Healthy Mother, Healthy Child\"!",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Kondagaon",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "ONLINE  REAL TIME WORK PROGRESS MONITORING SYSTEM FOR MUNICIPAL  CORPORATION RAIGARH",
                "Nodal_Officer_for_Innovation": "Mr Brijesh Singh Kshatriya,Commissioner",
                "Nodal_Dept_of_Innovation": "Municipal Corporation, Raigarh ,C.G.",
                "Category": "NA",
                "Problem_Addressed": "There are a total of 48 wards in the Municipal Corporation, in which daily drain cleaning, road cleaning and garbage collection from the dump yard were to be inspected in all the wards.which required transparency in all area.",
                "Existing_situation_before_the_innovation": "Supervisors have been appointed in all the wards to monitor cleanliness, but they are not able to get proper results.SAME FOR OTHER CONSTRUCTION AND SLRM WORK.",
                "Innovation_Detail": "AS a part of district Administration ,Raigarh online  live real time monitoring system is   guidance of district Collector, Raigarh for municipal corporation cleaning,slrm and construction work.In which the daily field check report of all the works is submitted online along with the location.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "The system is managed by centralized system which monitors the details of cleanliness, daily garbage removal and physical condition of construction work along with location in real time.",
                "Citizen_Centricity": "public feedback launching soon",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 20000,
                "Lesson_Learnt": "all work report centralized and monitoring in real time with their location details.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "The system is managed by centralized system which monitors the details of cleanliness, daily garbage removal and physical condition of construction work along with location in real time. for all area.",
                "Replication_Strategy_for_state": "The system is managed by centralized system which monitors the details of cleanliness, daily garbage removal and physical condition of construction work along with location in real time. for all area.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "1.Area clean no inspection needed.\n2.Transparency with work\n3.public give positive feedback for good governance and transparency",
                "Individual_case_study": "AS a part of district Administration ,Raigarh online  live real time monitoring system is   guidance of district Collector, Raigarh for municipal corporation cleaning,slrm and construction work.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Raigarh",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "ONLINE BOOKING SLOT SYSTEM FOR BOX CRICKET AND BADMINTION",
                "Nodal_Officer_for_Innovation": "Mr Brijesh Singh Kshatriya,Commissioner",
                "Nodal_Dept_of_Innovation": "Municipal Corporation, Raigarh ,C.G.",
                "Category": "NA",
                "Problem_Addressed": "Points highlighting the need for online slot booking system of a box cricket stadium in Raigarh Municipal Corporation area:\nSocial Benefits\n1. *Promotion of Sports : A online booking system forbox cricket stadium will promote sports and physical activity among the youth, contributing to their overall development.\n2. *Community Engagement*: People of all categories can play in the playground as per their time using the online system.\n3. *Youth Empowerment*: By providing a online platform for young cricketers to hone their skills, the stadium will empower them to pursue their passions with according to their suitable time.\n4.Give a chance to all:To come together to really bring the crowd to the time slot so everyone gets a chance.\n5.lack of knowledge they don t select ground to  their nearest residencial area.",
                "Existing_situation_before_the_innovation": "1.There was a crowd of public for offline tickets.If the booking was full then the public would have to go back.And for booking, the public had to maintain physical distance from their home.\t\n2.And for booking, the corporation had to build ticket counters and hire ticket collectors (manpower).\t\n3.Huge amount of stationary amont used for ticket reservstion.",
                "Innovation_Detail": "Raigarh is a city of players, and to enhance this talent,As a part of District Administration and guidence of District collector ,Raigarh Municipal Corporation has inaugurated box cricket and badminton ground at Natwar School Ground and Raigarh Stadium for better facilities for the players.In today s busy schedule, all the facilities were taken advantage of grounds, hence online token system was brought into use. Play here by booking your nearest ground in the online system at very low fees.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "1.Tranparency with system and public.\n2.Eaisly promoted\n3.Hazzel free online payment receiving and revenue generate system.\n4.easily online record save .\n5All ground utilize by near localized public.\n6.its replicable for all area",
                "Citizen_Centricity": "Raigarh is a city of players, and to enhance this talent, the Municipal Corporation has inaugurated box cricket and badminton ground at Natwar School Ground and Raigarh Stadium for better facilities for the players.In today s busy schedule, all the facilities were taken advantage of grounds, hence online token system was brought into use. Play here by booking your nearest ground in the online system at very low fees.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 350000,
                "Lesson_Learnt": "Good governance is to provide easy , fast and better transparent facilities to the public.In today s busy schedule, all the facilities were taken advantage of grounds, hence online token system was brought into use. Play here by booking your nearest ground in the online system at very low fees.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Its replicable for all online booking slot required area .In today s busy schedule, all the facilities were taken advantage of grounds, hence online token system was brought into use.",
                "Replication_Strategy_for_state": "Its replicable  for all online sloting managment system.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "Booking demand for morning session and evening session both. the public want monthly booking facilities.Till date, this facility is available in 04 grounds in the Municipal Corporation, the public wants to play at all the 09 proposed locations.",
                "Individual_case_study": "First District ,Raigarh corporation in chhattisgarh state for online slot  booking for box cricket and badminton.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Raigarh",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "SARTHI (Stratigic allience for reading analytical and thematic initiative)",
                "Nodal_Officer_for_Innovation": "Chief Executive Officer, Jila Panchayt",
                "Nodal_Dept_of_Innovation": "Education Dept. And Tribal Development Dept.",
                "Category": "NA",
                "Problem_Addressed": "The students after 10th class do not know and bother about future carrier specially in tribal area. when they passed higher secondary then they worried to choice of carrier. In this way they lost one-two year for coaching and selection.",
                "Existing_situation_before_the_innovation": "Simply the students passed higher secondary and do the graduation after that they select future carrier. Now They start preparation , in this way they lost three year of graduation for the preparation of competitive exam.",
                "Innovation_Detail": "An innovative effort is being made by the district administration to build the future of the children of simple and innocent tribal families here. For this, on the initiative of the District Collector, free classes for competitive examinations are being conducted in eleven tribal hostels located in the district for building the future of the students of class 11th and 12th living in the hostels. Through this, those children are being prepared to participate in the ongoing competitions in the field of education even in remote areas, so that they can also prepare themselves for the current challenges.\n\nIt was inaugurated simultaneously on 05 August 2024 at Eklavya Hostel Dongaria, Eklavya Hostel Lata, and Gurukul Hostel. After this, it was expanded to a total of 11 hostels in the district.\n\nFree guidance classes run under the name Sarathi have been started on the initiative of the District Collector Mrs. Leena Kamlesh Mandavi. \nUnder this, guidance classes are being conducted in a total of 11 hostels including 08 tribal hostels and 03 Eklavya Residential School hostels of the district. \nIn this, one hour class is conducted from Monday to Thursday from 05 to 06 pm by teachers selected by the Education Department. Through which preparation is done from the point of view of competitive examination on the subjects of Mathematics, English, Reasoning and Current Affairs. Apart from this, on Friday of every week, guidance (motivational class) is provided to the students by conducting interviews by various officials of the district. \nAlso, a test paper based on the subjects of the week is taken every Saturday. With this, the weekly progress of the students is checked.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "Confidence building and bothering about future carrier is being developed in students and also interest in different type of subject like reasoning and current affairs. Now this way they will decide future prospects and start preparation accordingly from 1st year of graduation and could save preparation time after graduation.",
                "Citizen_Centricity": "In these all tribal hostels, students from the backward area and from the lower middle class so they have limited income to spent in coaching for the preparation of the competition. Through this innovation we could save money and time for preparation",
                "Financial_outlay": "00",
                "Cost_Saving_from_the_project": 5000000,
                "Lesson_Learnt": "With the efforts of the Collector, we have created an environment to prepare the children of class 11th and 12th living in the tribal hostels of the district for the challenges of the future. The positive results of which are being seen so far. In the coming years, its regular operation will definitely benefit the district and these children of tribal families of the district and it is believed that these talented students will be able to contribute to the development of the district and the state.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "This type of educational should be replicate in all hostels of the dist. for the 11th and 12th class students.",
                "Replication_Strategy_for_state": "In the state level a policy should be made for the counseling and coaching facility should be available for the 10th onward students up to graduation so the time and money could be save of students.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "Confidence building and bothering about future carrier is being developed in students and also interest in different type of subject like reasoning and current affairs. Now this way they will decide future prospects and start preparation accordingly from 1st year of graduation and could save preparation time after graduation.",
                "Individual_case_study": "none",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Gaurella-Pendra-Marwahi",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "COMMUNITY BASED ECO TOURISM",
                "Nodal_Officer_for_Innovation": "Distt. Tourism Nodal officer",
                "Nodal_Dept_of_Innovation": "Tourism Section,Collectorate",
                "Category": "NA",
                "Problem_Addressed": "Community tourism, also known as community-based tourism (CBT), presents unique challenges due to its focus on involving local communities in tourism development and ensuring that they benefit from it. Here are some of the key challenges faced in community tourism:\n\n1. Capacity Building: \n2. Empowerment and Participation:\n3. Cultural Preservation: \n4. Economic Sustainability\n5. Infrastructure and Services\n6. Marketing and Promotion\n7. Environmental Conservation\n8. Seasonality and Market Volatility\n9. Social and Cultural Impacts",
                "Existing_situation_before_the_innovation": "The district s natural beauty, including dense Sal forests, rivers, and waterfalls, was largely underutilized for tourism. While there were some historical and cultural sites, such as the ancient town of Dhanpur, known for its Jain and Shaivite relics, these attractions were not widely promoted or accessible to the broader public. \n                          Infrastructure development was minimal, with limited transportation options and basic amenities, which restricted the flow of tourists and hindered the potential for economic growth through tourism. The local population had limited exposure to tourism-related employment opportunities, and the economic benefits of tourism were not significant.",
                "Innovation_Detail": "The district administration has enhanced several natural and cultural sites to attract tourists:\nGaganai Nature Camp: Boating facilities have been introduced in the expansive water reservoir, offering visitors a serene experience amidst nature. \nRajmergarh, Thadpathra, Laxmandhara, Mai Ka Madwa, and Jhojha Waterfall: These sites have been beautified and equipped with amenities such as cafeterias, homestay,community stay, mudhouse,water and toilet facility high mast light, staires, railling, paigodas and safety barriers to ensure a comfortable and safe experience for visitors.\nCommunity-Based Tourism Initiatives:\nTo involve local communities and provide economic benefits, the following measures have been implemented:\nHomestays and Village Stays: Tourists can experience traditional lifestyles by staying in local homes, fostering cultural exchange and providing income to residents.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "Yes",
                "Details": "In our dist. the eco tourism totally community based so completely business opportunity to local tribal people",
                "Outcomes": "After promoting and smooth functioning of the tourism activities in the district, a district tourism website with booking engine has been developed with the collaboration with HDFC Bank for the booking of tourism related home stays, village stays, mud houses, camping events, tracking, village tour, tribal dance through which booking can be done easily and a QR machine has also been provided for online transactions, through which the communities from all places. communities are able to earn an income varies from 2 to 4 lacs rupees per year.",
                "Citizen_Centricity": "Citizen-centric eco-tourism focuses on ensuring that local communities benefit socially, economically, and environmentally from tourism while maintaining their well-being and cultural identity. Below are key concerns:\n\n    Economic Concerns\n    Limited Economic Benefits for Locals:\n•\tUnequal revenue distribution can marginalize small local businesses.\n      Job Opportunities and Fair Wages:\n•\tEco-tourism can create jobs, but they are often seasonal and low-paying.\n•\tLocal communities may lack the skills needed for high-paying tourism jobs.\n      Economic Leakage:\n•  A large share of eco-tourism revenue often goes to foreign operators rather than the local economy.",
                "Financial_outlay": 500000,
                "Cost_Saving_from_the_project": 400000,
                "Lesson_Learnt": "Implementing ecotourism initiatives in Gaurela-Pendra-Marwahi (GPM) district has provided valuable insights into fostering sustainable tourism and community development. Key lessons learned include:\n1. Community Engagement and Empowerment:\nInvolving local communities in tourism planning and decision-making is crucial. Establishing tourism committees and providing training in hospitality and adventure activities empower residents, enhance their skills, and ensure that tourism benefits are distributed equitably. \n2. Sustainable Infrastructure Development:\nDeveloping eco-friendly infrastructure, such as canteens and camping sites, not only attracts tourists but also creates employment opportunities for locals. This approach supports environmental conservation while providing economic benefits. \n3. Cultural Preservation and Promotion:\nShowcasing traditional practices, such as Baiga tribe performances and local cuisine, enriches the tourist experience and fosters cultural pride among residents. This cultural exchange enhances the authenticity of the destination.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "To replicate the successful ecotourism model of Gaurela-Pendra-Marwahi (GPM) district across Chhattisgarh, a comprehensive strategy focusing on community engagement, sustainable infrastructure, and cultural preservation is essential.",
                "Replication_Strategy_for_state": "1. Community Engagement and Capacity Building:\n•\tParticipatory Planning: Involve local communities in the planning and decision-making processes to ensure that ecotourism initiatives align with their needs and aspirations.\n•\tSkill Development: Offer training programs in hospitality, tour guiding, and sustainable practices to empower residents and enhance their employability.\n2. Sustainable Infrastructure Development:\n•\tEco-Friendly Facilities: Construct accommodations, rest areas, and amenities using sustainable materials and technologies to minimize environmental impact.\n•\tTransportation and Accessibility: Develop well-maintained roads and transportation options that provide easy access to ecotourism sites while preserving natural landscapes.",
                "Any_other_information_relevant_to_the_innovation": "Yes",
                "Other_Information": "Socio-economical changes in local tribal through community based eco tourism",
                "Key_achievements_impact": "The ecotourism initiatives in Gaurela-Pendra-Marwahi (GPM) district have led to several notable achievements and impacts:\n1. Economic Empowerment of Local Communities:\n•\tEmployment Opportunities: The establishment of tourism committees and the introduction of activities like tracking, night camping, village tour, tribal dance, serve tribal food have provided employment to local youth, enhancing their livelihoods. \n•\tSkill Development: Formal training programs in trekking, hospitality, and other tourism-related skills have equipped residents with valuable competencies, fostering self-reliance. \n2. Infrastructure Development:\n•\tEnhanced Amenities: The development of canteens and other facilities at tourist spots has improved the overall visitor experience and generated additional income streams for the community. \n•\tBoating Facilities: The introduction of boating at Gaganai Nature Camp has diversified tourism activities, attracting a broader range of visitors. \n3. Promotion of Cultural Heritage:\n•\tShowcasing Local Traditions: Events and performances highlighting the traditions of indigenous communities, such as the Baiga tribe, have enriched the cultural tapestry of the region. \n4. Increased Tourism and Revenue Generation:\n•\tAttraction of Visitors: The development of key tourist destinations like Rajmergarh, Thadpathra, and Jhojha Waterfalls has drawn both domestic and international tourists, boosting the local economy.",
                "Individual_case_study": "Community tourism In village lamna and Thadhpathra through community stay formed in which domestic and international visitor are being stayed and the visitor enjoyed by the whole community by the providing to the visitors with tribal food, tracking, village tour, bullock cart riding and tribal dance and by all these things they are earning 50 thousand in a quarter of the year and easily conversation with international visitors.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Gaurella-Pendra-Marwahi",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "Swasthyay Vaani",
                "Nodal_Officer_for_Innovation": "DPM- National Health Mission",
                "Nodal_Dept_of_Innovation": "National Health Mission",
                "Category": "NA",
                "Problem_Addressed": "Swasthyay Vaani is a community radio program broadcasted on 89.6 FM, initiated in March 2024 with the support from the district administration and National Health Mission. It airs every 1st and 3rd Friday of the month from 11:00 to 11:10 AM. The program focuses on addressing crucial health-related issues prevalent within the community.",
                "Existing_situation_before_the_innovation": "Before the launch of Swasthya Vaani, the existing situation in the community involved limited access to timely, reliable health information, particularly in rural areas. Some of the challenges were:\n\n1. Low Health Literacy: There was a lack of awareness or understanding of basic health practices, particularly when it comes to topics like maternal health, infant care, and disease prevention.\n\n3. Geographical Barriers: Rural areas may have limited resources for healthcare education, making it difficult for people to get information in a convenient or effective format.\n\n4. Cultural and Social Factors: Health issues, particularly around sensitive topics like menstrual hygiene, mental health, and high-risk pregnancies, may be stigmatized or not openly discussed in traditional community settings.\n\nThe need for a platform that can address these gaps by providing accessible, relevant, and engaging health information to the community was crucial.",
                "Innovation_Detail": "The program employs an informative and engaging approach to disseminate health-related knowledge. It combines expert insights, community testimonials, and interactive segments to effectively communicate vital information. By utilizing a radio format, it ensures accessibility to a wide audience, including those in remote areas with limited access to healthcare resources.\nSwasthyay Vaani covers a range of significant health topics, including but not limited to:\n- Polio Vaccination\n- ANC Care (Antenatal Care)\n- Infant Care\n- High-Risk Pregnancy\n- Menstrual Hygiene\n- Mental Health\n- Mosquito Borne Diseases\n- Sickle Cell Anemia\n- Diarrhea Campaign",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "The program has demonstrated a positive impact on the rural community by raising awareness and promoting healthier behaviors. It is broadcasted on the VHSND day so as to specifically equip the anganwadi beneficiaries with the relevant knowledge. Through informative discussions and practical advice, it empowers listeners to make informed decisions regarding their health and well-being. Additionally, Swasthyay Vaani fosters a sense of community engagement by encouraging listeners to share their experiences and concerns, thereby creating a supportive environment for health-related discussions. So far, we have conducted over 19 episodes and have reached a population of over 45000.",
                "Citizen_Centricity": "Swasthya Vaani demonstrates strong citizen-centricity by directly addressing the health needs and concerns of the community it serves:\n\n1. Targeting Rural Populations: The program is specifically designed to reach rural communities, where access to healthcare resources and information is limited. By broadcasting on the local community radio station (89.6 FM), it ensures that people in even the most remote areas can easily access vital health information.\n\n2. Interactive and Inclusive: The program encourages community involvement by inviting listeners to share their experiences and concerns. This fosters a sense of ownership and engagement, making the content more relevant and reflective of the community’s needs. \n\n3. Timely Information: By airing on specific days like the VHSND (Village Health Sanitation and Nutrition Day), the program aligns with community events, ensuring that the information is timely and directly applicable to the beneficiaries, such as Anganwadi workers and other community members.\n\n4. Holistic Health Topics: The program covers a wide range of health issues that directly affect the community, from maternal and child health to mental health and infectious diseases. This holistic approach ensures that diverse health needs are addressed, and individuals can make informed decisions regarding their well-being.",
                "Financial_outlay": 0.5,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "The Swasthya Vaani program has provided lessons that can inform future initiatives. Here are some key lessons learned from the program:\n\n1. Community Involvement is Key\n   - Engagement Drives Impact: Actively involving the community, especially through listener participation (sharing experiences, asking questions), helps make the program more relatable and effective. Encouraging feedback fosters trust and empowers people to take charge of their health.\n   - Local Representation Matters: Having local voices and experts on the program increases credibility and relevance. It’s important to ensure that the content reflects the unique needs, languages, and cultural contexts of the community.\n\n 2. Tailored Content Resonates Better\n   - Customization of Topics: Health topics must be carefully selected based on the specific issues the community faces. For example, focusing on high-risk pregnancies or mental health may be more impactful in certain areas. Understanding local health challenges helps make the program more relevant.\n   - Use of Local Language: Language plays a critical role in ensuring that the information is understood by the target audience. Using local dialects or languages makes the program more accessible and relatable to listeners.\n\n3. Radio as an Effective Medium\n   - Short, Concise Segments The 10-minute duration of the program fits well with busy schedules and ensures that listeners stay engaged. Short, focused episodes can be more effective than longer ones in retaining attention and delivering key messages.\n\n4. Collaboration with Stakeholders Is Crucial\n   - Public-Private Partnerships: Collaborating with local health authorities, and even NGOs can strengthen the program and ensure it has sufficient resources and reach. Support from stakeholders is vital for credibility and sustainability.\n   - Joint Effort with Anganwadi Workers and Health Officials: Partnering with grassroots health workers (like Anganwadi workers) ensures that the messages align with broader health initiatives and reach the right audiences at key moments.\n5. Feedback Loops Enhance Program Effectiveness\n   - Monitor and Adapt: Regular feedback from the community, whether through surveys, calls, or social media, is crucial to fine-tuning the program. \n   - Track Health Outcomes: Assessing the impact of the program on health behaviors (e.g., increased polio vaccinations or better menstrual hygiene practices) allows for better tracking of progress and highlights areas needing improvement.\n\n6. Technology Enhances Reach\n   - Digital Expansion: While radio works well, expanding the program onto digital platforms (e.g., mobile apps, podcasts, social media) can further extend its reach to younger, tech-savvy populations. The use of digital tools can help spread health messages even more effectively and engage a wider audience.\n   - SMS/IVR Integration: Offering health tips through SMS or an IVR (Interactive Voice Response) system, especially in areas where internet access is limited, could supplement the radio broadcasts and ensure even greater accessibility.\n\n7. Regular Updates Keep Content Fresh\n   - Address Emerging Health Issues: Health needs and concerns can change over time. The program needs to stay updated on emerging health issues or new research to keep the content relevant. Regularly revising topics based on community health trends and concerns can ensure that the program remains valuable.\n   - Seasonal Health Awareness: Addressing seasonal diseases or health concerns (like malaria during the rainy season) can help make the content more timely and immediately useful to the audience.",
                "Replicable": "No",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "To replicate Swasthya Vaani at the state level, the following strategy could be followed:\n\n1. Assessment of Local Needs\n   - Conduct a Needs Assessment: Before replicating, it’s crucial to assess the unique health issues in different regions of the state. \n   - Identify Key Health Priorities: Focus on the specific health concerns that are prevalent in each area (e.g., maternal care, mental health, waterborne diseases) to ensure that the program is tailored to the local context.\n\n2. Collaboration with Local Stakeholders\n    Involvement of Local Health Experts: Involve local health professionals, doctors, and NGOs to provide expert insights and help craft relevant content for the new regions.\n\n3. Expanding the Network of Community Radio Stations\n   - Partner with Local Radio Stations: Work with existing community radio stations across the state to expand the program’s reach. \n   - Train Local Radio Hosts: Train radio hosts from the local community to ensure cultural sensitivity, local language usage, and the ability to engage with the audience effectively.\n\n4. Content Localization\n   - Customize Topics: Adapt the program content to address the health concerns specific to different regions within the state. For example, malaria might be more prevalent in certain areas, while others may need more focus on maternal health.\n   - Language and Cultural Sensitivity: Tailor the language and presentation style to local dialects, customs, and cultural preferences to maximize engagement and understanding.\n\n5. Technology Integration and Accessibility\n   - Explore Digital Platforms: Beyond traditional radio, consider expanding to digital platforms, like mobile apps and social media, to reach a broader audience, especially the younger generation and urban populations.\n   - SMS and IVR Services: In areas where internet access is limited, implementing SMS-based health tips or an Interactive Voice Response (IVR) system for health queries could complement the radio broadcast.\n\n6. Community Engagement and Feedback Mechanisms\n   - Interactive Segments: Just like the current program encourages listener participation, the state-level replication should include regular interactive segments such as call-ins, text messages, and community testimonials.\n   - Monitor and Evaluate: Implement a feedback mechanism through surveys, calls, or online forms to continuously assess the program’s impact. Regular evaluations will ensure the content remains relevant and effective.\n\n7. Funding and Sustainability\n   - Explore Partnerships with Health Organizations: Engage with health-focused organizations, private sector players, and philanthropies to ensure long-term funding and sustainability for the program.\n\n8. Training and Capacity Building\n   - Train Local Teams: Build the capacity of local teams to produce and present content. This includes training in healthcare communication, radio production, and engagement strategies.\n   - Empower Community Leaders: Involve community leaders and influencers in spreading awareness about the program and encouraging local participation.\n\n9. Monitoring and Adaptation\n   - Evaluate and Adapt: Regularly assess the program’s impact at the state level through health indicators, audience engagement levels, and community feedback. Adapt the content and delivery mechanisms to address emerging health challenges or changes in audience preferences.\n   - Document Success Stories: Collect success stories from the program s impact on health behaviors and outcomes, which can be used to attract further support, funding, and participation.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "Looking ahead, Swasthyay Vaani aims to expand its reach and coverage by exploring additional platforms such as online streaming and mobile applications. Furthermore, the program seeks to diversify its content to address emerging health issues and cater to the evolving needs of the community.\n\nSwasthyay Vaani serves as a valuable resource for promoting health awareness and education within the community. Through its strategic approach and impactful content, the program continues to make a meaningful difference in improving the overall health and well-being of its listeners.",
                "Individual_case_study": "NA",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Durg",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": "NA"
            },
            {
                "Innovation_Title": "Integrating AI Tool in Health",
                "Nodal_Officer_for_Innovation": "Dr. Ajay Ramteke",
                "Nodal_Dept_of_Innovation": "District Health Department",
                "Category": "NA",
                "Problem_Addressed": "In resource-limited settings such as Dantewada—an LWE-affected district—the healthcare system faces significant challenges that hinder effective patient care. The primary issues include:\n\nShortage of Trained Professionals: Inadequate number of CHOs, RMAs, and MBBS doctors, leading to overwhelming patient loads and limited expert guidance.\n\nInfrastructure Limitations: Remote SHCs and PHCs often lack essential facilities and real-time decision support tools, which delays diagnosis and treatment.\n\nDiagnostic Challenges: Difficulties in interpreting lab reports and clinical signs due to limited on-site expertise.\n\nTimely Referral Issues: Limited capacity for immediate referrals to higher centers, adversely affecting outcomes in critical cases.\n\nIntegration with Traditional Practices: The need to blend modern medical guidance with home-based remedies to cater to local preferences.\n\nOperational Constraints:  Poor connectivity and digital literacy among healthcare workers further complicate effective service delivery.",
                "Existing_situation_before_the_innovation": "Limited Human Resources: Healthcare facilities in Dantewada, especially in LWE-affected areas, were severely understaffed. Only a small number of Community Health Officers (CHOs) and Rural Medical Assistants (RMAs) were available across numerous Sub Health Centers (SHCs), leading to an overwhelming patient load and limited expert guidance.\n\nInadequate Infrastructure: The available Primary Health Centers (PHCs) and SHCs struggled with poor infrastructure. Diagnostic facilities were minimal, with few modern tools available for accurate test reporting and analysis, often leading to delays in diagnosis and treatment.\n\nDiagnostic Challenges: Due to limited expertise, healthcare professionals frequently encountered difficulties in interpreting lab reports and clinical signs. This often resulted in delayed or inaccurate diagnoses, particularly in complex or critical cases.\n\nDelayed Referral Mechanisms: The absence of on-site specialists and efficient referral systems meant that patients with critical conditions experienced significant delays in accessing higher-level care at district hospitals or specialized centers.\n\nReliance on Traditional Remedies: In rural communities, there was a strong dependence on traditional home remedies. The lack of reliable modern medical support further compounded the challenges, sometimes leading to suboptimal treatment outcomes.\n\nConnectivity and Digital Literacy Issues: Unreliable internet connectivity and limited digital literacy among healthcare workers hindered the dissemination of updated medical guidelines and real-time decision-making support.",
                "Innovation_Detail": "The innovation introduces a comprehensive AI-based healthcare solution designed specifically for resource-limited and LWE-affected regions. At its core is a customized AI Health Assistant powered by ChatGPT, integrated with Indian medical guidelines to support PHCs and SHCs by offering structured, real-time clinical guidance. Utilizing a dual subscription model—with dedicated email IDs for PHCs and SHCs—the system enables centralized monitoring, efficient management, and unlimited voice interactions, making it accessible even for healthcare workers with limited digital literacy. The AI processes essential patient data such as age, gender, symptoms, and test reports to provide differential diagnoses, recommend relevant diagnostic tests, suggest treatment protocols, and determine the need for referrals to higher centers. In addition, the system incorporates traditional home remedies and lifestyle modifications to align with local practices, all at a cost-effective rate of 6,235 per subscription per month. This innovative solution bridges the critical gaps in healthcare delivery, empowering CHOs, RMAs, and MOs to offer timely and effective patient care.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "The implementation of the AI Health Assistant in Dantewada has led to significant improvements in healthcare delivery. With real-time, AI-driven diagnostic support, CHOs, RMAs, and MOs are now able to quickly assess patient symptoms and interpret lab reports, resulting in faster and more accurate diagnoses. Critical cases, such as bee sting emergencies, stroke symptoms, and complex infections, are identified promptly, allowing for timely referrals to appropriate higher-level facilities when necessary. Additionally, the system’s integration of lifestyle modifications and traditional remedies has enhanced patient adherence to treatment protocols. Overall, this innovation has bridged the human resource gap, reduced delays in care, and improved the overall efficiency and quality of medical services in resource-limited settings.",
                "Citizen_Centricity": "The citizen-centric approach of this innovation ensures that healthcare delivery is tailored to the needs of the local community. By integrating real-time, AI-powered diagnostic support directly at PHCs and SHCs, the system reduces the gap between rural populations and modern medical care. Citizens benefit from timely interventions, accurate diagnoses, and treatment recommendations that are sensitive to local health practices and preferences. Moreover, the incorporation of traditional remedies and lifestyle advice acknowledges and respects cultural nuances, ensuring that the healthcare provided is both modern and contextually relevant. This holistic focus not only enhances patient satisfaction but also builds trust within the community, ultimately leading to improved health outcomes and increased accessibility to quality care.",
                "Financial_outlay": 2.5,
                "Cost_Saving_from_the_project": 1.5,
                "Lesson_Learnt": "The project underscored several key lessons in integrating AI into healthcare in resource-limited settings. It demonstrated that real-time AI-driven diagnostics can significantly enhance clinical decision-making by rapidly analyzing symptoms and lab reports, particularly in emergency cases. The initiative effectively bridged the human resource gap, empowering CHOs, RMAs, and MOs to deliver timely care despite the shortage of specialists. Moreover, the cost-effectiveness and scalability of the solution were evident, with modest subscription costs leading to considerable savings by reducing unnecessary referrals and optimizing resource allocation. The integration of traditional remedies and lifestyle modifications alongside modern medical guidance also improved patient adherence by respecting local practices. Finally, the experience highlighted the critical need for robust internet connectivity and continuous digital training for healthcare workers to maximize the system’s potential, with ongoing feedback playing a vital role in driving iterative improvements.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "The AI Health Assistant model implemented in Dantewada has proven to be a replicable solution, designed to address healthcare challenges in resource-limited and underserved regions. Key elements that make the model replicable include its cost-effectiveness, with a subscription fee that is low enough to be affordable for various regions, and its scalability, enabling it to be deployed across multiple PHCs and SHCs with minimal adjustments. The centralized monitoring and subscription approach ensure efficient tracking and accountability, making it easy to scale across healthcare facilities. The system also benefits from continuous feedback, allowing it to evolve and be customized based on local medical guidelines and community needs, making it adaptable to different geographies. Furthermore, the AI s integration with local preferences, such as incorporating lifestyle changes and home remedies, ensures the solution remains culturally relevant and widely accepted in different contexts. With proper training and digital infrastructure, this model can be replicated in other rural or underserved regions, significantly enhancing healthcare access and efficiency while overcoming common challenges faced by healthcare systems in such areas.",
                "Replication_Strategy_for_state": "A robust replication strategy for statewide implementation involves a phased, multi-stakeholder approach to ensure seamless integration and scalability. Initially, a thorough assessment of existing digital infrastructure across PHCs and SHCs should be conducted, identifying pilot centers based on connectivity and readiness. The next step is to customize the AI Health Assistant to align with state-specific medical guidelines, language preferences, and local health practices, ensuring that both modern and traditional treatment methods are integrated. Dedicated subscriptions for PHCs and SHCs must be set up with centralized monitoring and support mechanisms. Comprehensive training programs for healthcare workers—emphasizing digital literacy, practical usage, and troubleshooting—are critical to empower CHOs, RMAs, and MOs in effectively utilizing the system. Establishing partnerships with local technology providers, academic institutions, and government agencies will facilitate resource sharing and policy alignment. Continuous monitoring and feedback loops should be integrated from the onset, enabling iterative improvements and ensuring cost-effectiveness by reducing unnecessary referrals and optimizing resource allocation. Once the pilot phase demonstrates success, a gradual expansion strategy, supported by robust financial planning and outcome evaluations, can be employed to replicate the model across the entire state.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "The key impacts and achievements of the AI Health Assistant initiative in Dantewada have been transformative. Firstly, the project has significantly improved the efficiency of healthcare delivery by providing real-time, AI-driven diagnostic support, which has enabled rapid identification of critical conditions and timely referrals. This has not only enhanced patient outcomes but also reduced unnecessary referrals, leading to substantial cost savings and optimized resource allocation. Additionally, the initiative has successfully bridged the human resource gap in resource-limited settings, empowering CHOs, RMAs, and MOs with expert guidance despite the shortage of specialists. The integration of modern medical protocols with traditional remedies has increased community acceptance and adherence to treatment plans, reflecting a holistic approach to healthcare.",
                "Individual_case_study": "A 16-year-old male presented on 24-Feb-2025 at 10:15 AM with a bee sting on his left arm, showing localized swelling, redness, and pain. The likely diagnosis is a local allergic reaction to bee venom, with a potential risk for systemic involvement. Vital signs and a physical examination should be performed, and if available, basic lab tests can help rule out further complications. Treatment includes oral antihistamines, analgesics, cold compress application, and possibly topical steroids. The patient is advised to avoid areas with high bee activity and wear protective clothing. Initial management will be at the PHC, with immediate referral to a District Hospital if symptoms worsen.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Dantewada",
                "Video": "",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Pahal",
                "Nodal_Officer_for_Innovation": "Mr. Indrajeet Sen",
                "Nodal_Dept_of_Innovation": "E- District",
                "Category": "NA",
                "Problem_Addressed": "Chatbot based services are based on automatic programming for communication.  The public may escalate the problems in WhatsApp on the given number which automatically enroute to the concerned officer and are monitored at district level in various data analysis methodology",
                "Existing_situation_before_the_innovation": "Previously it has been noticed that on every Jan darshan there was a reptation of application facing the issues with a disappointing mindset that due to lack in communication and lack of awareness about the process of work.  Due to this they have to bear the cost of travelling along with the value day.",
                "Innovation_Detail": "With WhatsApp Chatbot facility the citizen can share his problem in form of WhatsApp message or document. The issues are transferred to the concerned department and thus the response is shared with the applicant . It either resolve the solution or provides the right way to approach with necessary documents.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "Its easy to use as no registration required\nLess efforts and Time saving solutions\nNo cost for using the services\nIncome, Caste and Domicile certificates can be shared Directly",
                "Citizen_Centricity": "In two months only more than 354 problems have been resolved out of 385 registered.  People are now familiar with the chatbots and even our backend team is making it more effective by designing policies and program to meet the requirements. The mechanism of redressal grievances is so fast that few problems have been resolved in time even less than hour.",
                "Financial_outlay": 15,
                "Cost_Saving_from_the_project": 1,
                "Lesson_Learnt": "Its effective but we are trying the make the report in various auto mode rather than manual. Secondly feedback rating experience sharing will also started soon which will help to improve the system . The integration of AI will make it more productive",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Its a program based services can be replicated in other district or State as well",
                "Replication_Strategy_for_state": "AI will automatically enroutes the problem based on its nature and location of shared person. It will also help in realtime tracking of solutions with no middle man in between who misguides the villagers and make frauds / charges for the work.\nVarious Common services shall be integrated through this services foe eg Birth/ Death Certificate",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "It saves time, efforts and cost of visit for every problem,  Secondly for any divyang candidate it is a blessings that equipment like hearing aid, walker etc can be delivered just in one click. No need to visit again and again for same issues as the updates are available in chatbot",
                "Individual_case_study": "Smt Uttara Bai around 45 years in age from themabujurg is the resident of tribal block Dondi has issues in hearing, she just raised a request for hearing machine and is delivered same day with the process completed at her doorstep.  This was a real surprise for her",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Balod",
                "Video": "",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Utkrisht Janjgir Champa-Vision Plan for Excellence in Janjgir",
                "Nodal_Officer_for_Innovation": "R K TIWARI (DMC)",
                "Nodal_Dept_of_Innovation": "EDUCATION  DEPARTMENT",
                "Category": "NA",
                "Problem_Addressed": "The challenges of improving education quality, ensuring student      progress, and bridging resource gaps through innovative initiatives, community participation, and technological integration. It aims to create a holistic, inclusive, and future-ready education system in Janjgir-Champa.",
                "Existing_situation_before_the_innovation": "Janjgir-Champa s education system faced challenges such as inconsistent student attendance, inadequate teacher engagement, limited access to modern technology, lack of individualized support for students, and low community involvement, resulting in suboptimal academic outcomes(result) and limited preparedness for competitive challenges.",
                "Innovation_Detail": "Utkrisht Janjgir Champa-Vision Plan for Excellence in Janjgir: \nIntroduction:\nEducation is the cornerstone of societal progress and development. With this belief, the Janjgir-Champa district has undertaken a comprehensive initiative titled \"Vision Plan for Excellence in Janjgir\", spearheaded by the School Education Department under the guidance of District Collector Shri Akash Chhikara. This visionary plan integrates innovative strategies to enhance educational standards and position the district as a model of excellence in education, both at the state and national levels.\nMain Objective:\nThe overarching goal of the Vision Plan is to improve the quality of education, foster student progress, and prepare learners for future challenges by addressing their educational, mental, and social development holistically.\nAction Plan and Key Initiatives:\n1.\tClassroom Management and Operation:\no\tDaily Attendance Monitoring:\n\tTeachers and students  attendance will be recorded daily on the Vinoba app within an hour of school commencement by the principal.\n\tRegular efforts by school principals, SMDCs, and PTMs will ensure consistent student attendance.\no\tCurriculum Monitoring:\n\tA district-prepared weekly curriculum will be available for teachers, with progress tracked via the Vinoba app.\no\tEvaluation Process:\nConclusion:\nThe \"Vision Plan for Excellence in Janjgir\" is a transformative initiative under the leadership of District Collector Shri Akash Chhikara. This plan aims to strengthen the education system and lay the foundation for a brighter future for the district’s students. By fostering innovation, inclusivity, and quality in education, the initiative will establish Janjgir-Champa as a benchmark for educational excellence. It aspires to empower every segment of society and enable the students of Janjgir-Champa to make significant contributions to national development.\nThis forward-thinking plan not only addresses current educational challenges but also sets a pathway for long-term improvement, inspiring future generations to achieve their fullest potential.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "The outcomes of the Vision Plan for Excellence in Janjgir include:\n1.\tImproved Academic Performance: Regular evaluations and focused teaching have enhanced examination results.\n2.\tIncreased Student Confidence: Innovative teaching methods and exposure to educational tours have boosted self-confidence and competitiveness among students.\n3.\tEnhanced Teacher Competence: Regular training and the use of digital tools have strengthened teachers  skills.\n4.\tStrengthened Community Involvement: Parent-teacher meetings and community engagement have created a supportive ecosystem for education.\n5.\tHolistic Student Development: Early literacy and numeracy skills, along with personalized attention, have addressed the mental, educational, and social needs of children.\n6.\tTechnological Advancement: Smart classrooms and digital resources have modernized the learning environment.",
                "Citizen_Centricity": "The Vision Plan for Excellence in Janjgir emphasizes citizen centricity by actively involving parents, teachers, and the community in educational development. Key citizen-focused initiatives include:\n1.\tParent-Teacher Engagement: Regular PTMs ensure that parents are informed about their children s academic progress and can actively participate in their education.\n2.\tCommunity Involvement: Local communities and panchayats are engaged to raise awareness about education and contribute to school development plans.\n3.\tInclusive Education: Special programs like FLN and remedial teaching ensure that every child, regardless of background, receives quality education.\n4.\tDirect Impact on Students: Initiatives like personalized attention, educational tours, and scholarships directly benefit students, addressing their holistic needs.\n5.\tTransparency and Accountability: Use of technology like the Vinoba app ensures real-time monitoring of attendance and progress, fostering trust and accountability.\nThis citizen-centric approach makes education accessible, inclusive, and impactful for all stakeholders.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "The key lesson learned is that holistic educational reforms require a collaborative approach involving teachers, parents, communities, and technology. Regular monitoring, inclusive practices, and innovative teaching methods foster improved outcomes. Transparent processes, community engagement, and a student-focused approach can transform education systems, ensuring equal opportunities and better futures for all learners.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Replicable",
                "Replication_Strategy_for_state": "To replicate this strategy across the state, the    following steps can be adopted:\n1.\tCustomized Vision Plans: Develop district-specific education improvement plans based on local needs.\n2.\tCapacity Building: Train teachers and administrators in innovative teaching methods and digital tools.\n3.\tCommunity Engagement: Foster collaboration with parents, local bodies, and NGOs for resource mobilization.\n4.\tTechnology Integration: Establish smart classrooms, digital attendance systems, and access to e-learning platforms like DIKSHA.\n5.\tMonitoring and Evaluation: Implement centralized tracking tools like the Vinoba app for real-time data on attendance, progress, and performance.\n6.\tRecognition and Incentives: Reward high-performing districts, teachers, and students to motivate participation.\n7.\tState-Level Coordination: Form a task force to oversee, support, and standardize replication efforts while ensuring local flexibility.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "The initiative improved academic outcomes, with better board exam results and foundational skills among students. Increased student confidence, active community participation, and enhanced teacher competence were achieved. Smart classrooms and digital tools modernized education, while inclusive programs like FLN ensured equitable learning opportunities, making Janjgir-Champa a model for educational excellence.",
                "Individual_case_study": "Nil",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Janjgir-Champa",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Swasthya Janjgir Champa Abhiyan 2024 - A Door step survey to saturate population at a same time under 6 priority health scheme/services.",
                "Nodal_Officer_for_Innovation": "Dr. Swati Vandana Sisodia CMHO Janjgir-Champa(C.G.)",
                "Nodal_Dept_of_Innovation": "Health and family welfare department with help of District Administration.",
                "Category": "NA",
                "Problem_Addressed": "People faced difficulties in getting treatment, especially because of not having an Ayushman card. Beneficiaries could not access many facilities for various diseases due to lack of information, and people did not come to health centers due to unawareness. Keeping this issue in mind, some major programs, including the possibility of diseases, were included in the campaign, and a campaign was run to survey the health workers by going door-to-door.",
                "Existing_situation_before_the_innovation": "Achievementupto June 2024 of 6 Programme before innovation\nAyushman Bharat card – Card created 981945 (87.3 %)\nT.B. Programme (NTEP) – TB Active case 473\nLeprosy (NLEP) – Leprosy Active case 155\nMotiyabind (NPCB)- Blindness case 273\nSickle cell – Sickle cell test 392285 (58.9 %)\nDivyangta – Divyang card created 363 (CWSN Camp)",
                "Innovation_Detail": "Period of Implementation of the Innovation\n From - 1st July 2024 To - 14th Aug 2024\n                This campaign runs under health department with initiative and support of District Administration. Other Department also includes for Monitoring, strengthening and Support of Campaign.\n                 Main objective of the campaign is to saturation of population under one time dor to door survey of programs/ Health scheme include TB, Leprosy, Sickle cell and blindness programs including aayushman card creation and divyangata identification. Also focus on monitoring.\n                  Primarily strategy formulated, guideline and format prepared, then training conducted at district, block and field level, Date wise micro-plan prepared with designated team for condition survey within time-limit, logistics provided for campaign. Daily survey conducted and reporting monitored and reviewed by District team of Health Department and by DM in Every TL.\n                  This Campaign Provides door step services for all population under identified Programs/Scheme specially for those who are not able to reach facilities for services. Screening and services under campaign helps to control the communicable condition in community, create awareness about basic health status and aayushman card will help to get benefit in facilities. Immediate treatment started of communicable conditions, follow-up and surgeries of eye conditions helps to provide vision of common people. Sickle cell test helps to know the condition in population. From administration side this helps to know the burden of condition for department and to start preventive/curative measure to reduces or control the conditions.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "We get 27 and 69 new cases under TB and Leprosy and started treatment, 2,228 cataract and 961 vision problem in population line list prepared and follow-up& surgeries performing as requirement. \n Out of 2647 identified 1030 Divyang card created of identified person with block level divyang camp after confirmation by Medical Board. \n100% targeted Sickle cell test done and it helps to know the burden of condition in population. \n88% Aayushman card creation done and helps to make ease of people for card making and get help in future.\nContinuous follow up done of all cases and management are being done by health staff.",
                "Citizen_Centricity": "1.\tUnderstandingCitizen Needs: Educate citizens about Ayushman cards and other health facilities so they can take full advantage of them.\n2.\tAccessibilityof Services: Implement door-to-door survey campaigns to bring health services directly to people s homes.\n3.\tSimplifying Processes: Make the process of applying for Ayushman cards easier and faster so that more people can benefit from it.\n4.\tCommunity-Based Planning: Work with local communities to create health service plans that address their specific needs.\n5.\tTimely and Effective Implementation: Execute health campaigns in a timely and effective manner to ensure that people receive health services when they need them.",
                "Financial_outlay": 16.71,
                "Cost_Saving_from_the_project": 13.29,
                "Lesson_Learnt": "Identifying problems of beneficiary, understanding their problem, revealing gaps in communication, highlighting areas for improvement in services, and gaining valuable feedback on beneficiary perspectives.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "Replicable",
                "Replication_Strategy_for_state": "Some districts are applying this innovation to their district.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "In this campaign we did survey, screening and test of 11,29,040 of district population under 6 schemes. it helps to cover more health services at same time of each individual. We get 27 and 69 new cases under TB and Leprosy and started treatment, 2,228 cataract and 961 vision problem in population line list prepared and follow-up& surgeries performing as requirement.  Out of 2647 identified 1030 Divyang card created of identified person with block level divyang camp after confirmation by Medical Board. 100% targeted Sickle cell test done and it helps to know the burden of condition in population. 88% Aayushman card creation done and helps to make ease of people for card making and get help in future. Continuous follow up done of all cases and management are being done by health staff.",
                "Individual_case_study": "Case Study: TB Patient - Vivek Yadav\nPatient Details:\n•\tName: Vivek Yadav\n•\tFather s Name: Mr. Bundaram Yadav\n•\tAddress: Naila Bagicha Para, Ward No. 05\nHealth Screening and Diagnosis:\n•\tSurvey Date: 03/08/2024\n•\tLab Number: 784/24(conducted in Janjgir)\n•\tResult: Negative\n•\tDiagnosis Result: Positive for TB\nTreatment Timeline:\n•\tMedication Start Date: 05/08/2024\nFollow-Up Tests:\n1.\tFirst Follow-Up:\no\tDate: 28/09/2024\no\tLab Number: 111/24(conducted in Janjgir)\no\tResult: Negative\n2.\tSecond Follow-Up:\no\tDate: 17/01/2025\no\tLab Number: 12/25 (conducted in Janjgir)\no\tResult: Negative\nCurrent Health Status:\n•\tCured Date: 17/01/2025\n•\tTotal Duration of Medication: Six months of regular TB medication\n•\tCurrent Condition: Healthy and disease-free\nFinancial and Nutritional Support:\n•\tDBT Payments:\no\tAmount: ₹1500 each on 10/09/2024 and 10/12/2024\no\tTotal Amount: ₹3000\n•\tAdditional Support: Food boxes provided during the treatment period\nConclusion: Vivek Yadav was identified as a TB patient during a health campaign survey. He was promptly diagnosed and began treatment, which led to his successful recovery. Regular follow-ups confirmed his complete cure, and he received both financial and nutritional support throughout his treatment. This case highlights the importance of proactive health campaigns and continuous monitoring for effective disease management and patient recovery.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Janjgir-Champa",
                "Video": "",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Samvad  24x7 (Whatsapp Chatbot and Call Centre)",
                "Nodal_Officer_for_Innovation": "Mr. Akash Chhikara -9868931571",
                "Nodal_Dept_of_Innovation": "District e-Governance (DEGS) and Complaint Section Collectorate Office Janjgir Champa (C.G.)",
                "Category": "NA",
                "Problem_Addressed": "Every week, during the Jan darshan of the Collector in the district, it was revealed that the general public, regarding their own and small villages from the remote areas of the district, receives their applications in the office from very far away, due to which some system was needed to stay away from them.",
                "Existing_situation_before_the_innovation": "Citizen had to repeatedly leave their work and come to government offices far away from their homes for their small issues and problems, which cost them time and money.\n\nSituation before the Initiative-\n1.\tDue to the absence of officers(meeting,Field visits etc.), the beneficiaries are unable to tell their problems to the Officers.\n2.\tUnavailability of Feedback System.\n3.\tno response on time.\n4.\tLack of real time updates\n5.\tMaximum distances between offices.\n6.\tBeneficiaries taking leave from their work to visit government offices.\n7.\tThere is no acknowledgment.\n8.\tWaste of money and time for the beneficiaries\n9.\tTime taking Process.\n10.\tThere is pending cases are more due to no working days on holidays because hard copies are available only on offices.\n11.\tAttaching physical photographs with their applications.\n12.\tIts take time to forward physical copy of greivances/Suggestions to respection departments official.  \n13.\tThere is no any tracking system of applications.\n14.\tThere is No option to illiterate person, they hesitate to give their applications.",
                "Innovation_Detail": "The district administration has taken the initiative to solve the Grievances of the district residents or to find out their suggestions online through WhatsApp Chatbot or Samvad Call Centre sitting at home.\nTo solve and facilitate grievance issue, a system of  WhatsApp chatbot Samvad 24 x 7 has been made where Citizen sends a message by writing hi or hello or call into Samvad Call centre to the Whatsapp number 7970001634, the Whatsapp chatbot automatically starts asking the user about his name, address and questions, after entering information like name etc. in the message, about any department related demand, grivances. Or gives the opportunity to enter information about the suggestion.\n  If anyone dont know how to use whataspp he/may simply call into samvad call centre with same number. Samvad Agents will help them and do enter their grievance and suggestion on portal. \n  After entering the information, the user s grievance, suggestion goes directly to the concerned department through the online Samvad portal. Besides, the user also receives its acknowledgment automatically on his WhatsApp number.\nThe complaint, grievance or suggestion received through whatsapp chatbot will have to be resolved by the concerned department within the time limit. The user will also get information about the action taken by the department on his WhatsApp number. If the resolution is incomplete then the District Administrator can again send it to the department online. Public feedback is also taken in this system.\nSalient features on the work undertaken in the area of Process Re-engineering for Digital Transformation –\n•\tTimely Response- Citizen gets their response of grievance timely on WhatsApp chatbot.\n•\tIt is convenient for the villagers living in remote areas to get their problems and suggestions resolved without going to the office.\n•\tReal Time Update-Facilitate real time update to departments and citizen.\n•\tPromote citizen participation and Improve Administrative Coordination\n•\tEnhanced Transparency and Accountability\n•\tGet such information which the general public hesitates or feels shy in telling to the officials by going to the office. This information is also very helpful in solving the law and order problems that may arise in the future.\n•\tCost-Effective Solution and Faster Grievance Resolution\n•\tData-Driven Decision Making\n•\tInstant Acknowledgement \n•\tIt supports grievance in the format of image and pdf also.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "With this system, it will be convenient for the villagers living in remote areas to get their problems and suggestions resolved without going to the office.\nSome Cases who got benefited from the Samvad 24x7 System :-\n1. Immediate resolution of the problem faced by Pushpa Patel in getting assistance under Bhagini Prasuti Yojana. \n2.Quick resolution of Motilal Yadav s application for not receiving compensation amount \n3.Administration showed promptness on Roshan Sahu s application, got tricycle immediately.\n4.Sanjay Yadav s application related to non-receipt of housing scheme amount was promptly resolved. \n5.Laxman Prasad s demand for voter list resolved \n6.Hemlata Patel s application related to availing the benefits of PM Matra Vandana Yojana was resolved quickly.\n7. Vikash Sharma resolved traffic related complaint quickly.\n8. Immediate action taken on parking related complaint by Manharan Lal.",
                "Citizen_Centricity": "Samvad 24/7 system has been designed keeping the common citizens at the center and solving their problems within the time limit from their home, office or any of their locations without coming physically to the office. So that their applications can be resolved without taking leave of their time, travel expenses and their employment.",
                "Financial_outlay": 300000,
                "Cost_Saving_from_the_project": 300000,
                "Lesson_Learnt": "Beneficiaries get their problems resolved from their location without going physically to government office, thereby saving their time and also saving the expenses incurred in travelling\n•\tTimely Response- Citizen gets their response of grievance timely on WhatsApp chatbot.\n•\tGet such information which the general public hesitates or feels shy in telling to the officials by going to the office. This information is also very helpful in solving the law and order problems that may arise in the future.\n•\tIt is convenient for the villagers living in remote areas to get their problems and suggestions resolved without going to the office.\n•\tReal Time Update-Facilitate real time update to departments and citizen.\n•\tPromote citizen participation and Improve Administrative Coordination\n•\tEnhanced Transparency and Accountability\n•\tCost-Effective Solution and Faster Grievance Resolution\n•\tData-Driven Decision Making\n•\tInstant Acknowledgement \n•\tIt supports grievance in the format of image and pdf also.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "This project can be replicated by any district or state.",
                "Replication_Strategy_for_state": "By studying the basic problems of the general public, it can be replicated at the state level along with information about department wise schemes.",
                "Any_other_information_relevant_to_the_innovation": "Yes",
                "Other_Information": "A total of 2152 applications have been received so far in the Samvad system, out of which 1961 applications have been resolved and 191 applications are pending within the time limit.",
                "Key_achievements_impact": "National Level Award -Skoch merit of order",
                "Individual_case_study": "Some Cases who got benefited from the Samvad 24x7 System :-\n1. Immediate resolution of the problem faced by Pushpa Patel in getting assistance under Bhagini Prasuti Yojana. \n2.Quick resolution of Motilal Yadav s application for not receiving compensation amount \n3.Administration showed promptness on Roshan Sahu s application, got tricycle immediately.\n4.Sanjay Yadav s application related to non-receipt of housing scheme amount was promptly resolved. \n5.Laxman Prasad s demand for voter list resolved \n6.Hemlata Patel s application related to availing the benefits of PM Matra Vandana Yojana was resolved quickly.\n7. Vikash Sharma resolved traffic related complaint quickly.",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Janjgir-Champa",
                "Video": "",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Sampark Smart Shala",
                "Nodal_Officer_for_Innovation": "District Education Officer",
                "Nodal_Dept_of_Innovation": "Education Department",
                "Category": "NA",
                "Problem_Addressed": "The innovation tackles challenges in providing effective education in primary schools in Rajnandgaon district by introducing interactive and engaging methods using technology.",
                "Existing_situation_before_the_innovation": "Before the implementation of the Sampark TV device, teaching was conventional, and engagement levels among students were low, leading to difficulties in comprehensive learning and evaluation.",
                "Innovation_Detail": "The Sampark TV initiative involves deploying interactive smart devices (Sampark Kit) and digital Display Panels (Smart TV) across 771 primary schools in the district. These devices use animated videos and digitized content mapped to the syllabus to improve learning outcomes and engagement. Assessments are conducted interactively to gauge students  understanding in real-time​.\n\nThe highlighting factor is that the entire project has been funded through voluntary contributions from people and organizations without causing any financial burden on the district administration.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "Yes",
                "Details": "1. The district administration collaborated with various stakeholders, including educational departments and community members.\n2. Financial assistance and resource allocation were structured to ensure the seamless implementation of the project​",
                "Outcomes": "1. Enhanced learning experiences for students.\n2. Positive feedback from schools and communities.\n3. Increased adoption of technology in primary education, facilitating improved teaching methodologies",
                "Citizen_Centricity": "1. The project has been completely funded by community support and voluntary contributions from organizations.\n2. The project directly benefits primary school students and their teachers by providing an improved and engaging educational experience, fostering inclusivity and learning",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "1. Effective implementation requires collaboration across departments.\n2. Technology adoption must be paired with training and awareness to maximize impact​",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "1. Establish a collaborative framework involving government and educational bodies.\n2. Ensure funding allocation and resource mobilization.\n3. Develop localized content to match state syllabus.",
                "Replication_Strategy_for_state": "1. Establish a collaborative framework involving government and educational bodies.\n2. Ensure funding allocation and resource mobilization.\n3. Develop localized content to match state syllabus.",
                "Any_other_information_relevant_to_the_innovation": "Yes",
                "Other_Information": "1. Periodic evaluations are conducted to refine the program.\n2. Students’ progress and the program s effectiveness are tracked regularly​.",
                "Key_achievements_impact": "1. Nearly 771 schools have benefited from the initiative.\n2. Interactive content has significantly improved engagement and comprehension among students​",
                "Individual_case_study": "No",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Rajnandgaon",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Pottha Laika",
                "Nodal_Officer_for_Innovation": "Women and Child Development Officer, Rajnandgaon",
                "Nodal_Dept_of_Innovation": "Women and Child Development Department, Rajnandgaon",
                "Category": "NA",
                "Problem_Addressed": "Malnutrition in children (SAM, MAM Moderate Underweight, Severe Underweight)",
                "Existing_situation_before_the_innovation": "In the beginning 3413 malnourished children from 3 blocks were targeted.",
                "Innovation_Detail": "The objective of the programme include - \n1. To improve the nutritional status of children registered in Anganwadis.\n2. To improve nutritional status in mothers.\nTo achieve these objectives the Pottha Laika Programme  focused bringing about behavioural change in mothers regarding child feeding practices and nutrition. The programme also focused on training of Anganwadi workers, ASHA and ANMs to supervise, counsel and support the mothers under the programme.\nThe concept of Tiranaga Bhojan under this programme built a holistic understanding around a balanced nutritional diet comprising of Carbohydrates, Protein and Micro nutrients.\nThe mothers were nudged to feed the child in small potions but multiple times throughout the day and this was adopted by many mothers that brought good results.\nIt also included renewed awareness around cleanliness, vaccination and nutrition.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "1. After 6 months of the programme 56.93 percent of SAM and MAM children came out of malnutrition.\n2. Improvement in child feeding practices by mothers.\n3. Counselling of parents under Palak Chaupal sessions brought behavioural change.\n4. Widespread awareness around Nutrition, Cleanliness and Vaccination.",
                "Citizen_Centricity": "1. The programme is completely citizen driven focussing on behavioural change of mothers regarding child feeding practices and their understanding on nutrition of children. The role of district administration is to nudge and facilitate them with better information, knowledge of scientific and well proven feeding practices.\n2. It involves use of home made products to feed the child but in a thoughtful manner.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "1. With a focussed and well-planned strategy, the problem of malnutrition can be tackled very well at its onset.\n2. The power of community is immense and this power can be channelized with a determined leadership support to achieve desired results.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "1. Under the Base line study Vajan Tyohar was organised and based on the report obtained 5 AWCs from each sector was selected on the basis of more numbers of children in SAM, MAM, Moderate Underweight and Severe Underweight categories.\n2. The UNICEF provide training to all supervisors, programme officers on various components and activities to be done under the programme.\n3. Organizing Palak Chaupal on every Friday in AWCs where the ASHA and ANM would counsel the parents on nutrition, cleanliness and Vaccination.\n4. Creation of Nutri gardens in every AWCs having trees of Papaya, Banana and other fruit bearing trees.\n5. Creation of Poshan Badi in the houses of 2000 malnourished children by providing seeds through the horticulture department.\n6. Anemia checkup camps on every Wednesday by the Health Department.\n7. Providing Ready to Eat augmented THR with the help of CSR.",
                "Replication_Strategy_for_state": "1. Inter-departmental convergence and civil society organizations and industry convergence has been a major strength of this programme.\n\n2. Under the Base line study Vajan Tyohar was organised and based on the report obtained 5 AWCs from each sector was selected on the basis of more numbers of children in SAM, MAM, Moderate Underweight and Severe Underweight categories.\n\n3. The UNICEF provide training to all supervisors, programme officers on various components and activities to be done under the programme.\n\n4. Organizing Palak Chaupal on every Friday in AWCs where the ASHA and ANM would counsel the parents on nutrition, cleanliness and Vaccination.\n\n5. Creation of Nutri gardens in every AWCs having trees of Papaya, Banana and other fruit bearing trees.\n\n6. Creation of Poshan Badi in the houses of 2000 malnourished children by providing seeds through horticulture department.\n\n7. Anemia checkup camps on every Wednesday by Health Department.\n\n8. Providing Ready to Eat augmented THR with the help of CSR.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "After 6 months of the programme 56.93 percent of SAM and MAM children came out of malnutrition.",
                "Individual_case_study": "No",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Rajnandgaon",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Dedicated Dialysis Unit",
                "Nodal_Officer_for_Innovation": "Chief Medical and Health Officer",
                "Nodal_Dept_of_Innovation": "Health Department Gariaband",
                "Category": "NA",
                "Problem_Addressed": "Infrastructure and Human Resource.",
                "Existing_situation_before_the_innovation": "News of death due to kidney disease was continuously being published in kidney disease affected village Supebeda and its surrounding areas under development block Devbhog.",
                "Innovation_Detail": "This Initiative for better care of the CKD Pt. who need Dialysis on Regular Basis. Objective of this initiative is that this Facility available near by pt Residence, with full  time availability of Ambulance for pt. Transport.\n-Treatment of pt. at Head Quarter.\n-Minimize  expenses of Pt.\n-Dialysis of free of cost. \n-Saving Patient from Complicated procedure of admission in higher institute.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "1-Facility Available near pt. residency .\n2-24x7 hrs. monitoring with Proper pt. Care.\n3-Transport  facility for  Refferal of Pts. \n4-Pts. Also care from nearby state like Odisa for Hemo-dialysis.\n5-Pt. and Attender well satisfied by this initiation because no longer needed vehicle arrangement they can come any time.\n6-after Pt. dialysis attenders can do other work.\n7-Faith in govt.  hospital is increases and gaining positive Response by people.",
                "Citizen_Centricity": "CKD Patients in District Gariyaband Specially Supebeda & Block Deobhog.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Pt. life is improved by this initiative and also take care to Patient & educated about to how to prevent renal disease by IEC Material.",
                "Replicable": "No",
                "Replicable_Details_if_yes": "NA",
                "Replication_Strategy_for_state": "NA",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "1-Facility Available near pt. residency .\n2-24x7 hrs. monitoring with Proper pt. Care.\n3-Transport  facility for  Referral of Pts. \n4-Pts. Also care from nearby state like Odisa for Hemo-dialysis.\n5-Pt. and Attender well satisfied by this initiation because no longer needed vehicle arrangement they can come any time.\n6-Ofter Pt. dialysis attenders can do other work.\n7-Faith in govt.  hospital is increases and gaining positive Response by people.",
                "Individual_case_study": "NA",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Gariaband",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Selfie with EPIC",
                "Nodal_Officer_for_Innovation": "Collector and District Election Officer",
                "Nodal_Dept_of_Innovation": "Election Department Gariaband",
                "Category": "NA",
                "Problem_Addressed": "A brief study of loksabha election 2019 has been conducted by district administration and found lower voting percentage of female voters respect to the male voters.  loksabha election 2019  voting percentage of male voters is 78.31% while voting percentage of female voter is 75.24% hence district administration gariyaband set target of more female voting percentage than male voting percentage in loksabha election 2024.",
                "Existing_situation_before_the_innovation": "hhattisgarh is agriculture based state and Gariyaband is the district having large number of Trible PVTGs and most backward tribal community like Kamar, bhujiya. in this district women in rural areas are working home with housewife responsibilities . availability of education facilities in interior areas of the district is a tough task in mainpur block and in large part of gariyabad block itself, Hence female voters were not so vigilant for their voting rights and duty for democracy . \"selfie with Epic\" event especially designed for motivate female voters to make their vote compulsory and self motivated way so that they could know their right of participation in democracy . more than one lakh female voters took their selfie with epic. result of that there is a remarkable increase in female votibng percetage in loksabha election 2024. in loksabha election 2024 in gariyaband district voting percentage of male voters is 78.75% while voting percentage of female voters is 78.02 with 2.78% increase. this event is registered in \"Golden book of world record\".",
                "Innovation_Detail": "Selfie with Epic\" campaign: - \"Selfie with Epic\" campaign was organized on 09.04.2024 to encourage female voters in District Gariaband.The event was organise in all 1494 Anganwadi centre, all 335 gram panchayats and all 5 Nagar panchayat areas. total 10 different WhatsApp mobile number were issue to sent selfies with Epic card . On 09.04.2024 from morning 7 AM to 1 PM, in this six hours total 108076 female voters took their selfie with their epic card and sent to these WhatsApp mobile numbers. In district headquarter a dedicated control room has been setup for receiving these photographs. Block wise nodal officers have appointed for monitoring whole event. This event is done after sufficient publicity so that female voter could aware about the event . In this campaign all female associated with the Women and Child Development Department and SHGs under Panchayati Raj and all the women voters of the district have been motivated to take selfies from their mobiles with their EPIC cards. Above campaign was conducted at every Anganwadi level of the entire district. Apart from this, all women employee working in all the government offices of the district and all female voters took part in this campaign. In this campaign total of 1,08,076 women voters took their selfie with their EPIC card and sent it through WhatsApp to the control room established at the district level. The \"Selfie with Epic\" campaign run in the district to encourage use of EPIC cards and women voters to vote in upcoming Lok Sabha election 2024 was recorded in the \"Golden Book of the World Record\". There are 2,34,364 female voters in the district Gariyaband and 46 percent of total female voters who participated in the campaign. Its effect has been seen in the Lok Sabha elections 2024. In the Lok Sabha elections 2019, 75.24 percent female voters made their vote in the district, while in the Lok Sabha elections 2024, 78.02 percent female voters make their vote in the district. Thus, compared to the last Lok Sabha election, 2.78 percent female voter turnout increased in this Lok Sabha election.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "Selfie with Epic\" campaign motivates the use of epic card and equal , active participation of female voters in election. impact is sustainable for the next election.\nVoting percentage of female voters has increased and this is the door opener effect in mass tribal community of Gariyaband distrct.\nn previous Loksabha elction of 2019, Gariyaband district female voter turnout was 75.24% less than male voter turnout (78.31%) after the \"Selfie with Epic \" event in this Loksabha election 2024 female voter turnout is 78.02% with increase of 2.78% while ,male voter turnout is 78.75%. it is clear that event has become key factor in making of equal gender wise participation in democracy.",
                "Citizen_Centricity": "Selfie with Epic\" campaign motivates the use of epic card and equal , active participation of female voters in election. impact is sustainable for the next election.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Selfie with Epic\" campaign motivates the use of epic card and equal , active participation of female voters in election. impact is sustainable for the next election.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "This event can be organize in similar manner at other districts.",
                "Replication_Strategy_for_state": "This event can be organize in all 33 district of the state in similar manner.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "In previous Loksabha elction of 2019, Gariyaband district female voter turnout was 75.24% less than male voter turnout (78.31%) after the \"Selfie with Epic \" event in this Loksabha election 2024 female voter turnout is 78.02% with increase of 2.78% while ,male voter turnout is 78.75%. it is clear that event has become key factor in making of equal gender wise participation in democracy.",
                "Individual_case_study": "NA",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Gariaband",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "GAURAV GARIABAND an initiative for quality education",
                "Nodal_Officer_for_Innovation": "District Education Officer",
                "Nodal_Dept_of_Innovation": "Education Department Gariaband",
                "Category": "NA",
                "Problem_Addressed": "In the tribal-dominated district Gariaband, district in Chhattisgarh, as many as 23 of the 150 government schools scored 100 per cent results in Class 10 and Class 12 state Board exams 2024. The success rate, though decent, is hardly worth going to town about. But it’s a big achievement when one considers that till 2023, rarely any secondary or high school in Gariaband, achieved hundred per cent results. \nIn fact, the pass percentage in the district was 78 per cent for Class X and 82 per cent for Class 12 exams while the overall pass percentage in Chhattisgarh for Class 10 and 12 was 75 per cent and 87 per cent, respectively. The state 2nd topper in Class X, Honisha Sahu, who scored 98.83 per cent, is also from Gariaband. So, what changed in just one year that the backward district left rest of the many district way behind? It was Gaurav Gariaband.",
                "Existing_situation_before_the_innovation": "Before this initiative majority of school were lower grade (below 50% pass out result) and average attendance of student’s was also below than 65%, rarely some schools achieved hundred per cent pass out results in board exam.\nGaurav Gariaband initiative was launched with the aim to enhance quality education. After initiative the 100% pass out number of High school increased 06 to 14in board result that was more than 133%. The state 2nd topper in Class X, Ku.Honisha Sahu, who scored 98.83 percent, is also from Gariaband.\nShortage of teacher in remote area, tribal students who mostly collect forest produce materials with their parents in all season, dull awareness about value of education was the main issue. After fail in any class many student drop out and discontinue their further study. Percentage of success in national entrance or qualify exam also was poor in district. But now picture of the  field is changing every year. Only first year of initiative is completed while 4% overall result has increases in annual board exams. Overall ranking of district in improved and became 15th in year 2024 respect to 22th in year 2023. Now the target for year 2025 is to secure overall  result in 12th board exam 90% and has to secure in top 10 rank in state.",
                "Innovation_Detail": "The initiative was launched with the aim to enhance quality education in all higher secondary and high schools under the direct supervision of District Collector. “Several activities were introduced in the annual calendar of events for the government higher secondary and high schools under the guidance of Team Utkrisht and the education department officials. There were monthly reviews and the next course of action was planned based on the feedback”,\nFrom the beginning of academic session, the shortage of teachers in every subject was taken care of. Orientation sessions were held for Class X and Class XII teachers and school principals where action plan and schedules were discussed. The collector attended the sessions to inspire the teachers towards achieving the goal.\nThe performance of every student of Class X and XII were uploaded on app ‘Vinoba’, making it convenient for the collector and her team to assess the progress of the initiative on regular basis.\nThe entire curriculum had a month-wise schedule and syllabi fixed for monthly, half-yearly and  pre-board examinations. Question papers were prepared every month and circulated to all the principals. \nSpecial focus was given to children who required more attention. Problem solving sessions and assessment for student of all subjects were held every week by weekly test. School attendance for both the students and the teachers remained a priority. daily attendance submission on app and report with colour grading helped to monitor such school where attendance was the issue. It improves district daily average attendance from 60% to 75%.\nFacilitators and moderators were appointed for every school to physically verify the given information and they sent the reports to the district education officer and the collector. And finally, a special ‘Mission 40-days’ (40 days ahead of final exams) was followed to ensure proper revisions conducted by principals and teachers in every school. The efforts resulted in a sweet success—for students, schools as well as the administration.",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "Ranking of district is improved 15th in 2024 respect to 22th in 2023 board result. After initiative the 100% pass out result of High school board increased 06 to 14, more than 133%. The state 2nd topper in Class X, Honisha Sahu, who scored 98.83 percent, is also from Gariaband. So, what changed in just one year that the backward district left rest of the many district way behind. \nOverall result percentage in the district for 2024 is 78% for Class X and 82%for Class 12 exams while this was 74% and 78%in 2023 respectively. It was impact of “Gaurav Gariaband” initiative.\nTribal students who mostly collect forest produce materials with their parents in all season, dull awareness about value of education was the main issue. Percentage of success in national entrance or qualify exam also was poor in district. But now picture of the field is changing after one year.",
                "Citizen_Centricity": "Every stakeholder participation in this program was overwhelming. Although initially some has doubt about result of this project but after some time when attendance, study pattern and students performance increasing by every weekly and monthly exam every one associate with this project. Mono, tagline and logo designed for this project were depict in various schools wall notice board and school entry gate. Student like to selfie with logo of this project. Parents were very thankful and express their grateful thought about this initiative during collector or district official visit in village.",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Ranking of district is improved 15th in 2024 respect to 22th in 2023 board result. After initiative the 100% pass out result of High school board increased 06 to 14, more than 133%. The state 2nd topper in Class X, Honisha Sahu, who scored 98.83 percent, is also from Gariaband.  Overall result percentage in the district for 2024 is 78% for Class X and 82%for Class 12 exams while this was 74% and 78%in 2023 respectively. It was impact of Gaurav Gariaband initiative. Tribal students who mostly collect forest produce materials with their parents in all season, dull awareness about value of education was the main issue. Percentage of success in national entrance or qualify exam also was poor in district. But now picture of the field is changing after one year.",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "If any district or agency want to replicate this, they can make action plan with these major component\nBacklog Learning-all student categories as per previous year result and conduct backlog learning/remedial class for lower grade student.\nAttendance tracking - Daily every school submit their students and teachers attendance data in online mobile app. Through this app data circulated to all whatsapp group daily and instruct field level officials to monitor Schools.\nWeekly Test – weekly tests conducted in school level in every Saturday, result submitted on online mobile app. Then analyses, Grading and Sharing to all stakeholders.\nExtra/Remedial/Sunday class extra class of one hour (before or after regular class) in every school, it will help to improve learning gap. \nMentor Teacher a list of matching batching of teachers and students. 1 mentor for every 1-10 student, every mentor will responsible for these students performance.\nMission 40 days after completion of course crash course for all students, daily, revision practice of important question from previous year paper and question bank.",
                "Replication_Strategy_for_state": "If any district or agency want to replicate this, they can make action plan with these major compnent\nBacklog Learning-all student categories as per previous year result and conduct backlog learning/remedial class for lower grade student.\nAttendance tracking - Daily every school submit their students and teachers attendance data in online mobile app. Through this app data circulated to all whatsapp group daily and instruct field level officials to monitor Schools.\nWeekly Test – weekly tests conducted in school level in every Saturday, result submitted on online mobile app. Then analyses, Grading and Sharing to all stakeholders.\nExtra/Remedial/Sundayclass extra class of one hour (before or after regular class) in every school, it will help to improve learning gap. \nMentor Teacher a list of matching batching of teachers and students. 1 mentor for every 1-10 student, every mentor will responsible for these students performance.\nMission 40 days after completion of course crash course for all students, daily, revision practice of important question from previous year paper and question bank.",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "Ranking of district is improved 15th in 2024 respect to 22th in 2023 board result. After initiative the 100% pass out result of High school board increased 06 to 14, more than 133%. The state 2nd topper in Class X, Honisha Sahu, who scored 98.83 percent, is also from Gariaband. So, what changed in just one year that the backward district left rest of the many district way behind. \nOverall result percentage in the district for 2024 is 78% for Class X and 82%for Class 12 exams while this was 74% and 78%in 2023 respectively. It was impact of “Gaurav Gariaband” initiative.\nTribal students who mostly collect forest produce materials with their parents in all season, dull awareness about value of education was the main issue. Percentage of success in national entrance or qualify exam also was poor in district. But now picture of the field is changing after one year.",
                "Individual_case_study": "NA",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Gariaband",
                "Video": "NA",
                "Presentation": "",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "Patient Feedback mechanism through QR Code",
                "Nodal_Officer_for_Innovation": "Dr. Ayush Jaiswal",
                "Nodal_Dept_of_Innovation": "Health Department",
                "Category": "NA",
                "Problem_Addressed": "Quality Care of Services",
                "Existing_situation_before_the_innovation": "Cleanliness of Hospital, Staff Behavior satisfaction of Consultation Medicine availibity & waiting time in Registrations",
                "Innovation_Detail": "Patient feedback - the openians and experiences of patients and Services user about their health care. it can be used to identify areas for Improvement and enhance the patient experience.\n\nThrough this  review we collect patient feedback and in depth insight into patient views and opinion. this QR code system helps to improve patient care and Satisfaction, identify pain points, and enhance the reputation of the health care organization",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "Patient feed back can lead to a number of outcome including-\n\"\n\"1. * Improved patient care\n\"\n2. Improved patient outcome\n3. Quality Improvement of Hospital \n4. Improvement Clinical Quality\n5. Active Paitent Engagement\n6. Postered Culture of Continous Improvement\n7. Improvement Communication\n8. Patient Satisfaction with waiting times\n9. Staff Courtesy",
                "Citizen_Centricity": "All age group",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "Through this likert scale. \n1. Patient feed back is a valuable for health care provider by which patient care and out come to be improved. \n2. Identify area for improvement\n3.understand a patient need \n4. Devlop a Patient centered approach\n5. Focus of quality of the feedback\n6. Identify Specific Issues",
                "Replicable": "No",
                "Replicable_Details_if_yes": "Na",
                "Replication_Strategy_for_state": "Na",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "High Satisfaction level of patient and patient relatives \n2. Increase no of opd and IPD\n3.satisfaction lavel has been increased regarding consultancy \n4.cleanliness of Hospital Improved",
                "Individual_case_study": "Na",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Balod",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": ""
            },
            {
                "Innovation_Title": "बुनियाद",
                "Nodal_Officer_for_Innovation": "मुख्य कार्यपालन अधिकारी जिला पंचायत",
                "Nodal_Dept_of_Innovation": "जिला पंचायत",
                "Category": "NA",
                "Problem_Addressed": "प्रधान मंत्री आवास योजना ग्रामीण अंतर्गत अप्राम्भ आवास",
                "Existing_situation_before_the_innovation": "डोर टू डोर भ्रमण",
                "Innovation_Detail": "जनभागीदारी के माद्यम से अप्राम्भ आवासों को प्राम्भ कराना",
                "Business_Process_Re-engineering_or_Legal_Changes_involved": "No",
                "Details": "NA",
                "Outcomes": "बुनियाद कार्यक्रम के तहत एक ही दिन में जनभागीदारी के माध्यम से 500 से अधिक आवासों को प्राम्भ कराया गया",
                "Citizen_Centricity": "जनसामान्य ने बढ़ चढ़ कर भाग लिया",
                "Financial_outlay": 0,
                "Cost_Saving_from_the_project": 0,
                "Lesson_Learnt": "हितग्राही मूलक कार्यों में जनभागीदारी कि बहुत ही अहम भूमिका है",
                "Replicable": "Yes",
                "Replicable_Details_if_yes": "इस कार्यक्रम काफी सफल रहा है और इस कार्यक्रम का अनुकरण किया जा सकता है",
                "Replication_Strategy_for_state": "इस कार्यक्रम को राज्य के अन्य जिले भी अनुसरण कर रहे है",
                "Any_other_information_relevant_to_the_innovation": "No",
                "Other_Information": "NA",
                "Key_achievements_impact": "बुनियाद कार्यक्रम के तहत प्रारम्भ हुए 500 आवास आज प्लिंथ लेवल तक पहुंच चुके है",
                "Individual_case_study": "Na",
                "Charge_Note_Handed_Over": "NA",
                "Remarks": "NA",
                "District": "Koriya",
                "Video": "NA",
                "Presentation": "NA",
                "Other_Documents": "NA"
            }
        ]';
        // Decode JSON data into a PHP array
        $data_array = json_decode($data, true);
        // dd($data_array);
        return view('admin.innovation-report', [
            'data_array' => $data_array
        ]);
    }
    public function notesStatus()
    {
        if(session('district_lgd_code')!=null){
            $dist_lgd_code = session('district_lgd_code');
            $masterDistrict  =   DB::table('master_district as md')->where('district_lgd_code', $dist_lgd_code)->orderBy('district_name_en','asc')->get();
        }else{
            $masterDistrict  =   DB::table('master_district as md')->orderBy('district_name_en','asc')->get();

        }
        return view('admin.change-notes-status',[
            'masterDistrict'     => $masterDistrict
        ]);
    }


    public function userList()
    {
        if(session('district_lgd_code')!=null){
            $dist_lgd_code = session('district_lgd_code');
            $masterDistrict  =   DB::table('master_district as md')->where('district_lgd_code', $dist_lgd_code)->orderBy('district_name_en','asc')->get();
        }else{
            $masterDistrict  =   DB::table('master_district as md')->orderBy('district_name_en','asc')->get();
        }
        if(session('circle_id')!=null){
            $circle_id = session('circle_id');
            $masterCircle  =   DB::table('master_circle as mdiv')->where('circle_id', $circle_id)->orderBy('circle_name_en','asc')->get();
        }else{
            $masterCircle  =   DB::table('master_circle as mdiv')->orderBy('circle_name_en','asc')->get();
        }
        $masterUserLevel =  DB::table('master_user_level')->where('is_public', 1)->orderBy('user_level_id','asc')->get();
       // $masterDesignation =  DB::table('master_user_designations')->orderBy('user_designation_id','asc')->get();
       $masterDepartment =  DB::table('master_department')->orderBy('department_name_en','asc')->get();
        return view('admin.user-list',[
            'masterUserLevel'   => $masterUserLevel,
            'masterCircle'     => $masterCircle,
            'masterDistrict'     => $masterDistrict,
            'masterDepartment'  => $masterDepartment,
        ]);
    }

    //=============== user creation =========================

    function encryptAES($data, $key)
    {
        $cipher = "AES-256-CBC";
        $iv = random_bytes(openssl_cipher_iv_length($cipher));
        $encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }

    private function generateSalt($length = 6)
    {
        $characters = 'ABCDEFGHIJKLMNPQRSTUVWXYZabcdefghjkmnopqrstuvwxyz123456789';
        $salt = '';
        for ($i = 0; $i < $length; $i++) {
            $salt .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $salt;
    }

    // Store New User (AJAX Request)
    public function userCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'district' => 'nullable|integer',
            'circle_id' => 'nullable|integer',
            'user_level' => 'required|integer',
            'role' => 'required|integer',
            'officer_name' => 'required|string|max:150',
            'phone' => 'required|digits:10',
            'email' => 'required|email',
            'designation' => 'required|string',
            'officer' => 'required|integer',
            'department_id' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $salt = $this->generateSalt(6);
        $defaultPass = 'Cip@2025@$';

        $userCode = DB::select("SELECT CONCAT('GGC', LPAD(COALESCE(MAX(CAST(SUBSTRING(user_code, 4) AS UNSIGNED)) + 1, 1), 4, '0')) AS user_code FROM tbl_users");

        DB::beginTransaction();
        try {
            $userId = DB::table('tbl_users')->insertGetId([
                'user_code'         => $userCode[0]->user_code,
                'email'             => $request->email,
                'password'          => $this->encryptAES($defaultPass, $salt),
                'salt'              => $salt,
                'user_level'        => $request->user_level,
                'district_id'       => $request->district,
                'department_id'     => $request->department_id,
                'circle_id'         => $request->circle_id,
                'created_by'        => session('user_id'),
                'created_ip'        => $request->ip(),
            ]);

            DB::table('tbl_user_map')->insert([
                'user_id'           => $userId,
                'officer_id'        => $request->officer,
                'role_id'           => $request->role,
                'designation'       => $request->designation,
                'mobile'            => $request->phone,
                'is_active'         => 'Y',
                'created_by'        => session('user_id'),
                'created_ip'        => $request->ip(),
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'User added successfully!',
                'username' => $userCode[0]->user_code
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
        }
    }


    public function userListAjax()
    {
        $users = $users = DB::select("
                                SELECT
                            TU.user_id,
                            TU.user_code,
                            MOL.name_en AS user_full_name,
                            TUM.mobile AS user_mobile,
                            TU.email AS user_email,
                            TUM.is_active,
                            MUL.user_level_name,
                            CONCAT(MUR.user_role_name, ' / ', TUM.designation) AS user_role_designation,
                            COALESCE(md.district_name_hi, dep.department_name_hi, c.circle_name_hi) AS dist_dept_circle
                        FROM tbl_users TU
                        INNER JOIN tbl_user_map TUM ON TU.user_id = TUM.user_id AND TUM.is_active = 'Y'
                        INNER JOIN master_officer_list MOL ON TUM.officer_id = MOL.officer_id
                        INNER JOIN master_user_roles MUR ON TUM.role_id = MUR.user_role_id
                        INNER JOIN master_user_level MUL ON TU.user_level = MUL.user_level_id
                        LEFT JOIN master_district md ON md.district_lgd_code = TU.district_id
                        LEFT JOIN master_department dep ON dep.department_id = TU.department_id
                        LEFT JOIN master_circle c ON c.circle_id = TU.circle_id
                        WHERE TU.user_code IS NOT NULL
                        ORDER BY TU.user_id DESC;

                ");

            return response()->json(['success' => true, 'message' => 'User data found!', 'users' => $users]);
    }

    public function force_profile_update()
    {
        $flagCheck = DB::select('SELECT u.is_password_change, u.is_profile_completed FROM tbl_users u WHERE u.user_id = ?', [session('user_id')]);

        // Ensure result is not empty
        if (!empty($flagCheck)) {
            $userFlags = $flagCheck[0];

            if ($userFlags->is_profile_completed == 'Y' && $userFlags->is_password_change == 'N') {
                return redirect('/auth/change-password');
            }
        }

        $userLevelList = DB::table('master_user_level')
            ->where('is_public', 1)
            ->get();

        $roleList = DB::table('master_user_roles')
        // ->where('user_role_id','<>','3') // for time bieng till we dont have ifs data
        ->get();

        $districtList = DB::table('master_district')
            ->select('district_lgd_code', 'district_name_hi', 'district_name_en')
            ->orderBy('district_name_en', 'ASC')
            ->get();

        $deptList = DB::table('master_department')
            ->where('is_active', 1)
            ->orderBy('department_name_en', 'ASC')
            ->get();

        $circleList = DB::table('master_circle')
            ->orderBy('circle_name_en', 'ASC')
            ->get();
        return view('admin.force-profile-update-form', compact('userLevelList', 'roleList', 'districtList', 'deptList','circleList'));
    }

    public function getOfficersByRole($role_id)
    {
        $officers = DB::table('master_officer_list')
                ->where('user_role_id', $role_id)
                ->select('officer_id', 'name_en','batch','offical_id')
                ->orderBy('name_en','ASC')
                ->get();

    return response()->json($officers);
    }
    public function profileSubmit(Request $request)
    {
        $validated = $request->validate([
            'user_level' => 'required|integer',
            'officer_role' => 'required|integer',
            'officer_list' => 'required|integer',
            'designation_text' => ['required','string','max:80', new NoHtml()],
            'mobile_no' => 'required|digits:10',
        ]);

        $userId = session('user_id'); // Get user ID from session

        // Extract values from request
        $userLevel    = $request->user_level;
        $roleId       = $request->officer_role;
        $districtId   = $request->district ?? null;
        $departmentId = $request->department ?? null;
        $circleId     = $request->circle ?? null;

        if($userLevel == 4){
            if($circleId == null){
                return redirect()->back()->withErrors(['error' => 'Circle is required for this user level.']);
            }
        }
        if($userLevel == 5){
            if($districtId == null){
                return redirect()->back()->withErrors(['error' => 'District is required for this user level.']);
            }
        }
        if($userLevel == 6){
            if($departmentId == null){
                return redirect()->back()->withErrors(['error' => 'Department is required for this user level.']);
            }
        }
        // Check if this exact mapping already exists for any user
        $duplicate = DB::table('tbl_user_map as um')
            ->join('tbl_users as u', 'u.user_id', '=', 'um.user_id')
            ->where('u.user_level', $userLevel)
            ->where('u.district_id', $districtId)
            ->where('u.department_id', $departmentId)
            ->where('u.circle_id', $circleId)
            ->where('um.role_id', $roleId)
            ->exists();

        if ($duplicate) {
            return redirect()->back()->withErrors(['error' => 'This mapping (role, level, district, department, circle) already exists for another user.']);
        }

        DB::beginTransaction();
        try {
            // Update tbl_users
            DB::table('tbl_users')
                ->where('user_id', $userId)
                ->update([
                    'user_level'        => $userLevel,
                    'district_id'       => $districtId,
                    'department_id'     => $departmentId,
                    'circle_id'         => $circleId, // Ensure this field exists
                    'is_profile_completed' => 'Y',
                    'profile_complete_datetime' => now(),
                    'updated_by'        => $userId,
                    'updated_ip'        => $request->ip(),
                    'updated_datetime'  => now(),
                ]);

            // Insert into tbl_user_map
            DB::table('tbl_user_map')->insert([
                'user_id'           => $userId,
                'officer_id'        => $request->officer_list,
                'role_id'           => $roleId,
                'designation'       => $request->designation_text,
                'mobile'            => $request->mobile_no,
                'is_active'         => 'Y',
                'created_by'        => $userId,
                'created_ip'        => $request->ip(),
                'created_datetime'  => now(),
            ]);

            DB::commit();
            session(['is_profile_completed' => 'Y']);
            return redirect()->route('auth.logout')->with('success', 'Profile updated successfully. Please login again.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => 'Internal Server Error.']);
           // return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function profileUpdate()
    {
        $flagCheck = DB::select('SELECT u.is_password_change, u.is_profile_completed FROM tbl_users u WHERE u.user_id = ?', [session('user_id')]);
        // Ensure result is not empty
        if (!empty($flagCheck)) {
            $userFlags = $flagCheck[0];

            if ($userFlags->is_profile_completed == 'Y') {
                $userLevelList = DB::table('master_user_level')
                ->where('is_public', 1)
                ->get();

                $officers = DB::table('master_officer_list')
                ->where('user_role_id',session('user_role_id'))
                ->select('officer_id', 'name_en','batch','offical_id')
                ->orderBy('name_en','ASC')
                ->get();

                $data = DB::table('tbl_user_map')
                ->where('user_id',session('user_id'))
                ->where('role_id',session('user_role_id'))
                ->where('is_active','Y')
                ->select('officer_id', 'mobile','designation','user_map_id','role_id')
                ->first();

                $districtList = DB::table('master_district')
                    ->select('district_lgd_code', 'district_name_hi', 'district_name_en')
                    ->orderBy('district_name_en', 'ASC')
                    ->get();

                $deptList = DB::table('master_department')
                    ->where('is_active', 1)
                    ->orderBy('department_name_en', 'ASC')
                    ->get();

                $circleList = DB::table('master_circle')
                    ->orderBy('circle_name_en', 'ASC')
                    ->get();
                $roleList = DB::table('master_user_roles')
                ->get();
               // return view('admin.maintainance-form');
                 return view('admin.profile-update-form', compact('userLevelList', 'officers','data','districtList','deptList','circleList','roleList'));
            }else{
                return redirect()->back()->withErrors(['error' => 'Force Profile Update First!.']);
            }
        }else{
            return redirect()->back()->withErrors(['error' =>  'Please Logout & Login Again!.']);
        }
    }

    public function profileManualSubmit(Request $request)
    {
    $validated = $request->validate([
        'officer_list' => 'required|integer',
        'designation_text' => ['required','string','max:80', new NoHtml()],
        'mobile_no' => 'required|digits:10',
        'user_map_id' => 'required|integer',
    ]);

    $userId = session('user_id');
    $roleId = $request->officer_role;
    $user_map_id = $request->user_map_id;

    DB::beginTransaction();

    try {
        $currentMapping = DB::table('tbl_user_map')
            ->where('user_map_id', $user_map_id)
            ->where('user_id', $userId)
            ->where('role_id', session('user_role_id'))
            ->where('is_active', 'Y')
            ->first();

        $officerChanged = $currentMapping && $currentMapping->officer_id != $request->officer_list;

        if ($officerChanged) {
            // validate transfer inputs
            $request->validate([
                'transfer_remark' => 'required|string',
                'transfer_ltr_number' => ['required','string','max:100', new NoHtml()],
                'transfer_ltr_date' => 'required|date',
            ]);

            // 1. Log the change in tbl_user_map_trigger_log
            DB::table('tbl_user_map_trigger_log')->insert([
                'user_map_id' => $currentMapping->user_map_id,
                'user_id' => $userId,
                'before_data' => json_encode([
                    'user_map_id' => $currentMapping->user_map_id,
                    'user_id' => $currentMapping->user_id,
                    'created_by' => $currentMapping->created_by,
                    'created_datetime' => $currentMapping->created_datetime,
                    'created_ip' => $currentMapping->created_ip,
                    'updated_by' => $currentMapping->updated_by,
                    'updated_datetime' => $currentMapping->updated_datetime,
                    'updated_ip' => $currentMapping->updated_ip,
                    'officer_id' => $currentMapping->officer_id,
                    'role_id' => $currentMapping->role_id,
                    'designation' => $currentMapping->designation,
                    'mobile' => $currentMapping->mobile,
                    'is_active' => $currentMapping->is_active,
                    'otp_verify' => $currentMapping->otp_verify,
                    'transfer_remark' => $currentMapping->transfer_remark,
                    'transfer_ltr_number' => $currentMapping->transfer_ltr_number,
                    'transfer_ltr_date' => $currentMapping->transfer_ltr_date,
                    'transfer_date' => $currentMapping->transfer_date,
                ]),
                'after_data' => json_encode([
                    'user_map_id' => null, // new one will be created
                    'user_id' => $userId,
                    'created_by' => $userId,
                    'created_datetime' => now(),
                    'created_ip' => $request->ip(),
                    'updated_by' => $userId,
                    'updated_datetime' => now(),
                    'updated_ip' => $request->ip(),
                    'officer_id' => $request->officer_list,
                    'role_id' => $roleId,
                    'designation' => $request->designation_text,
                    'mobile' => $request->mobile_no,
                    'is_active' => 'Y',
                    'otp_verify' => null,
                    'transfer_remark' => $request->transfer_remark,
                    'transfer_ltr_number' => $request->transfer_ltr_number,
                    'transfer_ltr_date' => $request->transfer_ltr_date,
                    'transfer_date' => now(),
                ]),
                'log_datetime' => now()
            ]);

            // 2. Deactivate current mapping
            DB::table('tbl_user_map')
                ->where('user_map_id', $user_map_id)
                ->update([
                    'is_active' => 'N',
                    'updated_by' => $userId,
                    'updated_ip' => $request->ip(),
                    'updated_datetime' => now(),
                ]);

            // 3. Insert new mapping
            DB::table('tbl_user_map')->insert([
                'user_id' => $userId,
                'officer_id' => $request->officer_list,
                'designation' => $request->designation_text,
                'mobile' => $request->mobile_no,
                'role_id' => $roleId,
                'is_active' => 'Y',
                'transfer_remark' => $request->transfer_remark,
                'transfer_ltr_number' => $request->transfer_ltr_number,
                'transfer_ltr_date' => $request->transfer_ltr_date,
                'transfer_date' => now(),
                'created_by' => $userId,
                'created_ip' => $request->ip(),
                'created_datetime' => now(),
            ]);

            session(['user_role_id' => $roleId]);
            $updatedRole = DB::table('master_user_roles')->where('user_role_id', $roleId)->first();
            session(['user_role_name' => $updatedRole->user_role_name]);
            session(['user_designation' => $request->designation_text]);

        } else {
            // Update only mobile
            DB::table('tbl_user_map')
                ->where('user_map_id', $user_map_id)
                ->where('user_id', $userId)
                ->where('role_id', session('user_role_id'))
                ->where('is_active', 'Y')
                ->update([
                    'mobile' => $request->mobile_no,
                    'updated_by' => $userId,
                    'updated_ip' => $request->ip(),
                    'updated_datetime' => now(),
                ]);
        }

        DB::commit();
        return redirect()->back()
            ->with('status', 'success')
            ->with('statusMsg', 'Profile updated successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('status', 'error')
            ->with('statusMsg', 'Something went wrong. ' . $e->getMessage());
     }
    }

    public function userRegistrationList()
    {

        $list = DB::select("SELECT
                COUNT(*) AS total_users,
                IFNULL(SUM(CASE WHEN COALESCE(is_password_change, 'N') = 'Y' THEN 1 ELSE 0 END),0) AS password_changed_count,
                IFNULL(SUM(CASE WHEN COALESCE(is_first_login, 'N') = 'Y' THEN 1 ELSE 0 END),0) AS first_login_done_count,
                IFNULL(SUM(CASE WHEN COALESCE(is_profile_completed, 'N') = 'Y' THEN 1 ELSE 0 END),0) AS profile_completed_count
                FROM tbl_users WHERE user_id NOT IN (1,2,3);");



        return view('admin.user-registration-report', [
            'rsRegList' => $list,
        ]);
    }
    public function userRegistrationDetails(Request $request)
{
    $type = $request->get('type', 'total_users');

    $users = DB::table('tbl_users')
    ->select(
        'user_code','user_id',
        'email',
        'user_level',
        'district_id',
        'department_id',
        'circle_id',
        'created_datetime',
        DB::raw("CASE WHEN COALESCE(is_password_change, 'N') = 'Y' THEN 'हाँ' ELSE 'नहीं' END AS password_changed"),
        DB::raw("CASE WHEN COALESCE(is_first_login, 'N') = 'Y' THEN 'हाँ' ELSE 'नहीं' END AS first_login_done"),
        DB::raw("CASE WHEN COALESCE(is_profile_completed, 'N') = 'Y' THEN 'हाँ' ELSE 'नहीं' END AS profile_completed")
        ,'first_login_datetime','profile_complete_datetime'
    )
    ->whereNotIn('user_id', [1, 2, 3]); // optional filter



    switch ($type) {
        case 'password_changed':
            $users->where('is_password_change', 'Y');
            break;
        case 'first_login':
            $users->where('is_first_login', 'Y');
            break;
        case 'profile_completed':
            $users->where('is_profile_completed', 'Y');
            break;
        case 'total_users':
        default:
            $users->whereNotIn('user_id', [1, 2, 3]);
            break;
    }

    $users =  $users->get();

    return view('admin.user-registration-details', [
        'users' => $users,
        'filterType' => $type
    ]);
}

public function resetPassword(Request $request)
{
    try {
        $user_id = $request->user_id;

        // Check if user exists
        $user = DB::table('tbl_users')->where('user_id', $user_id)->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }

        // Extract prefix before @ in email
        $emailPrefix = explode('@', $user->email)[0];
        $defaultPassword = $emailPrefix . '@2025';

        $salt = $this->generateSalt(6);
        $encryptedPassword = $this->encryptAES($defaultPassword, $salt);

        $update = DB::table('tbl_users')
            ->where('user_id', $user_id)
            ->update([
                'password' => $encryptedPassword,
                'salt' => $salt,
                'is_password_change' => 'N',
                'updated_by' => session('user_id'),
                'updated_ip' => $request->ip(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Password reset successfully to: <b>' . $defaultPassword . '</b>'
            ]);
    } catch (\Exception $e) {
        return response()->json(['status' => false, 'message' => 'Error resetting password.']);
    }
}

public function officerList()
{
    $masterUserRole =  DB::table('master_user_roles')->orderBy('user_role_id','asc')->get();
    $masterOfficerList = DB::table('master_officer_list')
    ->join('master_user_roles', 'master_officer_list.user_role_id', '=', 'master_user_roles.user_role_id')
    ->orderBy('master_officer_list.officer_id', 'asc')
    ->get();

    return view('admin.officers-list',[
        'masterUserRole'   => $masterUserRole,
        'masterOfficerList'     => $masterOfficerList
    ]);
}
   public function userCreateByEmail(Request $request)
{
    if ($request->isMethod('post')) {
        // Validate email input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:tbl_users,email',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        $password_plain = explode('@', $email)[0] . '@2025';
        $salt = Str::random(6);
        $encryptedPassword = $this->encryptAES($password_plain, $salt);

        // First insert the record without user_code
        $userId = DB::table('tbl_users')->insertGetId([
            'email'     => $email,
            'password'  => $encryptedPassword,
            'salt'      => $salt,
            'created_datetime' => now(),
        ]);

        // Now generate user_code based on user_id
        $userCode = 'GGC000' . $userId;

        // Update the same user with the generated user_code
        DB::table('tbl_users')
            ->where('user_id', $userId)
            ->update(['user_code' => $userCode]);

        return back()->with('success', "उपयोगकर्ता आईडी: {$userCode}, पासवर्ड: {$password_plain} सफलतापूर्वक बनाया गया। \n उपयोगकर्ता सफलतापूर्वक बनाया गया।");

    }

    return view('admin.user-create-by-email');
}
public function saveOfficer(Request $request)
{
    $validator = Validator::make($request->all(), [
        'role' => 'required|exists:master_user_roles,user_role_id',
        'officer_name_en' => 'required|string|max:255',
        'officer_name_hi' => 'required|string|max:255',
        'batch' => 'required|integer|min:1970|max:' . date('Y'),
        'official_id' => 'required|string|max:255',
        'email' => 'required|email|unique:master_officer_list,email',
        'phone' => 'nullable|digits_between:10,15',
        'dob' => 'required|date|before_or_equal:today',
        'is_retired' => 'nullable|boolean',
    ]);

    // ✅ If validation fails
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    DB::table('master_officer_list')->insert([
        'user_role_id' => $request->input('role'),
        'name_en' => $request->input('officer_name_en'),
        'name_hi' => $request->input('officer_name_hi'),
        'batch' => $request->input('batch'),
        'offical_id' => $request->input('official_id'),
        'email' => $request->input('email'),
        'mobile' => $request->input('phone'),
        'dob' => $request->input('dob'),
        'is_retired' => $request->has('is_retired') ? 1 : 0
    ]);

    return redirect()->back()->with('success', 'Officer Data saved successfully.');
}
  public function maintainance_page(Request $request){
    return view('admin.maintainance-form');
  }

  public function reportCards(Request $request){
    return view('admin.report_cards');
  }

   public function StSCSchemeDetailsEntry()
    {

        if (session('department_id') != null) {
            $dept_id = session('department_id');
            $masterDepartment = DB::table('master_department')->where('is_active', 'Y')
                ->where('is_deleted', 'N')
                ->where('department_id', $dept_id)
                ->orderBy('department_name_en', 'asc')->get();
        } else {
            $masterDepartment = DB::table('master_department')->where('is_active', 'Y')
                ->where('is_deleted', 'N')
                ->orderBy('department_name_en', 'asc')->get();
        }
         $master_layout = session('user_level_id') > 3 ? 'admin.layouts.stateDashboardLayout' : 'admin.layouts.stateDashboardLayout';
        //  return view('admin.maintainance-form');
        return view('admin.st-sc-scheme-detail-form', [
            'masterDepartment' => $masterDepartment,
            'layout' => $master_layout,
        ]);
    }

    // Minister and Officers Controller Code
    public function show_cm_profile()
    {
        $totalInactiveProfile = null;

        $cmProfile = DB::table('tbl_cm_profile')
            ->where('is_active', 1)
            ->get()
            ->first();

        if (empty($cmProfile)) {
            $totalInactiveProfile = DB::table('tbl_cm_profile')
                ->where('is_active', 1)
                ->count();
        }

        $disk = Storage::disk('custom_private');
        $rootPath = $disk->path('');

        if (!empty($cmProfile->cm_image)) {
            $cmImagePath = $rootPath . $cmProfile->cm_image;
        } else {
            $cmImagePath = null;
        }

        $allCMProfilesList = DB::table('tbl_cm_profile')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.page-manage.add-minister-officer', compact('cmImagePath', 'cmProfile', 'allCMProfilesList', 'totalInactiveProfile'));
    }

    public function edit_cm_profile($id)
    {
        $cmProfile = DB::table('tbl_cm_profile')
            ->where('id', $id)
            ->first();

        if (empty($cmProfile)) {
            return redirect()->route('showCMProfile')->with('error', 'Profile not found.');
        }

        $disk = Storage::disk('custom_private');
        $rootPath = $disk->path('');

        if (!empty($cmProfile->cm_image)) {
            $cmImagePath = $rootPath . $cmProfile->cm_image;
        } else {
            $cmImagePath = null;
        }

        return view('admin.page-manage.edit-cm-profile', compact('cmImagePath', 'cmProfile'));
    }

    public function save_cm_profile(Request $request)
    {
        // Validate the request for updates
        $validated = $request->validate([
            'cm_name_en' => 'required|string|max:255',
            'cm_name_hi' => 'required|string|max:255',
            'message' => 'nullable|string|max:1000',
            'upload_file' => 'nullable|image|mimes:jpg,jpeg,png|max:50',
        ], [
            'cm_name_en.required' => 'CM name in English is required.',
            'cm_name_hi.required' => 'CM name in Hindi is required.',
            'message.max' => 'Message must not exceed 1000 characters.',
            'upload_file.image' => 'File must be a valid image.',
            'upload_file.mimes' => 'Allowed image types: jpeg, png, jpg.',
            'upload_file.max' => 'Image must not exceed 50 KB.',
        ]);

        $cmId = $request->cmId;

        $termEndDate = null;
        $is_active = 1;

        if ($request->has('termEndDate') && $request->input('termEndDate')) {
            $termEndDate = $request->input('conditionalDatePicker');
            $is_active = 0;
            $visibleToggle = 0;
        } else {
            $termEndDate = null;
        }


        if (!empty($request->file('upload_file'))) {
            $file = $request->file('upload_file');
            $extension_file =  $file->getClientOriginalExtension();

            // Get existing designation for folder creation
            $existingProfile = DB::table('tbl_cm_profile')->where('id', $cmId)->first();
            $designation = $existingProfile->designation_en ?? 'general';
            $designationFolder = !empty($designation) ? strtolower(str_replace(' ', '-', $designation)) : 'general';
            $filenamePrefix = $this->getDesignationPrefix($designation);

            $filename = $filenamePrefix . '_Image.' . $extension_file;
            $directoryName = $designationFolder;
        }


        DB::beginTransaction();
        try {
            if (!empty($request->file('upload_file'))) {
                if (!is_dir($directoryName)) {
                    if (!mkdir($directoryName, true)) {
                    }
                }
                $cmImagePath = $file->storeAs($directoryName, $filename, 'custom_private');
                if (! ($cmImagePath && Storage::disk('custom_private')->exists($directoryName . '/' . $filename))) {
                    return response()->json([
                        'status' => false,
                        'message' => 'File upload failed. Please try again.',
                    ], 500);
                }

                // Creating array for the tbl_cm_profile table
                $arrayTblCMProfile = [
                    'cm_name_en' => $validated['cm_name_en'],
                    'cm_name_hi' => $validated['cm_name_hi'],
                    'message' => $validated['message'] ?? null,
                    'cm_image'   => $cmImagePath,
                    'term_end_date' => $termEndDate,
                    'is_active' => $is_active,
                    'is_deleted' => 0
                ];
            } else {
                $arrayTblCMProfile = [
                    'cm_name_en' => $validated['cm_name_en'],
                    'cm_name_hi' => $validated['cm_name_hi'],
                    'message' => $validated['message'] ?? null,
                    'term_end_date' => $termEndDate,
                    'is_active' => $is_active,
                    'is_deleted' => 0
                ];
            }

            DB::table('tbl_cm_profile')
                ->where('id', $cmId)
                ->update($arrayTblCMProfile);
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Profile Updated Successfully!',
            ], 200);
        } catch (\Throwable $exception) {
            DB::rollBack();
            dd($exception);
            return response()->json([
                'status' => false,
                'message' => 'Profile Updation Failed!',
            ], 500);
        }
    }

    public function save_new_cm_profile(Request $request)
    {
        $validated = $request->validate([
            'new_profile_type' => 'required|in:Minister,CM,Governor,Officer,Employee',
            'new_designation_en' => 'required|string|max:255',
            'new_designation_hi' => 'required|string|max:255',
            'new_cm_name_en'     => 'required|max:255',
            'new_cm_name_hi'     => 'required|max:255',
            'new_message' => 'nullable|string|max:1000',
            'upload_file_new' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:50',
                'dimensions:max_width=400,max_height=400,ratio=1/1',
            ],
        ], [
            'new_profile_type.required' => 'Please select a profile type.',
            'new_profile_type.in' => 'Invalid profile type selected.',
            'new_designation_en.required' => 'Please enter designation in English.',
            'new_designation_en.max' => 'Designation in English must not exceed 255 characters.',
            'new_designation_hi.required' => 'Please enter designation in Hindi.',
            'new_designation_hi.max' => 'Designation in Hindi must not exceed 255 characters.',
            'new_message.max' => 'Message must not exceed 1000 characters.',
            'upload_file_new.required'   => 'Please upload an image.',
            'upload_file_new.image'      => 'File must be a valid image.',
            'upload_file_new.mimes'      => 'Allowed image types: jpeg, png, jpg.',
            'upload_file_new.max'        => 'Image must not exceed 50 KB.',
            'upload_file_new.dimensions' => 'Image must be ≤ 400×400 px and square.',
        ]);

        $termStartDate = $request->newTermStartDate;
        $file = $request->file('upload_file_new');
        $extension_file =  $file->getClientOriginalExtension();

        // Get designation for folder creation
        $designation = $validated['new_designation_en'] ?? $request->input('new_designation_en');

        // Use designation if available, otherwise use profile type, otherwise 'general'
        if (!empty($designation)) {
            $designationFolder = strtolower(str_replace(' ', '-', $designation));
            $filenamePrefix = $this->getDesignationPrefix($designation);
        } elseif (!empty($request->input('new_profile_type'))) {
            $designationFolder = strtolower(str_replace(' ', '-', $request->input('new_profile_type')));
            $filenamePrefix = $this->getDesignationPrefix($request->input('new_profile_type'));
        } else {
            $designationFolder = 'general';
            $filenamePrefix = 'GEN';
        }

        $filename = $filenamePrefix . '_Image.' . $extension_file;
        $directoryName = $designationFolder;

        DB::beginTransaction();
        try {
            if (!is_dir($directoryName)) {
                if (!mkdir($directoryName, true)) {
                }
            }
            $cmImagePath = $file->storeAs($directoryName, $filename, 'custom_private');
            if (! ($cmImagePath && Storage::disk('custom_private')->exists($directoryName . '/' . $filename))) {
                return response()->json([
                    'status' => false,
                    'message' => 'File upload failed. Please try again.',
                ], 500);
            }

            // Creating array for the tbl_cm_profile table
            $arrayTblCMProfile = [
                'designation_en' => $validated['new_designation_en'] ?? $request->input('new_designation_en'),
                'designation_hi' => $validated['new_designation_hi'] ?? $request->input('new_designation_hi'),
                'cm_name_en' => $validated['new_cm_name_en'],
                'cm_name_hi' => $validated['new_cm_name_hi'],
                'message' => $validated['new_message'] ?? null,
                'cm_image'   => $cmImagePath,
                'term_start_date' => $termStartDate,
                'is_visible' => 1,
                'is_active' => 1,
                'is_deleted' => 0
            ];

            DB::table('tbl_cm_profile')
                ->insert($arrayTblCMProfile);
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Profile Added Successfully!',
            ], 200);
        } catch (\Throwable $exception) {
            //DB::rollBack();
            dd($exception);
            return response()->json([
                'status' => false,
                'message' => 'Unable to Add Profile!',
            ], 500);
        }
    }

    public function toggleProfileVisibility(Request $request)
    {
        try {
            $request->validate([
                'profile_id' => 'required|integer|exists:tbl_cm_profile,id',
                'is_visible' => 'required|integer|in:0,1'
            ]);

            $profileId = $request->profile_id;
            $isVisible = $request->is_visible;

            DB::table('tbl_cm_profile')
                ->where('id', $profileId)
                ->update(['is_visible' => $isVisible]);

            $statusText = $isVisible ? 'visible' : 'hidden';

            return response()->json([
                'status' => true,
                'message' => "Profile has been {$statusText} successfully"
            ]);

        } catch (\Exception $e) {
            \Log::error('Toggle visibility error: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Failed to update visibility. Please try again.'
            ], 500);
        }
    }

}
