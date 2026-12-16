<x-layout>
    <div class="container mt-4">
        <h1>Dashboard</h1>
        <p>Ciao {{ $user->name }}</p>

        <a href="{{ route('articles.create') }}" class="btn btn-primary mt-3">Nuovo articolo</a>

        <h3 class="mt-4">Ultimi articoli</h3>
        @forelse($articles as $article)
            <p>{{ $article->title }}</p>
        @empty
            <p>Nessun articolo ancora.</p>
        @endforelse
    </div>
</x-layout>