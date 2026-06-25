<x-layout>
<div class="card p-6 bg-neutral-900 text-white">
    <div>{{ $idea->description }}</div>
        <div class="mt-6">
            <a href="/ideas/{{ $idea->id }}/edit"
                type="submit"
                class="btn btn-soft">Edit</a>
        </div>
</div>

</x-layout>