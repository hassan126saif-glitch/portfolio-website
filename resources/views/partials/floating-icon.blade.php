@php
    $style = "top: " . ($top ?? 'auto') . "; ";
    $style .= "left: " . ($left ?? 'auto') . "; ";
    $style .= "right: " . ($right ?? 'auto') . "; ";
    $style .= "bottom: " . ($bottom ?? 'auto') . "; ";
    $style .= "width: " . ($size ?? '4rem') . "; ";
    $style .= "height: " . ($size ?? '4rem') . "; ";
    $style .= "--rotation: " . ($rotation ?? '15deg') . ";";
@endphp

<div class="floating-bg-icon brand-{{ $name }}" style="{!! $style !!}">
    @if($name === 'laravel')
        <!-- Laravel Isometric Cube Vector Logo -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M8.3 5.3l3.7-2.1 3.7 2.1v4.3L12 11.7 8.3 9.6V5.3z" />
            <path d="M12 11.7l3.7-2.1 3.7 2.1v4.3l-3.7 2.1-3.7-2.1v-4.3z" />
            <path d="M4.6 11.7l3.7-2.1 3.7 2.1v4.3L8.3 18.1l-3.7-2.1v-4.3z" />
        </svg>
    @elseif($name === 'php')
        <!-- PHP Oval Logo -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
            <ellipse cx="12" cy="12" rx="10" ry="6" />
            <text x="12" y="15" font-size="8" font-family="monospace" font-weight="bold" text-anchor="middle" fill="currentColor">php</text>
        </svg>
    @elseif($name === 'html')
        <!-- HTML5 Shield Logo -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 2l1.7 17L12 22l7.3-3L21 2H3z" />
            <path d="M12 17l4.3-1.8.5-5.2H12v-3h7.6l-.1 1.2-1 9-6.5 2.6L12 17z" />
        </svg>
    @elseif($name === 'js')
        <!-- JS Badge Logo -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
            <path d="M10 15a2 2 0 0 1-2-2v-1M14 10h3M15.5 10v5a1.5 1.5 0 0 1-3 0" />
        </svg>
    @elseif($name === 'mysql')
        <!-- MySQL Database Cylinder Logo -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 6c0-1.66 3.58-3 8-3s8 1.34 8 3M4 6v12c0 1.66 3.58 3 8 3s8-1.34 8-3V6M4 6c0 1.66 3.58 3 8 3s8-1.34 8-3M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3" />
        </svg>
    @elseif($name === 'git')
        <!-- Git Branch Node Logo -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="18" cy="18" r="3" />
            <circle cx="6" cy="6" r="3" />
            <circle cx="6" cy="18" r="3" />
            <path d="M6 9v6M9 6h5a3 3 0 0 1 3 3v6" />
        </svg>
    @endif
</div>
