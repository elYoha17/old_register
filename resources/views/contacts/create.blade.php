<x-app title="Nouveau contact">
    
    <nav class="nav">
        <div class="head">Registre</div>
        <a href="{{ route('index') }}">Contacts</a>
</nav>

    <div>
        <h1>Nouveau contact</h1>

        <form action="{{ route('store') }}" method="post">
            @csrf
            <div class="input-group">
                <label for="name">Nom</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" autofocus>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="input-group">
                <label for="phonenumber">Numéro de téléphone</label>
                <input type="text" name="phonenumber" id="phonenumber" value="{{ old('phonenumber') }}" />
                @error('phonenumber')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button class="bg-indigo-700 text-white rounded-lg px-4 py-3.5 cursor-pointer">
                    Ajouter
                </button>
            </div>
        </form>
    </div>
</x-app>