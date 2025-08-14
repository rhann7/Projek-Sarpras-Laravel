<div class="flex items-center py-[20px] px-8 justify-between border-b border-gray-600/25">
    <h2 class="text-2xl font-bold text-gray-800">@yield('header')</h2>

    <span class="font-medium text-gray-700">
        {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d F Y - H:i') }}
    </span>
</div>