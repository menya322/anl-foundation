<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        return view('contact', [
            'thanks' => session('contact_ok'),
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $msg = ContactMessage::create($request->safe()->except('website'));

        Mail::to(config('anl.notify_email'))->send(new NewContactMessage($msg));

        return redirect()->to(route('contact').'#contact-form')
            ->with('contact_ok', ['name' => $msg->name]);
    }
}
