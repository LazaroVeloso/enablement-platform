<?php

namespace App\Policies;

use App\Models\Trilhas;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TrilhasPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isGestor() || $user->isAssociado();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Trilhas $trilha): Response
    {
        if ($user->isGestor()) {
            if ($trilha->responsavel_id === $user->id) {
                return Response::allow();
            }
            return Response::denyAsNotFound();
        }

        if ($user->isAssociado()) {
            $participa = $trilha->associados()
                ->where('usuarios_id', $user->id)
                ->exists();

            if ($participa) {
                return Response::allow();
            }

            return Response::denyAsNotFound();
        }

        return Response::deny();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isGestor();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Trilhas $trilha): Response
    {
        if (! $user->isGestor()) {
            return Response::deny();
        }

        if ($trilha->responsavel_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Trilhas $trilha): Response
    {
        if ($user->isGestor()) {
            if ($trilha->responsavel_id === $user->id) {
                return Response::allow();
            }
            return Response::denyAsNotFound();
        }

        return Response::deny();    
    }

    public function gerenciarAssociados(User $user, Trilhas $trilha): Response
    {
        if ($user->isGestor()) {
            if ($trilha->responsavel_id === $user->id) {
                return Response::allow();
            }
            return Response::denyAsNotFound();
        }

        return Response::deny();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Trilhas $trilhas): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Trilhas $trilhas): bool
    {
        return false;
    }
}
