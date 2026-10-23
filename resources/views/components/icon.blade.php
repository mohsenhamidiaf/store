@props([
    'name',                // نام آیکون بدون پیشوند fa- ، مثلاً: cart-shopping
    'style' => 'solid',    // solid | regular | brands
    'size' => null,        // مثلاً: fa-lg , fa-xl , fa-2x
    'fixed' => false,      // fa-fw (عرض ثابت)
])

@php
$classes = [
    'fa-' . $style,
    'fa-' . $name,
];
if ($size)  $classes[] = 'fa-' . $size;
if ($fixed) $classes[] = 'fa-fw';

// اگه رنگ/سایز سفارشی دادی از طریق attributes ادغام می‌شه
@endphp

<i {{ $attributes->class($classes)->merge(['aria-hidden' => 'true']) }}></i>
