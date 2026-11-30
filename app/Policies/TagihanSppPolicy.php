<?php

namespace App\Policies;

use App\Models\TagihanSpp;
use App\Models\User;

class TagihanSppPolicy
{
    public function pay(User $user, TagihanSpp $tagihan): bool
    {
        return $tagihan->santri->user_id === $user->id;
    }
}
