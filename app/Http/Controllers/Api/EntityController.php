<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEntityRequest; // We will create this next
use App\Models\Entity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class EntityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AuthorizesRequests, ValidatesRequests;
    public function index(): JsonResponse
    {
        // TODO: Add policy to scope this to user's allowed entities
        $entities = Entity::with('children')->get();
        return response()->json($entities);
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreEntityRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['parent_id'])) {
            // --- LOGIC FOR CREATING A CHILD ENTITY ---

            // 1. Manually check the 'api' guard for a user from the token
            $user = Auth::guard('api')->user();

            if (!$user) {
                // No user could be found for the token.
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // 2. Set this user as the *current* user for this request
            // This allows the authorize() helper to work correctly.
            Auth::setUser($user);

            // 3. Must be an 'admin' (using EntityPolicy)
            $this->authorize('create', Entity::class); 

            // 4. Must be creating a child for their OWN entity
            if ($data['parent_id'] != $user->entity_id) {
                return response()->json([
                    'message' => 'Forbidden. You can only create child entities for your own company.'
                ], 403);
            }

        } else {
            // --- LOGIC FOR CREATING A PARENT ENTITY (SIGN UP) ---
            // This is a public action, no auth is needed.
            // The EntityObserver will handle creating the user.
        }

        // Use a transaction to ensure Entity and User (from observer) are created together
        try {
            DB::beginTransaction();

            $entity = Entity::create($data); 
            // The EntityObserver fires here automatically.

            DB::commit();

            // Return the entity, and load the 'user' relationship if it was created
            return response()->json($entity->load('user'), 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create entity.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Entity $entity): JsonResponse
    {
        // TODO: Add policy to check if user can view this entity
        return response()->json($entity->load('parent', 'children', 'user', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Entity $entity): JsonResponse
    {
        // TODO: Add policy and validation (e.g., UpdateEntityRequest)
        // You should validate the request data first
        $entity->update($request->all()); 
        return response()->json($entity);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entity $entity): JsonResponse
    {
        // TODO: Add policy to check if user can delete this
        $entity->delete();
        return response()->json(null, 204);
    }
}