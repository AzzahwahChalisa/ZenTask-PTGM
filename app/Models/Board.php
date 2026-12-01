<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    protected $fillable = ['user_id', 'nama'];

    public function kartu() { return $this->hasMany(Kartu::class); }

    public function progres(): int
    {
        $total = $this->kartu->count();
        return $total ? round($this->kartu->where('status', 'done')->count() / $total * 100) : 0;
    }
}

