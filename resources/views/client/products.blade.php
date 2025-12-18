@extends("layout")

@section("content")
<!-- Page Header -->
<section class="page-header py-5">
    <div class="container">
        <h1 class="text-light-custom mb-2">Nasi proizvodi</h1>
        <p class="text-light-custom opacity-75">Istrazite nas sirok asortiman kvalitetnog hardware-a</p>
    </div>
</section>

<!-- Products Section -->
<section class="py-5 bg-light-custom">
    <div class="container">
        <div class="row">
            <!-- Left Sidebar - Filters -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <!-- Search Bar -->
                        <form method="GET" action="{{route("products.index")}}">
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3"><i class="bi bi-search me-2"></i>Pretraga</h6>
                            <div class="input-group">
                                <input type="text" name="keyword" class="form-control" placeholder="Pretrazite proizvode...">
                                <button class="btn btn-primary-custom" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>

                        <hr>
                            <!-- Sorting Dropdown -->
                            @component("components.sort-component",[
                                "sort" => $sort
                            ])
                            @endcomponent
                        <hr>

                        <!-- Category Checkboxes -->
                        @component("components.check-box-component",[
                                    "checkboxTitle" => "Kategorije",
                                    "name"=>"categories_id[]",
                                    "categories" => $categories,
                                    "checked" => $categoriesChecked
                        ])@endcomponent

                        <hr>

                        <!-- Brand Checkboxes -->
                        @component("components.check-box-component",[
                            "checkboxTitle" => "Proizvodjac",
                            "name"=>"brand_id[]",
                            "categories" => $brands,
                            "checked" => $brandsChecked
                        ])
                        @endcomponent
                        <hr>
                            <button class="btn btn-primary-custom w-100" type="submit">
                                <i class="bi bi-funnel me-2"></i>Primeni filtere
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Side - Products -->
            <div class="col-lg-9">
                <!-- Products Grid -->
                <div class="row g-4">
                    <!-- Product 1 -->
                    @foreach($products as $product)
                       @component("components.product-component",[
                            "product" => $product
                        ])
                        @endcomponent
                    @endforeach
                <!-- Pagination -->
                @component("components.pagination-component",[
                    "pagesCount" => $pagesCount,
                    "currentPage" => $currentPage
                ])
                @endcomponent
            </div>
        </div>
    </div>
</section>
@endsection
