<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 
use Illuminate\Foundation\Validation\ValidatesRequests;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource for the user's entity.
     */
    use AuthorizesRequests, ValidatesRequests;

    public function index(): JsonResponse
    {
        // Get the logged-in user from the 'api' guard
        $user = Auth::guard('api')->user();

        // Authorize that this user can view any departments
        $this->authorize('viewAny', Department::class);

        // Get all departments that belong to this user's entity
        $departments = Department::where('entity_id', $user->entity_id)->get();

        return response()->json($departments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        
        // Authorize that this user can create a department
        $this->authorize('create', Department::class);

        // Create the department, merging the user's entity_id into the request data
        $department = Department::create([
            'entity_id' => $user->entity_id,
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status ?? 'active',
        ]);

        return response()->json($department, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department): JsonResponse
    {
        // Authorize that the user can view this specific department
        $this->authorize('view', $department);

        return response()->json($department);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, Department $department): JsonResponse
    {
        // Authorize that the user can update this department
        $this->authorize('update', $department);

        $department->update($request->validated());

        return response()->json($department);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department): JsonResponse
    {
        // Authorize that the user can delete this department
        $this->authorize('delete', $department);

        $department->delete();

        return response()->json(null, 204); // 204 No Content
    }
}