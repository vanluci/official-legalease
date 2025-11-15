<?php
// app/Models/NotarialJournal.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NotarialJournal
 *
 * @property int $id
 * @property int $client_id
 * @property int $appointment_id
 * @property string $document_type
 * @property string $id_type
 * @property string $id_number
 * @property float $notarial_fee
 * @property string|null $additional_notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class NotarialJournal extends Model
{
    protected $fillable = [
        'client_id',
        'appointment_id',
        'document_type',
        'id_type',
        'id_number',
        'notarial_fee',
        'additional_notes'
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}