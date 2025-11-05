<?php

namespace App\Observers;

use App\Models\Entity;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EntityObserver
{
    /**
     * Handle the Entity "created" event.
     */
    public function created(Entity $entity): void
    {
        // We only create a user if it's a PARENT entity (no parent_id)
        if (is_null($entity->parent_id)) {

            // Generate a temporary password
            $tempPassword = Str::random(10);

            // Create the corresponding user
            $user = User::create([
                'entity_id' => $entity->id, // Link the user to this new entity
                'name'      => $entity->name,
                'email'     => $entity->email,
                'password'  => Hash::make($tempPassword),
                'role'      => 'admin', // Parent entity user is an 'admin'
                'status'    => 'active',
            ]);

            // IMPORTANT: For development, log the password.
            // In production, you would email this to the user.
            Log::info("Created admin user for entity {$entity->name}. Email: {$user->email}, Temp Password: $tempPassword");

            // TODO in production:
            // Mail::to($user->email)->send(new WelcomeEmail($tempPassword));
        }
    }
}