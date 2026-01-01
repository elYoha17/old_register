<x-app title="Modifier contact">
    
    <nav class="nav">
        <div class="head">Registre</div>
        <a href="{{ route('index') }}">Contacts</a>
    </nav>

    <div>

        <h1>Contact : {{ $contact->name ?? $contact->phonenumber }}</h1>

        <form action="{{ route('update', $contact) }}" method="post">
            @csrf
            @method('put')
            <div class="input-group">
                <label for="name">Nom</label>
                <input type="text" name="name" id="name" value="{{ old('name') ?? $contact->name }}" autofocus>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="input-group">
                <label for="phonenumber">Numéro de téléphone</label>
                <input type="text" name="phonenumber" id="phonenumber" value="{{ old('phonenumber') ?? $contact->phonenumber }}" />
                @error('phonenumber')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button class="bg-indigo-700 text-white rounded-lg px-4 py-3.5 cursor-pointer">
                    Modifier
                </button>
            </div>
        </form>

        <form action="{{ route('destroy', $contact) }}" method="post" class="session">
            @csrf
            @method('delete')
            <button>Supprimer</button>
        </form>
    </div>
</x-app>