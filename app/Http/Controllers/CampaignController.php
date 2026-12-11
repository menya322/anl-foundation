<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        return view('campaigns.index', [
            'campaigns' => Campaign::published()->orderByDesc('is_featured')->latest()->paginate(9),
        ]);
    }

    public function show(Campaign $campaign): View
    {
        abort_unless($campaign->is_published, 404);

        return view('campaigns.show', ['campaign' => $campaign->load('program')]);
    }
}
