<x-app title="Contacts">
    <nav class="nav">
        <div class="head">Registre</div>
        <a href="{{ route('create') }}">Nouveau produit</a>
    </nav>

    <div>
        <h1>Contacts</h1>

        <div>
            <ul class="list">
                @foreach ($contacts as $contact)
                    <li>
                        <a href="{{ route('edit', $contact) }}" class="list-item-link">
                            <div class="name">{{ $contact->name }}</div>
                            <div class="phone">{{ $contact->phonenumber }}</div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app>