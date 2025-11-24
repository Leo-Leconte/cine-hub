@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' => '
        border-gray-300 dark:border-gray-500 // Bordure un peu plus foncée en dark mode
        bg-white dark:bg-gray-100 // Fond BLANC (ou très clair en dark)
        dark:text-gray-800 // Texte foncé en dark mode
        focus:border-blue-500 focus:ring-blue-500 // Focus en BLEU
        rounded-md shadow-sm block w-full
    '
]) !!}>
