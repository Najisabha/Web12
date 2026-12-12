<div class="row g-3 g-lg-4">
    @foreach ($publicUnits as $key => $unit)
        <div id="subject-{{ $key }}" class="col-md-4">
            <x-subject :title="$unit['label']" :icon="$unit['icon']" :tone="$unit['tone']">{{ $unit['summary'] }}</x-subject>
        </div>
    @endforeach
</div>
