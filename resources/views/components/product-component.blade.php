<div class="col-sm-6 col-lg-4 col-xl-3">
    <div class="card product-card h-100 border-0 shadow-sm">
        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
            <i class="bi bi-cpu text-light-custom" style="font-size: 80px;"></i>
        </div>
        <div class="card-body">
            <span class="badge bg-secondary-custom mb-2">{{$product->category_name}}</span>
            <h5 class="card-title text-dark-custom">{{$product->name}}</h5>
            <p class="card-text text-muted small">{{$product->description}}</p>
            <div class="d-flex justify-content-between align-items-center">
                <span class="h5 text-primary-custom mb-0">${{$product->price}}</span>
                <button class="btn btn-sm btn-primary-custom">
                    <i class="bi bi-cart-plus"></i>
                </button>
            </div>
        </div>
    </div>
</div>
