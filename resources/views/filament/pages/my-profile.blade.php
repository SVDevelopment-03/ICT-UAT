<x-filament::page>
    <form wire:submit="save">
        {{ $this->form }}

        <div style="margin-top: 15px;">
            <x-filament::button type="submit">
                Save Changes
            </x-filament::button>
        </div>
    </form>
</x-filament::page>