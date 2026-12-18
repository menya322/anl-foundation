<?php

namespace App\Http\Controllers;

use App\Support\Campaigns;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        return view('campaigns.index', [
            'campaigns' => Campaigns::all(),
        ]);
    }

    public function show(string $slug): View
    {
        $campaign = Campaigns::find($slug);

        abort_if($campaign === null, 404);

        return view('campaigns.show', ['campaign' => $campaign]);
    }
}
