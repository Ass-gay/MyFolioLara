   <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
                <p>N'hésitez pas à me contacter pour discuter de vos projets ou pour toute question. Je serai ravi d'échanger avec vous.</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row g-4 g-lg-5">
                    <div class="col-lg-5">
                        <div class="info-box">
                        <h3>Informations de Contact</h3>
                        <p>Vous pouvez me joindre via les coordonnées ci-dessous. Je suis disponible pour répondre à vos questions.</p>

                        <div class="info-item">
                            <div class="icon-box">
                            <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="content">
                            <h4>Adresse</h4>
                            <p>{{ $user->adresse ?? 'Adresse non renseignée' }}</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon-box">
                            <i class="bi bi-telephone"></i>
                            </div>
                            <div class="content">
                            <h4>Téléphone</h4>
                            <p>{{ $user->tel1 ?? 'Téléphone non renseigné' }}</p>
                            @if($user->tel2)
                                <p>{{ $user->tel2 }}</p>
                            @endif
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon-box">
                            <i class="bi bi-envelope"></i>
                            </div>
                            <div class="content">
                            <h4>Email</h4>
                            <p>{{ $user->email ?? 'Email non renseigné' }}</p>
                            </div>
                        </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="contact-form">
                        <h3>Entrer en Contact</h3>
                        <p>Remplissez le formulaire ci-dessous et je vous répondrai dans les plus brefs délais.</p>

                        @if(session('success'))
                            <div class="alert alert-success mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger mb-4">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.public') }}" method="POST">
                            @csrf
                            <div class="row gy-4">

                            <div class="col-md-6">
                                <input type="text" name="nom" class="form-control" placeholder="Votre nom" value="{{ old('nom') }}" required>
                            </div>

                            <div class="col-md-6">
                                <input type="email" class="form-control" name="email" placeholder="Votre email" value="{{ old('email') }}" required>
                            </div>

                            <div class="col-12">
                                <input type="text" class="form-control" name="sujet" placeholder="Sujet" value="{{ old('sujet') }}" required>
                            </div>

                            <div class="col-12">
                                <textarea class="form-control" name="message" rows="6" placeholder="Votre message" required>{{ old('message') }}</textarea>
                            </div>

                            <div class="col-12 text-center">
                                <button type="submit" class="btn">Envoyer le message</button>
                            </div>

                            </div>
                        </form>

                        </div>
                    </div>
                </div>

            </div>

        </section>
