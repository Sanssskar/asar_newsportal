<x-frontend-layout>
<section>
    <div class="container">
        <div>
          <h1 class="text-5xl font-bold my-3">
          {{ $article->title }}
          </h1>
          <img class="w-full" src="{{ asset(Storage::url($article->image)) }}" alt="Worldcup">
        </div>
    </div>
</section>

</x-frontend-layout>
