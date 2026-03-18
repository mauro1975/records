@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen flex flex-col items-center py-12 sm:px-6 lg:px-8">
    <!-- <div class="max-w-7xl w-full space-y-8">
        <div>
            <h2 id="artists" class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">
                Artists Gallery
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
                Powered by API
            </p>
        </div> -->
        
        <div id="artists-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 px-4 w-full">
            <!-- Loading Skeleton -->
            <div class="animate-pulse bg-white p-4 rounded shadow">
                <div class="h-48 bg-slate-200 rounded mb-4"></div>
                <div class="h-4 bg-slate-200 rounded w-3/4 mb-2"></div>
                <div class="h-4 bg-slate-200 rounded w-1/2"></div>
            </div>
            <div class="animate-pulse bg-white p-4 rounded shadow">
                <div class="h-48 bg-slate-200 rounded mb-4"></div>
                <div class="h-4 bg-slate-200 rounded w-3/4 mb-2"></div>
                <div class="h-4 bg-slate-200 rounded w-1/2"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('artists-container');
        
        // Use the Blade helper to generate the correct absolute URL based on APP_URL
        fetch('{{ url("api/artists") }}')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                container.innerHTML = ''; // Clear loading state
                
                // Handle both enveloped (data.data) and direct array responses
                const artists = data.data ? data.data : data;

                if (!artists || artists.length === 0) {
                    container.innerHTML = '<p class="text-center text-gray-500 w-full col-span-full">No artists found.</p>';
                    return;
                }

                artists.forEach(artist => {
                    const card = document.createElement('a');
                    // Create a square aspect ratio container
                    card.href = `{{ url('artists') }}/${artist.id}`;
                    card.className = "relative group overflow-hidden bg-black aspect-square cursor-pointer block"; 
                    
                    // Handle image URL
                    let imageUrl = artist.cover_image_url || null;
                    if (!imageUrl) {
                        imageUrl = 'https://placehold.co/400x300?text=No+Image';
                    }

                    card.innerHTML = `
                        <!-- Image with slight zoom effect on hover -->
                        <img src="${imageUrl}" 
                             alt="${artist.name}" 
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-in-out group-hover:scale-110">
                    `;
                    container.appendChild(card);
                });
            })
            .catch(error => {
                console.error('Error fetching artists:', error);
                container.innerHTML = `
                    <div class="col-span-full text-center text-red-500">
                        <p>Error loading artists. Please try again later.</p>
                        <p class="text-xs mt-2">${error.message}</p>
                    </div>
                `;
            });
    });
</script>
@endsection
