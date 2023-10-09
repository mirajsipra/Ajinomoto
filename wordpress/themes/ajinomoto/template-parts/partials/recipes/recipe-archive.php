<section class="hero-recipe bg-red">
    <div class="container">
        <div class="content-block text-center text-white">
            <h2>Discover Recipes</h2>
            <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat. 
            </p>
            <div class="btn-wrapper">
                <a href="#" class="btn btn-secondary">Surprise Me!</a>
            </div>
        </div>
    </div>
    <div class="hero-recipe--left-image">
        <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-recipe--left-image.png" alt="">
        </div>
    </div>
    <div class="hero-recipe--right-image">
        <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-recipe--right-image.png" alt="">
        </div>
    </div>
</section>

<section class="recipe-filter">
  <div class="container">
    <div class="row">
      <div class="col-lg-3">
        <div class="recipe-filter-wrapper">
          <button class="btn btn-reset font-bold" type="button" data-bs-toggle="collapse"
            data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
            FILTER BY
          </button>
        </div>
      </div>
      <div class="col-lg-9">
        <div class="row">
          <div class="col-lg-3">
            <div class="filter-category-title d-none d-lg-block d-none">
              <p class="copy-md">
                Cuisine
              </p>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="filter-category-title d-none d-lg-block">
              <p class="copy-md">
                Complexity
              </p>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="filter-category-title d-none d-lg-block">
              <p class="copy-md">
                Type
              </p>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="filter-category-title d-none d-lg-block">
              <p class="copy-md">
                Preparation
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="filter-collapse collapse" id="filterCollapse">
    <div class="container">
      <div class="card card-body">
        <div class="row">
          <div class="col-lg-3"></div>
          <div class="col-lg-9">
            <div class="row">
              <div class="col-lg-3 col-6">
                <div class="recipe-filter-options">
                  <div class="filter-category-title d-lg-none">
                    <p class="copy-md">
                      Cuisine
                    </p>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="cusineRadio" id="cuisineRadio__1">
                    <label class="form-check-label" for="cuisineRadio__1">
                      Chinese
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="cusineRadio" id="cuisineRadio__2">
                    <label class="form-check-label" for="cuisineRadio__2">
                      Korean
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="cusineRadio" id="cuisineRadio__3">
                    <label class="form-check-label" for="cuisineRadio__3">
                      Japanese
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="cusineRadio" id="cuisineRadio__4">
                    <label class="form-check-label" for="cuisineRadio__4">
                      Thai
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="cusineRadio" id="cuisineRadio__5">
                    <label class="form-check-label" for="cuisineRadio__5">
                      Other
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="recipe-filter-options">
                  <div class="filter-category-title d-lg-none">
                    <p class="copy-md">
                      Complexity
                    </p>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="complexityRadio" id="complexityRadio__1">
                    <label class="form-check-label" for="complexityRadio__1">
                      Easy
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="complexityRadio" id="complexityRadio__2">
                    <label class="form-check-label" for="complexityRadio__2">
                      Intermediate
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="complexityRadio" id="complexityRadio__3">
                    <label class="form-check-label" for="complexityRadio__3">
                      Advanced
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="recipe-filter-options">
                  <div class="filter-category-title d-lg-none">
                    <p class="copy-md">
                      Type
                    </p>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="typeRadio" id="typeRadio__1">
                    <label class="form-check-label" for="typeRadio__1">
                      Appetizer
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="typeRadio" id="typeRadio__2">
                    <label class="form-check-label" for="typeRadio__2">
                      Side Dish
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="typeRadio" id="typeRadio__3">
                    <label class="form-check-label" for="typeRadio__3">
                      Soup / Hotpot
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="typeRadio" id="typeRadio__4">
                    <label class="form-check-label" for="typeRadio__4">
                      Entree
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="typeRadio" id="typeRadio__5">
                    <label class="form-check-label" for="typeRadio__5">
                      Dessert
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="recipe-filter-options">
                  <div class="filter-category-title d-lg-none">
                    <p class="copy-md">
                      Preparation
                    </p>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="preparationRadio" id="preparationRadio__1">
                    <label class="form-check-label" for="preparationRadio__1">
                      Pan / Stir Fry
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="preparationRadio" id="preparationRadio__2">
                    <label class="form-check-label" for="preparationRadio__2">
                      Air Fry
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="preparationRadio" id="preparationRadio__3">
                    <label class="form-check-label" for="preparationRadio__3">
                      Deep Fry
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="preparationRadio" id="preparationRadio__4">
                    <label class="form-check-label" for="preparationRadio__4">
                      Boil / Steam
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="preparationRadio" id="preparationRadio__5">
                    <label class="form-check-label" for="preparationRadio__5">
                      Other
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="recipe-all">
  <div class="container">
    <div class="recipe-all__top-row mb-3 mb-md-2">
      <div class="products-count">
        <p>19 Products</p>
      </div>
      <div class="filter-close-button">
        <button type="button" class="btn btn-reset">Clear All Filters X</button>
      </div>
    </div>
    <div class="row gx-3">
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="#" class="recipe-card__inner">
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                        </div>
                    </div>
                    <div class="recipe-meta">
                        <h4>Okonomiyaki</h4>
                        <h6>Serving Size: 3</h6>
                        <h6>Pre Time: 60 mins</h6>
                    </div>
                </a>
            </div>
        </div>
    </div>
  </div>
</section>

<section class="collections-banner">
  <div class="container">
    <div class="content-block">
      <h2 class="h1">Ajinomoto is Japan’s most recognized food brand.</h2>
      <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla
        tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt
        lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
      </p>
      <div class="btn-wrapper mt-lg-5 pt-lg-1 mt-4 pt-2">
        <a href="#" class="btn btn-white d-lg-inline-block d-none">Call to Action</a>
        <a href="#" class="btn btn-black d-lg-none">Call to Action</a>
      </div>
    </div>
  </div>
  <div class="collections-banner__bg"> 
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-banner-bg-desktop.png" alt="" class="d-none d-md-block">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog-img-mob.png" alt="" class="d-md-none">
  </div>
</section>
