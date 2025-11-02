<x-filament-panels::page>
    @foreach ($this->getRelationManagers() as $manager)
        {{ $this->relationManager($manager) }}
    @endforeach
</x-filament-panels::page>
