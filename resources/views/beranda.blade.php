@extends('template.app')

@section('content')
    {{-- Hero Section --}}
    @include('sections.hero')
    {{-- End Hero Section --}}

    {{-- About Section --}}
    @include('sections.tentang')
    {{-- End About Section --}}

    {{-- Product Section --}}
    @include('sections.produk')
    {{-- End Product Section --}}

    {{-- Contact Section --}}
    @include('sections.kontak')
    {{-- End Contact Section --}}
@endsection
