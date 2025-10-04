<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostOffer extends BaseModel
{
        public const STATUS_PENDING = 'pending';
        public const STATUS_ACCEPTED = 'accepted';
        public const STATUS_REJECTED = 'rejected';
        public const STATUS_CANCELLED = 'cancelled';

        /**
         * The table associated with the model.
         */
        protected $table = 'post_offers';

        /**
         * The attributes that aren't mass assignable.
         *
         * @var array<int, string>
         */
        protected $guarded = ['id'];

        /**
         * The attributes that should be cast.
         *
         * @var array<string, string>
         */
        protected $casts = [
                'created_at' => 'datetime',
                'updated_at' => 'datetime',
        ];

        /**
         * @var array<string, mixed>
         */
        protected $attributes = [
                'status' => self::STATUS_PENDING,
        ];

        /**
         * Get the listing associated with the offer.
         */
        public function post(): BelongsTo
        {
                return $this->belongsTo(Post::class);
        }

        /**
         * Get the buyer that submitted the offer.
         */
        public function buyer(): BelongsTo
        {
                return $this->belongsTo(User::class, 'buyer_id');
        }

        /**
         * Get the user that resolved the offer.
         */
        public function statusChanger(): BelongsTo
        {
                return $this->belongsTo(User::class, 'status_changed_by');
        }

        /**
         * Determine if the offer is still pending.
         */
        public function isPending(): bool
        {
                return $this->status === self::STATUS_PENDING;
        }

        /**
         * Determine if the authenticated user is the seller of the offer.
         */
        public function sellerIs(User $user): bool
        {
                $post = $this->relationLoaded('post') ? $this->post : $this->post()->first();

                return !empty($post) && $post->user_id === $user->getAuthIdentifier();
        }
}