<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kartu extends Model
{
    protected $fillable = ['board_id', 'judul', 'deadline', 'status'];
    protected $casts = ['deadline' => 'date'];

    public function board() { return $this->belongsTo(Board::class); }

    public function getTelatAttribute(): bool
    {
        return $this->deadline && $this->status != 'done' && $this->deadline->lt(today());
    }

    public function getMepetAttribute(): bool
    {
        return $this->deadline && $this->status != 'done' && !$this->telat
            && $this->deadline->lte(today()->addDays(2));
    }
}
