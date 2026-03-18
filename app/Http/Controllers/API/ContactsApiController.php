<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactsApiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'oggetto'   => 'required|string|max:255',
            'messaggio' => 'required|string',
            'link'      => 'nullable|url|max:500',
        ]);

        Contact::create($validated);

        return redirect()->route('contact')->with('success', 'Messaggio inviato con successo!');
    }
}
