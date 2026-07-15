@props([
    'margin' => ''
])

<div class="w-full border border-zoho-border rounded-md {{$margin}}">
    <div {{$attributes->merge(['class' => 'sm:p-4 p-3 bg-white min-h-screen rounded-md space-y-3'])}} >
        {{$slot}}
    </div>
</div>
