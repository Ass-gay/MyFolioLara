<div id="sidebar" class="sidebar">
			<div data-scrollbar="true" data-height="100%">
				<ul class="nav">
					<li class="nav-profile">
						<a href="javascript:;" data-toggle="nav-profile">
							<div class="cover with-shadow"></div>
							<div class="image">
								<img src="{{ asset('images/ass.jpg') }}" alt="{{ Auth::user()->nom }}" />
							</div>
							<div class="info">
								<b class="caret pull-right"></b>{{ Auth::user()->nom }}
								<small>{{ Auth::user()->slogan }}</small>
							</div>
						</a>
					</li>
					<li>
						<ul class="nav nav-profile">
							<li><a href="javascript:;"><i class="fa fa-cog"></i> Settings</a></li>
							<li><a href="javascript:;"><i class="fa fa-pencil-alt"></i> Send Feedback</a></li>
							<li><a href="javascript:;"><i class="fa fa-question-circle"></i> Helps</a></li>
						</ul>
					</li>
				</ul>
				<ul class="nav"><li class="nav-header">Navigation</li>

					{{-- Mes Compétences --}}
					<li class="has-sub">
						<a href="{{route('competences.liste')}}">
							<i class="fa fa-lightbulb"></i>
							<span>Mes Compétences</span>
						</a>
					</li>

					{{-- Mes Expériences --}}
					<li class="has-sub">
						<a href="{{route('experiences.liste')}}">
							<i class="fa fa-briefcase"></i>
							<span>Mes Expériences</span>
						</a>
					</li>

					{{-- Mes Entreprises --}}
					<li class="has-sub">
						<a href="{{route('entreprises.liste')}}">
							<i class="fa fa-building"></i>
							<span>Mes Entreprises</span>
						</a>
					</li>

					{{-- Mes Formations --}}
					<li class="has-sub">
						<a href="{{route('formations.liste')}}">
							<i class="fa fa-graduation-cap"></i>
							<span>Mes Formations</span>
						</a>
					</li>

					{{-- Mes Projets --}}
					<li class="has-sub">
						<a href="{{route('projets.liste')}}">
							<i class="fa fa-folder-open"></i>
							<span>Mes Projets</span>
						</a>
					</li>

					{{-- Contact --}}
					<li class="has-sub">
						<a href="{{route('contacts.liste')}}">
							<i class="fa fa-envelope"></i>
							<span>Contact</span>
						</a>
					</li>

					{{-- Categorie --}}
					<li class="has-sub">
						<a href="{{route('categories.liste')}}">
							<i class="fa fa-tags"></i>
							<span>Categorie</span>
						</a>
					</li>

					{{-- Déconnexion --}}
					<li class=" mt-2 has-sub">
						<form method="POST" action="{{ route('logout') }}">
								@csrf
							<a class="ml-3 text-gray-500" href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
								<i class="fa fa-sign-out-alt"></i>
								<span>Déconnexion</span>
							</a>
						</form>
					</li>

					<li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="fa fa-angle-double-left"></i></a></li>
				</ul>
			</div>
		</div>
		<div class="sidebar-bg"></div>
