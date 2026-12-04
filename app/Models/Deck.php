<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Deck extends Model
{
    protected $fillable = ['player_id', 'name', 'cards'];
    protected function casts(): array { return ['cards' => 'array']; }
}
