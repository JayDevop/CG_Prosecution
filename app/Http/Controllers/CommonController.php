<?php

namespace App\Http\Controllers;

use App\Rules\NoHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class CommonController extends Controller
{
    public function getRolesByUserLevel(Request $request)
    {
        $userLevelId = $request->user_level_id;

        $roles = DB::table('master_user_roles')
            ->select('user_role_id', 'user_role_name')
            ->get();

        return response()->json($roles);
    }

    public function getOfficersByRole(Request $request)
    {
        $userRoleId = $request->user_role_id;

        $roles = DB::table('master_officer_list')
            ->where('user_role_id', $userRoleId)
            ->select('name_en', 'officer_id', 'offical_id', 'batch', 'email')
            ->get();

        return response()->json($roles);
    }


}
