@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'bg-red-100 p-4 rounded-lg text-red-700']) }}>
        <div class="font-medium text-red-600">
            {{ __('app.validation_errors_title') }}
        </div>

        <ul class="mb-0 mt-3 list-inside list-disc text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
