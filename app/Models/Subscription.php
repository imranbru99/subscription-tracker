<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscriptions';

    protected $fillable = ['name', 'renews_on', 'price', 'keep', 'note'];

    protected $casts = ['renews_on' => 'date', 'price' => 'decimal:2', 'keep' => 'boolean'];
}
