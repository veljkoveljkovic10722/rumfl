@extends("layout")

@section("content")
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-light-custom mb-4">
                    Dobrodosli na <span class="text-primary-custom">Rumfl</span>
                </h1>
                <p class="lead text-light-custom mb-4">
                    Vasa pouzdana destinacija za kvalitetan racunarski hardware.
                    Nudimo najnovije komponente po najboljim cenama.
                </p>
                <a href="{{ route('products.index') }}" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-cart me-2"></i>Pregledaj proizvode
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="bi bi-pc-display display-1 text-primary-custom" style="font-size: 200px;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light-custom">
    <div class="container">
        <h2 class="text-center text-dark-custom mb-5">Zasto izabrati Rumfl?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-shield-check text-primary-custom" style="font-size: 48px;"></i>
                        </div>
                        <h5 class="card-title text-dark-custom">Garancija kvaliteta</h5>
                        <p class="card-text text-muted">Svi nasi proizvodi dolaze sa punom garancijom i tehnickom podrskom.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-truck text-primary-custom" style="font-size: 48px;"></i>
                        </div>
                        <h5 class="card-title text-dark-custom">Brza dostava</h5>
                        <p class="card-text text-muted">Isporuka na vasu adresu u roku od 24-48 sati sirom Srbije.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-cash-coin text-primary-custom" style="font-size: 48px;"></i>
                        </div>
                        <h5 class="card-title text-dark-custom">Najbolje cene</h5>
                        <p class="card-text text-muted">Konkurentne cene i redovne akcije na najtrazenije proizvode.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-secondary-custom">
    <div class="container">
        <h2 class="text-center text-light-custom mb-5">Kategorije proizvoda</h2>
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="category-card text-center p-4">
                    <i class="bi bi-cpu text-primary-custom" style="font-size: 64px;"></i>
                    <h6 class="text-light-custom mt-3">Procesori</h6>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="category-card text-center p-4">
                    <i class="bi bi-gpu-card text-primary-custom" style="font-size: 64px;"></i>
                    <h6 class="text-light-custom mt-3">Graficke karte</h6>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="category-card text-center p-4">
                    <i class="bi bi-memory text-primary-custom" style="font-size: 64px;"></i>
                    <h6 class="text-light-custom mt-3">RAM memorija</h6>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="category-card text-center p-4">
                    <i class="bi bi-hdd text-primary-custom" style="font-size: 64px;"></i>
                    <h6 class="text-light-custom mt-3">Storage</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary-custom">
    <div class="container text-center">
        <h2 class="text-light-custom mb-3">Spremni da nadogradite vas racunar?</h2>
        <p class="text-light-custom mb-4">Kontaktirajte nas za strucni savet i personalizovane preporuke.</p>
        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
            <i class="bi bi-envelope me-2"></i>Kontaktirajte nas
        </a>
    </div>
</section>
@endsection
