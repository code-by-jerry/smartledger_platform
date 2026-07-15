@props([
    'margin' => ''
])
<div class="w-full border border-zoho-border rounded-md {{$margin}}">
    <div {{$attributes->merge(['class' => 'p-4 bg-white rounded-md space-y-3'])}} >
        {{$slot}}
    </div>
</div>
