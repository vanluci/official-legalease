<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment)
    {
        return $user->id === $appointment->client_id || $user->role === 'admin';
    }

    public function update(User $user, Appointment $appointment)
    {
        return $user->id === $appointment->client_id && $appointment->status === 'pending';
    }

    public function delete(User $user, Appointment $appointment)
    {
        return $user->id === $appointment->client_id && $appointment->status === 'pending';
    }
}
