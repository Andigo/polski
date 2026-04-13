<?php

namespace App\Policies;

use App\Models\Speechpart;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SpeechpartPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Speechpart $speechpart)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Speechpart $speechpart)
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Speechpart $speechpart)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Speechpart $speechpart)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speechpart  $speechpart
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Speechpart $speechpart)
    {
        //
    }
}
