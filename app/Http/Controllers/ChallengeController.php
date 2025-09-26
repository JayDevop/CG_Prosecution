<?php


namespace App\Http\Controllers;

use App\Rules\NoHtml;
use App\Exports\PrapatraBExport;
use App\Models\mapping_hundred_challenge_ltr_b_activity;
use App\Models\tbl_hundred_challenge_ltr_b;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ChallengeController extends Controller
{

    public function actionPlanEntryForm(Request $request)
    {
        if ($request->isMethod('post')) {
            try {
                $request->validate([
                    'department_id' => 'required|integer',
                    'sudhar_vivran' => ['required', 'string', new NoHtml()],
                    'purv_chalit_prakriya' => ['required', 'string', new NoHtml()],
                    'sudhar_se_labh' => ['required', 'string', new NoHtml()],
                    'remark' => ['required', 'string', new NoHtml()],
                ]);

                DB::beginTransaction();

                // Insert and get the ID
                $id = DB::table('tbl_hundred_challenge_ltr_a')->insertGetId([
                    'challenge_ltr_a_code' => null,
                    'challenge_department_id' => $request->department_id,
                    'sudhar_vivran' => $request->sudhar_vivran,
                    'purv_chalit_prakriya' => $request->purv_chalit_prakriya,
                    'sudhar_se_labh' => $request->sudhar_se_labh,
                    'remark' => $request->remark,
                    'created_by' => session('user_id'),
                    'created_ip' => $request->ip(),
                    'created_datetime' => now(),

                    'officer_id' => session('officer_id'),
                    'role_id' => session('user_role_id'),
                    'user_level' => session('user_level_id'),
                    'district_id' => session('district_lgd_code'),
                    'department_id' => session('department_id'),
                    'circle_id' => session('circle_id'),
                    'designation' => session('user_designation'),
                ]);

                // Create final code
                $newCode = 'CHA00' . $id;

                // Update the record with the generated code
                DB::table('tbl_hundred_challenge_ltr_a')
                    ->where('challenge_ltr_a_id', $id)
                    ->update(['challenge_ltr_a_code' => $newCode]);

                DB::commit();

                return redirect()->back()->with('success', 'Prapatra A submitted successfully. Challenge Code is ' . $newCode);

            } catch (\Exception $e) {
                DB::rollBack(); // Explicit rollback
                \Log::error('Action Plan Insert Error: ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Something went wrong. Please try again.');
            }
        }

        // Department list fetching
        $deptList = DB::table('master_department')
            ->where('is_active', 'Y')
            ->when(session()->has('department_id'), function ($query) {
                $query->where('department_id', session('department_id'));
            })
            ->orderBy('department_name_en', 'ASC')
            ->get();

        return view('admin.hundred-days.action-plan-entry-form', compact('deptList'));
    }


    public function actionPlanEntryList(Request $request)
    {
        $bindings = [];
        $whereClause = 'where 1=1 ';

        $userLevelId = session('user_level_id');
        if (in_array($userLevelId, [4, 5, 6])) // for circle, district and dept
        {
            $userLevelId = session('user_level_id');
            $user_id = session('user_id');
            $whereClause = " and a.created_by = :user_id";
            $bindings['user_id'] = $user_id;
        } else {
            // $whereClause = "";
            $department_id = $request->query('dept_id');
            if ($department_id != null) {
                $whereClause = " and a.challenge_department_id = :dept_id";
                $bindings['dept_id'] = $department_id;
            }
        }

        $query = "SELECT
                    a.challenge_ltr_a_id,
                    a.challenge_ltr_a_code,
                    a.challenge_department_id,
                    md.department_name_en,
                    md.department_desc_hi,
                    a.sudhar_vivran,
                    a.purv_chalit_prakriya,
                    a.sudhar_se_labh,
                    a.remark,
                    a.created_by,
                    a.created_datetime,
                    a.user_level
                FROM tbl_hundred_challenge_ltr_a AS a
                INNER JOIN master_department AS md
                    ON md.department_id = a.challenge_department_id $whereClause ";

        $list = DB::select($query, $bindings);


        // $query = DB::table('tbl_hundred_challenge_ltr_a as a')
        //     ->join('master_department as md', 'md.department_id', '=', 'a.challenge_department_id')
        //     ->select(
        //         'a.challenge_ltr_a_id',
        //         'a.challenge_ltr_a_code',
        //         'a.challenge_department_id',
        //         'md.department_name_en',
        //         'md.department_desc_hi',
        //         'a.sudhar_vivran',
        //         'a.purv_chalit_prakriya',
        //         'a.sudhar_se_labh',
        //         'a.remark',
        //         'a.created_by',
        //         'a.created_datetime',
        //         'a.user_level'
        //     );

        // Apply condition dynamically based on user_level_id
        // if (in_array($userLevelId, [4, 5, 6])) {
        //     $query->where('a.created_by', $userId);
        // }

        $actionEntryList = $list;

        $master_layout = session('user_level_id') > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';

        return view('admin.hundred-days.action-plan-entry-list', ['actionEntryList' => $actionEntryList, 'layout' => $master_layout]);
    }

    public function prapatraBEntryForm(Request $request)
    {
        if ($request->isMethod('post')) {
            // Validation (you can improve as needed)
            $request->validate([
                'department_id' => 'required|integer',
                'primInitiative' => ['required', 'string', new NoHtml()],
                'objective' => ['required', 'string', new NoHtml()],
                'offcrRemark' => ['required', 'string', new NoHtml()],
                'activities' => 'required|array',
                'activities.*.deptProcesses' => ['required', 'string', new NoHtml()],
                'activities.*.timeLimit' => ['required', 'string', new NoHtml()],
                'activities.*.offcrName' => ['required', 'string', new NoHtml()],
                'activities.*.offcrDesg' => ['required', 'string', new NoHtml()],
                'activities.*.offcrMobile' => ['required', 'string', 'max:10', new NoHtml()],
            ]);

            try {
                DB::beginTransaction();

                $letterB = new tbl_hundred_challenge_ltr_b();
                $letterB->challenge_department_id = $request->department_id;
                $letterB->prathmik_pahal = $request->primInitiative;
                $letterB->udeshya = $request->objective;
                $letterB->remark = $request->offcrRemark;
                $letterB->created_by = session('user_id');
                $letterB->created_ip = $request->ip();

                $letterB->officer_id = session('officer_id');
                $letterB->role_id = session('user_role_id');
                $letterB->user_level = session('user_level_id');
                $letterB->district_id = session('district_lgd_code');
                $letterB->department_id = session('department_id');
                $letterB->circle_id = session('circle_id');
                $letterB->designation = session('user_designation');

                // First save without code
                $letterB->challenge_ltr_b_code = null;
                $letterB->save();

                // Now generate code based on the last inserted ID
                $id = $letterB->challenge_ltr_b_id; // Auto-increment ID from table

                // Create final code
                $newCode = 'CHB0' . $id;

                // Update the same record
                $letterB->challenge_ltr_b_code = $newCode;
                $letterB->save();

                // Step 2: Insert activity mapping
                foreach ($request->activities as $act) {
                    $activity = new mapping_hundred_challenge_ltr_b_activity();
                    $activity->challenge_ltr_b_id = $letterB->challenge_ltr_b_id;
                    $activity->pahal_hetu_prakriya = $act['deptProcesses'];
                    $activity->prakriya_hetu_time_limit = $act['timeLimit'];
                    $activity->officer_name = $act['offcrName'];
                    $activity->officer_designation = $act['offcrDesg'];
                    $activity->officer_mobile = $act['offcrMobile'];
                    $activity->created_by = session('user_id');
                    $activity->created_ip = $request->ip();
                    $activity->save();
                }

                DB::commit();

                return response()->json(['status' => 'success', 'message' => 'Prpatra - B Submitted successfully. Challenge Code is ' . $newCode]);

            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'Something went wrong.', 'error' => $e->getMessage()], 500);
            }
        }
        if (session()->has('department_id')) {
            $deptList = DB::table('master_department')
                ->where('is_active', 'Y')
                ->where('department_id', session('department_id'))
                ->orderBy('department_name_en', 'ASC')
                ->get();
        } else {
            $deptList = DB::table('master_department')
                ->where('is_active', 'Y')
                ->orderBy('department_name_en', 'ASC')
                ->get();
        }
        // return view('admin.maintainance-form');
        return view('admin.hundred-days.hundred-days-entry-form', compact('deptList'));
    }

    public function prapatraBEntryList(Request $request)
    {
        $bindings = [];
        $whereClause = 'where 1=1 ';

        $userLevelId = session('user_level_id');
        if (in_array($userLevelId, [4, 5, 6])) // for circle, district and dept
        {
            $userLevelId = session('user_level_id');
            $user_id = session('user_id');
            $whereClause = " and a.created_by = :user_id";
            $bindings['user_id'] = $user_id;
        } else {
            // $whereClause = "";
            $department_id = $request->query('dept_id');
            if ($department_id != null) {
                $whereClause = " and a.challenge_department_id = :dept_id";
                $bindings['dept_id'] = $department_id;
            }
        }

        $query = "SELECT a.*, d.department_name_en
                    FROM tbl_hundred_challenge_ltr_b AS a
                    INNER JOIN master_department AS d ON a.challenge_department_id = d.department_id
                    $whereClause
                    ORDER BY a.created_datetime DESC  ";

        $actionEntryList = DB::select($query, $bindings);
        // $userLevelId = session('user_level_id');
        // $userId = session('user_id');

        // Start query
        // $query = DB::table('tbl_hundred_challenge_ltr_b as a')
        //     ->leftJoin('master_department as d', 'a.challenge_department_id', '=', 'd.department_id')
        //     ->select('a.*', 'd.department_name_en');

        // Apply filter based on user level
        // if (in_array($userLevelId, [4, 5, 6])) {
        //     $query->where('a.created_by', $userId);
        // }

        // Execute query after all conditions are applied
        // $actionEntryList = $query->orderBy('a.created_datetime', 'DESC')->get();

        // Fetch activities and group by challenge_ltr_b_id
        $activities = DB::table('mapping_hundred_challenge_ltr_b_activity')
            ->get()
            ->groupBy('challenge_ltr_b_id');

        //  $activities = DB::select("SELECT *
        //                 FROM mapping_hundred_challenge_ltr_b_activity
        //                 ORDER BY challenge_ltr_b_id;");
        // dd($actionEntryList,$activities);

        // $deptList = DB::table('master_department')
        //     ->where('is_active', 'Y')
        //     ->orderBy('department_name_en', 'ASC')
        //     ->get();

        $master_layout = session('user_level_id') > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        return view('admin.hundred-days.prapatr-b-entry-list', ['activities' => $activities, 'actionEntryList' => $actionEntryList, 'layout' => $master_layout]);
    }

    public function updateActionPlanEntry(Request $request)
    {
        $entry = DB::table('tbl_hundred_challenge_ltr_a')
            ->where('challenge_ltr_a_id', $request->id)
            ->first();

        if (!$entry) {
            return response()->json(['status' => 'error', 'message' => 'Record not found.']);
        }

        // Check if the record is within 24 hours
        if (\Carbon\Carbon::parse($entry->created_datetime)->diffInHours(now()) > 24) {
            return response()->json(['status' => 'error', 'message' => 'You can only edit within 24 hours.']);
        }

        DB::table('tbl_hundred_challenge_ltr_a')
            ->where('challenge_ltr_a_id', $request->id)
            ->update([
                'sudhar_vivran' => $request->sudhar_vivran,
                'purv_chalit_prakriya' => $request->purv_chalit_prakriya,
                'sudhar_se_labh' => $request->sudhar_se_labh,
                'remark' => $request->remark,
                'updated_by' => session('user_id'),
                'updated_ip' => $request->ip(),
                'updated_datetime' => now(),
            ]);

        return response()->json(['status' => 'success', 'message' => 'Entry updated successfully.']);
    }

    public function prapatraBEdit($id)
    {
        $entry = tbl_hundred_challenge_ltr_b::findOrFail($id);
        $activities = mapping_hundred_challenge_ltr_b_activity::where('challenge_ltr_b_id', $id)->get();

        $deptList = DB::table('master_department')
            ->where('is_active', 'Y')
            ->where('department_id', session('department_id'))
            ->orderBy('department_name_en', 'ASC')
            ->get();

        return view('admin.hundred-days.hundred-days-edit-form', compact('entry', 'activities', 'deptList'));
    }
    public function prapatraBEditAction(Request $request, $id)
    {
        try {
            $entry = tbl_hundred_challenge_ltr_b::findOrFail($id);
            $entry->department_id = $request->department_id;
            $entry->prathmik_pahal = $request->primInitiative;
            $entry->udeshya = $request->objective;
            $entry->remark = $request->offcrRemark;
            $entry->save();

            // Delete existing activities
            mapping_hundred_challenge_ltr_b_activity::where('challenge_ltr_b_id', $id)->delete();

            // Insert new activities
            foreach ($request->deptProcesses as $i => $process) {
                mapping_hundred_challenge_ltr_b_activity::create([
                    'challenge_ltr_b_id' => $id,
                    'pahal_hetu_prakriya' => $process,
                    'prakriya_hetu_time_limit' => $request->timeLimit[$i],
                    'officer_name' => $request->offcrName[$i],
                    'officer_designation' => $request->offcrDesg[$i],
                    'officer_mobile' => $request->offcrMobile[$i],
                ]);
            }

            return response()->json(['status' => 'success', 'message' => 'Updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Update failed: ' . $e->getMessage()], 500);
        }
    }

    public function exportPrapatraBExcel()
    {
        $userLevelId = session('user_level_id');
        $userId = session('user_id');

        $query = DB::table('tbl_hundred_challenge_ltr_b as a')
            ->leftJoin('master_department as d', 'a.challenge_department_id', '=', 'd.department_id')
            ->select('a.*', 'd.department_name_en');

        if (in_array($userLevelId, [4, 5, 6])) {
            $query->where('a.created_by', $userId);
        }

        $actionEntryList = $query->orderBy('a.created_datetime', 'DESC')->get();

        $activities = DB::table('mapping_hundred_challenge_ltr_b_activity')->get()->groupBy('challenge_ltr_b_id');

        return Excel::download(new PrapatraBExport($actionEntryList, $activities), 'prapatraB_list.xlsx');
    }

}
