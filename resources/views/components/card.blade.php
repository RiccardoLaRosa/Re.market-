<div class="col-12 col-sm-6 col-lg-4">
          <a href="{{ route('articles.show', $article->id) }}">
          <div class="product-card">

              <div class="product-image-wrapper">
                  <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600" class="product-image"
                      alt="Scarpe sportive">

                  <button class="favorite">
                      <i class="bi bi-heart"></i>
                  </button>
              </div>

              <div class="product-content">
                  <span class="product-category">{{ $article->category->name }}</span>
                  <h6 class="product-title">{{ $article->title }}</h6>
                  <p class="product-location">
                      <i class="bi bi-geo-alt"></i> Palermo
                  </p>

                  <div class="d-flex justify-content-between align-items-center mt-3">
                      <span class="product-price">{{ $article->price }}€</span>
                      <span class="product-condition">Ottimo stato</span>
                  </div>
              </div>
          </div>
        </a>
      </div>
