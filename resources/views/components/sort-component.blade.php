<div class="mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-sort-down me-2"></i>Sortiranje</h6>
    <select name="sort" class="form-select">
        <option value="">Izaberi</option>
        <option {{$sort=="price_asc" ? "selected" : ""}} value="price_asc">Cena: Najniza prvo</option>
        <option {{$sort=="price_desc" ? "selected" : ""}}  value="price_desc">Cena: Najvisa prvo</option>
        <option {{$sort=="name_asc" ? "selected" : ""}}  value="name_asc">Naziv: A-Z</option>
        <option {{$sort=="name_desc" ? "selected" : ""}}  value="name_desc">Naziv: Z-A</option>
    </select>
</div>
