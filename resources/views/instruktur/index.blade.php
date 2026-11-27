<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Instruktur') - Pelatihan Skill</title>
    @include('admin.partials.head')
</head>
<body>
    <div class="d-flex min-vh-100">
        {{-- Sidebar --}}
        @include('instruktur.components.sidebar')

        <div class="grow d-flex flex-column min-w-0 overflow-x-hidden">
            {{-- Navbar --}}
            @include('instruktur.components.navbar')

            {{-- Konten Utama --}}
            <main class="container-fluid py-4 px-4 grow">
                @include('admin.components.alert')
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('admin.components.footer')
        </div>
    </div>

    @include('admin.partials.script')
</body>
</html>