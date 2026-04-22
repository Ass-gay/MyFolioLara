  <section id="services" class="services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Services</h2>
                <p>Découvrez l'ensemble des services que je propose pour répondre à vos besoins en développement et solutions numériques.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="service-header">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-md-12">
                    <div class="service-intro">
                        <h2 class="service-heading">
                        <div>Solutions innovantes</div>
                        <div><span>pour votre entreprise</span></div>
                        </h2>
                    </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                    <div class="service-summary">
                        <p>
                        J'intègre des stratégies avant-gardistes, des approches créatives et des technologies de pointe pour offrir des expériences exceptionnelles qui favorisent la croissance et engagent les marchés cibles.
                        </p>
                        <a href="#contact" class="service-btn">
                        Contactez-moi
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                </div>

                <div class="row justify-content-center">
                @forelse($services as $index => $service)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 + 100 }}">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                @if($service->photo1)
                                    <img src="{{ asset('storage/' . $service->photo1) }}" alt="{{ $service->nom }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                @else
                                    <i class="bi bi-briefcase"></i>
                                @endif
                            </div>
                            @if($service->url)
                                <a href="{{ $service->url }}" target="_blank" class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            @endif
                            <h3>
                                {{ $service->nom }}
                            </h3>
                            <p>
                                {{ $service->description ?? 'Description du service' }}
                            </p>
                            @if($service->competences->count() > 0)
                                <div class="service-tags mt-3">
                                    @foreach($service->competences->take(3) as $competence)
                                        <span class="badge bg-secondary me-1">{{ $competence->nom }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Aucun service renseigné pour le moment.</p>
                    </div>
                @endforelse
                </div>

            </div>

        </section>
