<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View {
        $contacts = Contact::all();

        return view('contacts.index', [
            'contacts' => $contacts,
        ]);
    }

    public function create(): View {
        return view('contacts.create');
    }

    public function store(Request $request): RedirectResponse {
        $request->validate([
            'name' => ['nullable', 'string', 'max:50', 'unique:contacts'],
            'phonenumber' => ['required', 'string', 'regex:^(?:\+\d{1,3}|0)\d{2,12}$', 'unique:contacts'],
        ]);

        return to_route('index');
    }

    public function edit(Contact $contact): View {
        return view('contacts.edit', [
            'contact' => $contact,
        ]);
    }

    public function update(Request $request, Contact $contact) {
        $request->validate([
            'name' => ['nullable', 'string', 'max:50', "unique:contacts,name,{$contact->id}"],
            'phonenumber' => ['required', 'string', 'regex:^(?:\+\d{1,3}|0)\d{2,12}$', "unique:contacts,phonenumber,{$contact->id}"],
        ]);

        return to_route('edit');
    }

    public function destroy(Contact $contact) {
        $contact->delete();

        return to_route('index');
    }
}
