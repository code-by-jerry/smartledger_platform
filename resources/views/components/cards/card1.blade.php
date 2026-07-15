@props([
    'label' => '',
    'title' => '',
    'value' => '',
    'bgColor' => 'bg-gray-100',
    'icon' => '',
])

<div class="bg-white px-3 py-3 border border-zoho-border rounded-md flex items-center">
    <div class="p-2 {{$bgColor}} text-gray-600 rounded">{{$slot}}</div>
    <div class="ml-3 min-w-0">
        <p class="text-zoho-muted text-xs font-medium truncate">{{$title}}</p>
        <p class="text-sm font-semibold text-gray-900 inline-flex items-center gap-x-0.5 mt-0.5"> {!! $icon ?? '' !!}{{$value}}</p>
    </div>
</div>
