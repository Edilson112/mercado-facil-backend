<div class="iq-sidebar">
    <div class="iq-sidebar-logo d-flex justify-content-between">
        <a href="{{ route('dashboard') }}">
            <span class="logo-dot"></span>
            <span>MercadoFacil</span>
        </a>
        <div class="iq-menu-bt align-self-center">
            <div class="wrapper-menu">
                <div class="main-circle"><i class="las la-bars"></i></div>
                <div class="hover-circle"><i class="las la-times"></i></div>
            </div>
        </div>
    </div>
    <div id="sidebar-scrollbar">
        <nav class="iq-sidebar-menu">
            <ul id="iq-sidebar-toggle" class="iq-menu">
                <li class="{{ Route::currentRouteName() == 'dashboard' ? 'active active-menu' : '' }}">
                    <a href="{{ route('dashboard') }}" class="iq-waves-effect">
                        <i class="las la-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Quiosque do Agente -->
                <li class="{{ Route::currentRouteName() == 'quiosque' ? 'active active-menu' : '' }}">
                    <a href="{{ route('quiosque') }}" class="iq-waves-effect">
                        <i class="las la-store"></i>
                        <span>Quiosque do Agente</span>
                    </a>
                </li>

                <!-- Vendedores -->
                <li class="{{ Route::currentRouteName() == 'vendors.index' ? 'active active-menu' : '' }}">
                    <a href="{{ route('vendors.index') }}" class="iq-waves-effect">
                        <i class="las la-users"></i>
                        <span>Vendedores</span>
                    </a>
                </li>

                <!-- Transações -->
                <li class="iq-menu-item">
                    <a href="javascript:void(0)" class="iq-waves-effect">
                        <i class="las la-exchange-alt"></i>
                        <span>Transações</span>
                        <i class="ri-arrow-right-s-line iq-arrow-right"></i>
                    </a>
                    <ul class="iq-submenu">
                        <li><a href="{{ route('transactions.index') }}"><i class="las la-list"></i>Listar Transações</a></li>
                        <li><a href="{{ route('transactions.create') }}"><i class="las la-plus-circle"></i>Nova Cobrança</a></li>
                        <li><a href="{{ route('reconcile-payment') }}"><i class="las la-check-double"></i>Reconciliação</a></li>
                    </ul>
                </li>

                <!-- Relatórios -->
                <li class="iq-menu-item">
                    <a href="javascript:void(0)" class="iq-waves-effect">
                        <i class="las la-chart-line"></i>
                        <span>Relatórios</span>
                        <i class="ri-arrow-right-s-line iq-arrow-right"></i>
                    </a>
                    <ul class="iq-submenu">
                        <li><a href="{{ route('reports.sales') }}"><i class="las la-chart-bar"></i>Vendas</a></li>
                        <li><a href="{{ route('reports.vendors') }}"><i class="las la-users"></i>Vendedores</a></li>
                        <li><a href="{{ route('reports.financial') }}"><i class="las la-coins"></i>Financeiro</a></li>
                    </ul>
                </li>

                <!-- Configurações -->
                <li class="iq-menu-item">
                    <a href="javascript:void(0)" class="iq-waves-effect">
                        <i class="las la-cog"></i>
                        <span>Configurações</span>
                        <i class="ri-arrow-right-s-line iq-arrow-right"></i>
                    </a>
                    <ul class="iq-submenu">
                        <li><a href="{{ route('users') }}"><i class="las la-user-shield"></i>Usuários</a></li>
                        <li><a href="{{ route('origin-channels') }}"><i class="las la-broadcast-tower"></i>Canais de Origem</a></li>
                        <li><a href="{{ route('profile') }}"><i class="las la-user-circle"></i>Perfil</a></li>
                    </ul>
                </li>

                <!-- Logout -->
                <li>
                    <a href="{{ route('logout') }}" class="iq-waves-effect" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="las la-sign-out-alt"></i>
                        <span>Sair</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</div>

<style>
    /* Estilo igual ao novo design */
    .iq-sidebar {
        background: #fff;
        border-right: 1px solid #E9ECEF;
    }

    .iq-sidebar-logo {
        padding: 20px;
        border-bottom: 1px solid #E9ECEF;
    }

    .iq-sidebar-logo a {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .logo-dot {
        width: 10px;
        height: 10px;
        background: #185FA5;
        border-radius: 50%;
        display: inline-block;
    }

    .iq-sidebar-logo span {
        font-size: 18px;
        font-weight: 700;
        color: #343A40;
    }

    .iq-menu {
        list-style: none;
        padding: 20px 0;
        margin: 0;
    }

    .iq-menu li {
        margin: 2px 0;
    }

    .iq-menu li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 20px;
        color: #6C757D;
        text-decoration: none;
        transition: all 0.2s;
        border-left: 3px solid transparent;
    }

    .iq-menu li a i {
        width: 20px;
        font-size: 16px;
    }

    .iq-menu li a:hover {
        background: #F8F9FA;
        color: #343A40;
    }

    .iq-menu li.active a {
        background: #E6F1FB;
        color: #185FA5;
        border-left-color: #185FA5;
        font-weight: 500;
    }

    .iq-submenu {
        list-style: none;
        padding-left: 0;
        margin-top: 0;
    }

    .iq-submenu li a {
        padding: 8px 20px 8px 52px;
        font-size: 13px;
    }

    .iq-menu-item .iq-arrow-right {
        margin-left: auto;
        transition: transform 0.3s;
    }

    .iq-menu-item.active .iq-arrow-right {
        transform: rotate(90deg);
    }

    .iq-menu-item .iq-submenu {
        display: none;
    }

    .iq-menu-item.active .iq-submenu {
        display: block;
    }
</style>

<script>
    document.querySelectorAll('.iq-menu-item > a:first-child').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.closest('.iq-menu-item');
            parent.classList.toggle('active');
        });
    });
</script>