<!-- Contenu principal -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    <!-- Prochains rendez-vous -->
    <div class="xl:col-span-2">
        @include('praticien.dashboard.partials.appointments-list')
    </div>

    <!-- Planning et mini calendrier -->
    <div class="space-y-8">
        @include('praticien.dashboard.partials.planning-widget')
    </div>
</div>