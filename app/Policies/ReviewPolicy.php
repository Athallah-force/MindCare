<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    /**
     * Profesional membalas ulasan yang ditujukan padanya.
     */
    public function replyAsProfessional(User $user, Review $review): bool
    {
        return $user->id === $review->professional_id;
    }

    /**
     * Admin membalas ulasan.
     */
    public function replyAsAdmin(User $user, Review $review): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Admin menghapus ulasan.
     */
    public function delete(User $user, Review $review): bool
    {
        return $user->role === 'admin';
    }
}