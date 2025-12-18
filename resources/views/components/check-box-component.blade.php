<div class="mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-tag me-2"></i>{{$checkboxTitle}}</h6>
    @foreach($categories as $c)
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" {{in_array($c->id, $checked) ? "checked" : ""}} name="{{$name}}" value="{{$c->id}}" id="{{$name}}_{{$c->id}}">
            <label class="form-check-label" for="{{$name}}_{{$c->id}}">{{$c->name}}</label>
        </div>
    @endforeach
</div>
