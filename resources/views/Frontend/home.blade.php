<x-frontend-layout>
    <section>
        <div class="container">
            <div>
                @foreach ($articles as $article)
                    <h1 class="text-5xl font-bold my-3">
                        {{ $article->title }}

                    </h1>
                    <img class="w-full" src="{{ asset(Storage::url($article->image)) }}" alt="Worldcup">
                @endforeach
            </div>
        </div>
    </section>

    <section class="my-3">
        <div class="container">
            @foreach ($categories as $category)
                @php
                    $latest_article = $category->articles()->where('status', true)->first();
                    $other_articles = $category->articles()->where('status', true)->skip(1)->take(6)->get();
                @endphp
                <div>
                    <h2 class="text-(--primary) text-xl font-bold border-l-5 pl-2 border-l-(--primary)">
                        {{ $category->title }}</h2>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <img src="{{ asset(Storage::url($latest_article->image)) }}"
                                alt="{{ $latest_article->title }}Image">
                            <h3 class="font-bold ">{{ $latest_article->title }}</h3>
                        </div>
                        <div class="space-y-3">
                            @foreach ($other_articles as $article)
                                <div class="grid grid-cols-3 gap-1 hover:shadow-xl shadow-md">
                                    <img src="{{ asset(Storage::url($article->image)) }}"
                                        alt="">
                                    <div class="col-span-2">
                                        <h4>{{$article->title}}</h4>
                                        <small><i class="fa-solid fa-calendar-days"></i> {{ \Carbon\Carbon::parse($article->created_at)->format('l, jS F Y') }}</small>
                                    </div>
                                </div>
                            @endforeach


                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-frontend-layout>
