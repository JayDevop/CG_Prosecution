<?php

namespace App\Http\Controllers;

use App\Rules\NoHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\FuncCall;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public static function getDateTimeFormat()
    {
        $currentDateTime = Carbon::now();
        $formattedDate = $currentDateTime->format('Y-m-d H:i:s');

        return $formattedDate;
    }

    //===========================================================================

    public function add_notification()
    {
        $title = "Add New Notification";

        $notificationtypes = DB::table('master_notification_types')->get();

        return view('admin.notification.add-notification', compact('notificationtypes', 'title'));
    }

    public function notifications_list()
    {
        $title = "Notification List";

        $notificationtypes = DB::table('master_notification_types')->get();

        return view('admin.notification.notification-list', compact('notificationtypes', 'title'));
    }

    public function save_notification(Request $request)
    {
        $userId = session('user_id');

        $validated = $request->validate([
            'title_en' => 'required|string|max:500',
            'title_hi' => 'required|string|max:500',
            'type' => 'required',
            'publish_date' => 'required',
            'descr_en' => 'nullable',
            'descr_hi' => 'nullable',
            'subcategory' => 'nullable',

            // 'url_path' => 'required_without:upload_file|nullable|url',
            // 'upload_file' => 'required_without:url_path|nullable|file|mimes:pdf|max:5120', // PDF only, max 5MB
        ], [
            'title_en.required' => 'Title (English) cannot be empty',
            'title_en.max' => 'Title (English) must not exceed 500 characters',

            'title_hi.required' => 'Title (Hindi) cannot be empty',
            'title_hi.max' => 'Title (Hindi) must not exceed 500 characters',

            'type.required' => 'Please select a type.',

            'publish_date.required' => 'Publish Date is required.',
            'publish_date.date' => 'Publish Date must be a valid date/time.',
            'publish_date.before_or_equal' => 'Publish Date cannot be in the future.',

            'url_path.required_without' => 'URL is required when file is not provided.',
            'url_path.url' => 'Please enter a valid URL (must start with http:// or https://).',

            'upload_file.required_without' => 'File is required when URL is not provided.',
            'upload_file.file' => 'The uploaded file must be a valid file.',
            'upload_file.mimes' => 'The uploaded file must be a file of type: pdf.',
            'upload_file.max' => 'The uploaded file must not be greater than 5 MB.',
        ]);

        $formattedDate = $this->getDateTimeFormat();

        $notificationType = $request->type;
        $parts = explode('_', $notificationType);
        $subType = strtolower($parts[0]);
        $notification_type_name = $parts[1];

        $arrayTblNotification = [
            'title_en' => $validated['title_en'],
            'title_hi' => $validated['title_hi'],
            'type' => $subType,
            'created_by' => $userId,
            'create_datetime' => $formattedDate,
            'created_ip' => $request->ip(),
        ];

        DB::beginTransaction();
        try {
            $notificationID = DB::table('tbl_notification')->insertGetId($arrayTblNotification);

            $notificationFile = null;
            $fileSizeKb = null;
            $extension_file = null;
            $notificationFilePath = null;

            if ($request->hasFile('upload_file') && !empty($notificationID)) {
                $file = $request->file('upload_file');
                $fileSize = $file->getSize();

                // Convert bytes to kilobytes (optional)
                $fileSizeKb = round($fileSize / 1024, 10);
                $extension_file = $file->getClientOriginalExtension();

                $notificationFile = 'Doc_' . now()->format('YmdHis') . '_' . Str::uuid() . '.' . $file->getClientOriginalExtension();

                $baseFolder = $notification_type_name;

                $publishDate = Carbon::parse($request->input('publish_date'));
                $folder_name_by_date = $publishDate->format('Y-m-d');
                $directoryName = "{$baseFolder}/{$folder_name_by_date}";
                $disk = Storage::disk('custom_private');

                if (!$disk->exists($directoryName)) {
                    $disk->makeDirectory($directoryName);
                }

                $notificationFilePath = $file->storeAs($directoryName, $notificationFile, 'custom_private');
                if (!($notificationFilePath && Storage::disk('custom_private')->exists($notificationFilePath))) {
                    return redirect()->back()->with('failed', 'File upload failed. Please try again.');
                }
            }

            $arrayTblNotificationDetails = [
                'notification_id' => $notificationID,
                'heading_en' => $validated['title_en'],
                'heading_hi' => $validated['title_hi'],
                'description_en' => $request['descr_en'],
                'description_hi' => $request['descr_hi'],
                'publish_date' => $request['publish_date'],
                'url' => $request['url_path'],
                'files_and_docs' => $notificationFilePath,
                'file_type' => $extension_file,
                'file_size' => $fileSizeKb,
                'fk_sub_notification_id' => $request->subcategory,
                'is_active' => 'Y',
                'approval_status' => 'APPROVED',
                'created_by' => $userId,
                'created_ip' => $request->ip(),
                'is_deleted' => 'N',
            ];

            DB::table('tbl_notification_details')->insert($arrayTblNotificationDetails);
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Notification Saved Successfully!',
            ], 200);
        } catch (\Throwable $exception) {
            dd($exception);
            Log::debug($exception->getMessage());
            DB::rollBack();
            return response()->json([
                'status' => true,
                'message' => 'Notification Saving Failed!',
            ], 500);
        }
    }

    public function fetch_notification_list(Request $request)
    {
        $draw = intval($request->input('draw'));
        $start = intval($request->input('start'));
        $length = intval($request->input('length'));
        $search = $request->input('search.value');

        $query = DB::table('tbl_notification')
            ->leftJoin('tbl_users', 'tbl_notification.created_by', '=', 'tbl_users.user_id')
            ->join('master_notification_types', 'tbl_notification.type', '=', 'master_notification_types.id')
            ->select([
                'tbl_notification.id AS notification_id',
                'tbl_notification.title_en',
                'tbl_notification.title_hi',
                'tbl_notification.created_by',
                'tbl_notification.create_datetime',
                'tbl_notification.is_published',
                'master_notification_types.type_en',
                'master_notification_types.id as notification_type_id',
                'tbl_users.user_code',
            ]);

        // Global search (from DataTable)
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('tbl_notification.title_en', 'like', "%$search%")
                    ->orWhere('tbl_notification.title_hi', 'like', "%$search%")
                    ->orWhere('master_notification_types.type_en', 'like', "%$search%");
            });
        }

        if ($request->filled('notification_type_id')) {
            $query->where('tbl_notification.type', $request->notification_type_id);
        }

        $recordsFiltered = $query->count();

        $data = $query->orderByDesc('tbl_notification.create_datetime')
            ->skip($start)
            ->take($length)
            ->get();

        $recordsTotal = DB::table('tbl_notification')->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);

    }

    public function show_each_notification_details($notificationId)
    {
        $topTitle = "Notification Details";

        $title = DB::table('tbl_notification')
            ->where('id', $notificationId)
            ->value('title_en');

        $notificationDetails = DB::table('tbl_notification')
            ->join('tbl_notification_details', function ($join) use ($notificationId) {
                $join->on('tbl_notification.id', '=', 'tbl_notification_details.notification_id')
                    ->where('tbl_notification_details.notification_id', '=', $notificationId)
                    ->where('tbl_notification_details.approval_status', '!=', 'REJECTED')
                    ->where('tbl_notification_details.is_deleted', 'N');
            })
            ->leftJoin('tbl_users', function ($join) {
                $join->on('tbl_notification_details.created_by', '=', 'tbl_users.user_id');
            })
            ->orderByDesc('tbl_notification.create_datetime')
            ->get();

        return view('admin.notification.notification-details', compact(['notificationDetails', 'title', 'topTitle', 'notificationId']));
    }

    public function download($filename)
    {
        $filename = base64_decode($filename);
        $filePath = Storage::disk('custom_private')->path($filename);
        // $rootPath = config('filesystems.disks.custom_private.root');
        // $finalFilePath = $rootPath . $filename;

        // Check if the file exists
        if (!file_exists($filePath)) {
            abort(404, 'File not found.');
        }

        return response()->download($filePath);
    }

    public function toggleParentNotificationPublish(Request $request, $id)
    {
        $data = $request->validate([
            'is_published' => 'required|in:Y,N',
        ]);

        $row = DB::table('tbl_notification')
            ->where('id', $id)
            ->first();

        if (!$row) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found',
            ], 404);
        }

        $userId = session('user_id');

        DB::table('tbl_notification')
            ->where('id', $id)
            ->update([
                'is_published' => $data['is_published'],
                'updated_by' => $userId,
                'updated_ip' => $request->ip(),
                'updated_datetime' => now(),
            ]);

        return response()->json([
            'success' => true,
            'id' => (int) $id,
            'is_published' => $data['is_published'],
        ]);
    }

    public function save_child_notification(Request $request, $notificationId)
    {
        // Increase PHP upload limits just for this request
        ini_set('upload_max_filesize', '10M');
        ini_set('post_max_size', '12M');
        ini_set('memory_limit', '128M'); // optional but recommended
        ini_set('max_execution_time', '300'); // in seconds

        $userId = session('user_id');

        $validated = $request->validate([
            'heading_en' => 'required|string|max:500',
            'heading_hi' => 'required|string|max:500',
            'description_en' => 'nullable',
            'description_hi' => 'nullable',
            'publish_date' => 'required|date|before_or_equal:now',

            'url_path'     => 'required_without:upload_file|nullable|url',
            'upload_file'  => 'required_without:url_path|nullable|file|mimes:pdf|max:8120', // 8 MB
        ], [
            'heading_en.required' => 'Heading (English) cannot be empty',
            'heading_en.max' => 'Heading (English) must not exceed 500 characters',

            'heading_hi.required' => 'Heading (Hindi) cannot be empty',
            'heading_hi.max' => 'Heading (Hindi) must not exceed 500 characters',

            'publish_date.required' => 'Publish Date is required.',
            'publish_date.date' => 'Publish Date must be a valid date/time.',
            'publish_date.before_or_equal' => 'Publish Date cannot be in the future.',

            'url_path.required_without' => 'URL is required when file is not provided.',
            'url_path.url' => 'Please enter a valid URL (must start with http:// or https://).',

            'upload_file.required_without' => 'File is required when URL is not provided.',
            'upload_file.file' => 'The uploaded file must be a valid file.',
            'upload_file.mimes' => 'The uploaded file must be a file of type: pdf.',
            'upload_file.max' => 'The uploaded file must not be greater than 8 MB.',
        ]);

        $parent = DB::table('tbl_notification as n')
            ->leftJoin('master_notification_types as t', 't.id', '=', 'n.type')
            ->where('n.id', $notificationId)
            ->select('n.id', 'n.department_id', 'n.type', 't.type_en')
            ->first();

        if (!$parent) {
            return response()->json([
                'status' => false,
                'message' => 'Parent notification not found.',
            ], 404);
        }

        $notificationTypeName = $parent->type_en;
        $departmentId = $parent->department_id;

        $filePath = null;
        $fileSizeKb = null;
        $fileExt = null;

        if ($request->hasFile('upload_file')) {
            $errorCode = $request->file('upload_file')->getError();
            if ($errorCode !== UPLOAD_ERR_OK) {
                $errorMessages = [
                    UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
                    UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive specified in the HTML form.',
                    UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                    UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder on the server.',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
                ];

                return response()->json([
                    'status' => false,
                    'message' => $errorMessages[$errorCode] ?? 'Unknown upload error.',
                ], 400);
            }
            $file = $request->file('upload_file');
            $fileSizeKb = round($file->getSize() / 1024, 10);
            $fileExt = $file->getClientOriginalExtension();

            $generatedName = 'Doc_' . now()->format('YmdHis') . '_' . \Illuminate\Support\Str::uuid() . '.' . $fileExt;

            $baseFolder = $notificationTypeName;

            $publishDate = Carbon::parse($request->input('publish_date'));
            $folder_name_by_date = $publishDate->format('Y-m-d');

            $directory = "{$baseFolder}/{$folder_name_by_date}";
            $disk = \Illuminate\Support\Facades\Storage::disk('custom_private');

            if (!$disk->exists($directory)) {
                $disk->makeDirectory($directory);
            }

            $stored = $file->storeAs($directory, $generatedName, 'custom_private');
            if (!($stored && $disk->exists($stored))) {
                return response()->json([
                    'status' => false,
                    'message' => 'File upload failed. Please try again.',
                ], 500);
            }
            $filePath = $stored;
        }

        try {
            DB::table('tbl_notification_details')->insert([
                'notification_id' => $notificationId,
                'heading_en' => $validated['heading_en'],
                'heading_hi' => $validated['heading_hi'],
                'description_en' => $request->input('description_en'),
                'description_hi' => $request->input('description_hi'),
                'publish_date' => $request->input('publish_date'),
                'url' => $request->input('url_path'),
                'files_and_docs' => $filePath,
                'file_type' => $fileExt,
                'file_size' => $fileSizeKb,
                'is_active' => 'Y',
                'approval_status' => 'APPROVED',
                'created_by' => $userId,
                'created_ip' => $request->ip(),
                'is_deleted' => 'N',
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Notification Saved Successfully!',
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('save_child_notification failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function toggleNotificationPublish($id, Request $request)
    {
        $new = $request->input('is_published') === 'Y' ? 'Y' : 'N';
        $userId = session('user_id');

        DB::table('tbl_notification_details')
            ->where('id', $id)
            ->update([
                'is_published' => $new,
                'updated_datetime' => now(),
                'updated_by' => $userId,
                'updated_ip' => $request->ip(),
            ]);

        return response()->json(['status' => 'success', 'is_published' => $new]);
    }

    public function deleteNotificationDetail($id, Request $request)
    {
        $userId = session('user_id');

        $updated = DB::table('tbl_notification_details')
            ->where('id', $id)
            ->where('is_deleted', 'N')
            ->update([
                'is_deleted' => 'Y',
                'deleted_by' => $userId,
                'deleted_datetime' => now(),
                'updated_by' => $userId,
                'updated_datetime' => now(),
                'updated_ip' => $request->ip(),
            ]);

        if ($updated) {
            return response()->json([
                'status' => 'success',
                'message' => 'Notification deleted successfully.'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Nothing to delete or already deleted.'
        ], 422);
    }

    public function updateNotificationDetail(Request $request, $id)
    {
        $userId = session('user_id');

        $existing = DB::table('tbl_notification_details')->where('id', $id)->where('is_deleted', 'N')->first();
        if (!$existing) {
            return response()->json([
                'status' => 'error',
                'message' => 'Record not found or deleted.'
            ], 404);
        }

        $parent = DB::table('tbl_notification as n')
            ->leftJoin('master_notification_types as t', 't.id', '=', 'n.type')
            ->where('n.id', $existing->notification_id)
            ->select('n.id', 'n.department_id', 'n.type', 't.type_en')
            ->first();

        if (!$parent) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parent notification not found.'
            ], 404);
        }

        $validated = $request->validate([
            'heading_en' => 'required|string|max:500',
            'heading_hi' => 'required|string|max:500',
            'description_en' => 'nullable',
            'description_hi' => 'nullable',
            'url_path' => 'nullable|url',
            'upload_file' => 'nullable|file|mimes:pdf|max:5120', // 5 MB
        ], [
            'heading_en.required' => 'Heading (English) cannot be empty',
            'heading_en.max' => 'Heading (English) must not exceed 500 characters',
            'heading_hi.required' => 'Heading (Hindi) cannot be empty',
            'heading_hi.max' => 'Heading (Hindi) must not exceed 500 characters',
            'url_path.url' => 'Please enter a valid URL (must start with http:// or https://).',
            'upload_file.mimes' => 'Only PDF files are allowed.',
            'upload_file.max' => 'The uploaded file must not be greater than 5 MB.',
        ]);

        $newUrl = trim((string) ($request->input('url_path') ?? ''));
        $hasNewFile = $request->hasFile('upload_file');

        $radio = $request->input('mode'); // 'url' | 'file' | null
        if (!$radio) {
            if ($hasNewFile)
                $radio = 'file';
            elseif ($newUrl !== '')
                $radio = 'url';
            else
                $radio = ($existing->files_and_docs ? 'file' : 'url');
        }

        $willHaveUrl = ($radio === 'url') ? ($newUrl !== '' ? $newUrl : $existing->url) : null;
        $willHaveFile = ($radio === 'file') ? ($hasNewFile ? 'new_file' : ($existing->files_and_docs ? 'keep_existing' : null)) : null;

        if (!$willHaveUrl && !$willHaveFile) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please provide either a URL or a PDF file.'
            ], 422);
        }

        $filePath = $existing->files_and_docs;
        $fileSizeKb = $existing->file_size;
        $fileExt = $existing->file_type;

        $publishDate = $existing->publish_date ? Carbon::parse($existing->publish_date) : Carbon::now();

        $notificationTypeName = $parent->type_en;
        $baseFolder = $notificationTypeName;
        $folder_name_by_date = $publishDate->format('Y-m-d');
        $directory = "{$baseFolder}/{$folder_name_by_date}";
        $disk = Storage::disk('custom_private');

        try {
            DB::beginTransaction();

            if ($radio === 'url') {
                if (!empty($existing->files_and_docs) && $disk->exists($existing->files_and_docs)) {
                    $disk->delete($existing->files_and_docs);
                }
                $filePath = null;
                $fileExt = null;
                $fileSizeKb = null;
            }

            if ($radio === 'file') {
                if ($hasNewFile) {
                    if (!empty($existing->files_and_docs) && $disk->exists($existing->files_and_docs)) {
                        $disk->delete($existing->files_and_docs);
                    }
                    $file = $request->file('upload_file');
                    $fileSizeKb = round($file->getSize() / 1024, 10);
                    $fileExt = $file->getClientOriginalExtension();
                    $generatedName = 'Doc_' . now()->format('YmdHis') . '_' . Str::uuid() . '.' . $fileExt;

                    if (!$disk->exists($directory)) {
                        $disk->makeDirectory($directory);
                    }
                    $stored = $file->storeAs($directory, $generatedName, 'custom_private');
                    if (!($stored && $disk->exists($stored))) {
                        DB::rollBack();
                        return response()->json([
                            'status' => 'error',
                            'message' => 'File upload failed. Please try again.',
                        ], 500);
                    }
                    $filePath = $stored;
                }
            }

            $update = [
                'heading_en' => $validated['heading_en'],
                'heading_hi' => $validated['heading_hi'],
                'description_en' => $request->input('description_en'),
                'description_hi' => $request->input('description_hi'),
                'updated_by' => $userId,
                'updated_ip' => $request->ip(),
                'updated_datetime' => now(),
            ];

            if ($radio === 'url') {
                $update['url'] = $newUrl !== '' ? $newUrl : $existing->url;
                $update['files_and_docs'] = null;
                $update['file_type'] = null;
                $update['file_size'] = null;
            } else {
                $update['url'] = null;
                $update['files_and_docs'] = $filePath;
                $update['file_type'] = $fileExt;
                $update['file_size'] = $fileSizeKb;
            }

            DB::table('tbl_notification_details')->where('id', $id)->update($update);

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Notification updated successfully.'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('updateNotificationDetail failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong while updating.'
            ], 500);
        }
    }

    // NotificationController.php
    public function getSubcategories($id)
    {
        $subcategories = DB::table('master_sub_notifications')
            ->where('fk_master_notify_type', $id)
            ->get();

        return response()->json($subcategories);
    }


}
