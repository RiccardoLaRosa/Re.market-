<x-layout>

  <section class=" pt-5 bg-light">
        <div class="container">

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="product-category hero-label p-2 rounded">Vetrina <i class="bi bi-app-indicator"></i></span>
                    <h2 class="section-title mt-2">Annunci</h2>
                    <p class="section-subtitle mb-0">
                        Dai un'occhiata agli ultimi oggetti pubblicati.
                    </p>
                </div>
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

            </div>

            <div class="d-flex justify-content-center mt-4">
                <div>
                    {{ $articles->links() }}
                </div>
            </div>

</x-layout>