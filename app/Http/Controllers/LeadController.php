<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Mail\LeadRecibido;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class LeadController extends Controller
{
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $lead = Lead::create($request->validated());

        Mail::to('lumegia@gmail.com')->queue(new LeadRecibido($lead));

        return redirect()
            ->to('/#contacto')
            ->with('enviado', true);
    }
}
