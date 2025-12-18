@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-tag me-2"></i>Brendovi</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">
            <i class="bi bi-plus-lg me-1"></i>Dodaj brend
        </button>
    </div>

    <div class="card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Pretrazi brendove...">
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <span class="text-muted">Ukupno brendova: <strong>8</strong></span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Ime brenda</th>
                            <th scope="col" class="text-center">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($brands as $brand)
                        <tr id="brand-row-{{$brand->id}}">
                            <td>{{$brand->name}}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1" title="Izmeni">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{$brand->id}}" title="Obrisi">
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
                <form>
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

<!-- Modal za potvrdu brisanja -->
<div class="modal fade" id="deleteBrandModal" tabindex="-1" aria-labelledby="deleteBrandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="deleteBrandModalLabel">
                    <i class="bi bi-exclamation-triangle text-danger me-2"></i>Potvrda brisanja
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-trash text-danger" style="font-size: 3rem;"></i>
                <p class="mt-3 mb-0">Da li ste sigurni da zelite da obrisete ovaj brend?</p>
                <p class="text-muted small">Ova akcija se ne moze ponistiti.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Otkazi
                </button>
                <form id="deleteForm" method="POST" action="">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Obrisi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteBrandModal'));
    var deleteForm = document.getElementById('deleteForm');

    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var brandId = this.getAttribute('data-id');
            deleteForm.action = '/admin/brands/' + brandId;
            deleteModal.show();
        });
    });
});
</script>
@endsection
