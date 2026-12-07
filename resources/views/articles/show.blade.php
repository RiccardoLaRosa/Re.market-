<x-layout>

@php
    $photos = collect(range(1, 5))->map(fn ($n) => [
        'full'  => "https://picsum.photos/seed/article-{$article->id}-{$n}/900/675",
        'thumb' => "https://picsum.photos/seed/article-{$article->id}-{$n}/160/160",
    ]);
@endphp

<section class="article-show">
    <div class="container">

        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('welcome') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Annunci</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $article->title }}</li>
            </ol>
        </nav>

        <div class="row g-5">

            {{-- GALLERIA + DESCRIZIONE --}}
            <div class="col-lg-7">

                <div id="articleCarousel" class="carousel slide gallery" data-bs-ride="false">

                    <div class="gallery-main">
                        <div class="carousel-inner">
                            @foreach ($photos as $photo)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ $photo['full'] }}"
                                         alt="{{ $article->title }}, foto {{ $loop->iteration }}">
                                </div>
                            @endforeach
                        </div>

                        <button class="carousel-control-prev" type="button"
                                data-bs-target="#articleCarousel" data-bs-slide="prev">
                            <span class="gallery-arrow"><i class="bi bi-chevron-left"></i></span>
                            <span class="visually-hidden">Foto precedente</span>
                        </button>
                        <button class="carousel-control-next" type="button"
                                data-bs-target="#articleCarousel" data-bs-slide="next">
                            <span class="gallery-arrow"><i class="bi bi-chevron-right"></i></span>
                            <span class="visually-hidden">Foto successiva</span>
                        </button>

                        <span class="gallery-counter" aria-hidden="true">
                            <span id="galleryCurrent">1</span> / {{ $photos->count() }}
                        </span>
                    </div>


                    <div class="carousel-indicators gallery-thumbs">
                        @foreach ($photos as $photo)
                            <button type="button"
                                    data-bs-target="#articleCarousel"
                                    data-bs-slide-to="{{ $loop->index }}"
                                    class="{{ $loop->first ? 'active' : '' }}"
                                    @if ($loop->first) aria-current="true" @endif
                                    aria-label="Vai alla foto {{ $loop->iteration }}">
                                <img src="{{ $photo['thumb'] }}" alt="">
                            </button>
                        @endforeach
                    </div>

                </div>

                <div class="article-description">
                    <h2>Descrizione</h2>
                    <p>{!! nl2br(e($article->description)) !!}</p>
                </div>

            </div>

            {{-- INFO --}}
            <div class="col-lg-5">
                <aside class="article-info">

                    <h1>{{ $article->title }}</h1>
                    <p class="article-price">€ {{ number_format($article->price, 2, ',', '.') }}</p>

                    <dl class="article-details">
                        <div>
                            <dt><i class="bi bi-tag"></i> Categoria</dt>
                            <dd>{{ $article->category->name ?? 'Senza categoria' }}</dd>
                        </div>
                        <div>
                            <dt><i class="bi bi-clock"></i> Pubblicato</dt>
                            <dd>{{ $article->created_at->diffForHumans() }}</dd>
                        </div>
                    </dl>

                    <div class="seller">
                        <span class="seller-avatar">{{ mb_strtoupper(mb_substr($article->user->name, 0, 1)) }}</span>
                        <div>
                            <strong>{{ $article->user->name }}</strong>
                            <small>Iscritto da {{ $article->user->created_at->translatedFormat('F Y') }}</small>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="#" class="btn btn-primary-custom btn-lg">
                            <i class="bi bi-chat-dots me-2"></i>Scrivi al venditore
                        </a>
                        <button type="button" class="btn btn-outline-dark">
                            <i class="bi bi-heart me-2"></i>Salva tra i preferiti
                        </button>
                    </div>

                    <p class="article-tip">
                        <i class="bi bi-shield-check"></i>
                        Incontra il venditore in un luogo pubblico e controlla l'oggetto prima di pagare.
                    </p>

                </aside>
            </div>

        </div>
    </div>
</section>

<script>
    (function () {
        var carousel = document.getElementById('articleCarousel');
        var counter = document.getElementById('galleryCurrent');
        if (!carousel || !counter) return;
        carousel.addEventListener('slid.bs.carousel', function (e) {
            counter.textContent = e.to + 1;
        });
    })();
</script>



    
</x-layout>