<div class="grid gap-6 md:grid-cols-2">
    {{-- Form on the left --}}
    <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-6 dark:border-zinc-700 dark:bg-zinc-800">
        <flux:heading size="lg" class="mb-4">{{ __('Add students') }}</flux:heading>
        <form wire:submit="addStudent" class="space-y-4">
            <flux:input
                wire:model="student_first_name"
                :label="__('First name')"
                type="text"
                required
            />
            <flux:input
                wire:model="student_last_name"
                :label="__('Last name')"
                type="text"
                required
            />
            <flux:button variant="primary" type="submit">
                {{ __('Add') }}
            </flux:button>
        </form>
    </div>

    {{-- List on the right --}}
    <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-6 dark:border-zinc-700 dark:bg-zinc-800">
        <flux:heading size="lg" class="mb-4">{{ __('Students') }}</flux:heading>
        @if ($this->students->isEmpty())
            <div class="flex items-center justify-center">
                <flux:text class="text-zinc-500 dark:text-zinc-400">{{ __('No students yet.') }}</flux:text>
            </div>
        @else
            <ul class="space-y-2">
                @foreach ($this->students as $student)
                    <li class="flex items-center gap-2 rounded-md border border-zinc-200 px-3 py-2 dark:border-zinc-600">
                        <flux:text class="font-medium">{{ $student->first_name }} {{ $student->last_name }}</flux:text>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
