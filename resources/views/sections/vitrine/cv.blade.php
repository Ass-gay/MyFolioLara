<section id="resume" class="resume section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Mon CV</h2>
        <p>Graphiste, photographe et développeur web,
            je combine créativité et technique pour offrir des solutions modernes et professionnelles.
        </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <!-- Mes Infos -->
          <div class="col-lg-4">
            <div class="resume-side" data-aos="fade-right" data-aos-delay="100">
              <div class="profile-img mb-4">
                <img src="{{ asset('images/ass.jpg') }}" alt="{{ $user->nom }}" class="img-fluid rounded">
              </div>

              <h3>Résumé professionnel</h3>
              <p>{{ $user->description ?? 'Je suis develpper front-end' }}</p>

              <h3 class="mt-4">Infos de Contact</h3>
              <ul class="contact-info list-unstyled">
                <li><i class="bi bi-geo-alt"></i> {{ $user->adresse }}</li>
                <li><i class="bi bi-envelope"></i> {{ $user->email }}</li>
                <li><i class="bi bi-phone"></i> {{ $user->tel1 }}</li>
                <li><i class="bi bi-linkedin"></i> {{ $user->link }}</li>
              </ul>

              <div class="skills-animation mt-4">
                <h3>Competence Soft Skills</h3>
                @foreach ($competenceSoftSkills as $competence)
                <div class="skill-item">
                  <div class="d-flex justify-content-between">
                    <span>{{ $competence->nom }}</span>
                    <span>{{ $competence->niveau }}</span>
                  </div>
                  <div class="progress">
                    <div class="progress-bar" role="progressbar" aria-valuenow="{{ $competence->niveau }}" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>

          <div class="col-lg-8 ps-4 ps-lg-5">
            <!-- Mes Experience  -->
            <div class="resume-section" data-aos="fade-up">
              <h3><i class="bi bi-briefcase me-2"></i>Expérience professionnelle</h3>
                @foreach ($experiences as $experience)
                <div class="resume-item">
                    <h4>{{ $experience->poste }}</h4>
                    <h5>{{ $experience->duree }}</h5>
                    <p class="company"><i class="bi bi-building"></i>{{ $experience->entreprise ? $experience->entreprise->nom : 'Entreprise non renseigne' }}</p>
                    @if ($experience->tache)
                    <ul>
                        @foreach (explode("\n", $experience->tache) as $tache)
                        <li>{{ trim($tache)}}</li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- Education Section -->
            <div class="resume-section" data-aos="fade-up" data-aos-delay="100">
            <h3><i class="bi bi-mortarboard me-2"></i>Education</h3>

            <div class="resume-item">
                <h4>Licence en Sciences Technologie - Informatique de Gestion</h4>
                <h5>2022 - 2025</h5>
                <p class="company"><i class="bi bi-building"></i> Université Cheikh Ahmadou Bamba de Dakar</p>
                <p>Formation en développement informatique, gestion de bases de données et systèmes d'information.</p>
            </div>

            <div class="resume-item">
                <h4>Baccalauréat Général</h4>
                <h5>2022</h5>
                <p class="company"><i class="bi bi-building"></i> École Privée Manar Al Houda - Louga</p>
                <p>Diplôme de fin d’études secondaires.</p>
            </div>
            </div>

            <!-- Certifications Section -->
            <div class="resume-section" data-aos="fade-up" data-aos-delay="200">
            <h3><i class="bi bi-award me-2"></i>Certifications</h3>

            <div class="resume-item">
                <h4>Attestation en Photographie</h4>
                <h5>2025</h5>
                <p>Centre de Formation Professionnelle - School Photographie</p>
            </div>
            </div>
          </div>
        </div>

      </div>

    </section>
