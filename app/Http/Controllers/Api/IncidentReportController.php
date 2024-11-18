<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\IncidentReportCollection;
use App\Http\Resources\IncidentReportResource;
use App\Http\Resources\CommentCollection;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\IncidentReport;
use App\Models\Scopes\AddressScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Closure;

class IncidentReportController extends Controller
{
  public function create(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [
        'details' => ['required', function (string $attr, string $value, Closure $fail) use ($request) {
          if ($alreadyExists = IncidentReport::where('details', $value)
            ->where('latitude', $request->latitude)
            ->where('longitude', $request->longitude)
            ->where('report_at', $request->report_at)
            ->exists()
          ) {
            $fail('The incident has already been reported.');
          }
        }],
        'report_at' => ['bail', 'required', 'date_format:Y-m-d H:i:s'],
        'latitude' => ['bail', 'required', 'numeric'],
        'longitude' => ['bail', 'required', 'numeric']
      ]);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }

      DB::beginTransaction();
      $incidentReport = new IncidentReport();
      $incidentReport->user_id = object_get($request->user(), 'id');
      $incidentReport->fill($validator->validated());
      $incidentReport->media = json_encode([]);
      $incidentReport->save();
      DB::commit();

      return response()->json([
        'message' => 'The incident report has been created successfully.',
        'data' => new IncidentReportResource($incidentReport)
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Please try again.',
        'error' => $th->getMessage()
      ], 500);
    }
  }

  public function show(Request $request)
  {
    if ($incidentReport = IncidentReport::where('id', $request->incidentReport)
      ->withoutGlobalScopes([AddressScope::class])->first()
    ) {
      return response()->json(new IncidentReportResource($incidentReport));
    }
    return response()->json([
      'message' => "Incident report doesn't exists."
    ], 404);
  }

  public function index(Request $request)
  {
    $perPage = $request->per_page ?? 15;

    $incidentReports = IncidentReport::withoutGlobalScopes([AddressScope::class])
      ->where('user_id', $request->user()->id)
      ->orderByDesc('report_at')
      ->paginate($perPage);

    return response()->json(new IncidentReportCollection($incidentReports));
  }

  public function comments(Request $request)
  {
    $perPage = $request->per_page ?? 15;

    $comments = Comment::where('commentable_id', $request->incidentReport)
      ->where('commentable_type', IncidentReport::class);

    if ($request->search) {
      $comments->where('content', 'like', '%' . $request->search . '%');
    }

    $comments = $comments->with('user')->latest()->paginate($perPage);

    return response()->json(new CommentCollection($comments));
  }

  public function storeComment(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'content' => ['required', 'string']
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    try {
      DB::beginTransaction();
      $comment = new Comment();
      $comment->fill($validator->validated());
      $comment->commentable_id = $request->incidentReport;
      $comment->commentable_type = IncidentReport::class;
      $comment->user_id = object_get($request->user(), 'id');
      $comment->save();
      DB::commit();

      return response()->json([
        'message' => 'Comment has been created successfully.',
        'data' => new CommentResource($comment->load('user'))
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Please try again.',
        'error' => $th->getMessage()
      ], 500);
    }
  }

  public function attachUploadcareFiles(Request $request)
  {
    if ($incidentReport = IncidentReport::where('id', $request->incidentReport)
      ->withoutGlobalScopes([AddressScope::class])->first()
    ) {
      $incidentReport->media = json_encode($request->media);
      $incidentReport->save();

      return response()->json([
        'data' => new IncidentReportResource($incidentReport),
        'message' => 'Files are now associated with incident report.'
      ]);
    }
    return response()->json([
      'message' => "Incident report doesn't exists."
    ], 404);
  }
}
