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

class WeedingController extends Controller
{

    public function weedingOutEntry()
    {

        if(session('department_id')!=null)
        {
            $dept_id = session('department_id');
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
            ->where('is_deleted','N')
            ->where('department_id',$dept_id)
            ->orderBy('department_name_en','asc')->get();
        }else
        {
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
            ->where('is_deleted','N')
            ->orderBy('department_name_en','asc')->get();
        }

        if(session('district_lgd_code')!=null){
            $dist_lgd_code = session('district_lgd_code');
            $masterDistrict  =   DB::table('master_district as md')->where('district_lgd_code', $dist_lgd_code)->orderBy('district_name_en','asc')->get();
        }else{
            $masterDistrict  =   DB::table('master_district as md')->orderBy('district_name_en','asc')->get();
        }

        $master_layout = session('user_level_id')>3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout' ;

        return view('admin.weed-out.weeding-out-entry-form',[
            'masterDepartment'   => $masterDepartment,
            'masterDistrict' => $masterDistrict,
            'layout' => $master_layout,

        ]);
    }

    public function saveWeedingOutRecords(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'department_id' => 'required',
            // 'district_id' => 'required',
            // 'lab_name'              => 'required|string',
            'upto_date'             => 'required|date',
            'division_name_hi'      => ['required', 'string', new NoHtml()],
            'file_count'            => ['required', 'string', new NoHtml()],
            'scrap_quantity'        => ['required', 'string', new NoHtml()],
            'space_cleared'         => ['required', 'string', new NoHtml()],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try
        {
            DB::beginTransaction();

            DB::table('tbl_weeding_out_record')->insert([
                'weedout_department_id'      => $request->department_id,
                // 'lab_id'      => $request->lab_name,
                'upto_date'        => $request->upto_date,
                'division_name'        => $request->division_name_hi,
                'file_count'      => $request->file_count,
                'scrap_quantity'      => $request->scrap_quantity,
                'space_cleared'    => $request->space_cleared,
                'district_id'                   => $request->district_id,

                'created_by'                    => session('user_id'),
                'created_datetime'              => date('Y-m-d H:i:s'),
                'created_ip'                    => $request->ip(),

                'officer_id'                    => session('officer_id'),
                'role_id'                       => session('user_role_id'),
                'user_level'                    => session('user_level_id'),
                'department_id'                 => session('department_id'),
                'circle_id'                     => session('circle_id'),
                'designation'                   => session('user_designation'),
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

    public function weedingOutList_100925(Request $request,  $dept_id = null)
    {
        $bindings = [];
        $whereClause = 'where 1=1 ';
        if(session('user_level_id')>3) // for circle, district and dept
        {
            $user_id = session('user_id');
            $bindings['userid'] = $user_id;
            $whereClause .= " and WOR.created_by = :userid";
        }
        else //for state,cm and admin
        {
            // $whereClause = "";
            $department_id = $request->query('dept_id');
            if($department_id != null)
            {
                $bindings['dept_id'] = $department_id;
                $whereClause .= " and WOR.weedout_department_id = :dept_id";
            }
            // $whereClause = "";
            $district_id = $request->query('dist_id');
            if($district_id != null)
            {
                $bindings['district_id'] = $district_id;
                $whereClause .= " and WOR.district_id = :district_id";
            }
        }
        $query = "SELECT WOR.*,
                    MD.department_name_hi,MDI.district_name_hi
                    FROM tbl_weeding_out_record WOR
                    LEFT JOIN master_district MDI ON WOR.district_id = MDI.district_lgd_code
                    LEFT JOIN master_department MD ON WOR.weedout_department_id = MD.department_id $whereClause ";

        $list = DB::select($query, $bindings);

        // dd($query);
        $master_layout = session('user_level_id')>3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout' ;

        return view('admin.weed-out.weeding-out-list', [
            'serviceList' => $list,
            'layout' => $master_layout,
        ]);
    }

    public function weedingOutList(Request $request,  $dept_id = null)
    {
        $bindings = [];
        $whereClause = 'where 1=1 ';
        if(session('user_level_id')>3) // for circle, district and dept
        {
            $user_id = session('user_id');
            $bindings['userid'] = $user_id;
            $whereClause .= " and WOR.created_by = :userid";
        }
        else //for state,cm and admin
        {
            // $whereClause = "";
            $department_id = $request->query('dept_id');
            if($department_id != null)
            {
                $bindings['dept_id'] = $department_id;
                $whereClause .= " and WOR.weedout_department_id = :dept_id";
            }
            // $whereClause = "";
            $district_id = $request->query('dist_id');
            if($district_id != null)
            {
                $bindings['district_id'] = $district_id;
                $whereClause .= " and WOR.district_id = :district_id";
            }
        }

        // Innovation By IAS
        $byRole = '';

        if (request()->filled('wor_by_ias')) {
            $whereClause .= " AND WOR.role_id = 1";
            $byRole = 'IAS';
        }
        if (request()->filled('wor_by_ips')) {
            $whereClause .= " AND WOR.role_id = 2";
            $byRole = 'IPS';
        }
        if (request()->filled('wor_by_ifs')) {
            $whereClause .= " AND WOR.role_id = 3";
            $byRole = 'IFS';
        }


        $query = "SELECT WOR.*,
                    MD.department_name_hi,MDI.district_name_hi
                    FROM tbl_weeding_out_record WOR
                    LEFT JOIN master_district MDI ON WOR.district_id = MDI.district_lgd_code
                    LEFT JOIN master_department MD ON WOR.weedout_department_id = MD.department_id $whereClause ";

        $list = DB::select($query, $bindings);

        // dd($query);
        $master_layout = session('user_level_id')>3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout' ;

        return view('admin.weed-out.weeding-out-list', [
            'serviceList' => $list,
            'layout' => $master_layout,
            'byRole' => $byRole
        ]);
    }

    public function editWeedingOut($encryptedId)
    {
        $id = decrypt($encryptedId);
        $weedRecord = DB::table('tbl_weeding_out_record')->where('dept_weed_out_id', $id)->first();

        if(session('department_id')!=null)
        {
            $dept_id = session('department_id');
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
            ->where('is_deleted','N')
            ->where('department_id',$dept_id)
            ->orderBy('department_name_en','asc')->get();
        }else
        {
            $masterDepartment =  DB::table('master_department')->where('is_active','Y')
            ->where('is_deleted','N')
            ->orderBy('department_name_en','asc')->get();
        }

        if(session('district_lgd_code')!=null){
            $dist_lgd_code = session('district_lgd_code');
            $masterDistrict  =   DB::table('master_district as md')->where('district_lgd_code', $dist_lgd_code)->orderBy('district_name_en','asc')->get();
        }else{
            $masterDistrict  =   DB::table('master_district as md')->orderBy('district_name_en','asc')->get();
        }
        $master_layout = session('user_level_id')>3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout' ;

        return view('admin.weed-out.weeding-out-entry-form', [
            'weedRecord' => $weedRecord,
            'masterDepartment' => $masterDepartment,
            'masterDistrict' => $masterDistrict,
            'layout' => $master_layout,

        ]);
    }

    public function updateWeedingOut(Request $request, $encryptedId)
    {
        try {
            $id = decrypt($encryptedId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->back()->withErrors(['Invalid ID.']);
        }

        $popularService = DB::table('tbl_weeding_out_record')->where('dept_weed_out_id', $id)->first();

        if (!$popularService) {
            return redirect()->back()->withErrors(['Record not found.']);
        }

        // Validation
        $validator = Validator::make($request->all(), [
            // 'department_id' => 'required',
            // 'district_id' => 'required',
            // 'lab_name'              => 'required|string',
            'upto_date'             => 'required|date',
            'division_name_hi'      => ['required', 'string', new NoHtml()],
            'file_count'            => ['required', 'string', new NoHtml()],
            'scrap_quantity'        => ['required', 'string', new NoHtml()],
            'space_cleared'         => ['required', 'string', new NoHtml()],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            DB::table('tbl_weeding_out_record')
                ->where('dept_weed_out_id', $id)
                ->update([
                    'weedout_department_id'      => $request->department_id,
                    'district_id'      => $request->district_id,
                    // 'lab_id'      => $request->lab_name,
                    'upto_date'        => $request->upto_date,
                    'division_name'        => $request->division_name_hi,
                    'file_count'      => $request->file_count,
                    'scrap_quantity'      => $request->scrap_quantity,
                    'space_cleared'    => $request->space_cleared,

                    'updated_by'             => session('user_id'),
                    'updated_datetime'       => now(), // Prefer now() over date()
                    'updated_ip'             => $request->ip(),
                ]);

            DB::commit();

            return redirect()->route('weed.weedingOutList')->with([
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




}
