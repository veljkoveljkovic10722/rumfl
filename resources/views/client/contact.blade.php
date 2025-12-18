@extends("layout")

@section("content")
<!-- Page Header -->
<section class="page-header py-5">
    <div class="container">
        <h1 class="text-light-custom mb-2">Kontaktirajte nas</h1>
        <p class="text-light-custom opacity-75">Rado cemo odgovoriti na sva vasa pitanja</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5 bg-light-custom">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="text-dark-custom mb-4">Posaljite nam poruku</h3>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Ime i prezime</label>
                                    <input type="text" class="form-control" id="name" placeholder="Vase ime">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email adresa</label>
                                    <input type="email" class="form-control" id="email" placeholder="vasemail@primer.com">
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Naslov</label>
                                    <input type="text" class="form-control" id="subject" placeholder="O cemu se radi?">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Poruka</label>
                                    <textarea class="form-control" id="message" rows="5" placeholder="Napisite vasu poruku..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-custom btn-lg">
                                        <i class="bi bi-send me-2"></i>Posalji poruku
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm bg-dark-custom h-100">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="text-light-custom mb-4">Kontakt informacije</h3>

                        <div class="d-flex mb-4">
                            <div class="contact-icon me-3">
                                <i class="bi bi-geo-alt text-primary-custom" style="font-size: 24px;"></i>
                            </div>
                            <div>
                                <h6 class="text-light-custom mb-1">Adresa</h6>
                                <p class="text-light-custom opacity-75 mb-0">
                                    Knez Mihailova 42<br>
                                    11000 Beograd, Srbija
                                </p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="contact-icon me-3">
                                <i class="bi bi-telephone text-primary-custom" style="font-size: 24px;"></i>
                            </div>
                            <div>
                                <h6 class="text-light-custom mb-1">Telefon</h6>
                                <p class="text-light-custom opacity-75 mb-0">
                                    +381 11 123 4567<br>
                                    +381 63 987 6543
                                </p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="contact-icon me-3">
                                <i class="bi bi-envelope text-primary-custom" style="font-size: 24px;"></i>
                            </div>
                            <div>
                                <h6 class="text-light-custom mb-1">Email</h6>
                                <p class="text-light-custom opacity-75 mb-0">
                                    info@rumfl.rs<br>
                                    podrska@rumfl.rs
                                </p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="contact-icon me-3">
                                <i class="bi bi-clock text-primary-custom" style="font-size: 24px;"></i>
                            </div>
                            <div>
                                <h6 class="text-light-custom mb-1">Radno vreme</h6>
                                <p class="text-light-custom opacity-75 mb-0">
                                    Pon - Pet: 09:00 - 18:00<br>
                                    Sub: 10:00 - 14:00
                                </p>
                            </div>
                        </div>

                        <hr class="border-secondary my-4">

                        <h6 class="text-light-custom mb-3">Pratite nas</h6>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Placeholder) -->
<section class="bg-secondary" style="height: 300px;">
    <div class="container h-100 d-flex align-items-center justify-content-center">
        <div class="text-center text-light-custom">
            <i class="bi bi-map" style="font-size: 64px;"></i>
            <p class="mt-3">Mapa lokacije - placeholder</p>
        </div>
    </div>
</section>
@endsection
