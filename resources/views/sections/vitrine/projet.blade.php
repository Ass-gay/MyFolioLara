
  <section id="portfolio" class="portfolio section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Mes Projets</h2>
                <p>Découvrez mes réalisations et projets. Une collection de travaux démontrant mes compétences techniques et ma créativité dans le développement de solutions innovantes.</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

                <div class="row">
                    <div class="col-lg-3 filter-sidebar">
                    <div class="filters-wrapper" data-aos="fade-right" data-aos-delay="150">
                        <ul class="portfolio-filters isotope-filters">
                        <li data-filter="*" class="filter-active">Tous les projets</li>
                        @foreach($categories as $categorie)
                            <li data-filter=".filter-{{ strtolower(str_replace([' ', 'é', 'è', 'ê', 'à', 'ç'], ['-', 'e', 'e', 'e', 'a', 'c'], $categorie->nom)) }}">{{ $categorie->nom }}</li>
                        @endforeach
                        </ul>
                    </div>
                    </div>

                    <div class="col-lg-9">
                    <div class="row gy-4 portfolio-container isotope-container" data-aos="fade-up" data-aos-delay="200">

                        @forelse($projets as $projet)
                            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-{{ $projet->categorie ? strtolower(str_replace([' ', 'é', 'è', 'ê', 'à', 'ç'], ['-', 'e', 'e', 'e', 'a', 'c'], $projet->categorie->nom)) : 'autre' }}">
                                <div class="portfolio-wrap">
                                    <img src="{{ $projet->photo1 ? asset('storage/' . $projet->photo1) : asset('templates/templateVitrine/assets/img/portfolio/portfolio-1.webp') }}" class="img-fluid" alt="{{ $projet->nom }}" loading="lazy">
                                    <div class="portfolio-info">
                                        <div class="content">
                                            <span class="category">{{ $projet->categorie ? $projet->categorie->nom : 'Autre' }}</span>
                                            <h4>{{ $projet->nom }}</h4>
                                            @if($projet->description)
                                                <p class="mb-2">{{ Str::limit($projet->description, 100) }}</p>
                                            @endif
                                            <div class="portfolio-links">
                                                @if($projet->photo1)
                                                    <a href="{{ asset('storage/' . $projet->photo1) }}" class="glightbox" title="{{ $projet->nom }}"><i class="bi bi-plus-lg"></i></a>
                                                @endif
                                                @if($projet->url)
                                                    <a href="{{ $projet->url }}" target="_blank" title="Voir le projet"><i class="bi bi-arrow-right"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center">
                                <p>Aucun projet renseigné pour le moment.</p>
                            </div>
                        @endforelse

                    </div>
                    </div>
                </div>

                </div>

            </div>

        </section>
