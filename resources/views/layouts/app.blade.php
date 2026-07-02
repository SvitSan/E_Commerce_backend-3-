<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - TechStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="tech-app-shell h-full bg-[#030712] text-slate-100 antialiased">
    @php
        $currentUser = Auth::user();
        $navItems = [
            ['label' => 'Dashboard', 'icon' => 'fa-house', 'route' => 'dashboard', 'active' => 'dashboard'],
            ['label' => 'Products', 'icon' => 'fa-box', 'route' => 'products.index', 'active' => 'products.*'],
            ['label' => 'Orders', 'icon' => 'fa-receipt', 'route' => 'orders.index', 'active' => 'orders.*'],
            ['label' => 'Users', 'icon' => 'fa-users', 'route' => 'users.index', 'active' => 'users.*'],
            ['label' => 'Customers', 'icon' => 'fa-user-group', 'route' => 'customers.index', 'active' => 'customers.*'],
            ['label' => 'Categories', 'icon' => 'fa-tags', 'route' => 'categories.index', 'active' => 'categories.*'],
        ];
    @endphp

    <aside id="adminSidebar" class="tech-sidebar fixed left-0 top-0 z-50 flex h-full w-72 -translate-x-full flex-col border-r border-white/5 transition-transform duration-300 lg:translate-x-0">
        <div class="border-b border-white/10 p-6">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-violet-600 text-white shadow-lg shadow-cyan-500/20 border border-white/10">
                    <i class="fas fa-bolt text-xl"></i>
                </div>
                <div>
                    <span class="text-lg font-bold tracking-tight text-white">TechStore</span>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Admin Panel</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-4" aria-label="Main navigation">
            @foreach($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="tech-sidebar-link {{ request()->routeIs($item['active']) ? 'tech-sidebar-link-active' : '' }}"
                >
                    <i class="fas {{ $item['icon'] }} w-5 text-center"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-4 backdrop-blur-md">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-violet-600 text-sm font-bold text-white shadow-lg shadow-cyan-500/20 border border-white/10">
                        {{ strtoupper(substr($currentUser->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ $currentUser->name ?? 'Admin' }}</p>
                        <p class="truncate text-xs text-slate-400">{{ $currentUser->email ?? 'administrator@techstore.com' }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl border border-rose-400/20 bg-rose-500/10 px-4 py-3 text-sm font-semibold text-rose-200 transition hover:border-rose-300/40 hover:bg-rose-500/20 hover:text-white"
                    >
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-40 border-b border-white/10 bg-[#0b1220]/90 backdrop-blur-xl">
            <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        id="sidebar-toggle"
                        type="button"
                        aria-controls="adminSidebar"
                        aria-expanded="false"
                        class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-slate-300 shadow-sm transition hover:border-cyan-400/30 hover:bg-cyan-500/10 hover:text-cyan-300 lg:hidden"
                    >
                        <i class="fas fa-bars"></i>
                    </button>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Admin Workspace</p>
                        <h1 class="text-xl font-bold tracking-tight text-white sm:text-2xl">
                            @yield('page_title', 'Dashboard')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden xl:flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-500/15 text-cyan-400 border border-cyan-400/20">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-500">Current Time</p>
                            <p id="tech-clock" class="text-sm font-semibold text-white">
                                {{ now()->format('D, M j, Y, g:i A') }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-slate-300 shadow-sm transition hover:border-cyan-400/30 hover:bg-cyan-500/10 hover:text-cyan-300"
                        title="Search"
                    >
                        <i class="fas fa-search"></i>
                    </button>

                    <div class="relative" id="notificationDropdown">
                        <button
                            type="button"
                            id="notificationBtn"
                            class="relative flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-slate-300 shadow-sm transition hover:border-cyan-400/30 hover:bg-cyan-500/10 hover:text-cyan-300"
                            title="Notifications"
                        >
                            <i class="fas fa-bell"></i>
                            <span id="notificationBadge" class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-lg shadow-rose-500/40 hidden">0</span>
                        </button>

                        <div id="notificationPanel" class="absolute right-0 top-14 z-50 hidden w-96 overflow-hidden rounded-2xl border border-white/10 bg-[#0b1220]/95 shadow-2xl backdrop-blur-xl">
                            <div class="border-b border-white/10 bg-white/5 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-semibold text-white">Notifications</h3>
                                    <button id="markAllRead" class="text-xs font-medium text-cyan-400 transition hover:text-cyan-300">Mark all as read</button>
                                </div>
                            </div>
                            <div id="notificationList" class="max-h-96 overflow-y-auto">
                                <div class="p-8 text-center">
                                    <i class="fas fa-bell-slash text-2xl text-slate-500"></i>
                                    <p class="mt-2 text-sm text-slate-400">No notifications</p>
                                </div>
                            </div>
                            <div class="border-t border-white/10 bg-white/5 px-4 py-2">
                                <a href="#" class="block text-center text-xs font-medium text-cyan-400 transition hover:text-cyan-300">View all notifications</a>
                            </div>
                        </div>
                    </div>

                    <div class="ml-1 flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-3 py-2 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-violet-600 text-sm font-bold text-white shadow-lg shadow-cyan-500/20 border border-white/10">
                            {{ strtoupper(substr($currentUser->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="hidden text-sm md:block">
                            <p class="font-semibold text-white">{{ $currentUser->name ?? 'Admin' }}</p>
                            <p class="text-xs text-slate-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="min-h-[calc(100vh-4.5rem)] p-4 sm:p-6 lg:p-8">
            <div class="fade-in space-y-6">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const toggle = document.getElementById('sidebar-toggle');
        const backdrop = document.getElementById('sidebar-backdrop');
        const clock = document.getElementById('tech-clock');

        const openSidebar = () => {
            if (!sidebar || !backdrop) {
                return;
            }

            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            if (toggle) {
                toggle.setAttribute('aria-expanded', 'true');
            }
        };

        const closeSidebar = () => {
            if (!sidebar || !backdrop) {
                return;
            }

            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');

            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        };

        if (toggle) {
            toggle.addEventListener('click', () => {
                const isOpen = sidebar && sidebar.classList.contains('translate-x-0') && !sidebar.classList.contains('-translate-x-full');

                if (isOpen) {
                    closeSidebar();
                    return;
                }

                openSidebar();
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }

        if (sidebar) {
            sidebar.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        const updateClock = () => {
            if (!clock) {
                return;
            }

            const now = new Date();
            clock.textContent = new Intl.DateTimeFormat(undefined, {
                weekday: 'short',
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
            }).format(now);
        };

        updateClock();
        window.setInterval(updateClock, 60000);

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                backdrop?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            } else {
                closeSidebar();
            }
        });

        // Notification System
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationPanel = document.getElementById('notificationPanel');
        const notificationBadge = document.getElementById('notificationBadge');
        const notificationList = document.getElementById('notificationList');
        const markAllRead = document.getElementById('markAllRead');

        // Icon mapping for different notification types
        const notificationIcons = {
            // Order related
            'order_placed': 'fa-shopping-cart',
            'order_confirmed': 'fa-check-circle',
            'order_processing': 'fa-cog',
            'order_shipped': 'fa-truck',
            'order_out_for_delivery': 'fa-shipping-fast',
            'order_delivered': 'fa-box-open',
            'order_cancelled': 'fa-times-circle',
            
            // Payment related
            'payment_success': 'fa-credit-card',
            'payment_failed': 'fa-exclamation-circle',
            'refund_processed': 'fa-refund',
            'refund_request': 'fa-undo',
            
            // Return related
            'return_request': 'fa-undo-alt',
            'return_approved': 'fa-check-double',
            'return_rejected': 'fa-times-circle',
            
            // Product related
            'product_review': 'fa-star',
            'product_low_stock': 'fa-exclamation-triangle',
            'product_out_of_stock': 'fa-ban',
            
            // Shipping related
            'shipping_update': 'fa-truck-loading',
            'tracking_update': 'fa-map-marker-alt',
            
            // Customer related
            'customer_registered': 'fa-user-plus',
            'profile_updated': 'fa-user-edit',
            
            // Promotion related
            'promotion': 'fa-gift',
            'coupon_received': 'fa-tags',
            
            // Support related
            'support_ticket': 'fa-headset',
            'support_reply': 'fa-comment-dots',
            
            // Admin related
            'new_order': 'fa-shopping-bag',
            'admin_notification': 'fa-cog'
        };

        // Color mapping for notification types
        const notificationColors = {
            'order_placed': 'bg-blue-500',
            'order_confirmed': 'bg-cyan-500',
            'order_processing': 'bg-yellow-500',
            'order_shipped': 'bg-indigo-500',
            'order_out_for_delivery': 'bg-purple-500',
            'order_delivered': 'bg-green-500',
            'order_cancelled': 'bg-red-500',
            'payment_success': 'bg-green-500',
            'payment_failed': 'bg-red-500',
            'refund_processed': 'bg-orange-500',
            'refund_request': 'bg-yellow-500',
            'return_request': 'bg-yellow-500',
            'return_approved': 'bg-green-500',
            'return_rejected': 'bg-red-500',
            'product_review': 'bg-pink-500',
            'product_low_stock': 'bg-orange-500',
            'product_out_of_stock': 'bg-red-500',
            'shipping_update': 'bg-indigo-500',
            'tracking_update': 'bg-blue-500',
            'customer_registered': 'bg-cyan-500',
            'profile_updated': 'bg-violet-500',
            'promotion': 'bg-amber-500',
            'coupon_received': 'bg-teal-500',
            'support_ticket': 'bg-sky-500',
            'support_reply': 'bg-blue-500',
            'new_order': 'bg-emerald-500',
            'admin_notification': 'bg-slate-500'
        };

        const getNotificationIcon = (type) => {
            return notificationIcons[type] || 'fa-bell';
        };

        const getNotificationColor = (type) => {
            return notificationColors[type] || 'bg-cyan-500';
        };

        const fetchNotifications = async () => {
            try {
                const token = localStorage.getItem('auth_token');
                if (!token) return;

                const response = await fetch('/api/notifications', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    updateNotificationBadge(data.unread_count);
                    renderNotifications(data.data);
                }
            } catch (error) {
                console.error('Failed to fetch notifications:', error);
            }
        };

        const updateNotificationBadge = (count) => {
            if (!notificationBadge) return;
            
            if (count > 0) {
                notificationBadge.textContent = count > 99 ? '99+' : count;
                notificationBadge.classList.remove('hidden');
            } else {
                notificationBadge.classList.add('hidden');
            }
        };

        const renderNotifications = (notifications) => {
            if (!notificationList) return;

            if (notifications.length === 0) {
                notificationList.innerHTML = `
                    <div class="p-8 text-center">
                        <i class="fas fa-bell-slash text-2xl text-slate-500"></i>
                        <p class="mt-2 text-sm text-slate-400">No notifications</p>
                    </div>
                `;
                return;
            }

            notificationList.innerHTML = notifications.map(notification => {
                const icon = getNotificationIcon(notification.type);
                const color = getNotificationColor(notification.type);
                const bgClass = notification.is_read ? 'bg-white/5' : 'bg-white/10 border-l-2 border-cyan-400';
                
                return `
                    <div class="notification-item ${bgClass} p-4 transition hover:bg-white/10 border-b border-white/5 last:border-b-0">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl ${color} text-white shadow-lg">
                                <i class="fas ${icon}"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-white">${notification.title}</p>
                                <p class="mt-1 text-xs text-slate-400 line-clamp-2">${notification.message}</p>
                                <p class="mt-1 text-[11px] text-slate-500">${formatTime(notification.created_at)}</p>
                            </div>
                            ${!notification.is_read ? '<div class="flex h-2 w-2 flex-shrink-0 rounded-full bg-cyan-400"></div>' : ''}
                        </div>
                    </div>
                `;
            }).join('');

            // Add click handlers to mark notifications as read
            notificationList.querySelectorAll('.notification-item').forEach((item, index) => {
                item.style.cursor = 'pointer';
                item.addEventListener('click', async () => {
                    if (!notifications[index].is_read && notifications[index].id) {
                        await markNotificationAsRead(notifications[index].id);
                        notifications[index].is_read = true;
                        renderNotifications(notifications);
                        updateNotificationBadge(
                            notifications.filter(n => !n.is_read).length
                        );
                    }
                });
            });
        };

        const markNotificationAsRead = async (id) => {
            try {
                const token = localStorage.getItem('auth_token');
                await fetch(`/api/notifications/${id}/read`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
            } catch (error) {
                console.error('Failed to mark notification as read:', error);
            }
        };

        const formatTime = (dateString) => {
            const date = new Date(dateString);
            const now = new Date();
            const diff = now - date;
            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);

            if (minutes < 1) return 'Just now';
            if (minutes < 60) return `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
            if (hours < 24) return `${hours} hour${hours > 1 ? 's' : ''} ago`;
            if (days < 7) return `${days} day${days > 1 ? 's' : ''} ago`;
            return date.toLocaleDateString();
        };

        // Toggle notification panel
        if (notificationBtn && notificationPanel) {
            notificationBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = notificationPanel.classList.contains('hidden');
                
                if (isHidden) {
                    notificationPanel.classList.remove('hidden');
                    fetchNotifications();
                } else {
                    notificationPanel.classList.add('hidden');
                }
            });
        }

        // Mark all as read
        if (markAllRead) {
            markAllRead.addEventListener('click', async () => {
                try {
                    const token = localStorage.getItem('auth_token');
                    await fetch('/api/notifications/read-all', {
                        method: 'PUT',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json'
                        }
                    });
                    updateNotificationBadge(0);
                    if (notificationList) {
                        notificationList.querySelectorAll('.notification-item').forEach(item => {
                            item.classList.remove('border-l-2', 'border-cyan-400');
                            item.classList.add('bg-white/5');
                            item.classList.remove('bg-white/10');
                        });
                    }
                } catch (error) {
                    console.error('Failed to mark all as read:', error);
                }
            });
        }

        // Close notification panel when clicking outside
        document.addEventListener('click', (e) => {
            if (notificationPanel && !notificationPanel.contains(e.target) && !notificationBtn.contains(e.target)) {
                notificationPanel.classList.add('hidden');
            }
        });

        // Poll for new notifications every 30 seconds
        setInterval(fetchNotifications, 30000);

        // Initial fetch
        fetchNotifications();
    </script>

    @yield('scripts')
</body>
</html>