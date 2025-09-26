<?php


namespace App\Http\Controllers;

use App\Rules\NoHtml;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Exception;
use App\Helpers\ImageCompressor;
use Illuminate\Support\Facades\Log;
use Str;



class EventController extends Controller
{
    public function event_create()
    {
        return view('admin.event.events-create', [
            'title' => 'Add Event'
        ]);
    }

    public function event_store(Request $request, FileUploadService $uploader)
    {
        $userId = session('user_id');
        $ip = $request->ip();

        $rules = [
            'event_title_en' => ['required', 'string', 'max:200'],
            'event_title_hi' => ['required', 'string', 'max:200'],
            'event_description_en' => ['nullable', 'string'],
            'event_description_hi' => ['nullable', 'string'],

            'cover_photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'dimensions:width=1280,height=768', 'max:150'], // KB
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png', 'dimensions:width=1280,height=768', 'max:150'],
            'pdf_document' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ];

        $messages = [
            'event_title_en.required' => 'Please enter the English title.',
            'event_title_hi.required' => 'Please enter the Hindi title.',

            'cover_photo.required' => 'Cover photo is required.',
            'cover_photo.image' => 'Cover must be an image.',
            'cover_photo.mimes' => 'Cover must be JPG or PNG.',
            'cover_photo.dimensions' => 'Cover must be exactly 1280×768 pixels.',
            'cover_photo.max' => 'Cover image must not exceed 150KB.',

            'photos.array' => 'Invalid gallery list.',
            'photos.max' => 'You can upload at most 4 photos.',
            'photos.*.image' => 'Each gallery file must be an image.',
            'photos.*.mimes' => 'Gallery images must be JPG or PNG.',
            'photos.*.dimensions' => 'Each gallery image must be exactly 1280×768 pixels.',
            'photos.*.max' => 'Each gallery image must not exceed 150KB.',

            'pdf_document.mimetypes' => 'Only PDF is allowed.',
            'pdf_document.max' => 'PDF must not exceed 2MB.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                if ($file && $file->getSize() <= 0) {
                    $validator->after(function ($v) {
                        $v->errors()->add('photos', 'One of the gallery images is empty.');
                    });
                }
            }
        }

        if ($validator->fails()) {
            Log::warning('Event Store (new schema) Validation Failed', [
                'user_id' => $userId,
                'ip' => $ip,
                'route' => $request->path(),
                'errors' => $validator->errors()->toArray(),
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = DB::transaction(function () use ($request, $uploader, $userId, $ip) {

                $eventId = DB::table('tbl_event_details')->insertGetId([
                    'event_title_en' => $request->input('event_title_en'),
                    'event_title_hi' => $request->input('event_title_hi'),
                    'event_description_en' => $request->input('event_description_en'),
                    'event_description_hi' => $request->input('event_description_hi'),
                    'fk_user_id' => $userId,
                    'created_by' => $userId,
                    'created_ip' => $ip,
                    'created_at' => now(),
                ]);

                // $eventCode = 'EVT' . str_pad($eventId, 6, '0', STR_PAD_LEFT);
                $eventCode = 'EVT00' . $eventId;
                DB::table('tbl_event_details')->where('id', $eventId)->update(['event_code' => $eventCode]);

                $uploadBase = 'Event/' . now()->format('Y-m-d') . "/{$eventCode}";

                $fileRows = [];

                // --- Cover Photo (required) ---
                if ($request->hasFile('cover_photo')) {
                    $cover = $request->file('cover_photo');

                    // $processed = ImageCompressor::compress($cover) ?? $cover;
                    $processed = ImageCompressor::compress($cover, driver: 'imagick') ?? $cover;

                    $resp = $uploader->upload($processed, $uploadBase, 'custom_private', 'Photo');
                    $fileRows[] = $this->makeFileRow($eventId, 'Event', 'Cover', 'tbl_event_details', $resp, $userId, $ip);
                }

                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photo) {
                        if (!$photo)
                            continue;
                        // $processed = ImageCompressor::compress($photo) ?? $photo;
                        $processed = ImageCompressor::compress($photo, driver: 'imagick') ?? $photo;

                        $resp = $uploader->upload($processed, $uploadBase, 'custom_private', 'Photo');
                        $fileRows[] = $this->makeFileRow($eventId, 'Event', 'Gallery', 'tbl_event_details', $resp, $userId, $ip);
                    }
                }

                if ($request->hasFile('pdf_document')) {
                    $pdf = $request->file('pdf_document');
                    $resp = $uploader->upload($pdf, $uploadBase, 'custom_private');
                    $fileRows[] = $this->makeFileRow($eventId, 'Event', 'PDF', 'tbl_event_details', $resp, $userId, $ip);
                }

                if (!empty($fileRows)) {
                    DB::table('tbl_file_uploads')->insert($fileRows);
                }

                return ['event_id' => $eventId, 'event_code' => $eventCode];
            });

            return response()->json([
                'status' => true,
                'message' => 'Event saved successfully.',
                'event_id' => $result['event_id'],
                'event_code' => $result['event_code'],
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Event Store (new schema) Error', [
                'user_id' => $userId,
                'ip' => $ip,
                'route' => $request->path(),
                'ex' => get_class($e),
                'msg' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function makeFileRow(int $eventId, string $moduleType, string $eventFileType, string $parentTable, array $uploadResp, ?int $userId, string $ip): array
    {
        return [
            'module_type' => $moduleType,
            'fk_event_id' => $eventId,
            'event_file_type' => $eventFileType,
            'parent_table' => $parentTable,
            'file_name' => $uploadResp['file_name'] ?? null,
            'file_path' => $uploadResp['file_path'] ?? null,
            'file_size' => $uploadResp['file_size'] ?? null,
            'file_type' => $uploadResp['file_type'] ?? null,
            'created_at' => now(),
            'created_by' => $userId,
            'created_ip' => $ip,
        ];
    }

    public function event_list()
    {
        return view('admin.event.events-list', [
            'title' => 'Event List'
        ]);
    }

    public function event_list_data(Request $request)
    {
        // DataTables params
        $draw = intval($request->input('draw', 1));
        $start = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        if ($length === -1) {
            $length = 1000;
        } // safety cap

        $event_code = trim((string) $request->input('event_code', ''));
        $search     = trim((string) data_get($request->input('search', []), 'value', ''));

        $orderColIdx = (int) ($request->input('order.0.column', 6));
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $orderMap = [
            1 => 'e.event_code',
            2 => 'e.event_title_en',
            3 => 'e.event_title_hi',
            4 => 'e.created_at',
        ];
        $orderBy = $orderMap[$orderColIdx] ?? 'e.created_at';

        $base = DB::table('tbl_event_details as e');
        $base->where('e.is_deleted', 0);

        // Total (after base constraints)
        $recordsTotal = (clone $base)->count('e.id');

        // Filter by event_code
        if ($event_code !== '') {
            $base->where('e.event_code', 'like', '%' . $event_code . '%');
        }

        if ($search !== '') { // <-- NEW
            $base->where(function ($q) use ($search) {
                $q->where('e.event_code', 'like', "%{$search}%")
                  ->orWhere('e.event_title_en', 'like', "%{$search}%")
                  ->orWhere('e.event_title_hi', 'like', "%{$search}%");
            });
        }

        // Filtered count
        $recordsFiltered = (clone $base)->count('e.id');

        // Page data
        $rows = $base->select([
            'e.id',
            'e.event_code',
            'e.event_title_en',
            'e.event_title_hi',
            'e.event_description_en',
            'e.event_description_hi',
            'e.is_deleted',
            'e.created_at',
        ])
            ->orderBy($orderBy, $orderDir)
            ->offset($start)
            ->limit($length)
            ->get();

        $data = [];
        $sn = $start + 1;
        foreach ($rows as $r) {
            $data[] = [
                'sn' => $sn++,
                'event_code' => (string) $r->event_code,
                'event_title_en' => (string) ($r->event_title_en ?? ''),
                'event_title_hi' => (string) ($r->event_title_hi ?? ''),
                'event_description_en' => (string) ($r->event_description_en ?? ''),
                'event_description_hi' => (string) ($r->event_description_hi ?? ''),
                'created_at' => $r->created_at ? date('d-m-Y H:i', strtotime($r->created_at)) : '',
                'id' => (int) $r->id,
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function event_show($id)
    {
        $id = (int) $id;
        $event = DB::table('tbl_event_details')->where('id', $id)->first();
        if (!$event) {
            return response()->json(['status' => false, 'message' => 'Event not found.'], 404);
        }

        $files = DB::table('tbl_file_uploads')
            ->select('event_file_type', 'file_name', 'file_path', 'file_type', 'file_size')
            ->where('fk_event_id', $id)
            ->get();

        $cover = null;
        $gallery = [];
        $pdf = null;
        foreach ($files as $f) {
            $url = asset('custom-files/' . $f->file_path);

            if (!$url)
                continue;
            if ($f->event_file_type === 'Cover') {
                $cover = $url;
            } elseif ($f->event_file_type === 'Gallery') {
                $gallery[] = $url;
            } elseif ($f->event_file_type === 'PDF') {
                $pdf = $url;
            }
        }

        return response()->json([
            'status' => true,
            'event' => [
                'id' => $event->id,
                'event_code' => $event->event_code,
                'event_title_en' => $event->event_title_en,
                'event_title_hi' => $event->event_title_hi,
                'event_description_en' => $event->event_description_en,
                'event_description_hi' => $event->event_description_hi,
                'is_deleted' => (int) $event->is_deleted,
                'created_at' => $event->created_at ? date('d-m-Y H:i', strtotime($event->created_at)) : '',
                'fk_user_id' => $event->fk_user_id,
            ],
            'files' => [
                'cover' => $cover,
                'gallery' => $gallery,
                'pdf' => $pdf,
            ],
        ]);
    }

    public function event_toggle_delete(Request $request, $id)
    {
        $id = (int) $id;
        $row = DB::table('tbl_event_details')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['status' => false, 'message' => 'Event not found.'], 404);
        }
        DB::table('tbl_event_details')->where('id', $id)->update([
            'is_deleted' => 1,
            'updated_at' => now(),
            'updated_by' => (int) session('user_id'),
            'updated_ip' => $request->ip(),
            'deleted_at' => now(),
            'deleted_by' => session('user_id'),
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully.',
        ]);
    }

    public function events_index(Request $request)
    {
        $eventCode = trim((string) $request->get('event_code', ''));
        $isDeleted = $request->has('is_deleted') ? (int) $request->get('is_deleted') : 0; // default 0
        $page = max(1, (int) $request->get('page', 1));
        $perPage = min(100, max(1, (int) $request->get('per_page', 10)));

        // Base query
        $eventsQuery = DB::table('tbl_event_details as e')
            ->select(
                'e.id',
                'e.event_code',
                'e.event_title_en',
                'e.event_title_hi',
                'e.event_description_en',
                'e.event_description_hi',
                'e.is_deleted',
                'e.created_at'
            )
            ->when($eventCode !== '', fn($q) => $q->where('e.event_code', 'like', "%{$eventCode}%"))
            ->when($isDeleted !== null, fn($q) => $q->where('e.is_deleted', $isDeleted));

        $total = (clone $eventsQuery)->count();

        $events = $eventsQuery
            ->orderByDesc('e.created_at')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get();

        if ($events->isEmpty()) {
            return response()->json([
                'status' => true,
                'data' => [],
                'meta' => ['total' => 0, 'page' => $page, 'per_page' => $perPage, 'pages' => 0],
            ]);
        }

        // Get files for these events
        $ids = $events->pluck('id')->all();

        $files = DB::table('tbl_file_uploads')
            ->select('fk_event_id', 'event_file_type', 'file_path')
            ->whereIn('fk_event_id', $ids)
            ->get();

        // Index files by event id
        $byEvent = [];
        foreach ($files as $f) {
            $openUrl = asset('custom-files/' . $f->file_path);


            $byEvent[$f->fk_event_id] ??= ['cover' => null, 'gallery' => [], 'pdf' => null];

            if ($f->event_file_type === 'Cover' && !$byEvent[$f->fk_event_id]['cover']) {
                $byEvent[$f->fk_event_id]['cover'] = $openUrl;
            } elseif ($f->event_file_type === 'Gallery') {
                $byEvent[$f->fk_event_id]['gallery'][] = $openUrl;
            } elseif ($f->event_file_type === 'PDF' && !$byEvent[$f->fk_event_id]['pdf']) {
                $byEvent[$f->fk_event_id]['pdf'] = $openUrl;
            }
        }

        // No start/end dates in your schema—use created_at as the label
        $fmtDate = fn($d) => $d ? date('d-m-Y', strtotime($d)) : '';

        $data = $events->map(function ($e) use ($byEvent, $fmtDate) {
            $files = $byEvent[$e->id] ?? ['cover' => null, 'gallery' => [], 'pdf' => null];

            $title = $e->event_title_en ?? $e->event_title_hi ?? '';
            $desc = $e->event_description_en ?? $e->event_description_hi ?? '';

            return [
                'id' => $e->id,
                'event_code' => $e->event_code,
                'title' => $title,
                'description' => $desc,
                'event_date_label' => $fmtDate($e->created_at),
                'is_deleted' => (int) $e->is_deleted,
                'cover' => $files['cover'],
                'gallery' => $files['gallery'],
                'pdf' => $files['pdf'],
            ];
        })->values();

        return response()->json([
            'status' => true,
            'data' => $data,
            'meta' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $perPage,
                'pages' => (int) ceil($total / $perPage),
            ],
        ]);
    }

}
