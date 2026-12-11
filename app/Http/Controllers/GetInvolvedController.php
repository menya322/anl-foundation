<?php

namespace App\Http\Controllers;

use App\Enums\InvolvementType;
use App\Http\Requests\StoreInvolvementRequest;
use App\Mail\NewInvolvementRequest;
use App\Models\InvolvementRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class GetInvolvedController extends Controller
{
    public function show(Request $request): View
    {
        return view('get-involved', [
            'types' => collect(InvolvementType::cases())
                ->mapWithKeys(fn ($t) => [$t->value => $t->label()])
                ->all(),
            'thanks' => session('involvement'),
        ]);
    }

    public function store(StoreInvolvementRequest $request): RedirectResponse
    {
        $involvement = InvolvementRequest::create($request->safe()->except('website'));

        Mail::to(config('anl.notify_email'))->send(new NewInvolvementRequest($involvement));

        return redirect()->to(route('get-involved').'#get-involved-form')
            ->with('involvement', [
                'name' => $involvement->name,
                'type' => $involvement->type->label(),
            ]);
    }
}
