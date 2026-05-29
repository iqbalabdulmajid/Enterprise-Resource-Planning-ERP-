<header class="pc-header">
    <div class="header-wrapper">
        {{-- Bagian Kiri (Menu & Search) - Bisa dibiarkan statis untuk sekarang --}}
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <li class="pc-h-item pc-sidebar-collapse">
                    <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Bagian Kanan (Notifikasi & Profil) --}}
        <div class="ms-auto">
            <ul class="list-unstyled">
                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="ti ti-language"></i>
                        <span class="ms-1 text-uppercase">{{ app()->getLocale() }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                        <a class="dropdown-item {{ app()->getLocale() === 'id' ? 'active' : '' }}"
                            href="{{ route('locale.switch', ['locale' => 'id']) }}">
                            {{ __('ui.lang_id') }}
                        </a>
                        <a class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                            href="{{ route('locale.switch', ['locale' => 'en']) }}">
                            {{ __('ui.lang_en') }}
                        </a>
                    </div>
                </li>

                {{-- Dropdown notifikasi (statis) --}}
                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="ti ti-bell"></i>
                    </a>
                    <div class="dropdown-menu dropdown-notification dropdown-menu-end pc-h-dropdown">
                        {{-- Konten notifikasi statis Anda bisa diletakkan di sini --}}
                        <div class="dropdown-header d-flex align-items-center justify-content-between">
                            <h5 class="m-0">{{ __('ui.notifications') }}</h5>
                        </div>
                    </div>
                </li>

                {{-- 👇 [BAGIAN YANG DIPERBAIKI] Dropdown Profil Pengguna 👇 --}}
                @auth
                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" data-bs-auto-close="outside" aria-expanded="false">
                            {{-- Menggunakan service ui-avatars untuk membuat avatar dari inisial nama --}}
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                                alt="user-image" class="user-avtar">
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <div class="d-flex mb-1">
                                    <div class="flex-shrink-0">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                                            alt="user-image" class="user-avtar wid-35">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                                        <span>{{ Auth::user()->roleLabel() }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol Logout --}}
                            <a href="{{ route('logout') }}" class="dropdown-item"
                                onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                <i class="ti ti-power"></i>
                                <span>{{ __('ui.logout') }}</span>
                            </a>

                            {{-- Form tersembunyi untuk proses logout yang aman --}}
                            <form id="logout-form-header" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</header>
