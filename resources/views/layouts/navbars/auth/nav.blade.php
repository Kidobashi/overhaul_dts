<?php
// phpinfo();
?>
<style>
    /* Dark Navigation Styles */
    nav a {
        outline: none;
        text-decoration: none !important;
    }

    .navbar-dark-modern {
        background: rgba(26, 26, 26, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
    }

    .nav-item-modern {
        position: relative;
        color: #E5E5E5;
        transition: all 0.3s ease;
    }

    .nav-item-modern::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -5px;
        left: 50%;
        background: linear-gradient(90deg, #3B82F6, #60A5FA);
        transform: translateX(-50%);
        transition: width 0.3s ease;
    }

    .nav-item-modern:hover::after,
    .nav-item-modern.active::after {
        width: 100%;
    }

    .nav-item-modern:hover {
        color: #60A5FA;
    }

    .navbar-brand-modern {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: 1px;
    }

    .user-dropdown-dark {
        background-color: #1A1A1A;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    }

    .user-dropdown-dark .dropdown-item {
        color: #E5E5E5;
        transition: all 0.2s ease;
    }

    .user-dropdown-dark .dropdown-item:hover {
        background-color: #252525;
        color: #60A5FA;
    }

    .user-dropdown-dark .dropdown-divider {
        border-color: rgba(255, 255, 255, 0.1);
    }

    /* Auth Buttons */
    .btn-auth-login {
        background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.5rem 1.5rem;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn-auth-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.4);
    }

    .btn-auth-register {
        background: transparent;
        border: 2px solid #3B82F6;
        color: #3B82F6;
        font-weight: 600;
        padding: 0.5rem 1.5rem;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn-auth-register:hover {
        background: rgba(59, 130, 246, 0.1);
        transform: translateY(-2px);
        color: #60A5FA;
        border-color: #60A5FA;
    }

    @media only screen and (max-width: 768px) {
        .navbar-brand-modern {
            font-size: 1.2rem;
        }
    }
</style>

<nav class="navbar navbar-expand-md navbar-dark navbar-dark-modern sticky-top">
    <div class="container-fluid px-4">
        <!-- Brand/Logo -->
        <a class="navbar-brand navbar-brand-modern" href="/">
            <i class="fas fa-qrcode me-2"></i>{{ config('app.name', 'DocTraSys') }}
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-md-0">
                <li class="nav-item mx-2">
                    <a class="nav-link nav-item-modern {{ Request::is('/') ? 'active' : '' }}"
                        href="{{ url('/') }}">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                @auth
                    <li class="nav-item mx-2">
                        <a class="nav-link nav-item-modern {{ Request::is('my-qr-codes') ? 'active' : '' }}"
                            href="{{ url('my-qr-codes') }}">
                            <i class="fas fa-list me-1"></i>My QR Codes
                        </a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link nav-item-modern {{ Request::is('generate-qr-codes') ? 'active' : '' }}"
                            href="{{ url('generate-qr-codes') }}">
                            <i class="fas fa-plus-circle me-1"></i>Generate QR Code
                        </a>
                    </li>
                @endauth
            </ul>

            <!-- Right Side: Auth Buttons or User Menu -->
            <div class="d-flex align-items-center">
                @guest
                    <div class="btn-group">
                        <button type="button" class="btn btn-auth-login me-2" data-bs-toggle="modal"
                            data-bs-target="#loginModal">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </button>
                        <button type="button" class="btn btn-auth-register" data-bs-toggle="modal"
                            data-bs-target="#registerModal">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </button>
                    </div>
                @endguest

                @auth
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #E5E5E5;">
                            <i class="fas fa-user-circle fa-lg me-2"></i>
                            <span class="fw-semibold">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end user-dropdown-dark" aria-labelledby="userDropdown">
                            <li class="px-3 py-2">
                                <small class="text-muted-dark">Assigned Office</small>
                                <div class="fw-semibold">
                                    @if (isset(Auth::user()->office->officeName))
                                        {{ Auth::user()->office->officeName }}
                                    @else
                                        <span class="text-warning">Unassigned</span>
                                    @endif
                                </div>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/logout') }}">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>


<!-- @auth
        <nav class="d-flex justify-content-center nav mobile-menu-container nav-justified fixed-bottom bg-success pb-0 mt-5">
            <a class="nav-item nav-link pb-0 mb-0 {{ Request::is('index') ? 'active' : '' }}" href="{{ url('index') }}">
                <i class="fas fa-location-dot fa-lg mb-3"></i>
                <p class="pb-0 mb-0">Tracking</p>
            </a>
            <a class="nav-item nav-link pb-0 mb-0  {{ Request::is('generate-qr-codes') ? 'active' : '' }}" href="{{ url('generate-qr-codes') }}">
                <i class="fas fa-qrcode fa-lg mb-3"></i>
                <p class="pb-0 mb-0">Generate QR</p>
            </a>
            <a class="nav-item nav-link pb-0 mb-0 {{ Request::is('my-qr-codes') ? 'active' : '' }}" href="{{ url('my-qr-codes') }}">
                <i class="fas fa-list fa-lg mb-3" aria-hidden="true"></i>
                <p class="pb-0 mb-0">My QR Codes</p>
            </a>
          </nav>
@endauth -->
{{-- Login Modal --}}
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalTitle"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content"
            style="background-color: #1A1A1A; border: 1px solid rgba(255, 255, 255, 0.1); color: #E5E5E5;">
            <div class="modal-header" style="border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                <h3 class="modal-title" style="color: #E5E5E5;">Login</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <form method="POST" action="{{ route('authenticate') }}">
                    @csrf
                    <p style="color: #A0A0A0;">Please enter your email and password to login</p>
                    <div class="form-outline mb-4">
                        <input type="email"
                            class="form-control form-control-dark @error('email') is-invalid @enderror" name="email"
                            placeholder="Email" />
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-outline mb-2">
                        <input type="password"
                            class="form-control form-control-dark @error('password') is-invalid @enderror"
                            name="password" placeholder="Password" />
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Checkbox -->
                    <div class="form-check d-flex justify-content-center mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }} id="form1Example3" />
                        <label class="form-check-label" for="form1Example3" style="color: #A0A0A0;">&nbsp; Remember
                            password </label>
                    </div>

                    <button class="btn btn-animated w-100 mb-3" type="submit">Login</button>
                    <div class="form-outline mb-2">
                        @if (Route::has('password.request'))
                            <a class="btn btn-link" href="{{ route('password.request') }}" style="color: #3B82F6;">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        @endif
                    </div>

                    <hr class="my-3" style="border-color: rgba(255, 255, 255, 0.1);">
                    <p style="color: #A0A0A0;">Don't have an account?</p>
                    <a data-bs-toggle="modal" data-bs-target="#registerModal" class="btn btn-outline-primary"
                        role="button">Register</a>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- Register Modal --}}
