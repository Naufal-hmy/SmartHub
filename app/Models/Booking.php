// app/Models/Booking.php
class Booking extends Model {
    protected $fillable = ['user_id', 'equipment_id', 'start_time', 'end_time', 'checked_in_at'];

    public function equipment() {
        return $this->belongsTo(Equipment::class);
    }
}