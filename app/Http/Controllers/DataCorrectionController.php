<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataCorrectionController extends Controller
{
    public function DataCorrection()
    {
        DB::beginTransaction();
        try {
            // Step 1: Fetch all innovation data records where created_by != 2
            $innovationSql = "
                SELECT d.id AS innovation_id, u.user_id, d.created_by, d.officer_id
                FROM tbl_innovation_data d
                LEFT JOIN view_users u ON u.user_id = d.created_by
                WHERE d.created_by != 2
            ";

            $innovations = DB::select($innovationSql);

            $updatedCount = 0;

            foreach ($innovations as $innovation) {
                // Step 2: For each innovation, fetch officer_id from tbl_user_map
                $officerSql = "
                    SELECT mp.officer_id
                    FROM tbl_users u
                    INNER JOIN tbl_user_map mp ON mp.user_id = u.user_id
                    WHERE mp.is_active = 'Y'
                    AND mp.user_id = :user_id
                    LIMIT 1
                ";

                $officer = DB::selectOne($officerSql, [
                    'user_id' => $innovation->user_id
                ]);

                if ($officer && $officer->officer_id) {
                    // Step 3: Update tbl_innovation_data with fetched officer_id
                    $updateSql = "
                        UPDATE tbl_innovation_data
                        SET officer_id = :officer_id,
                        is_manual_update = 1
                        WHERE id = :innovation_id
                    ";

                    DB::update($updateSql, [
                        'officer_id' => $officer->officer_id,
                        'innovation_id' => $innovation->innovation_id
                    ]);

                    $updatedCount++;
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Officer ID update completed. Total records updated: {$updatedCount}."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function DataCorrectionHundredDaysA()
    {
        DB::beginTransaction();
        try {
            // Step 1: Fetch all records from tbl_hundred_challenge_ltr_a with user_id mapping
            $hDaysA = "
            SELECT d.challenge_ltr_a_id, u.user_id, d.created_by, d.officer_id
            FROM tbl_hundred_challenge_ltr_a d
            LEFT JOIN view_users u ON u.user_id = d.created_by
        ";

            $hDaysAData = DB::select($hDaysA);

            $updatedCount = 0;

            foreach ($hDaysAData as $data) {
                // Step 2: Fetch officer_id from tbl_user_map for each user
                $officerSql = "
                SELECT mp.officer_id
                FROM tbl_users u
                INNER JOIN tbl_user_map mp ON mp.user_id = u.user_id
                WHERE mp.is_active = 'Y'
                AND mp.user_id = :user_id
                LIMIT 1
            ";

                $officer = DB::selectOne($officerSql, [
                    'user_id' => $data->user_id
                ]);

                if ($officer && $officer->officer_id) {
                    // Step 3: Update tbl_hundred_challenge_ltr_a with fetched officer_id
                    $updateSql = "
                    UPDATE tbl_hundred_challenge_ltr_a
                    SET officer_id = :officer_id,
                        is_manual_update = 1
                    WHERE challenge_ltr_a_id = :challenge_ltr_a_id
                ";

                    DB::update($updateSql, [
                        'officer_id' => $officer->officer_id,
                        'challenge_ltr_a_id' => $data->challenge_ltr_a_id
                    ]);

                    $updatedCount++;
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Officer ID update completed. Total records updated: {$updatedCount}."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Update failed: ' . $e->getMessage()
            ], 500);
        }
    }

     public function DataCorrectionHundredDaysB()
    {
        DB::beginTransaction();
        try {
            // Step 1: Fetch all records from tbl_hundred_challenge_ltr_b with user_id mapping
            $hDaysB = "
            SELECT d.challenge_ltr_b_id, u.user_id, d.created_by, d.officer_id
            FROM tbl_hundred_challenge_ltr_b d
            LEFT JOIN view_users u ON u.user_id = d.created_by
        ";

            $hDaysBData = DB::select($hDaysB);

            $updatedCount = 0;

            foreach ($hDaysBData as $data) {
                // Step 2: Fetch officer_id from tbl_user_map for each user
                $officerSql = "
                SELECT mp.officer_id
                FROM tbl_users u
                INNER JOIN tbl_user_map mp ON mp.user_id = u.user_id
                WHERE mp.is_active = 'Y'
                AND mp.user_id = :user_id
                LIMIT 1
            ";

                $officer = DB::selectOne($officerSql, [
                    'user_id' => $data->user_id
                ]);

                if ($officer && $officer->officer_id) {
                    // Step 3: Update tbl_hundred_challenge_ltr_a with fetched officer_id
                    $updateSql = "
                    UPDATE tbl_hundred_challenge_ltr_b
                    SET officer_id = :officer_id,
                        is_manual_update = 1
                    WHERE challenge_ltr_b_id = :challenge_ltr_b_id
                ";

                    DB::update($updateSql, [
                        'officer_id' => $officer->officer_id,
                        'challenge_ltr_b_id' => $data->challenge_ltr_b_id
                    ]);

                    $updatedCount++;
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Officer ID update completed. Total records updated: {$updatedCount}."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function DataCorrectionPopularService()
    {
        DB::beginTransaction();
        try {
            // Step 1: Fetch all records from PopularService with user_id mapping
            $popularService = "
            SELECT d.dep_pop_service_id, u.user_id, d.created_by, d.officer_id
            FROM tbl_department_popular_service d
            LEFT JOIN view_users u ON u.user_id = d.created_by
        ";

            $popularServiceData = DB::select($popularService);

            $updatedCount = 0;

            foreach ($popularServiceData as $data) {
                // Step 2: Fetch officer_id from tbl_user_map for each user
                $officerSql = "
                SELECT mp.officer_id
                FROM tbl_users u
                INNER JOIN tbl_user_map mp ON mp.user_id = u.user_id
                WHERE mp.is_active = 'Y'
                AND mp.user_id = :user_id
                LIMIT 1
            ";

                $officer = DB::selectOne($officerSql, [
                    'user_id' => $data->user_id
                ]);

                if ($officer && $officer->officer_id) {
                    // Step 3: Update PopularService with fetched officer_id
                    $updateSql = "
                    UPDATE tbl_department_popular_service
                    SET officer_id = :officer_id,
                        is_manual_update = 1
                    WHERE dep_pop_service_id = :dep_pop_service_id
                ";

                    DB::update($updateSql, [
                        'officer_id' => $officer->officer_id,
                        'dep_pop_service_id' => $data->dep_pop_service_id
                    ]);

                    $updatedCount++;
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Officer ID update completed. Total records updated: {$updatedCount}."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Update failed: ' . $e->getMessage()
            ], 500);
        }
    }

}
