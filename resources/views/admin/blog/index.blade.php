<x-app-layout>
    @include('admin.blog.partials.hero')

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="container mx-auto px-6 md:px-12 py-16">
            @include('admin.blog.partials.stats')
            @include('admin.blog.partials.filters')
            @include('admin.blog.partials.messages')
            @include('admin.blog.partials.articles-list')
        </div>
    </div>

    @include('admin.blog.partials.styles')
    @include('admin.blog.partials.scripts')
</x-app-layout>