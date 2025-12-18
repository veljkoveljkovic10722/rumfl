@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-laptop me-2"></i>Proizvodi</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg me-1"></i>Dodaj proizvod
        </button>
    </div>

    <div class="card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Pretrazi proizvode...">
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <span class="text-muted">Ukupno proizvoda: <strong>8</strong></span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Slika</th>
                            <th scope="col">Ime</th>
                            <th scope="col">Brand</th>
                            <th scope="col">Kategorija</th>
                            <th scope="col">Model</th>
                            <th scope="col">Cena</th>
                            <th scope="col">Kolicina</th>
                            <th scope="col">Datum kreiranja</th>
                            <th scope="col" class="text-center">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
{{--                                <img src="https://via.placeholder.com/60" alt="HP ProBook" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">--}}
                            </td>
                            <td>{{$product->name}}</td>
                            <td>{{$product->brand_name}}</td>
                            <td><span class="badge bg-primary">{{$product->category_name}}</span></td>
                            <td>{{$product->model}}</td>
                            <td><strong>{{$product->price}} $</strong></td>
                            <td><span class="badge bg-success">{{$product->quantity}}</span></td>
                            <td>{{$product->created_at}}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1" title="Izmeni">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" title="Obrisi">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            @include('components.pagination-component', [
                'pagesCount' => $pagesCount,
                'currentPage' => $currentPage
            ])
        </div>
    </div>
</div>

<!-- Modal za dodavanje proizvoda -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Dodaj novi proizvod
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ime" class="form-label">Ime proizvoda</label>
                            <input type="text" class="form-control" id="ime" placeholder="Unesite ime proizvoda">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="brand" class="form-label">Brand</label>
                            <select class="form-select" id="brand">
                                <option value="" selected>Izaberite brand</option>
                                <option value="hp">HP</option>
                                <option value="dell">Dell</option>
                                <option value="lenovo">Lenovo</option>
                                <option value="asus">Asus</option>
                                <option value="acer">Acer</option>
                                <option value="apple">Apple</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategorija" class="form-label">Kategorija</label>
                            <select class="form-select" id="kategorija">
                                <option value="" selected>Izaberite kategoriju</option>
                                <option value="laptop">Laptop</option>
                                <option value="gaming">Gaming</option>
                                <option value="budget">Budget</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Model</label>
                            <input type="text" class="form-control" id="model" placeholder="Unesite model">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kolicina" class="form-label">Kolicina</label>
                            <input type="number" class="form-control" id="kolicina" placeholder="Unesite kolicinu" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="slika" class="form-label">Slika</label>
                            <input type="file" class="form-control" id="slika" accept="image/*">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="opis" class="form-label">Opis</label>
                        <textarea class="form-control" id="opis" rows="3" placeholder="Unesite opis proizvoda"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Otkazi</button>
                <button type="button" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Sacuvaj
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
