<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** رسالة من نموذج «تواصل معنا» أو استفسار طالب */
class ContactMessage extends Model
{
    protected $fillable = ['user_id', 'name', 'email', 'phone', 'subject', 'body', 'source', 'reply', 'read_at', 'replied_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'replied_at' => 'datetime'];
    }
}
