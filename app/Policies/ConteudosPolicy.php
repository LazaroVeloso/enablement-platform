<?php

namespace App\Policies;

use App\Models\Conteudos;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ConteudosPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isGestor();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Conteudos $conteudo): Response
    {
        $trilha = $conteudo->trilha;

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
    public function update(User $user, Conteudos $conteudo): Response
    {
        if (! $user->isGestor()) {
            return Response::deny();
        }

        $trilha = $conteudo->trilha;

        if ($trilha->responsavel_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Conteudos $conteudo): Response
    {
        if (! $user->isGestor()) {
            return Response::deny();
        }

        $trilha = $conteudo->trilha;

        if ($trilha->responsavel_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Conteudos $conteudos): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Conteudos $conteudos): bool
    {
        return false;
    }
}
