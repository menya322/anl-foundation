<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\StoreDonationPledgeRequest;
use App\Mail\NewDonationPledge;
use App\Models\DonationPledge;
use App\Support\Campaigns;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class DonateController extends Controller
{
    public function show(Request $request): View
    {
        $campaigns = Campaigns::all();
        $selected = collect($campaigns)->firstWhere('slug', $request->query('campaign'));

        return view('donate', [
            'campaigns' => $campaigns,
            'selectedCampaign' => $selected['slug'] ?? null,
            'methods' => collect(PaymentMethod::cases())->mapWithKeys(fn ($m) => [$m->value => $m->label()])->all(),
            'thanks' => session('pledge'),
        ]);
    }

    public function store(StoreDonationPledgeRequest $request): RedirectResponse
    {
        $pledge = DonationPledge::create($request->safe()->except('website'));

        Mail::to(config('anl.notify_email'))->send(new NewDonationPledge($pledge));

        return redirect()->to(route('donate').'#thank-you')->with('pledge', [
            'name' => $pledge->name,
            'amount' => $pledge->amount,
            'method' => $pledge->method->value,
            'campaign' => $pledge->campaign['title'] ?? null,
        ]);
    }
}
