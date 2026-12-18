<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Support\Campaigns;
use Illuminate\Database\Eloquent\Model;

class DonationPledge extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'amount', 'method', 'campaign_slug', 'message', 'status'];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'method' => PaymentMethod::class,
        ];
    }

    /** The pledged-for campaign, looked up from the static campaign list. */
    public function getCampaignAttribute(): ?array
    {
        return Campaigns::find($this->campaign_slug);
    }
}
