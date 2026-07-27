<x-frontend-layout>
    <section>
        <div class="container">
            <div class="grid grid-cols-3 gap-2">
                     <div class="space-y-3 col-span-2">
                            @foreach ($category->articles()->latest()->get() as $article)
                                <div class="grid grid-cols-3 gap-2 hover:shadow-xl duration-300 transition shadow-md">
                                    <img class="h-[220px] object-cover" src="{{ asset(Storage::url($article->image)) }}"
                                        alt="">
                                    <div class="col-span-2">
                                        <h4 class="text-2xl font-semibold mb-1">{{$article->title}}</h4>
                                        <div class="line-clamp-3 text-(--text) mb-1">{!!$article->description!!}</div>
                                        <small><i class="fa-solid fa-calendar-days text-(--primary)"></i> {{ \Carbon\Carbon::parse($article->created_at)->format('l, jS F Y') }}</small>
                                        <div>
                                        <a class="text-(--primary) font-semibold" href=""><i class="fa-solid fa-arrow-pointer fa-sm mr-1"></i>Read All</a>

                                        </div>
                                    </div>
                                </div>
                            @endforeach


                        </div>
                <div>
                    @foreach ($advertises as $ad)
                       <div class="mb-3">
                         <img class="w-full shadow-xl hover:shadow-2xl " src="{{ asset(Storage::url($ad->banner)) }}" alt="{{ $ad->company_name }}">
                       </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
