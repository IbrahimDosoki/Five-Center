<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full inline-flex items-center justify-center py-3 px-4 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 border border-transparent rounded-lg font-semibold text-sm text-white shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all ease-in-out duration-150 gap-2']) }}>
    {{ $slot }}
</button>
