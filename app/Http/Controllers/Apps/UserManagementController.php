<?php

namespace App\Http\Controllers\Apps;

use App\DataTables\UsersDataTable;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(UsersDataTable $dataTable)
  {
    return $dataTable->render('pages/apps.user-management.users.list');
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   */
  public function show(User $user)
  {
    return view('pages/apps.user-management.users.show', compact('user'));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(User $user)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, User $user)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(User $user)
  {
    //
  }

  public function select(Request $request)
  {
    $users = User::select('id', 'name as text');

    if ($request->search) {
      $users = $users->where('name', 'LIKE', '%' . $request->search . '%');
    }

    if ($exceptAttachedFrom = "App\\Models\\{$request->exceptAttachedFromModel}"::find($request->exceptAttachedFrom)) {
      $users = $users->whereNotIn('id', $exceptAttachedFrom->users()->select('users.id')->pluck('id'));
    }

    $users = $users->simplePaginate(5);

    return response()->json([
      'results' => $users->items(),
      'hasMorePages' => $users->hasMorePages()
    ]);
  }
}
