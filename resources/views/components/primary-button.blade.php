<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-shopee-primary border border-transparent rounded font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#d73211] focus:bg-[#d73211] active:bg-[#d73211] focus:outline-none focus:ring-2 focus:ring-shopee-primary focus:ring-offset-2 transition ease-in-out duration-150 justify-center']) }}>
    {{ $slot }}
</button>
