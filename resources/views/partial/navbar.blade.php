<nav class="navbar fixed-top navbar-dark custom-navbar transparent">
    <div class="container-fluid">

        <a class="navbar-brand" href="#"></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar"
            aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end custom-offcanvas dark-mode" tabindex="-1" id="offcanvasDarkNavbar">

            <!-- HEADER -->
            <div class="offcanvas-header mobile-menu-header">
                <button type="button" class="mobile-menu-close" data-bs-dismiss="offcanvas" aria-label="Close">
                    <span></span>
                    <span></span>
                </button>
            </div>

            <!-- BODY -->
            <div class="offcanvas-body mobile-menu-body">

                <!-- MAIN MENU -->
                <ul class="navbar-nav mobile-menu-links">

                    <li class="nav-item">
                        <a class="nav-link {{ $tittle === 'home' ? 'active' : '' }}" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ $tittle === 'project' ? 'active' : '' }}" href="/blog">Project</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ $tittle === 'about' ? 'active' : '' }}" href="/about">Aboute</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ $tittle === 'categories' ? 'active' : '' }}"
                            href="/categories">Catregory</a>
                    </li>

                </ul>

                <!-- AUTH -->
                <div class="mobile-menu-auth">

                    @auth
                        <div class="nav-item dropdown">

                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Wellcome back, {{ auth()->user()->name }}
                            </a>

                            <ul class="dropdown-menu">

                                <li>
                                    <a class="dropdown-item" href="/dashboard">
                                        <i class="bi bi-layout-text-sidebar-reverse"></i>
                                        Dashboard
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="/logout" method="post">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-in-left"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>
                        </div>
                    @else
                        <a class="nav-link" href="/login">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </a>
                    @endauth

                </div>

                <!-- SEARCH -->
                <form class="d-flex mobile-menu-search">
                    <input class="form-control" type="search" placeholder="Search">

                    <button class="btn btn-success" type="submit">
                        Search
                    </button>
                </form>

                <!-- CONTACT -->
                <div class="mobile-menu-footer">
                    <p class="mb-1">Wanna talk to us?</p>
                    <a href="https://www.instagram.com/pour.pictures/">
                        Contact
                    </a>
                </div>

                <!-- SOCIAL -->
                <div class="mobile-menu-social">
                    <div class="row g-2">
                        <div class="col">Social</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>
