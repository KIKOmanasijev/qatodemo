<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-zinc-900">
        <div class="min-h-screen p-6 md:p-10">
            <div class="mx-auto max-w-5xl">
                <h1 class="mb-6 text-xl font-semibold text-zinc-900 dark:text-white">
                    {{ __('Students management platform') }}
                </h1>
                {{ $slot }}
            </div>
        </div>
        @fluxScripts
    </body>
</html>