<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-end p-1">
                <button type="button" class="btn bg-white text-danger m-0 close" style="border: 1px solid black;"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fas fa-times fa-2x m-0" aria-hidden="true"></i>
                    </span>
                </button>
            </div>
            <div class="modal-body text-center">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <h3 class="mb-2">Create an Account</h3>
                    <p>Fill-in the fields to register</p>

                    <div class="form-outline mb-4">
                        <input type="text" name="name" class="form-control" placeholder="Name" required />
                        @error('name')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-outline mb-4">
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" placeholder="Email" required />
                        @error('email')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-outline mb-4">
                        <input type="password" name="password" class="form-control" placeholder="Password"
                            required />
                        @error('password')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-outline mb-4">
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Confirm Password" required />
                        @error('password_confirmation')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check d-flex justify-content-center mb-4">
                        <input type="checkbox" class="form-check-input" id="terms-checkbox" name="terms">
                        <label class="form-check-label" for="terms-checkbox">&nbsp;&nbsp; I agree to the terms and
                            conditions</label>
                        @error('terms')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-success btn-lg btn-block w-30 mb-2 fs-6" style="border-radius: 18px;"
                        type="submit">Register</button>
                    <div class="form-outline mb-2">
                        @if (Route::has('password.request'))
                            <a class="btn btn-link" href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        @endif
                    </div>

                    <hr class="mt-2">
                    <p class="mb-0">Already have an account? <a class="btn btn-outline-success" id="loginBtn"
                            data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-target
                            style="border-radius: 18px;" role="button">Login</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    var modal1 = new bootstrap.Modal(document.getElementById('loginModal'));
    var modal2 = new bootstrap.Modal(document.getElementById('registerModal'));

    // Close modal1 when modal2 is shown
    modal2._element.addEventListener('show.bs.modal', function() {
        if (modal1._isShown) {
            modal1.hide();
        }
    });

    // Close modal2 when modal1 is shown
    modal1._element.addEventListener('show.bs.modal', function() {
        if (modal2._isShown) {
            modal2.hide();
        }
    });
</script>
