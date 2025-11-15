<?php
// app/Models/Appointment.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

/**
 * Class Appointment
 *
 * @property int $id
 * @property int $client_id
 * @property int $service_id
 * @property Carbon $appointment_date
 * @property string|Carbon $appointment_time
 * @property string $status
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Appointment extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'service_id',
        'appointment_date',
        'appointment_time',
        'status',
        'notes'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function notarialJournal()
    {
        return $this->hasOne(NotarialJournal::class);
    }

    // Scope for today's appointments
    public function scopeToday($query)
    {
        return $query->whereDate('appointment_date', today());
    }

    // Scope for pending appointments
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if the appointment can be modified.
     */
    public function canBeModified(): bool
    {
        return $this->status === 'pending' &&
            $this->appointment_date->isAfter(now());
    }

    /**
     * Check if the appointment can be cancelled.
     */
    public function canBeCancelled(): bool
    {
        return $this->status === 'pending' &&
            $this->appointment_date->isAfter(now());
    }

    /**
     * Get the formatted date and time for display.
     */
    public function getFormattedDateTime(): string
    {
        $date = $this->appointment_date->format('F j, Y');
        $time = $this->appointment_time->format('g:i A');
        return "{$date} at {$time}";
    }

    /**
     * Get the status badge class for display.
     */
    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-green-100 text-green-800',
            'completed' => 'bg-blue-100 text-blue-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}