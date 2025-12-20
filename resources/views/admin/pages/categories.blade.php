@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-tag me-2"></i>Kategorije</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                <i class="bi bi-plus-lg me-1"></i>Dodaj kategoriju
            </button>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Pretrazi kategorije...">
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="text-muted">Ukupno kategorja: <strong>8</strong></span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Ime kategorije</th>
                            <th scope="col" class="text-center">Akcije</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>{{$category->name}}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary me-1" title="Izmeni">
                                        <i class="bi bi-pencil"></i>
                                    </button>
<<<<<<< HEAD
                                    <button class="btn btn-sm btn-outline-danger" title="Obrisi">
                                        <i class="bi bi-trash"></i>
                                    </button>
=======
                                    <form class="d-inline" method="POST" action="{{route('categories.destroy', ["category"=>$category->id])}}">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" title="Obrisi">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
>>>>>>> 4bf729b (Drugi commit)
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

    <!-- Modal za dodavanje brenda -->
    <div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="addBrandModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addBrandModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>Dodaj novi brend
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<<<<<<< HEAD
                    <form>
=======
                    <form method="POST" action="{{ route('categories.store') }}">
                        @csrf
>>>>>>> 4bf729b (Drugi commit)
                        <div class="mb-3">
                            <label for="imeBrenda" class="form-label">Ime brenda</label>
                            <input type="text" class="form-control" id="imeBrenda" placeholder="Unesite ime brenda">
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
