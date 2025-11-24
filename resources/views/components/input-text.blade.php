@props([
    'disabled' => false,
    'placeholder' => '',
    'id'
])

<div class="relative my-6"  class="">
    <input {{ $disabled ? 'disabled' : '' }} id="{{ $id }}" {!! $attributes->merge(['class' => 'peer w-full bg-transparent placeholder:opacity-0 text-slate-700 border border-slate-200 rounded-full px-3 py-2 transition duration-300 ease-in focus:outline-none focus:border-slate-400 hover:border-slate-300 shadow-sm focus:shadow disabled:placeholder:opacity-100 disabled:bg-gray-100 disabled:hover:border-slate-200']) !!}
        placeholder="{{ $placeholder }}"
    >
    <label for="{{ $id }}" class="absolute cursor-text bg-white px-1 left-2.5 -top-2 text-xs text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-slate-400 peer-placeholder-shown:left-2.5 peer-placeholder-shown:top-2.5 peer-focus:-top-2 peer-focus:text-slate-400 peer-focus:text-xs peer-disabled:hidden">
        {{ $placeholder }}
    </label>
</div>