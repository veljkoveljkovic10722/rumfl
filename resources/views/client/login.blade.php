@extends("layout")

@section("content")
<!-- Page Header -->
<section class="page-header py-5">
    <div class="container">
        <h1 class="text-light-custom mb-2">Prijava</h1>
        <p class="text-light-custom opacity-75">Prijavite se na svoj nalog</p>
    </div>
</section>

<!-- Login Section -->
<section class="py-5 bg-light-custom">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="text-dark-custom mb-4 text-center">Prijavite se</h3>
                        <form method="POST" action="{{route("login.post")}}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="email" class="form-label">Email adresa</label>
                                    <input type="email" class="form-control" value="veljkovic734@gmail.com" id="email" name="email" placeholder="vasemail@primer.com">
                                </div>
                                <div class="col-12">
                                    <label for="password" class="form-label">Sifra</label>
                                    <input type="password" class="form-control" value="veljkoveci3" id="password" name="password" placeholder="Unesite sifru">
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Prijavi se
                                    </button>
                                </div>
                                <div class="col-12 text-center mt-3">
                                    <p class="mb-0">Nemate nalog? <a href="{{ route('register') }}" class="text-primary-custom">Registrujte se</a></p>
                                </div>
                            </div>
                        </form>
                        @if($errors->any())
                            <div class="alert alert-danger mt-4">
                                <h6 class="alert-heading mb-2"><i class="bi bi-exclamation-triangle me-2"></i>Greske pri logovanju</h6>
                                <ul class="mb-0 ps-3 list-unstyled">
                                    @foreach($errors->all() as $e)
                                        <li>{{$e}}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
