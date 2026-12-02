<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Message;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(StoreContactMessageRequest $request)
    {
        Message::create($request->validated());

        return redirect()
            ->route('contact.create')
            ->with('success', 'Your message was sent successfully.');
    }
}
