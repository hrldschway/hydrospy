<?php

namespace App\Http\Controllers\Apps;

use App\DataTables\UsersAssignedRoleDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleManagementController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    return view('pages/apps.user-management.roles.list');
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
  public function show(Role $role, UsersAssignedRoleDataTable $dataTable)
  {
    return $dataTable->with('role', $role)
      ->render('pages/apps.user-management.roles.show', compact('role'));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Role $role)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Role $role)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Role $role)
  {
    //
  }

  public function select(Request $request)
  {
    $roles = Role::select('id')
      ->selectRaw('CONCAT(UPPER(SUBSTRING(name, 1, 1)), LOWER(SUBSTRING(name, 2))) as text');

    if ($request->search) {
      $roles = $roles->where('name', 'LIKE', '%' . $request->search . '%');
    }

    if ($exceptAttachedFrom = "App\\Models\\{$request->exceptAttachedFromModel}"::find($request->exceptAttachedFrom)) {
      $roles = $roles->whereNotIn('id', $exceptAttachedFrom->roles()->select('roles.id')->pluck('id'));
    }

    $roles = $roles->orderBy('name')->simplePaginate(5);

    return response()->json([
      'results' => $roles->items(),
      'hasMorePages' => $roles->hasMorePages()
    ]);
  }
}
