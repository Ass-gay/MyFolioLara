<section id="about" class="about section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row">
      <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="200">
        <div class="profile-card">
          <div class="profile-header">
            <div class="profile-image">
              <img src="{{ asset('images/ass.jpg') }}" alt="{{ $user->nom }}" class="img-fluid">
            </div>
            <div class="profile-badge">
              <i class="bi bi-check-circle-fill"></i>
            </div>
          </div>

          <div class="profile-content">
            <h3>{{ $user->nom }}</h3>
            <p class="profession">{{ $user->slogan }}</p>

            <div class="contact-links">
              <a href="mailto:{{ $user->email }}" class="contact-item">
                <i class="bi bi-envelope"></i>
                {{ $user->email }}
              </a>
              <a href="tel:{{ $user->tel1 }}" class="contact-item">
                <i class="bi bi-telephone"></i>
                {{ $user->tel1 }}
              </a>
              <a href="#" class="contact-item">
                <i class="bi bi-geo-alt"></i>
                {{ $user->adresse }}
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
        <div class="about-content">
          <div class="section-header">
            <span class="badge-text">À propos de moi</span>
            <h2>{{ $user->slogan }}</h2>
          </div>

          <div class="description">
            <p> {{ $user->description }}</p>

            <p>
              J’accompagne mes clients dans la réalisation de leurs projets digitaux,
              de la conception à la mise en ligne, avec une attention particulière à la qualité
              et à l’expérience utilisateur.
            </p>
          </div>

          <div class="stats-grid">
            <div class="stat-item">
              <div class="stat-number">50+</div>
              <div class="stat-label">Projets réalisés</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">2+</div>
              <div class="stat-label">Années d’expérience</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">95%</div>
              <div class="stat-label">Clients satisfaits</div>
            </div>
          </div>

          <div class="details-grid">
            <div class="detail-row">
              <div class="detail-item">
                <span class="detail-label">Spécialisation</span>
                <span class="detail-value">Développement Web & Design Graphique</span>
              </div>
              <div class="detail-item">
                <span class="detail-label">Niveau</span>
                <span class="detail-value">Intermédiaire / Avancé</span>
              </div>
            </div>
            <div class="detail-row">
              <div class="detail-item">
                <span class="detail-label">Formation</span>
                <span class="detail-value">Informatique / Développement Web</span>
              </div>
              <div class="detail-item">
                <span class="detail-label">Langues</span>
                <span class="detail-value">Français, Wolof, Anglais</span>
              </div>
            </div>
          </div>

          <div class="cta-section">
            <a href="{{ asset('images/CV_AG.jpeg') }}" class="btn btn-primary">
              <i class="bi bi-download"></i>
              Télécharger mon CV
            </a>
            <a href="#contact" class="btn btn-outline">
              <i class="bi bi-chat-dots"></i>
              Me contacter
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>

</section>
