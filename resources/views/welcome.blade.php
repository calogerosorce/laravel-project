@extends('layouts.app')
@section('content')
    <div class="jumbotron p-5 ">
        <div class="container py-5">
            <div class="logo_laravel">
                <svg width="900" height="200" viewBox="0 0 900 200" xmlns="http://www.w3.org/2000/svg">

                    <defs>
                        <!-- Purple glow -->
                        <filter id="glow">
                            <feGaussianBlur stdDeviation="6" result="coloredBlur" />
                            <feMerge>
                                <feMergeNode in="coloredBlur" />
                                <feMergeNode in="SourceGraphic" />
                            </feMerge>
                        </filter>

                        <!-- Gradient -->
                        <linearGradient id="purpleGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#a855f7" />
                            <stop offset="50%" stop-color="#7c3aed" />
                            <stop offset="100%" stop-color="#4c1d95" />
                        </linearGradient>
                    </defs>

                    <!-- Background -->
                    <rect width="100%" height="100%" fill="#05050a" />

                    <!-- Text -->
                    <text x="50%" y="55%" text-anchor="middle" font-family="Cinzel, Trajan Pro, serif" font-size="64"
                        fill="url(#purpleGradient)" filter="url(#glow)" letter-spacing="3">
                        SOLO LEVELING SHOP
                    </text>

                    <!-- Shadow aura -->
                    <text x="50%" y="55%" text-anchor="middle" font-family="Cinzel, Trajan Pro, serif" font-size="64"
                        fill="#9333ea" opacity="0.25" letter-spacing="3" transform="translate(2,3)">
                        SOLO LEVELING SHOP
                    </text>

                </svg>

            </div>
            <h1 class="display-5 fw-bold">
                Benvenuto nel nostro negozio di Solo Leveling! Esplora il mondo dei dungeon e dei mostri con noi.
            </h1>

            <p class="col-md-8 fs-4">
                Questo è il posto perfetto per i fan di Solo Leveling, dove puoi trovare una vasta gamma di prodotti
                ispirati alla serie, dai gadget ai fumetti. Che tu sia un cacciatore esperto o un nuovo arrivato nel mondo
                dei dungeon, abbiamo qualcosa per tutti. Esplora la nostra collezione e porta a casa un pezzo del mondo di
                Solo Leveling oggi stesso!
            </p>
        </div>
    </div>

    <div class="content">
        <div class="container">
            <p>Qua è presente il database dove poter aggiungere tutti i prodotti per il negozio online</p>
        </div>
    </div>
@endsection
