<?php

namespace App\Http\Controllers;

use App\Exports\DepartmentChallengeExport;
use App\Exports\DepartmentServiceExport;
use App\Exports\DepartmentStScExport;
use App\Exports\DepartmentWeedingExport;
use App\Exports\DistrictWeedingExport;
use App\Exports\InnovationDataExport;
use App\Rules\NoHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function getDepartmentWiseServiceCount(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $departmentWiseServiceCountData = DB::select("select md.*, count(s.dep_pop_service_id) as total_service from
                    (select md.department_name_en, md.department_name_hi , md.department_id from master_department md where md.is_active = 'Y') as md
                    left join tbl_department_popular_service s on md.department_id = s.service_department_id
                    GROUP by md.department_id order by md.department_name_en");

        return view('admin.reports.rpt-department-wise-service', [
            'departmentWiseServiceCountData' => $departmentWiseServiceCountData,
        ]);
    }

    public function getDepartmentWiseLetter_a_and_b(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        // $department100DaysChallenge = DB::select("select md.*, count(a.challenge_ltr_a_id) as total_challenge_ltr_a, count(b.challenge_ltr_b_id) as total_challenge_ltr_b from
        //             (select md.department_name_en, md.department_name_hi, md.department_id from master_department md where md.is_active = 'Y' order by md.department_name_en) as md
        //             left join tbl_hundred_challenge_ltr_a a on md.department_id = a.challenge_department_id
        //             left join tbl_hundred_challenge_ltr_b b on md.department_id = b.challenge_department_id
        //             GROUP by md.department_id
        //             order by md.department_name_en");
        $department100DaysChallenge = DB::select("select md.department_name_en, md.department_name_hi, md.department_id, ifnull(t1.total_challenge_ltr_a,0) total_challenge_ltr_a, ifnull(t2.total_challenge_ltr_b, 0) as total_challenge_ltr_b from master_department as md
        left join
        (select md.department_name_en, md.department_name_hi, md.department_id,
        count(a.challenge_ltr_a_id) as total_challenge_ltr_a
        from
        (select md.department_name_en, md.department_name_hi, md.department_id from master_department md where md.is_active = 'Y' order by md.department_name_en) as md
        inner join tbl_hundred_challenge_ltr_a a on md.department_id = a.challenge_department_id
        GROUP by md.department_id) as t1 on t1.department_id = md.department_id

        left join
        (select md.department_name_en, md.department_name_hi, md.department_id,
        count(b.challenge_ltr_b_id) as total_challenge_ltr_b
        from
        (select md.department_name_en, md.department_name_hi, md.department_id from master_department md where md.is_active = 'Y' order by md.department_name_en) as md
        inner join tbl_hundred_challenge_ltr_b b on md.department_id = b.challenge_department_id
        GROUP by md.department_id) as t2 on t2.department_id = md.department_id
        ORDER BY md.department_name_en");


        return view('admin.reports.rpt-100-days-challenge', [
            'department100DaysChallenge' => $department100DaysChallenge,
        ]);
    }

    public function getInnovationList(Request $request, $type_level = "all")
    {
        // dd(request('district_id'));
        // user_level = 4,5,6  circle, district, department
        // role_id = 1,2,3  IAS, IPS, IFS
        $userLevelId = session('user_level_id');
        $userId = session('user_id');
        // dd(session()->all());
        $bindings = [];
        $whereClause = "WHERE 1=1";

        $department_id = session('department_id');
        $circle_id = session('circle_id');
        $district_lgd_code = session('district_lgd_code');
        $officerId = session('officer_id');

        // User level check
        // if ($userLevelId > 3) {
        //     $whereClause .= " AND d.created_by = ?";
        //     $bindings[] = $userId;
        // }
        //376
        if ($userLevelId == 4) {
            // $whereClause .= " AND d.innovation_district_id = ?";
            $whereClause .= " AND d.circle_id = ? AND d.user_level = ? AND d.role_id = ?";
            $bindings[] = $circle_id;
            $bindings[] = $userLevelId;
            $bindings[] = session('user_role_id');
        }

        if ($userLevelId == 5) {
            //$whereClause .= " AND d.innovation_department_id = ?";
            $whereClause .= " AND d.innovation_district_id = ? AND d.user_level = ? AND d.role_id = ?";
            $bindings[] = $district_lgd_code;
            $bindings[] = $userLevelId;
            $bindings[] = session('user_role_id');
        }

        if ($userLevelId == 6) {
            $whereClause .= " AND d.innovation_department_id = ? AND d.user_level = ? AND d.role_id = ?";
            $bindings[] = $department_id;
            $bindings[] = $userLevelId;
            $bindings[] = session('user_role_id');
        }

        // Optional filters
        if (request()->filled('district_id')) {
            $whereClause .= " AND d.innovation_district_id  = ?";
            $bindings[] = request('district_id');
        }

        if (request()->filled('department_id')) {
            $whereClause .= " AND d.innovation_department_id = ?";
            $bindings[] = request('department_id');
        }

        if (request()->filled('circle_id')) {
            $whereClause .= " AND d.circle_id = ?";
            $bindings[] = request('circle_id');
        }

        // Innovation By IAS
        if (request()->filled('innv_by_ias')) {
            $whereClause .= " AND d.role_id = 1";
        }
        if (request()->filled('innv_by_ips')) {
            $whereClause .= " AND d.role_id = 2";
        }
        if (request()->filled('innv_by_ifs')) {
            $whereClause .= " AND d.role_id = 3";
        }

        // Final raw query using subquery as TID
        $sql = "
            select MD.district_name_en,
                DEPT.department_name_en, mc.circle_name_en, d.* FROM
            (select d.id, d.user_level, d.created_by, d.innovation_code, d.innovation_title_en, d.video, d.is_old_entry,
            d.presentation, d.presentation_file_size, d.other_documents, d.other_documents_file_size, d.innovation_district_id,
            d.innovation_department_id, d.innovation_circle_id,d.circle_id,d.role_id,d.edit_permission
            from tbl_innovation_data d $whereClause) as d
            LEFT JOIN master_district MD ON d.innovation_district_id = MD.district_lgd_code
            LEFT JOIN master_department DEPT ON d.innovation_department_id = DEPT.department_id
            LEFT JOIN master_circle mc on d.circle_id = mc.circle_id
        ";

        //dd($sql);
        // Execute query
        $list = DB::select($sql, $bindings);

        // dd($list);
        // Layout condition
        $masterLayout = $userLevelId > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        $request_array = $request->all();
        // dd($request_array);
        return view('admin.innovation-list', [
            'rsInnovationList' => $list,
            'layout' => $masterLayout,
            'request_url' => $request_array
        ]);
    }


    public function getCircleWiseInnovationCount(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        // $circleWiseInnovationCountData = DB::select("select mc.circle_id, mc.circle_name_en, mc.circle_name_hi, ifnull(d.total_innovation,0) as total_innovation from master_circle mc
        // LEFT JOIN (SELECT d.innovation_circle_id , count(d.innovation_circle_id) as total_innovation FROM tbl_innovation_data d
        // WHERE d.user_level = 4
        // GROUP by d.innovation_department_id ) as d on d.innovation_circle_id = mc.circle_id");

        $circleWiseInnovationCountData = DB::select("SELECT mc.circle_id, mc.circle_name_en,mc.circle_name_hi,
         IFNULL(d.total_innovation, 0) AS total_innovation FROM master_circle mc
            LEFT JOIN (
                SELECT
                    d.circle_id,
                    COUNT(d.id) AS total_innovation
                FROM
                    tbl_innovation_data d
                WHERE
                    d.user_level = 4
                GROUP BY
                    d.circle_id
            ) AS d
            ON
                d.circle_id = mc.circle_id");

        return view('admin.reports.rpt-circle-wise-innovation', [
            'circleWiseInnovationCountData' => $circleWiseInnovationCountData,
        ]);
    }

    public function getDistrictWiseInnovationCount(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $districtWiseInnovationCountData = DB::select("select md.district_lgd_code, md.district_name_en, md.district_name_hi, ifnull(d.total_innovation,0) as total_innovation from master_district md
        LEFT JOIN (SELECT d.innovation_district_id, count(d.innovation_district_id) as total_innovation FROM tbl_innovation_data d
        WHERE d.user_level = 5
        GROUP by d.innovation_district_id) as d on d.innovation_district_id = md.district_lgd_code
        order by md.district_name_en");

        return view('admin.reports.rpt-district-wise-innovation', [
            'districtWiseInnovationCountData' => $districtWiseInnovationCountData,
        ]);
    }

    public function getDepartmentWiseInnovationCount(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $departmentWiseInnovationCountData = DB::select("select md.department_id, md.department_name_en , md.department_name_hi, ifnull(d.total_innovation,0) as total_innovation from master_department md
        LEFT JOIN (SELECT d.innovation_department_id, count(d.innovation_department_id) as total_innovation FROM tbl_innovation_data d
        WHERE d.user_level = 6
        GROUP by d.innovation_department_id ) as d on d.innovation_department_id = md.department_id
        ORDER by md.department_name_en");

        return view('admin.reports.rpt-department-wise-innovation', [
            'departmentWiseInnovationCountData' => $departmentWiseInnovationCountData,
        ]);
    }


    // all innovation report download
    public function getInnovationListDownload(Request $request, $type_level = "all")
    {
        // // dd(request('district_id'));
        // // user_level = 4,5,6  circle, district, department
        // // role_id = 1,2,3  IAS, IPS, IFS
        // $userLevelId = session('user_level_id');
        // $userId = session('user_id');

        // $bindings = [];
        // $whereClause = "WHERE 1=1";

        // // User level check
        // if ($userLevelId > 3) {
        //     $whereClause .= " AND d.created_by = ?";
        //     $bindings[] = $userId;
        // }

        // // Optional filters
        // if (request()->filled('district_id')) {
        //     $whereClause .= " AND d.innovation_district_id = ?";
        //     $bindings[] = request('district_id');
        // }

        // if (request()->filled('department_id')) {
        //     $whereClause .= " AND d.innovation_department_id = ?";
        //     $bindings[] = request('department_id');
        // }

        // if (request()->filled('circle_id')) {
        //     $whereClause .= " AND d.innovation_circle_id = ?";
        //     $bindings[] = request('circle_id');
        // }

        // dd(request('district_id'));
        // user_level = 4,5,6  circle, district, department
        // role_id = 1,2,3  IAS, IPS, IFS
        $userLevelId = session('user_level_id');
        $userId = session('user_id');
        // dd(session()->all());
        $bindings = [];
        $whereClause = "WHERE 1=1";

        $department_id = session('department_id');
        $circle_id = session('circle_id');
        $district_lgd_code = session('district_lgd_code');
        $officerId = session('officer_id');

        // User level check
        // if ($userLevelId > 3) {
        //     $whereClause .= " AND d.created_by = ?";
        //     $bindings[] = $userId;
        // }
        //376
        if ($userLevelId == 4) {
            // $whereClause .= " AND d.innovation_district_id = ?";
            $whereClause .= " AND d.circle_id = ? AND d.user_level = ? AND d.role_id = ?";
            $bindings[] = $circle_id;
            $bindings[] = $userLevelId;
            $bindings[] = session('user_role_id');
        }

        if ($userLevelId == 5) {
            //$whereClause .= " AND d.innovation_department_id = ?";
            $whereClause .= " AND d.innovation_district_id = ? AND d.user_level = ? AND d.role_id = ?";
            $bindings[] = $district_lgd_code;
            $bindings[] = $userLevelId;
            $bindings[] = session('user_role_id');
        }

        if ($userLevelId == 6) {
            $whereClause .= " AND d.innovation_department_id = ? AND d.user_level = ? AND d.role_id = ?";
            $bindings[] = $department_id;
            $bindings[] = $userLevelId;
            $bindings[] = session('user_role_id');
        }

        // Optional filters
        if (request()->filled('district_id')) {
            $whereClause .= " AND d.innovation_district_id  = ?";
            $bindings[] = request('district_id');
        }

        if (request()->filled('department_id')) {
            $whereClause .= " AND d.innovation_department_id = ?";
            $bindings[] = request('department_id');
        }

        if (request()->filled('circle_id')) {
            $whereClause .= " AND d.circle_id = ?";
            $bindings[] = request('circle_id');
        }

        // Innovation By IAS
        if (request()->filled('innv_by_ias')) {
            $whereClause .= " AND d.role_id = 1";
        }
        if (request()->filled('innv_by_ips')) {
            $whereClause .= " AND d.role_id = 2";
        }
        if (request()->filled('innv_by_ifs')) {
            $whereClause .= " AND d.role_id = 3";
        }
        if (request()->filled('officer_id')) {
            $whereClause .= " AND d.officer_id = ?";
            $bindings[] = request('officer_id');
        }
        if (request()->filled('category_id')) {
            $whereClause .= " AND d.category_id = ?";
            $bindings[] = request('category_id');
        }

        // Final raw query using subquery as TID
        $sql = "
            select IFNULL(MD.district_name_en,null) as district_name_en,
                DEPT.department_name_en, IFNULL(mc.circle_name_en,'-') as circle_name_en, d.* FROM
            (select d.id, d.user_level, d.created_by, d.innovation_code, d.innovation_title_en, d.innovation_title_hi, d.innovation_start_date,
			d.innovation_end_date, d.innovation_status, d.nodal_officer_name, d.nodal_officer_contact, d.nodal_officer_designation, d.problem_addressed,
			d.existing_situation, d.innovation_details, if(d.legal_changes='N', 'No','Yes') as legal_changes, d.legal_changes_details, d.outcomes, d.citizen_centricity, d.financial_outlay,
			d.cost_saving, d.lesson_learnt, if(d.is_replicable='Y', 'Yes', 'No') as is_replicable, ifnull(d.replicable_details,'-') as replicable_details, d.replication_strategy, d.other_info_details, d.key_achievements,
			d.individual_case_study,d.video, d.is_old_entry, d.presentation, d.presentation_file_size, d.other_documents, d.other_documents_file_size,
			d.innovation_district_id, d.innovation_department_id, d.innovation_circle_id
			from tbl_innovation_data d $whereClause) as d
            LEFT JOIN master_district MD ON d.innovation_district_id = MD.district_lgd_code
            LEFT JOIN master_department DEPT ON d.innovation_department_id = DEPT.department_id
            LEFT JOIN master_circle mc on d.innovation_circle_id = mc.circle_id
        ";

        // Execute query
        $list = DB::select($sql, $bindings);
        // dd($bindings);

        return Excel::download(new InnovationDataExport($list), 'Innovation_list.xlsx');
        // Layout condition
        // $masterLayout = $userLevelId > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';

        // return view('admin.innovation-list', [
        //     'rsInnovationList' => $list,
        //     'layout' => $masterLayout,
        // ]);
    }

    public function getDepartmentWiseWeedingCount(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $departmentWiseWeedingCountData = DB::select("SELECT md.*, count(s.dept_weed_out_id ) as total_weeding from
                    (select md.department_name_en, md.department_name_hi , md.department_id from master_department md where md.is_active = 'Y') as md
                    left join tbl_weeding_out_record s on md.department_id = s.	weedout_department_id
                    GROUP by md.department_id order by md.department_name_en");

        return view('admin.reports.rpt-department-wise-weeding-out', [
            'departmentWiseWeedingCountData' => $departmentWiseWeedingCountData,
        ]);
    }

    public function getDistrictWiseWeedingCount(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $districtWiseWeedingCountData = DB::select("SELECT md.*, count(s.dept_weed_out_id ) as total_weeding from
                    (select md.district_name_en, md.district_name_hi , md.district_lgd_code from master_district md ) as md
                    left join tbl_weeding_out_record s on md.district_lgd_code = s.district_id
                    GROUP by md.district_lgd_code order by md.district_name_en");

        return view('admin.reports.rpt-district-wise-weeding-out', [
            'districtWiseWeedingCountData' => $districtWiseWeedingCountData,
        ]);
    }
    public function officerwiseInnovations(Request $request)
    {
        // Fetch officer types from master_user_roles table
        $officerTypes = DB::table('master_user_roles')
            ->select('user_role_id', 'user_role_name')
            ->get();

        $selectedOfficerType = $request->input('officer_type');

        $whereCondition = '';
        if ($selectedOfficerType) {
            $whereCondition = "WHERE mo.user_role_id = " . intval($selectedOfficerType);
        }

        $query = "SELECT
            mo.officer_id,
            mo.name_en,
            mo.offical_id,
            mo.batch,
            mo.name_hi,
            mur.user_role_name AS officer_role,
            COUNT(d.id) AS total_innovations
        FROM
            master_officer_list mo
        INNER JOIN
            tbl_innovation_data d ON mo.officer_id = d.officer_id
        LEFT JOIN
            master_user_roles mur ON mo.user_role_id = mur.user_role_id
        $whereCondition
        GROUP BY
            mo.officer_id,
            mo.name_en,
            mo.offical_id,
            mo.batch,
            mo.name_hi,
            mur.user_role_name
        ORDER BY
            total_innovations desc;";

        $officerWiseInnovations = DB::select($query);
        $userLevelId = session('user_level_id');
        $masterLayout = $userLevelId > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        return view('admin.reports.rpt-officer-wise-innovation', [
            'officerWiseInnovations' => $officerWiseInnovations,
            'officerTypes' => $officerTypes,
            'selectedOfficerType' => $selectedOfficerType,
            'layout' => $masterLayout
        ]);
    }


    public function officerwiseInnovationsById($officerId = 0)
    {
        $rsInnovationList = DB::select("select MD.district_name_en,
                DEPT.department_name_en, mc.circle_name_en, d.* FROM
            (select d.id, d.user_level, d.created_by, d.innovation_code, d.innovation_title_en, d.innovation_title_hi, d.innovation_start_date,
			d.innovation_end_date, d.innovation_status, d.nodal_officer_name, d.nodal_officer_contact, d.nodal_officer_designation, d.problem_addressed,
			d.existing_situation, d.innovation_details, d.legal_changes, d.legal_changes_details, d.outcomes, d.citizen_centricity, d.financial_outlay,
			d.cost_saving, d.lesson_learnt, d.is_replicable, d.replicable_details, d.replication_strategy, d.other_info_details, d.key_achievements,
			d.individual_case_study,d.video, d.is_old_entry, d.presentation, d.presentation_file_size, d.other_documents, d.other_documents_file_size,
			d.innovation_district_id, d.innovation_department_id, d.innovation_circle_id,
			d.officer_id
			from tbl_innovation_data d) as d
            LEFT JOIN master_district MD ON d.innovation_district_id = MD.district_lgd_code
            LEFT JOIN master_department DEPT ON d.innovation_department_id =
				DEPT.department_id
            LEFT JOIN master_circle mc on d.innovation_circle_id = mc.circle_id
            WHERE d.officer_id = ?", [$officerId]);

        $officerDetails = DB::select('select c.name_hi,c.name_en,c.offical_id,c.email,c.batch,m.user_role_name
            from master_officer_list c
            INNER JOIN master_user_roles m ON m.user_role_id = c.user_role_id
            where c.officer_id = ? limit 1', [$officerId]);
        $userLevelId = session('user_level_id');
        $masterLayout = $userLevelId > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        $request_array = ["officer_id" => $officerId];
        // dd($request_array);
        return view('admin.reports.rpt-officeridwise-innovation-list', [
            'rsInnovationList' => $rsInnovationList,
            'officerDetails' => $officerDetails,
            'layout' => $masterLayout,
            'request_url' => $request_array
        ]);
    }

    public function categorywiseInnovations(Request $request)
    {
        $query = "SELECT
        d.category_id,
        mo.category_name_en,
            COUNT(d.id) AS total_innovations
        FROM
            master_category mo
        INNER JOIN
            tbl_innovation_data d ON mo.category_id = d.category_id
        where mo.is_active = 'Y'
        GROUP BY
           d.category_id
        ORDER BY
            total_innovations desc;";
        $categoryWiseInnovations = DB::select($query);
        $masterLayout = session('user_level_id') > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        return view('admin.reports.rpt-category-wise-innovation', [
            'categoryWiseInnovations' => $categoryWiseInnovations,
            'layout' => $masterLayout
        ]);
    }

    public function categorywiseInnovationsById($category_id = 0)
    {
        $rsInnovationList = DB::select("select MD.district_name_en,
                DEPT.department_name_en, mc.circle_name_en, d.* FROM
            (select d.id, d.user_level, d.created_by, d.innovation_code, d.innovation_title_en, d.innovation_title_hi, d.innovation_start_date,
			d.innovation_end_date, d.innovation_status, d.nodal_officer_name, d.nodal_officer_contact, d.nodal_officer_designation, d.problem_addressed,
			d.existing_situation, d.innovation_details, d.legal_changes, d.legal_changes_details, d.outcomes, d.citizen_centricity, d.financial_outlay,
			d.cost_saving, d.lesson_learnt, d.is_replicable, d.replicable_details, d.replication_strategy, d.other_info_details, d.key_achievements,
			d.individual_case_study,d.video, d.is_old_entry, d.presentation, d.presentation_file_size, d.other_documents, d.other_documents_file_size,
			d.innovation_district_id, d.innovation_department_id, d.innovation_circle_id,
			d.officer_id,d.category_id
			from tbl_innovation_data d) as d
            LEFT JOIN master_district MD ON d.innovation_district_id = MD.district_lgd_code
            LEFT JOIN master_department DEPT ON d.innovation_department_id =
				DEPT.department_id
            LEFT JOIN master_circle mc on d.innovation_circle_id = mc.circle_id
            WHERE d.category_id = ?", [$category_id]);

        $categoryDetails = DB::select('SELECT d.category_name_en FROM master_category d WHERE d.category_id = ? AND d.is_active
          = "Y"', [$category_id]);
        $userLevelId = session('user_level_id');
        $masterLayout = $userLevelId > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        $request_array = ["category_id" => $category_id];
        return view('admin.reports.rpt-categoryidwise-innovation-list', [
            'rsInnovationList' => $rsInnovationList,
            'categoryDetails' => $categoryDetails,
            'layout' => $masterLayout,
            'request_url' => $request_array
        ]);
    }

    public function exportDepartmentWiseLetterAB()
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");
        $data = DB::select("select md.department_name_en, md.department_name_hi, md.department_id, ifnull(t1.total_challenge_ltr_a,0) total_challenge_ltr_a, ifnull(t2.total_challenge_ltr_b, 0) as total_challenge_ltr_b from master_department as md
        left join
        (select md.department_name_en, md.department_name_hi, md.department_id,
        count(a.challenge_ltr_a_id) as total_challenge_ltr_a
        from
        (select md.department_name_en, md.department_name_hi, md.department_id from master_department md where md.is_active = 'Y' order by md.department_name_en) as md
        inner join tbl_hundred_challenge_ltr_a a on md.department_id = a.challenge_department_id
        GROUP by md.department_id) as t1 on t1.department_id = md.department_id

        left join
        (select md.department_name_en, md.department_name_hi, md.department_id,
        count(b.challenge_ltr_b_id) as total_challenge_ltr_b
        from
        (select md.department_name_en, md.department_name_hi, md.department_id from master_department md where md.is_active = 'Y' order by md.department_name_en) as md
        inner join tbl_hundred_challenge_ltr_b b on md.department_id = b.challenge_department_id
        GROUP by md.department_id) as t2 on t2.department_id = md.department_id
        ORDER BY md.department_name_en"); // Reuse your existing query

        return Excel::download(new DepartmentChallengeExport($data), '100_days_challenge_report.xlsx');
    }
    public function exportDepartmentWiseWeddingOut()
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $data = DB::select("SELECT md.*, count(s.dept_weed_out_id ) as total_weeding from
                    (select md.department_name_en, md.department_name_hi , md.department_id from master_department md where md.is_active = 'Y') as md
                    left join tbl_weeding_out_record s on md.department_id = s.	weedout_department_id
                    GROUP by md.department_id order by md.department_name_en");

        return Excel::download(new DepartmentWeedingExport($data), 'department_wise_weeding_out_report.xlsx');
    }

    public function exportDistrictWiseWeddingOut()
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $data = DB::select("SELECT md.*, count(s.dept_weed_out_id ) as total_weeding from
                    (select md.district_name_en, md.district_name_hi , md.district_lgd_code from master_district md ) as md
                    left join tbl_weeding_out_record s on md.district_lgd_code = s.district_id
                    GROUP by md.district_lgd_code order by md.district_name_en");

        return Excel::download(new DistrictWeedingExport($data), 'district_wise_weeding_out_report.xlsx');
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
                    INNER JOIN master_department MD ON stsc.st_sc_department_id = MD.department_id
                    $whereClause ";

        $list = DB::select($query, $bindings);

        // dd($query);
        $master_layout = session('user_level_id') > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';

        return view('admin.dept-service.st-sc-scheme-detail-list', [
            'serviceList' => $list,
            'layout' => $master_layout,
        ]);
    }

    public function getDepartmentWiseSTSCCount(Request $request)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $departmentWiseSTSCCountData = DB::select("select md.*, count(s.id) as total_info from
                    (select md.department_name_en, md.department_name_hi , md.department_id from master_department md where md.is_active = 'Y') as md
                    left join tbl_st_sc_scheme_info s on md.department_id = s.st_sc_department_id
                    GROUP by md.department_id order by md.department_name_en");

        return view('admin.reports.rpt-department-wise-st-sc', [
            'departmentWiseSTSCCountData' => $departmentWiseSTSCCountData,
        ]);
    }

    public function exportDepartmentWiseSTSC()
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $data = DB::select("
        select md.department_name_en, md.department_name_hi, md.department_id,
               IFNULL(count(s.id), 0) as total_info
        from master_department md
        left join tbl_st_sc_scheme_info s on md.department_id = s.st_sc_department_id
        where md.is_active = 'Y'
        GROUP by md.department_id
        order by md.department_name_en
    ");

        return Excel::download(new DepartmentStScExport($data), 'department_wise_stsc_info.xlsx');
    }

    public function exportDepartmentWiseServiceCount()
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $data = DB::select("
        select md.department_name_en, md.department_name_hi, md.department_id,
               IFNULL(count(s.dep_pop_service_id), 0) as total_service
        from master_department md
        left join tbl_department_popular_service s on md.department_id = s.service_department_id
        where md.is_active = 'Y'
        GROUP by md.department_id
        order by md.department_name_en
    ");

        return Excel::download(new DepartmentServiceExport($data), 'department_wise_service_report.xlsx');
    }


    public function officerWiseWeedingOutList(Request $request)
    {
        // Fetch officer types from master_user_roles table
        $officerTypes = DB::table('master_user_roles')
            ->select('user_role_id', 'user_role_name')
            ->get();

        $selectedOfficerType = $request->input('officer_type');

        $whereCondition = '';
        if ($selectedOfficerType) {
            $whereCondition = "WHERE mo.user_role_id = " . intval($selectedOfficerType);
        }

        $query = "SELECT
            mo.officer_id,
            mo.name_en,
            mo.offical_id,
            mo.batch,
            mo.name_hi,
            mur.user_role_name AS officer_role,
            COUNT(d.dept_weed_out_id) AS total_weedingOut
        FROM
            master_officer_list mo
        INNER JOIN
            tbl_weeding_out_record d ON mo.officer_id = d.officer_id
        LEFT JOIN
            master_user_roles mur ON mo.user_role_id = mur.user_role_id
        $whereCondition
        GROUP BY
            mo.officer_id,
            mo.name_en,
            mo.offical_id,
            mo.batch,
            mo.name_hi,
            mur.user_role_name
        ORDER BY
            total_weedingOut desc;";

        $officerWiseWeeding = DB::select($query);
        $userLevelId = session('user_level_id');
        $masterLayout = $userLevelId > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        return view('admin.reports.rpt-officer-wise-weeding-out', [
            'officerWiseWeeding' => $officerWiseWeeding,
            'officerTypes' => $officerTypes,
            'selectedOfficerType' => $selectedOfficerType,
            'layout' => $masterLayout
        ]);
    }

    public function officerwiseWeedingOutById($officerId = 0)
    {
        $bindings = [$officerId]; // officerId
        $query = "SELECT WOR.*,
                        MD.department_name_hi,
                        MDI.district_name_hi
                FROM tbl_weeding_out_record WOR
                LEFT JOIN master_district MDI
                        ON WOR.district_id = MDI.district_lgd_code
                LEFT JOIN master_department MD
                        ON WOR.weedout_department_id = MD.department_id
                WHERE WOR.officer_id = ?";

        $list = DB::select($query, $bindings);


        $officerDetails = DB::select('SELECT c.name_hi,c.name_en,c.offical_id,c.email,c.batch,m.user_role_name
            from master_officer_list c
            INNER JOIN master_user_roles m ON m.user_role_id = c.user_role_id
            where c.officer_id = ? limit 1', [$officerId]);
        $userLevelId = session('user_level_id');
        $masterLayout = $userLevelId > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        return view('admin.reports.rpt-officeridwise-weeding-out-list', [
            'rsWeedingList' => $list,
            'officerDetails' => $officerDetails,
            'layout' => $masterLayout
        ]);
    }
}
