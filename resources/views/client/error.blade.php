@extends("layout")

@section("content")
                        <h1 class="text-danger mb-4">Problem sa upitom</h1>
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 list-unstyled">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
@endsection
