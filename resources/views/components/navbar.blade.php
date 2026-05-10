<nav class="iq-navbar navbar navbar-expand-lg iq-navbar-dark">
    <div class="container-fluid">
        <div class="iq-navbar-logo d-flex justify-content-between">
            <div class="iq-header-img">
                <a href="{{ route('dashboard') }}" class="header-logo">
                    <img src="{{ asset('assets/images/logo.png') }}" class="img-fluid" alt="">
                </a>
            </div>
            <div class="iq-menu-bt align-self-center">
                <div class="wrapper-menu">
                    <div class="main-circle"><i class="las la-bars"></i></div>
                    <div class="hover-circle"><i class="las la-times"></i></div>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle iq-card-icon iq-bg-primary p-2">
                                <i class="las la-user-circle fs-4"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">{{ auth()->user()->name ?? 'Usuário' }}</h6>
                                <small class="text-muted">{{ auth()->user()->type ?? 'admin' }}</small>
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="las la-user"></i> Perfil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="las la-sign-out-alt"></i> Sair
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>