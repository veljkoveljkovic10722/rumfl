<!DOCTYPE html>
<html lang="sr">
<head>
    @include("common.head")
</head>

<body>
    @include("common.nav")

    <main>
        @yield("content")
    </main>

    @include("common.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
