<nav style="background-color: #007bff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; gap: 30px; align-items: center;">
            <a href="{{ route('vehiculos.index') }}" style="color: white; text-decoration: none; font-size: 20px; font-weight: bold;">
                ReservaPasaje
            </a>
            
            @auth
                @if(Auth::user()->rol->nombre === 'Administrador')
                    <a href="{{ route('admin.vehiculos.index') }}" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; {{ request()->routeIs('admin.*') ? 'background-color: rgba(255,255,255,0.2);' : '' }}">
                        Panel Admin
                    </a>
                @else
                    <a href="{{ route('vehiculos.index') }}" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; {{ request()->routeIs('vehiculos.*') ? 'background-color: rgba(255,255,255,0.2);' : '' }}">
                        Vehículos
                    </a>
                    <a href="{{ route('reservas.index') }}" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; {{ request()->routeIs('reservas.*') ? 'background-color: rgba(255,255,255,0.2);' : '' }}">
                        Mis Reservas
                    </a>
                    @if(Auth::user()->rol->nombre === 'Chofer')
                        <a href="{{ route('chofer.dashboard') }}" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; {{ request()->routeIs('chofer.*') ? 'background-color: rgba(255,255,255,0.2);' : '' }}">
                            Panel Chofer
                        </a>
                    @endif
                @endif
            @endauth
        </div>
        
        <div style="display: flex; gap: 15px; align-items: center;">
            @auth
                <span style="color: white;">
                    👤 {{ Auth::user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
                        Cerrar Sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" style="color: white; text-decoration: none; padding: 8px 15px; border: 1px solid white; border-radius: 4px;">
                    Iniciar Sesión
                </a>
                <a href="{{ route('register') }}" style="background-color: white; color: #007bff; text-decoration: none; padding: 8px 15px; border-radius: 4px; font-weight: bold;">
                    Registrarse
                </a>
            @endauth
        </div>
    </div>
</nav>
