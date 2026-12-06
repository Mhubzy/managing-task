<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Task extends Model
{
    protected $fillable = ['title', 'description', 'due_date', 'status'];

    protected function casts(): array
    {
        return [
        'due_date' => 'date',
    ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toggleStatus(): void
    {
        $this->status = $this->status === 'pending' ? 'completed' : 'pending';
        $this->save();
    }

}
