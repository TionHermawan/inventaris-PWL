@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-shopee-border focus:border-shopee-primary focus:ring-shopee-primary rounded-sm shadow-sm']) }}>
