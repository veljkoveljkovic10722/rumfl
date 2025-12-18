@extends("layout")

@section("content")
<!-- Page Header -->
<section class="page-header py-5">
    <div class="container">
        <h1 class="text-light-custom mb-2">Registracija</h1>
        <p class="text-light-custom opacity-75">Kreirajte svoj nalog</p>
    </div>
</section>

<!-- Register Section -->
<section class="py-5 bg-light-custom">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="text-dark-custom mb-4 text-center">Kreirajte nalog</h3>
                        <form method="POST" action="{{route("register.post")}}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">Ime</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Vase ime" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Prezime</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Vase prezime" required>
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Email adresa</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="vasemail@primer.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label">Grad</label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Vas grad" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="address" class="form-label">Adresa</label>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="Vasa adresa" required>
                                </div>
                                <div class="col-12">
                                    <label for="phone" class="form-label">Telefon</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Vas broj telefona" required>
                                </div>
                                <div class="col-12">
                                    <label for="password" class="form-label">Sifra</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Unesite sifru" required>
                                </div>
                                <div class="col-12">
                                    <label for="password_confirmation" class="form-label">Potvrdite sifru</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ponovite sifru" required>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                                        <i class="bi bi-person-plus me-2"></i>Registruj se
                                    </button>
                                </div>
                                <div class="col-12 text-center mt-3">
                                    <p class="mb-0">Vec imate nalog? <a href="{{ route('login') }}" class="text-primary-custom">Prijavite se</a></p>
                                </div>
                            </div>
                        </form>
                        @if($errors->any())
                        <div class="alert alert-danger mt-4">
                            <h6 class="alert-heading mb-2"><i class="bi bi-exclamation-triangle me-2"></i>Greske pri registraciji</h6>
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
