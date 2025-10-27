<!DOCTYPE html>
<html lang="id">
    <head>
        {{-- Meta Tag --}}
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>A-Teknologi</title>
        {{-- End Meta Tag --}}

        {{-- Bootstrap 5.3 Style --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        {{-- End Bootstrap 5.3 Style --}}
    </head>
    <body>

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top shadow">
            @include('partials.navbar')
        </nav> 
        {{-- End Navbar --}}

        {{-- Content --}}
        <div class="containe-fluid">
            @yield('content')
        </div>
        {{-- End Content --}}

        {{-- Bootstrap 5.3 Script --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        {{-- End Bootstrap 5.3 Script --}}
    </body>
</html>