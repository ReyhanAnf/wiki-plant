@extends('layouts.master-without-nav')
@section('title')
@lang('translation.signin')
@endsection
@section('content')
<div class="auth-page-wrapper pt-5">

    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom right, #10b981, #064e3b); z-index: -1;">

        <div style="background-image: radial-gradient(rgba(255, 255, 255, 0.1) 2px, transparent 2px); background-size: 24px 24px; width: 100%; height: 100%;"></div>
    </div>


    <div class="auth-page-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mt-sm-5 mb-4 text-white">
                        <div>
                            <a href="/" class="d-inline-block auth-logo">
                                <span class="d-flex align-items-center justify-content-center gap-2 text-white display-6 fw-bold">
                                    <i class="ri-leaf-line"></i> WikiPlant.
                                </span>
                            </a>
                        </div>
                        <p class="mt-3 fs-16 fw-medium text-white-50">Discover Nature with AR Technology</p>
                    </div>
                </div>
            </div>


            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card mt-4 shadow-lg border-0 rounded-4">

                        <div class="card-body p-4">
                            <div class="text-center mt-2">
                                <h5 class="text-success fs-20">Selamat Datang!</h5>
                                <p class="text-muted">Masuk untuk melanjutkan ke Dashboard.</p>
                            </div>
                            <div class="p-2 mt-4">
                                <form action="{{ route('login') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Email</label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" id="username" name="email" placeholder="Masukkan email anda">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <div class="float-end">
                                        </div>
                                        <label class="form-label" for="password-input">Password</label>
                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input type="password" class="form-control pe-5 password-input @error('password') is-invalid @enderror" name="password" placeholder="Masukkan password" id="password-input">
                                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="auth-remember-check">
                                        <label class="form-check-label" for="auth-remember-check">Ingat saya</label>
                                    </div>

                                    <div class="mt-4">
                                        <button class="btn btn-success w-100" type="submit">Masuk</button>
                                    </div>

                                    <div class="mt-4 text-center">
                                         <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-primary text-decoration-underline"> Daftar </a> </p>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>



    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <p class="mb-0 text-muted">&copy; <script>document.write(new Date().getFullYear())</script> WikiPlant.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</div>
@endsection
@section('script')
<script src="{{ URL::asset('build/libs/particles.js/particles.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/particles.app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/password-addon.init.js') }}"></script>
@endsection
