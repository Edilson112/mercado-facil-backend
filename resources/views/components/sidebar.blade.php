<!-- Sidebar  -->
<div class="iq-sidebar">
    <div class="iq-sidebar-logo d-flex justify-content-between">
        <a href="/" class="header-logo">
            <img src="{{ asset('assets/images/logosimple.png') }}" class="img-fluid rounded-normal" alt="">
            <div class="logo-title font-size-19 font-weight-200">
                <span style="text-transform: capitalize; color: #2ead68;">Poupfy</span>
            </div>
        </a>
        <div class="iq-menu-bt-sidebar">
            <div class="iq-menu-bt align-self-center">
                <div class="wrapper-menu">
                    <div class="main-circle"><i class="ri-arrow-left-s-line"></i></div>
                    <div class="hover-circle"><i class="ri-arrow-right-s-line"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div id="sidebar-scrollbar">
        <nav class="iq-sidebar-menu">
            <ul id="iq-sidebar-toggle" class="iq-menu">
                <li class="{{ Route::currentRouteName() == 'dashboard' ? 'active active-menu' : '' }}">
                    <a href="{{ route('dashboard') }}" class="iq-waves-effect"><i
                            class="las la-house-damage"></i><span>Dashboard</span></a>
                </li>

                <ul id="iq-sidebar-toggle" class="iq-menu">
                <li class="{{ Route::currentRouteName() == 'vehicles' ? 'active active-menu' : '' }}">
                    <a href="{{ route('vehicles') }}" class="iq-waves-effect"><i
                            class="las la-car"></i><span>Veículos</span></a>
                </li>

                <li class="{{ Route::currentRouteName() == 'drivers-livewire' ? 'active active-menu' : '' }}">
                    <a href="{{ route('drivers-livewire') }}" class="iq-waves-effect"><i
                            class="las la-user-tie"></i><span>Condutores</span></a>
                </li>

                <li class="{{ Route::currentRouteName() == 'expenses-livewire' ? 'active active-menu' : '' }}">
                    <a href="{{ route('expenses-livewire') }}" class="iq-waves-effect"><i
                            class="las la-wallet"></i><span>Dispesas</span></a>
                </li>

                <li class="{{ Route::currentRouteName() == 'allocation-livewire' ? 'active active-menu' : '' }}">
                    <a href="{{ route('allocation-livewire') }}" class="iq-waves-effect"><i
                            class="las la-route"></i><span>Rotas</span></a>
                </li>
                
                <li class="{{ Route::currentRouteName() == 'revenues-livewire' ? 'active active-menu' : '' }}">
                    <a href="{{ route('revenues-livewire') }}" class="iq-waves-effect"><i
                            class="las la-coins"></i><span>Receitas</span></a>
                </li>

                <li class="{{ Route::currentRouteName() == 'contract-generator' ? 'active active-menu' : '' }}">
                    <a href="{{ route('contract-generator') }}" class="iq-waves-effect"><i
                            class="las la-file-contract"></i><span>Contratos</span></a>
                </li>

                <li class="{{ in_array(Route::currentRouteName(), ['user-livewire']) ? 'active active-menu' : '' }}">
                    <a href="#settings" class="iq-waves-effect" data-toggle="collapse"
                       aria-expanded="{{ in_array(Route::currentRouteName(), ['user-livewire',]) ? 'true' : 'false' }}">
                        <span class="ripple rippleEffect"></span>
                        <i class="las la-cog iq-arrow-left"></i>
                        <span>Configurações</span>
                        <i class="ri-arrow-right-s-line iq-arrow-right"></i>
                    </a>
                    <ul id="settings"
                        class="iq-submenu collapse {{ in_array(Route::currentRouteName(), ['user-livewire']) ? 'show' : '' }}"
                        data-parent="#iq-sidebar-toggle">


                        <li class="{{ Route::currentRouteName() == 'user-livewire' ? 'active' : '' }}">
                            <a href="{{ route('user-livewire') }}">Utilizadores</a>
                        </li>
                    </ul>
                </li>


                <li>
                    <a href="https://news.loangestor.com/" target="_blank" class="iq-waves-effect"><i
                            class="las la-fire-alt"></i><span>Novidades</span></a>
                </li>
            </ul>
        </nav>
        <div id="sidebar-bottom" class="p-3 position-relative">
            <div class="iq-card bg-primary rounded">

            </div>
        </div>
    </div>
</div>
