<header class="mb-3 sticky top-0 z-50 bg-white" >
    <div class="container">
        <div class="flex justify-between items-center">
            <img class="w-100" src="{{ asset('images/SanskarHub.png') }}" alt="SanskarHub Logo">
            <div>
                <span class="text-(--text)">{{ \Carbon\Carbon::parse(now())->format('l, jS F Y') }}</span>
                <div class="h-1 bg-(--secondary) -skew-y-3"></div>
            </div>
        </div>
    </div>



<div class="bg-(--primary) py-2">
    <div class="container flex items-center justify-between">
    <nav class="flex items-center gap-3">
        <a class="text-white font-semibold" href="{{ route('home') }}">Home</a>
        @foreach ($categories as $category)
        <a class="text-white font-semibold" href="{{ route('category',$category->slug) }}">{{$category->title}}</a>

        @endforeach

    </nav>

<form class="max-w-md mx-auto">
    <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
    <div class="relative">
        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
        </div>
        <input type="search" id="search" class="block w-full p-3 ps-9 bg-white border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Search" required />
        <button type="button" class="absolute end-1.5 bottom-1.5 text-white bg-(--primary) hover:bg-(--secondary) box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
    </div>
</form>

</div>

</div>
</header>
