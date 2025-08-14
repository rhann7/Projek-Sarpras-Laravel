<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title')</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    </head>

    <body class="bg-white font-sans flex">
        @include('layouts.sidebar')

        <div class="ml-64 flex-1 overflow-hidden">
            @include('layouts.header')

            <div class="px-8" id="notification-container">
                @if(isset($notif_pending_borrowings) && $notif_pending_borrowings > 0)
                    <div id="banner-pending" class="bg-blue-100 text-blue-800 px-4 py-3 rounded-b-md">
                        🔔 Ada {{ $notif_pending_borrowings }} peminjaman menunggu persetujuan.
                        <a href="{{ route('borrowings.index') }}" class="underline ml-1">Lihat</a>
                    </div>
                @endif
    
                @if(isset($notif_overdue_borrowings) && $notif_overdue_borrowings > 0)
                    <div id="banner-overdue" class="bg-red-100 text-red-800 px-4 py-3 rounded-b-md">
                        ⚠️ Ada {{ $notif_overdue_borrowings }} peminjaman melewati batas waktu!
                        <a href="{{ route('borrowings.index') }}" class="underline ml-1">Periksa</a>
                    </div>
                @endif
            </div>

            @yield('content')
        </div>

        <script>
            function updateNotificationBanners() {
                fetch('/notif-data')
                    .then(response => response.json())
                    .then(data => {
                        const container = document.getElementById('notification-container');

                        let pendingBanner = document.getElementById('banner-pending');

                        if (data.notif_pending_borrowings > 0) {
                            if (!pendingBanner) {
                                pendingBanner = document.createElement('div');
                                pendingBanner.id = 'banner-pending';
                                pendingBanner.className = 'bg-blue-100 text-blue-800 px-4 py-3 rounded-b-md';
                                container.appendChild(pendingBanner);
                            }

                            if (data.is_on_borrowings_page) {
                                pendingBanner.innerHTML = `⚠️ Terdapat ${data.notif_pending_borrowings} pengajuan peminjaman menunggu persetujuan.`;
                            } else {
                                pendingBanner.innerHTML = `⚠️ Ada ${data.notif_pending_borrowings} pengajuan peminjaman masuk,
                                    <a href="/borrowings" class="underline ml-1">Lihat</a>`;
                            }
                            
                            overdueBanner.style.display = 'block';
                        } else {
                            if (pendingBanner) {
                                pendingBanner.remove();
                            }
                        }

                        let overdueBanner = document.getElementById('banner-overdue');

                        if (data.notif_overdue_borrowings > 0) {
                            if (!overdueBanner) {
                                overdueBanner = document.createElement('div');
                                overdueBanner.id = 'banner-overdue';
                                overdueBanner.className = 'bg-red-100 text-red-800 px-4 py-3 rounded-b-md';
                                container.appendChild(overdueBanner);
                            }

                            if (data.is_on_borrowings_page) {
                                overdueBanner.innerHTML = `⚠️ Terdapat ${data.notif_overdue_borrowings} peminjaman terlambat di tabel ini.`;
                            } else {
                                overdueBanner.innerHTML = `⚠️ Ada ${data.notif_overdue_borrowings} peminjaman melewati batas waktu!
                                    <a href="/borrowings" class="underline ml-1">Periksa</a>`;
                            }
                            
                            overdueBanner.style.display = 'block';
                        } else {
                            if (overdueBanner) {
                                overdueBanner.remove();
                            }
                        }
                    }).catch(error => {
                        console.error('Error updating notifications:', error);
                    });
            }

            document.addEventListener('DOMContentLoaded', function() {
                updateNotificationBanners();
            });

            setInterval(updateNotificationBanners, 2500);

            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    updateNotificationBanners();
                }
            });
        </script>
    </body>
</html>