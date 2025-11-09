<x-app-layout>
    @include('praticien.dashboard.partials.hero')

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="container mx-auto px-6 md:px-12 py-16">
            @include('praticien.dashboard.partials.stats')
            @include('praticien.dashboard.partials.main-content')
            @include('praticien.dashboard.partials.quick-actions')
        </div>
    </div>

    @include('praticien.dashboard.partials.styles')
    @include('praticien.dashboard.partials.scripts')
</x-app-layout>