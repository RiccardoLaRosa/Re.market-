<x-layout>
    {{-- HERO --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <span class="hero-label">
                        <i class="bi bi-stars"></i>
                        IL MARKETPLACE DELLE NUOVE OPPORTUNITÀ
                    </span>

                    <h1>
                        Gli oggetti meritano una <span class="span-banner">seconda vita.</span>
                    </h1>

                    <p class="mt-4">
                        Compra, vendi e scopri oggetti unici.
                        Dai una nuova opportunità a ciò che non utilizzi
                        più e trova qualcosa che fa per te.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4 align-items-center">
                        <a href="{{ route('articles.index') }}" class="btn btn-dark-custom p-3">
                            Esplora gli annunci
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                        <a href="{{ route('create.articles') }}" class="link-home fw-bold d-none d-md-block p-3">
                            Inizia a vendere
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <strong>10k+</strong>
                            <small>Annunci pubblicati</small>
                        </div>

                        <div>
                            <strong>5k+</strong>
                            <small>Utenti iscritti</small>
                        </div>

                        <div>
                            <strong>100%</strong>
                            <small>Seconda vita</small>
                        </div>
                    </div>

                </div>
                <div class="col-lg-6">
                    <div class="hero-visual">

                        <div class="hero-ring"></div>
                        <div class="hero-blob"></div>
                        <i class="bi bi-recycle hero-icon-main"></i>

                        <div class="hero-card hero-card-1">
                            <span class="hero-card-icon"><i class="bi bi-bag-heart"></i></span>
                            <div>
                                <strong>Giacca di jeans</strong>
                                <small>€ 25</small>
                            </div>
                        </div>

                        <div class="hero-card hero-card-2">
                            <span class="hero-card-icon"><i class="bi bi-camera"></i></span>
                            <div>
                                <strong>Fotocamera vintage</strong>
                                <small>€ 80</small>
                            </div>
                        </div>

                        <div class="hero-card hero-card-3">
                            <span class="hero-card-icon"><i class="bi bi-heart-fill"></i></span>
                            <div>
                                <strong>Venduto!</strong>
                                <small>Seconda vita ✨</small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- CATEGORIE --}}
    <section class="section-padding">
        <div class="container">

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="product-category">ESPLORA IL MARKETPLACE</span>
                    <h2 class="section-title mt-2">Cerca per categoria</h2>
                    <p class="section-subtitle mb-0">
                        Trova quello che cerchi in pochi click.
                    </p>
                </div>

                <a href="{{ route('articles.index') }}" class="fw-bold d-none d-md-block">
                    Tutte le categorie <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">

                @foreach ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('articles.byCategory', $category->id) }}" class="category-card">
                            <div class="category-icon">{{ $category->icon }}</div>
                            <h6>{{ $category->name }}</h6>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>
    </section>


    {{-- ANNUNCI IN EVIDENZA --}}
    <section class="section-padding bg-light" style="border-radius: 25px">
        <div class="container">

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="product-category">DA NON PERDERE</span>
                    <h2 class="section-title mt-2">Annunci in evidenza</h2>
                    <p class="section-subtitle mb-0">
                        Dai un'occhiata agli ultimi oggetti pubblicati.
                    </p>
                </div>

                <a href="{{ route('articles.index') }}" class="fw-bold d-none d-md-block">
                    Vedi tutti <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">

                {{-- PRODOTTO 1 --}}
                @forelse ($articles as $article)
                    <x-card :article="$article" />
                @empty
                    <div class="col-12">
                        <p class="text-center">Nessun annuncio disponibile al momento.</p>
                    </div>
                @endforelse

                {{-- BANNER VENDITA --}}
                <section class="section-padding">
                    <div class="container">

                        <div class="sell-banner">
                            <div class="row align-items-center">

                                <div class="col-lg-8">
                                    <span class="badge rounded-pill text-bg-success mb-3">
                                        <i class="bi bi-lightning-charge"></i>
                                        È FACILISSIMO
                                    </span>

                                    <h2>
                                        Hai qualcosa che non usi più?
                                        <span style="color: var(--primary);">Vendilo!</span>
                                    </h2>

                                    <p class="mt-3 mb-4">
                                        Pubblica il tuo annuncio, trova qualcuno interessato
                                        e dai una seconda vita ai tuoi oggetti.
                                        Bastano pochi semplici passaggi.
                                    </p>

                                    <a href="{{ route('create.articles') }}" class="btn btn-primary-custom">
                                        Pubblica un annuncio
                                        <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                </div>

                                <div class="col-lg-4 text-center d-none d-lg-block">
                                    <i class="bi bi-box-seam sell-icon"></i>
                                </div>

                            </div>
                        </div>

                    </div>
                </section>


                {{-- VANTAGGI --}}
                <section class="section-padding bg-light">
                    <div class="container">

                        <div class="text-center mb-5">
                            <span class="product-category">PERCHÉ SCEGLIERE NOI</span>
                            <h2 class="section-title mt-2">Comprare e vendere, senza complicazioni.</h2>
                            <p class="section-subtitle">
                                Tutto quello che ti serve in un unico posto.
                            </p>
                        </div>

                        <div class="row g-4">

                            <div class="col-md-4">
                                <div class="benefit text-center p-4">
                                    <div class="benefit-icon mx-auto">
                                        <i class="bi bi-chat-dots"></i>
                                    </div>
                                    <h5>Contatto diretto</h5>
                                    <p>
                                        Entra in contatto con gli altri utenti
                                        e trova facilmente un accordo.
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="benefit text-center p-4">
                                    <div class="benefit-icon mx-auto">
                                        <i class="bi bi-recycle"></i>
                                    </div>
                                    <h5>Seconda vita agli oggetti</h5>
                                    <p>
                                        Riduci gli sprechi e dai nuovo valore
                                        agli oggetti che non utilizzi più.
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="benefit text-center p-4">
                                    <div class="benefit-icon mx-auto">
                                        <i class="bi bi-phone"></i>
                                    </div>
                                    <h5>Facile da utilizzare</h5>
                                    <p>
                                        Un'esperienza semplice e intuitiva
                                        da qualsiasi dispositivo.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>


                {{-- NEWSLETTER --}}
                <section class="section-padding">
                    <div class="container">

                        <div class="newsletter text-center">
                            <span class="product-category">RESTA AGGIORNATO</span>

                            <h2 class="section-title mt-2">
                                Non perderti le occasioni migliori.
                            </h2>

                            <p class="section-subtitle mt-3">
                                Scopri nuovi annunci e opportunità interessanti.
                            </p>

                            <div class="row justify-content-center mt-4">
                                <div class="col-lg-6">
                                    <div class="d-flex flex-column flex-sm-row gap-2">
                                        <input type="email" class="form-control newsletter-input"
                                            placeholder="Inserisci la tua email">

                                        <a href="#" class="btn btn-dark-custom text-nowrap">
                                            Iscriviti
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </section>
</x-layout>
