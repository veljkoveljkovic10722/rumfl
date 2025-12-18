<footer class="footer-custom mt-auto py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <h5 class="text-primary-custom">Rumfl</h5>
                <p class="text-light-custom mb-0">Vasa pouzdana destinacija za kvalitetan hardware.</p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <h5 class="text-primary-custom">Brzi linkovi</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="footer-link">Pocetna</a></li>
                    <li><a href="{{ route('products.index') }}" class="footer-link">Proizvodi</a></li>
                    <li><a href="{{ route('contact') }}" class="footer-link">Kontakt</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-primary-custom">Kontakt info</h5>
                <ul class="list-unstyled text-light-custom">
                    <li><i class="bi bi-geo-alt me-2"></i>Beograd, Srbija</li>
                    <li><i class="bi bi-telephone me-2"></i>+381 11 123 4567</li>
                    <li><i class="bi bi-envelope me-2"></i>info@rumfl.rs</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center text-light-custom">
            <small>&copy; {{ date('Y') }} Rumfl. Sva prava zadrzana.</small>
        </div>
    </div>
</footer>
