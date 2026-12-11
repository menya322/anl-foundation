<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(StoreNewsletterRequest $request): RedirectResponse
    {
        NewsletterSubscriber::firstOrCreate(['email' => $request->safe()->email]);

        return redirect(url()->previous(null, url('/')).'#newsletter')
            ->with('newsletter_ok', true);
    }
}
