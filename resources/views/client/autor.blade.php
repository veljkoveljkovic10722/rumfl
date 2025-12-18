@extends("layout")

@section("content")
<!-- Page Header -->
<section class="page-header py-5">
    <div class="container">
        <h1 class="text-light-custom mb-2">O autoru</h1>
        <p class="text-light-custom opacity-75">Upoznajte kreatora ovog projekta</p>
    </div>
</section>

<!-- Author Section -->
<section class="py-5 bg-light-custom">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center mb-4 mb-md-0">
                                <!-- Author Image Placeholder -->
                                <div class="author-image-placeholder rounded-circle bg-secondary-custom d-flex align-items-center justify-content-center mx-auto" style="width: 180px; height: 180px;">
                                    <i class="bi bi-person text-light-custom" style="font-size: 80px;"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h2 class="text-dark-custom mb-3">Ime Prezime</h2>
                                <p class="text-primary-custom fw-semibold mb-3">
                                    <i class="bi bi-mortarboard me-2"></i>Student / Developer
                                </p>
                                <p class="text-muted mb-4">
                                    Ovaj projekat je razvijen kao deo obrazovnog procesa.
                                    Rumfl predstavlja primer web aplikacije za prodaju racunarskog hardware-a,
                                    izgradjen koristeci Laravel 8 framework i Bootstrap.
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-dark-custom">Laravel</span>
                                    <span class="badge bg-dark-custom">PHP</span>
                                    <span class="badge bg-dark-custom">Bootstrap</span>
                                    <span class="badge bg-dark-custom">MySQL</span>
                                    <span class="badge bg-dark-custom">HTML/CSS</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Info Section -->
<section class="py-5 bg-secondary-custom">
    <div class="container">
        <h2 class="text-center text-light-custom mb-5">O projektu</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card border-0 h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-code-slash text-primary-custom mb-3" style="font-size: 48px;"></i>
                        <h5 class="text-dark-custom">Tehnologije</h5>
                        <p class="text-muted small mb-0">
                            Laravel 8, PHP 7.3+, Bootstrap 5, MySQL, Blade templating
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-bullseye text-primary-custom mb-3" style="font-size: 48px;"></i>
                        <h5 class="text-dark-custom">Cilj projekta</h5>
                        <p class="text-muted small mb-0">
                            Demonstracija znanja iz oblasti web razvoja i e-commerce aplikacija
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-calendar-check text-primary-custom mb-3" style="font-size: 48px;"></i>
                        <h5 class="text-dark-custom">Godina</h5>
                        <p class="text-muted small mb-0">
                            {{ date('Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Author Section -->
<section class="py-5 bg-light-custom">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h3 class="text-dark-custom mb-4">Kontaktirajte autora</h3>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#" class="btn btn-dark-custom btn-lg">
                        <i class="bi bi-github me-2"></i>GitHub
                    </a>
                    <a href="#" class="btn btn-primary-custom btn-lg">
                        <i class="bi bi-linkedin me-2"></i>LinkedIn
                    </a>
                    <a href="mailto:email@primer.com" class="btn btn-outline-dark btn-lg">
                        <i class="bi bi-envelope me-2"></i>Email
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
