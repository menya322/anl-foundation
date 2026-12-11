{{-- Sand stats strip from config('anl.stats'), with count-up. Shared by Home and About. --}}
<h2 class="sr-only">ANL in numbers</h2>
<div class="grid gap-8 rounded-2xl bg-sand px-6 py-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-ink/10 lg:px-4 {{ $class ?? '' }}">
    @foreach (config('anl.stats', []) as $stat)
        <x-stat :value="$stat['value']" :suffix="$stat['suffix']" :label="$stat['label']" :icon="$stat['icon']" class="lg:justify-center lg:px-6" />
    @endforeach
</div>
