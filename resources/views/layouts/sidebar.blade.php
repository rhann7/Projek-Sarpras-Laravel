<div class="w-64 bg-white h-screen fixed flex flex-col border-r border-gray-600/25">
    <div class="p-4 flex items-center gap-3 border-b border-gray-600/25">
        <img src="{{ asset('image/tb.jpg') }}" alt="TB Logo" class="ml-1 w-[40px] h-[40px]">
        <span class="text-gray-700 text-xl font-bold">SARPRAS TB</span>
    </div>

    <div class="flex-1 px-3 py-4 overflow-y-hidden">
        <div class="space-y-1.5 text-gray-700">
            @php
                $menuItems = [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard'],
                    ['label' => 'Pengguna', 'route' => 'users.index', 'icon' => 'groups'],
                    ['label' => 'Keranjang', 'route' => 'carts.index', 'icon' => 'shopping_cart']
                ];
            @endphp

            @foreach ($menuItems as $item)
                @php $isActive = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 p-3 hover:bg-gray-100 rounded-md transition-all
                   {{ $isActive ? 'bg-gray-200' : '' }}">
                    <span class="material-icons-round text-gray-700">{{ $item['icon'] }}</span>
                    <span class="text-sm font-medium">{{ $item['label'] }}</span>
                    <span class="ml-auto w-2 h-2 bg-gray-700 rounded-full {{ $isActive ? 'opacity-100' : 'opacity-0' }}"></span>
                </a>
            @endforeach

            @php
                $inventoryRoutes = ['locations.*', 'categories.*', 'items.*', 'units.*', 'useds.*'];
                $isInventoryActive = request()->routeIs(...$inventoryRoutes);
                $inventoryItems = [
                    ['route' => 'locations.index', 'icon' => 'warehouse', 'label' => 'Lokasi'],
                    ['route' => 'categories.index', 'icon' => 'category', 'label' => 'Kategori Barang'],
                    ['route' => 'items.index', 'icon' => 'inventory', 'label' => 'Induk Barang'],
                    ['route' => 'units.index', 'icon' => 'layers', 'label' => 'Unit Barang'],
                    ['route' => 'useds.index', 'icon' => 'assignment_turned_in', 'label' => 'Barang Terpakai'],
                ];
            @endphp

            <div x-data="{ open: {{ $isInventoryActive ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center justify-between gap-3 p-3 hover:bg-gray-100 rounded-md transition-all
                        {{ $isInventoryActive ? 'bg-gray-200' : '' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-icons-round text-gray-700">inventory_2</span>
                        <span class="text-sm font-medium">Barang</span>
                    </div>
                    <span class="material-icons-round text-gray-700 transform transition-transform duration-200"
                          :class="{'rotate-180': open}">expand_more</span>
                </button>

                <div x-show="open" x-collapse class="ml-9 mt-1.5 space-y-1.5">
                    @foreach ($inventoryItems as $item)
                        @php $isActive = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 p-2.5 hover:bg-gray-100 rounded-md transition-all
                           {{ $isActive ? 'bg-gray-200' : '' }}">
                            <span class="material-icons-round text-gray-700">{{ $item['icon'] }}</span>
                            <span class="text-xs font-medium">{{ $item['label'] }}</span>
                            <span class="ml-auto w-2 h-2 bg-gray-700 rounded-full {{ $isActive ? 'opacity-100' : 'opacity-0' }}"></span>
                        </a>
                    @endforeach
                </div>
            </div>

            @php
                $transactionMenus = [
                    ['label' => 'Peminjaman', 'route' => 'borrowings.index', 'icon' => 'assignment'],
                    ['label' => 'Pengembalian', 'route' => 'returnings.index', 'icon' => 'assignment_return'],
                    ['label' => 'Riwayat Aktifitas', 'route' => 'logs.index', 'icon' => 'view_list']
                ];
            @endphp

            @foreach ($transactionMenus as $tm)
                @php $isActive = request()->routeIs($tm['route']); @endphp
                <a href="{{ route($tm['route']) }}"
                   class="flex items-center gap-3 p-3 hover:bg-gray-100 rounded-md transition-all
                   {{ $isActive ? 'bg-gray-200' : '' }}">
                    <span class="material-icons-round text-gray-700">{{ $tm['icon'] }}</span>
                    <span class="text-sm font-medium">{{ $tm['label'] }}</span>
                    <span class="ml-auto w-2 h-2 bg-gray-700 rounded-full {{ $isActive ? 'opacity-100' : 'opacity-0' }}"></span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="mt-auto p-4 border-t border-gray-600/25">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex items-center gap-3 p-3 text-white bg-red-500 hover:bg-red-600 rounded-md transition-all w-full text-left group">
                <span class="material-icons-round">logout</span>
                <span class="text-sm font-medium">Logout</span>
            </button>
        </form>
    </div>
</div>