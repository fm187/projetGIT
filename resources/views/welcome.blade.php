<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact | {{ config('app.name') }}</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 2rem; color: #172033; background: linear-gradient(135deg, #eff6ff, #f8fafc 48%, #eef2ff); }
        .card { width: min(100%, 42rem); padding: clamp(1.5rem, 5vw, 3rem); background: #fff; border: 1px solid #dbe3f0; border-radius: 1.25rem; box-shadow: 0 20px 45px rgba(30, 41, 59, .12); }
        .eyebrow { margin: 0 0 .5rem; color: #4f46e5; font-size: .8rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(2rem, 6vw, 3rem); line-height: 1.1; }
        .intro { margin: .85rem 0 2rem; color: #526074; line-height: 1.6; }
        .catalog-links { display: flex; flex-wrap: wrap; gap: .75rem; margin: 0 0 2rem; }
        .catalog-links a { padding: .65rem .9rem; border-radius: .55rem; color: #3730a3; background: #eef2ff; font-weight: 700; text-decoration: none; }
        .catalog-links a:hover { background: #e0e7ff; }
        .header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; }
        .logout-form { flex: 0 0 auto; }
        .logout-button { width: auto; padding: .55rem .8rem; color: #334155; background: #e2e8f0; font-size: .9rem; }
        .logout-button:hover { background: #cbd5e1; }
        .success { margin-bottom: 1.5rem; padding: 1rem; border-radius: .7rem; color: #166534; background: #dcfce7; }
        .field { margin-bottom: 1.25rem; }
        label { display: block; margin-bottom: .45rem; font-weight: 700; }
        input, textarea { width: 100%; padding: .8rem .9rem; border: 1px solid #b9c5d6; border-radius: .55rem; color: #172033; font: inherit; transition: border-color .15s, box-shadow .15s; }
        textarea { min-height: 9rem; resize: vertical; }
        input:focus, textarea:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px #c7d2fe; }
        .error { display: block; margin-top: .4rem; color: #b91c1c; font-size: .9rem; }
        button { width: 100%; padding: .9rem 1.2rem; border: 0; border-radius: .55rem; color: #fff; background: #4f46e5; cursor: pointer; font: inherit; font-weight: 800; transition: background .15s, transform .15s; }
        button:hover { background: #4338ca; transform: translateY(-1px); }
    </style>
</head>
<body>
    <main class="card">
        <div class="header">
            <div>
                <p class="eyebrow">{{ config('app.name') }}</p>
                <h1>Contactez-nous</h1>
            </div>
            <form class="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-button" type="submit">Se déconnecter</button>
            </form>
        </div>
        <p class="intro">Une question ou un projet à partager ? Envoyez-nous votre message.</p>
        <nav class="catalog-links" aria-label="Gestion du catalogue">
            <a href="{{ route('categories.create') }}">Créer une catégorie</a>
            <a href="{{ route('products.create') }}">Créer un produit</a>
            <a href="{{ route('categories.index') }}">Voir les catégories</a>
            <a href="{{ route('products.index') }}">Voir les produits</a>
        </nav>

        @if (session('success'))
            <div class="success" role="status">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST">
            @csrf

            <div class="field">
                <label for="name">Nom</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="subject">Sujet</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required>
                @error('subject') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" required>{{ old('message') }}</textarea>
                @error('message') <span class="error">{{ $message }}</span> @enderror
            </div>

            <button type="submit">Envoyer le message</button>
        </form>
    </main>
</body>
</html>
