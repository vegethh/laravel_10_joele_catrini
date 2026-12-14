<x-layout title="Home">
    <div class="text-center py-5">
        <h1>Benvenuto nel mio sito</h1>
        <p class="lead">Questo è un progetto di esempio con autenticazione Laravel Fortify.</p>
        
        @auth
            <p>Sei loggato come <strong>{{ Auth::user()->name }}</strong></p>
            <a href="/dashboard" class="btn btn-primary">Vai alla Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
        @endauth
    </div>
</x-layout>