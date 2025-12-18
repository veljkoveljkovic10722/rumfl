@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-list-check me-2"></i>Specifikacije</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSpecificationModal">
            <i class="bi bi-plus-lg me-1"></i>Dodaj specifikaciju
        </button>
    </div>

    <div class="card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Pretrazi specifikacije...">
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <span class="text-muted">Ukupno specifikacija: <strong>10</strong></span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Ime</th>
                            <th scope="col">Kategorija</th>
                            <th scope="col">Jedinica</th>
                            <th scope="col" class="text-center">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($specifications as $spec)
                        <tr>
                            <td>{{$spec->name}}</td>
                            <td><span class="badge bg-primary">{{$spec->category_name}}</span></td>
                            <td>{{$spec->unit}}</td>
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
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Prethodna</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Sledeca</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Modal za dodavanje specifikacije -->
<div class="modal fade" id="addSpecificationModal" tabindex="-1" aria-labelledby="addSpecificationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSpecificationModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Dodaj novu specifikaciju
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="ime" class="form-label">Ime</label>
                        <input type="text" class="form-control" id="ime" placeholder="Unesite ime specifikacije">
                    </div>
                    <div class="mb-3">
                        <label for="kategorija" class="form-label">Kategorija</label>
                        <select class="form-select" id="kategorija">
                            <option value="" selected>Izaberite kategoriju</option>
                            <option value="laptop">Laptop</option>
                            <option value="gaming">Gaming</option>
                            <option value="sve">Sve kategorije</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jedinica" class="form-label">Jedinica</label>
                        <input type="text" class="form-control" id="jedinica" placeholder="Unesite jedinicu mere">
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
