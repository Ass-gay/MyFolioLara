<section id="skills" class="skills section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Mes Competence</h2>
        <p>Développeur web maîtrisant Laravel, PHP, JavaScript et MySQL, avec de bonnes compétences en communication,
            travail en équipe et gestion du temps.
        </p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        @if ($competences->count() > 0)
            <div class="row">
                @foreach ($competences->chunk(ceil($competences->count() / 2)) as $chunk)
                <div class="col-lg-6">
                    <div class="skills-category" data-aos="fade-up" data-aos-delay="200">
                    <h3>{{ $loop->first ? 'Competence principales' : 'Autres Competences'}}</h3>
                    <div class="skills-animation">
                        @foreach ($chunk as $competence)
                        <div class="skill-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4>{{ $competence->nom }}</h4>
                                <span class="skill-percentage">{{ $competence->niveau ?? 80 }}%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="{{ $competence->niveau }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="skill-tooltip">{{ $competence->description }}</div>
                        </div>
                        @endforeach
                    </div>
                    </div><!-- End Frontend Skills -->
                </div>
                @endforeach
            </div>
            @else
            <div class="row">
                <div class="col-lg-12 text-center">
                    <p>Il y a aucune competence pour le moment</p>
                </div>
            </div>
        @endif
      </div>

    </section>
