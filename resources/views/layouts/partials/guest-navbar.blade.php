  <!-- Navbar start -->
  <div class="container-fluid nav-bar">
      <div class="container">
          <nav class="navbar navbar-light navbar-expand-lg py-4">
              <a href="{{ url('/') }}" class="navbar-brand">
                  <img src="{{ asset('assets-guest/img/logoselerarasa.png') }}" alt="Selera Rasa" style="height: 80px;">
              </a>
              <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                  data-bs-target="#navbarCollapse">
                  <span class="fa fa-bars text-primary"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarCollapse">
                  <div class="navbar-nav mx-auto">
                      <a href="{{ url('/') }}" class="nav-item nav-link active">Home</a>
                      <a href="tentang.html" class="nav-item nav-link">Tentang </a>
                      <a href="layanan.html" class="nav-item nav-link">Layanan</a>
                      <a href="catering.html" class="nav-item nav-link">Catering</a>
                      <a href="menu.html" class="nav-item nav-link">Menu</a>
                      <div class="nav-item dropdown">
                          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Galeri</a>
                          <div class="dropdown-menu bg-light">
                              <a href="book.html" class="dropdown-item">Booking</a>
                              <a href="blog.html" class="dropdown-item">Our Blog</a>
                              <a href="team.html" class="dropdown-item">Our Team</a>
                              <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                              <a href="404.html" class="dropdown-item">404 Page</a>
                          </div>
                      </div>
                      <a href="{{ url('/contact') }}" class="nav-item nav-link text-nowrap">Contact Us</a>
                      @if (auth()->check())

                          <div class="nav-item dropdown">
                              <a href="#" class="nav-link dropdown-toggle d-flex align-items-center text-nowrap"
                                  data-bs-toggle="dropdown">

                                  @if (Auth::user()->profile_picture)
                                      <img src="{{ Storage::url(Auth::user()->profile_picture) }}" alt="Profile"
                                          class="rounded-circle me-2" style="width:32px;height:32px;object-fit:cover;">
                                  @else
                                      <i class="fas fa-user-circle me-2" style="font-size:25px;"></i>
                                  @endif

                                  {{ Auth::user()->name }}

                              </a>

                              <div class="dropdown-menu dropdown-menu-end shadow border-0">

                                  <div class="px-3 py-2">
                                      <div class="fw-bold">{{ Auth::user()->name }}</div>
                                      <span class="badge bg-primary">
                                          {{ ucfirst(Auth::user()->role) }}
                                      </span>
                                  </div>

                                  <div class="dropdown-divider"></div>

                                  <a href="{{ route('profile.show') }}" class="dropdown-item">
                                      <i class="fas fa-user me-2"></i>
                                      My Profile
                                  </a>

                                  <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                      <i class="fas fa-edit me-2"></i>
                                      Edit Profile
                                  </a>

                                  <div class="dropdown-divider"></div>

                                  <form action="{{ route('logout') }}" method="POST">
                                      @csrf
                                      <button type="submit" class="dropdown-item text-danger">
                                          <i class="fas fa-sign-out-alt me-2"></i>
                                          Logout
                                      </button>
                                  </form>

                              </div>
                          </div>
                      @else
                          <a href="{{ url('/auth') }}" class="nav-item nav-link">Login</a>

                      @endif

                  </div>
                  <button class="btn-search btn btn-primary btn-md-square me-4 rounded-circle d-none d-lg-inline-flex"
                      data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fas fa-search"></i></button>
                  <a href="" class="btn btn-primary py-2 px-4 d-none d-xl-inline-block rounded-pill">Book Now</a>
              </div>
          </nav>
      </div>
  </div>
  <!-- Navbar End -->
