@props([
    'hover' => 'hover:bg-gray-50'
])

<tr {{$attributes->merge(['class' => $hover])}}>
    {{$slot}}
</tr>
