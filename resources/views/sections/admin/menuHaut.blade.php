<div id="header" class="header navbar-default">

  <div class="navbar-header">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
      <span class="navbar-logo"></span> <b>AG</b> GEAPHISTE
    </a>

    <button type="button" class="navbar-toggle" data-click="sidebar-toggled">
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
    </button>
  </div>

  <ul class="navbar-nav navbar-right">

    <!-- 🔍 Search -->
    <li class="navbar-form">
      <form action="" method="GET">
        <div class="form-group">
          <input type="text" name="search" class="form-control" placeholder="Rechercher..." />
          <button type="submit" class="btn btn-search">
            <i class="fa fa-search"></i>
          </button>
        </div>
      </form>
    </li>

    <!-- 🔔 Notifications -->
    <li class="dropdown">
      <a href="#" data-toggle="dropdown" class="dropdown-toggle f-s-14">
        <i class="fa fa-bell"></i>
        <span class="label">0</span>
      </a>

      <div class="dropdown-menu dropdown-menu-right">
        <div class="dropdown-header">Notifications</div>

        <div class="dropdown-item text-center text-muted">
          Aucune notification
        </div>
      </div>
    </li>

    <!-- 👤 USER CONNECTÉ -->
    <li class="dropdown navbar-user">
      <a href="#" class="dropdown-toggle" data-toggle="dropdown">

        <img src="{{ asset('images/ass.jpg') }}" alt="{{ Auth::user()->nom }}"

        <span class="d-none d-md-inline">
          {{ Auth::user()->nom }}
        </span>
        <b class="caret"></b>
      </a>

      <div class="dropdown-menu dropdown-menu-right">
        <a href="{{ route('profile.edit') }}" class="dropdown-item">
          Modifier profil
        </a>

        <div class="dropdown-divider"></div>

        <!-- 🔐 Logout sécurisé -->
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="dropdown-item">
            Déconnexion
          </button>
        </form>
      </div>
    </li>

  </ul>

</div>
