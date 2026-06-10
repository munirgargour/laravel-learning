<x-layout>

    @if ($ideas->count())
        <div class="mt-6 text-white">
            <h2 class="font-bold">Your Ideas</h2>
            @foreach($ideas as $idea)
                <a href="/ideas/{{ $idea->id }}" class="text-sm">{{ $idea->description }}</a>
            @endforeach
        </div>
    @else
        <p>No ideas yet. <a href="/ideas/create" class="underline text-indigo-400 hover:text-indigo-300">Create a new one</a>. </p>
    @endif

</x-layout>