<x-layout>

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">

                        <h3 class="text-center mb-4 fw-bold">
                            Inserisci un nuovo Articolo
                        </h3>

                        {{-- Success message --}}
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- TITOLO --}}
                            <div class="mb-3">
                                <label class="form-label">Titolo</label>
                                <input type="text" name="title" required value="{{ old('title') }}"
                                    class="form-control @error('title') is-invalid @enderror"
                                    placeholder="Inserisci il titolo">

                                @error('title')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- DESCRIZIONE --}}
                            <div class="mb-3">
                                <label class="form-label">Descrizione</label>
                                <input type="text" name="description" required value="{{ old('description') }}"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Inserisci la descrizione">

                                @error('description')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- PREZZO --}}
                            <div class="mb-3">
                                <label class="form-label">Prezzo</label>
                                <input type="number" name="price" required value="{{ old('price') }}"
                                    class="form-control @error('price') is-invalid @enderror"
                                    placeholder="Inserisci il prezzo" step="0.01" min="0">

                                @error('price')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- CATEGORIA --}}
                            <div class="mb-3">
                                <label class="form-label">Categoria</label>
                                <select name="category_id" required class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">-- Seleziona categoria --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category_id')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>



                            {{-- IMMAGINE --}}
                            <div class="mb-3">
                                <label class="form-label">Immagine</label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">

                                @error('image')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- BUTTON --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    Inserisci Post
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</x-layout>
