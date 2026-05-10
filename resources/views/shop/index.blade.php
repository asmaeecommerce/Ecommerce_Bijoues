@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(request('q'))
            <div class="py-4">
                <h2 class="text-lg font-medium text-gray-900">
                    Résultats de recherche pour "{{ request('q') }}"
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $products->total() }} résultats trouvés
                </p>
            </div>
        @endif
        
        <!-- Your existing product grid -->
        <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-x-8">
            @foreach($products as $product)
                <!-- Your product card -->
            @endforeach
        </div>
        
        <!-- Pagination -->
        {{ $products->links() }}
    </div>
</div>
@endsection