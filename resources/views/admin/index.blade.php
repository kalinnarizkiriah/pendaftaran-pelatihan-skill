<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Pelatihan Skill</title>
    @include('admin.partials.head')
</head>
<body>
    <div class="d-flex min-vh-100">
        {{-- Sidebar --}}
        @include('admin.components.sidebar')

        <div class="flex-grow-1 d-flex flex-column min-w-0 overflow-x-hidden">
            {{-- Navbar --}}
            @include('admin.components.navbar')

            {{-- Konten Utama --}}
            <main class="container-fluid py-4 px-4 flex-grow-1">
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