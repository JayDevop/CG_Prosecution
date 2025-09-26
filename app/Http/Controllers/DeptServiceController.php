<?php

namespace App\Http\Controllers;

use App\Rules\NoHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Exception;

class DeptServiceController extends Controller
{
    public function popularServiceEntry()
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
        //  return view('admin.maintainance-form');
        return view('admin.dept-service.popular-services-entry-form', [
            'masterDepartment' => $masterDepartment,
        ]);
    }

    public function savePopularService(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_department_id' => 'required',
            'scheme_name_hi' => ['required', 'string', new NoHtml()],
            'scheme_name_en' => ['required', 'string', new NoHtml()],
            'scheme_status' => 'required',
            'is_url_active' => 'required_if:scheme_status,online',
        ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'status' => 'error',
        //         'errors' => $validator->errors()
        //     ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        // }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            $yearSuffix = date('y');
            $row = DB::select("SELECT  CONCAT('DPS{$yearSuffix}', LPAD(COALESCE(MAX(dep_pop_service_id) + 1, 1), 4, '0')) AS pop_service_code
                        FROM tbl_department_popular_service")[0];

            DB::table('tbl_department_popular_service')->insert([
                'pop_service_code' => $row->pop_service_code,
                'service_department_id' => $request->service_department_id,
                'scheme_name_hi' => $request->scheme_name_hi,
                'scheme_name_en' => $request->scheme_name_en,
                'scheme_status' => $request->scheme_status,
                'is_url_active' => $request->is_url_active,
                'date_for_active' => $request->date_for_active,
                'start_online_date' => $request->start_online_date,
                'portal_location' => $request->portal_location,
                'portal_name' => $request->portal_name,
                'portal_url' => $request->portal_url,
                'remark' => $request->remarks,
                'created_by' => session('user_id'),
                'created_datetime' => date('Y-m-d H:i:s'),
                'created_ip' => $request->ip(),

                'officer_id' => session('officer_id'),
                'role_id' => session('user_role_id'),
                'user_level' => session('user_level_id'),
                'district_id' => session('district_lgd_code'),
                'department_id' => session('department_id'),
                'circle_id' => session('circle_id'),
                'designation' => session('user_designation'),
            ]);

            DB::commit();
            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Data Saved Successfully..!!');
            return redirect()->back();

        } catch (Execption $e) {
            DB::rollBack();
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'somthing went wrong please try again letter');
            return redirect()->back();
        }

        // return response()->json([
        //     'status'  => 'success',
        //     'message' => 'Form submitted successfully.'
        // ]);

    }

    public function popularServiceList(Request $request, $dept_id = null)
    {
        $bindings = [];
        $whereClause = 'where 1=1 ';
        if (session('user_level_id') > 3) // for circle, district and dept
        {
            $user_id = session('user_id');
            $whereClause = " and TDPS.created_by = :userid";
            $bindings['userid'] = $user_id;
        } else //for state,cm and admin
        {
            // $whereClause = "";
            $department_id = $request->query('dept_id');
            if ($department_id != null) {
                $whereClause = " and TDPS.service_department_id = :dept_id";
                $bindings['dept_id'] = $department_id;
            }
        }
        $query = "SELECT TDPS.*,
                    MD.department_name_hi
                    FROM tbl_department_popular_service TDPS
                    INNER JOIN master_department MD ON TDPS.service_department_id = MD.department_id $whereClause ";

        $list = DB::select($query, $bindings);

        // dd($query);
        $master_layout = session('user_level_id') > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';

        return view('admin.dept-service.service-list', [
            'serviceList' => $list,
            'layout' => $master_layout,
        ]);
    }

    public function editPopularService($encryptedId)
    {
        $id = decrypt($encryptedId);
        $popularService = DB::table('tbl_department_popular_service')->where('dep_pop_service_id', $id)->first();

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

        return view('admin.dept-service.popular-services-entry-form', [
            'popularService' => $popularService,
            'masterDepartment' => $masterDepartment,
        ]);
    }

    public function updatePopularService(Request $request, $encryptedId)
    {
        try {
            $id = decrypt($encryptedId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->back()->withErrors(['Invalid ID.']);
        }

        $popularService = DB::table('tbl_department_popular_service')->where('dep_pop_service_id', $id)->first();

        if (!$popularService) {
            return redirect()->back()->withErrors(['Record not found.']);
        }

        // Validation
        $validator = Validator::make($request->all(), [
            'service_department_id' => 'required|exists:master_department,department_id',
            'scheme_name_hi' => ['required', 'string', 'max:255', new NoHtml()],
            'scheme_name_en' => ['required', 'string', 'max:255', new NoHtml()],
            'scheme_status' => 'required|in:online,offline',
            'is_url_active' => 'nullable|in:Y,N',
            'date_for_active' => 'nullable|date',
            'start_online_date' => 'nullable|date',
            'portal_location' => 'nullable|in:ed,de',
            'portal_name' => ['nullable', 'string', 'max:255', new NoHtml()],
            'portal_url' => 'nullable|url|max:255',
            'remarks' => ['nullable', 'string', 'max:1000', new NoHtml()],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            DB::table('tbl_department_popular_service')
                ->where('dep_pop_service_id', $id)
                ->update([
                    'service_department_id' => $request->service_department_id,
                    'scheme_name_hi' => $request->scheme_name_hi,
                    'scheme_name_en' => $request->scheme_name_en,
                    'scheme_status' => $request->scheme_status,
                    'is_url_active' => $request->is_url_active,
                    'date_for_active' => $request->date_for_active,
                    'start_online_date' => $request->start_online_date,
                    'portal_location' => $request->portal_location,
                    'portal_name' => $request->portal_name,
                    'portal_url' => $request->portal_url,
                    'remark' => $request->remarks,
                    'updated_by' => session('user_id'),
                    'updated_datetime' => now(), // Prefer now() over date()
                    'updated_ip' => $request->ip(),
                ]);

            DB::commit();
            // session()->flash('status', 'success');
            // session()->flash('statusMsg', 'Data updated successfully!');
            // return redirect()->back();

            return redirect()->route('serv.popularServiceList')->with([
                'status' => 'success',
                'statusMsg' => 'Data updated successfully!',
            ]);


        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Something went wrong. Please try again later.');
            return redirect()->back();
        }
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

        //  return view('admin.maintainance-form');
        return view('admin.dept-service.st-sc-scheme-detail-form', [
            'masterDepartment' => $masterDepartment
        ]);
    }

    public function saveStSCSchemeDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'st_sc_department_id' => 'required|numeric',
            'fin_yr' => 'required|string',
            'scheme_name_hi' => ['required', 'string', new NoHtml()],
            'scheme_name_en' => ['required', 'string', new NoHtml()],
            'scheme_details' => ['required', 'string', new NoHtml()],
            'eligible_condition' => ['required', 'string', new NoHtml()],
            'financial_target' => 'required|string',
            'numeric_target' => 'required|string',
            'physical_achievement' => 'required|string',
            'financial_achievement' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
        DB::beginTransaction();

          $lastId =  DB::table('tbl_st_sc_scheme_info')->insertGetId([
                'st_sc_scheme_info_code' => null, // STSC00 - Fixed 6 digit Code + insert id
                'st_sc_department_id' => $request->st_sc_department_id,
                'fin_yr' => $request->fin_yr,
                'scheme_name_hi' => $request->scheme_name_hi,
                'scheme_name_en' => $request->scheme_name_en,
                'scheme_details' => $request->scheme_details,
                'eligible_condition' => $request->eligible_condition,
                'financial_target' => $request->financial_target,
                'numeric_target' => $request->numeric_target,
                'physical_achievement' => $request->physical_achievement,
                'financial_achievement' => $request->financial_achievement,
                'remarks' => $request->remarks,
                'created_by' => session('user_id'),
                'created_datetime' => date('Y-m-d H:i:s'),
                'created_ip' => $request->ip(),

                'officer_id' => session('officer_id'),
                'role_id' => session('user_role_id'),
                'user_level' => session('user_level_id'),
                'district_id' => session('district_lgd_code'),
                'department_id' => session('department_id'),
                'circle_id' => session('circle_id'),
                'designation' => session('user_designation'),
            ]);

             // Generate new code like STSC00{id}
            $newCode = 'STSC00' . $lastId;

            // Update the same row with code
            DB::table('tbl_st_sc_scheme_info')
            ->where('id', $lastId)
            ->update([
                'st_sc_scheme_info_code' => $newCode
            ]);


            DB::commit();
            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Data Saved Successfully..!!');
            return redirect()->back();

        } catch (Execption $e) {
            DB::rollBack();
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'somthing went wrong please try again letter');
            return redirect()->back();
        }
    }

     public function stSCSchemeDetailsList(Request $request, $dept_id = null)
    {
        $bindings = [];
        $whereClause = 'where 1=1 ';
        if (session('user_level_id') > 3) // for circle, district and dept
        {
            $user_id = session('user_id');
            $whereClause = " and stsc.created_by = :userid";
            $bindings['userid'] = $user_id;
        } else //for state,cm and admin
        {
            // $whereClause = "";
            $department_id = $request->query('dept_id');
            if ($department_id != null) {
                $whereClause = " and stsc.st_sc_department_id = :dept_id";
                $bindings['dept_id'] = $department_id;
            }
        }
        $query = "SELECT stsc.*,
                    MD.department_name_hi
                    FROM tbl_st_sc_scheme_info stsc
                    INNER JOIN master_department MD ON stsc.st_sc_department_id = MD.department_id $whereClause ";

        $list = DB::select($query, $bindings);

        // dd($query);
        $master_layout = session('user_level_id') > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';

        return view('admin.dept-service.st-sc-scheme-detail-list', [
            'serviceList' => $list,
            'layout' => $master_layout,
        ]);
    }

}
