<div>
    <form wire:submit.prevent="save">
        {{ $this->form }}
        <div class="py-3">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-xl">Save</button>
        </div>
    </form>
</div>
