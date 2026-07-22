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
    @php

    @endphp
    <section class="my-3">
        <div class="container">
            <div>
                <h2>मनोरञ्जन</h2>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <img src="https://jawaaf.com/storage/01KTGHAF22NKPA74FYAE27PCXH.jpg" alt="">
                        <h3>‘पेन्सन पट्टा’ को विदेश प्रदर्शन अधिकार बिक्री</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="grid grid-cols-3 gap-1 hover:shadow-xl shadow-md">
                            <img src="https://jawaaf.com/storage/01KXT4886BPGY6S69CXK2JD3ZF.jpeg" alt="">
                            <div class="col-span-2">
                                <h4>देशभर झण्डै ७० प्रतिशत धान रोपाइँ सम्पन्न</h4>
                                <small><i class="fa-solid fa-calendar-days"></i> शनिबार, ०२ साउन २०८३</small>
                            </div>
                        </div>
                           <div class="grid grid-cols-3 gap-1 hover:shadow-xl shadow-md">
                            <img src="https://jawaaf.com/storage/01KXT4886BPGY6S69CXK2JD3ZF.jpeg" alt="">
                            <div class="col-span-2">
                                <h4>देशभर झण्डै ७० प्रतिशत धान रोपाइँ सम्पन्न</h4>
                                <small><i class="fa-solid fa-calendar-days"></i> शनिबार, ०२ साउन २०८३</small>
                            </div>
                        </div>
                           <div class="grid grid-cols-3 gap-1 hover:shadow-xl shadow-md">
                            <img src="https://jawaaf.com/storage/01KXT4886BPGY6S69CXK2JD3ZF.jpeg" alt="">
                            <div class="col-span-2">
                                <h4>देशभर झण्डै ७० प्रतिशत धान रोपाइँ सम्पन्न</h4>
                                <small><i class="fa-solid fa-calendar-days"></i> शनिबार, ०२ साउन २०८३</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
