<x-layout>

    @if ($ideas->count())
        <h2 class="font-bold text-2xl mt-6">Your Ideas</h2>
            <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-4 text-white text-xl">
            @foreach($ideas as $idea)
                <x-idea-card href="/ideas/{{ $idea->id }}">
                    {{ $idea->description }}
                </x-idea-card>
            @endforeach
            <div>
            </div>
        </div>
    @else
        <p>No ideas yet. <a href="/ideas/create" class="underline text-indigo-400 hover:text-indigo-300">Create a new one</a>. </p>
    @endif

</x-layout>