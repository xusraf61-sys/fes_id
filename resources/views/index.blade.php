<!DOCTYPE html>
<html lang="uz" x-data="appState()" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Face ID Attendance System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js & Tailwind CSS CDNs -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f0f5ff',
                            100: '#e0ebff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        .glass {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .dark .glass {
            background: rgba(17, 24, 39, 0.6);
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 transition-colors duration-300 font-sans min-h-screen">

    <div x-cloak x-show="!booted" class="fixed inset-0 bg-slate-900 flex flex-col items-center justify-center z-50">
        <div class="w-16 h-16 border-4 border-t-blue-500 border-r-blue-400 border-b-blue-200 border-l-slate-700 rounded-full animate-spin"></div>
        <p class="mt-4 text-blue-400 font-semibold tracking-wider">FACE ID ATTENDANCE</p>
    </div>

    <!-- MAIN CONTAINER -->
    <div x-cloak x-show="booted" class="min-h-screen flex flex-col">
        
        <!-- LOGIN SCREEN -->
        <template x-if="!token">
            <div class="flex-1 flex items-center justify-center p-4 min-h-screen bg-gradient-to-tr from-slate-100 to-blue-50 dark:from-slate-950 dark:to-slate-900">
                <div class="w-full max-w-md p-8 rounded-2xl glass border border-white/20 shadow-xl space-y-6">
                    <div class="text-center space-y-2">
                        <div class="inline-flex p-3 bg-blue-500/10 text-blue-500 rounded-xl text-3xl font-bold">👤</div>
                        <h2 class="text-3xl font-extrabold tracking-tight" x-text="t('login_title')">Kirish</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400" x-text="t('login_subtitle')">Yuzni aniqlash davomat tizimi</p>
                    </div>
                    
                    <form @submit.prevent="login()" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" x-text="t('email')">Email</label>
                            <input type="email" x-model="loginForm.email" required class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider mb-2" x-text="t('password')">Parol</label>
                            <input type="password" x-model="loginForm.password" required class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div x-show="error" class="p-3 bg-red-500/10 text-red-500 text-sm rounded-lg border border-red-500/20" x-text="error"></div>
                        
                        <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition flex items-center justify-center gap-2">
                            <span x-text="t('login_btn')">Kirish</span>
                        </button>
                    </form>

                    <!-- Language and Dark mode bar in Login -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-200 dark:border-slate-800 text-xs">
                        <div class="flex gap-2">
                            <button @click="lang = 'uz'" :class="lang === 'uz' ? 'font-bold text-blue-500':'text-slate-500'">UZ</button>
                            <button @click="lang = 'en'" :class="lang === 'en' ? 'font-bold text-blue-500':'text-slate-500'">EN</button>
                            <button @click="lang = 'ru'" :class="lang === 'ru' ? 'font-bold text-blue-500':'text-slate-500'">RU</button>
                        </div>
                        <button @click="darkMode = !darkMode" class="p-2 rounded-lg bg-slate-200 dark:bg-slate-800 text-lg">🌓</button>
                    </div>
                </div>
            </div>
        </template>

        <!-- DASHBOARD CONTAINER -->
        <template x-if="token">
            <div class="flex-1 flex flex-col md:flex-row min-h-screen">
                
                <!-- SIDEBAR -->
                <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800">
                    <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl font-bold bg-blue-500 text-white p-1.5 rounded-lg">F</span>
                            <span class="font-extrabold text-white text-lg tracking-wide">FesID Smart</span>
                        </div>
                        <button @click="darkMode = !darkMode" class="p-1.5 rounded bg-slate-800 hover:bg-slate-700 text-sm">🌓</button>
                    </div>
                    
                    <!-- USER AVATAR / PROFILE -->
                    <div class="p-4 border-b border-slate-800 flex items-center gap-3">
                        <img :src="user.photo || 'https://via.placeholder.com/150'" class="w-10 h-10 rounded-full border border-blue-500 object-cover">
                        <div class="overflow-hidden">
                            <h4 class="font-semibold text-white text-sm truncate" x-text="user.name">User</h4>
                            <p class="text-xs text-blue-400 capitalize" x-text="user.role"></p>
                        </div>
                    </div>

                    <!-- NAVIGATION -->
                    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                        <button @click="activeTab = 'dashboard'" :class="activeTab === 'dashboard' ? 'bg-blue-600 text-white':'hover:bg-slate-800'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                            <span>📊</span> <span x-text="t('nav_dashboard')">Dashboard</span>
                        </button>
                        
                        <!-- Teacher/Admin only face register and reports -->
                        <template x-if="user.role === 'admin' || user.role === 'teacher'">
                            <div>
                                <button @click="activeTab = 'kiosk'" :class="activeTab === 'kiosk' ? 'bg-blue-600 text-white':'hover:bg-slate-800'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                                    <span>🎥</span> <span x-text="t('nav_kiosk')">Real-time Kiosk</span>
                                </button>
                                <button @click="activeTab = 'register_face'" :class="activeTab === 'register_face' ? 'bg-blue-600 text-white':'hover:bg-slate-800'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition mt-1">
                                    <span>👤</span> <span x-text="t('nav_register')">Face Registration</span>
                                </button>
                                <button @click="activeTab = 'reports'" :class="activeTab === 'reports' ? 'bg-blue-600 text-white':'hover:bg-slate-800'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition mt-1">
                                    <span>📅</span> <span x-text="t('nav_reports')">Reports</span>
                                </button>
                            </div>
                        </template>

                        <!-- Admin only resources -->
                        <template x-if="user.role === 'admin'">
                            <div class="pt-4 mt-4 border-t border-slate-800 space-y-1">
                                <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Boshqaruv</p>
                                <button @click="activeTab = 'users'; loadUsers(); loadGroups();" :class="activeTab === 'users' ? 'bg-blue-600 text-white':'hover:bg-slate-800'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                                    <span>👥</span> <span x-text="t('nav_users')">Users</span>
                                </button>
                                <button @click="activeTab = 'groups'; loadGroups();" :class="activeTab === 'groups' ? 'bg-blue-600 text-white':'hover:bg-slate-800'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                                    <span>🏫</span> <span x-text="t('nav_groups')">Groups</span>
                                </button>
                            </div>
                        </template>
                    </nav>

                    <div class="p-4 border-t border-slate-800 space-y-3">
                        <!-- Language toggle inside menu -->
                        <div class="flex justify-around text-xs text-slate-400">
                            <button @click="lang = 'uz'" :class="lang === 'uz' ? 'text-blue-400 font-bold':''">UZ</button>
                            <button @click="lang = 'en'" :class="lang === 'en' ? 'text-blue-400 font-bold':''">EN</button>
                            <button @click="lang = 'ru'" :class="lang === 'ru' ? 'text-blue-400 font-bold':''">RU</button>
                        </div>
                        <button @click="logout()" class="w-full py-2 bg-slate-800 hover:bg-red-900/30 hover:text-red-400 rounded-lg text-sm transition">
                            🚪 Chiqish
                        </button>
                    </div>
                </aside>

                <!-- CONTENT -->
                <main class="flex-1 flex flex-col min-w-0">
                    <header class="h-16 border-b border-slate-200 dark:border-slate-800 px-6 flex items-center justify-between glass">
                        <h2 class="text-xl font-bold capitalize" x-text="t('nav_' + activeTab)">Sahifa</h2>
                        <span class="text-sm text-slate-500 dark:text-slate-400" x-text="new Date().toLocaleDateString(lang === 'uz' ? 'uz-UZ' : lang)"></span>
                    </header>

                    <div class="flex-1 p-6 overflow-y-auto space-y-6">
                        
                        <!-- TAB: DASHBOARD -->
                        <div x-show="activeTab === 'dashboard'" class="space-y-6">

                            <!-- Stats summary counters (admin/teacher only) -->
                            <div x-show="user.role === 'admin' || user.role === 'teacher'" class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                                <div class="p-5 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
                                    <div class="p-3 bg-blue-500/10 text-blue-500 rounded-xl text-2xl">👥</div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Foydalanuvchilar</p>
                                        <h3 class="text-2xl font-bold mt-1" x-text="stats.total_users || 0">0</h3>
                                    </div>
                                </div>
                                <div class="p-5 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
                                    <div class="p-3 bg-indigo-500/10 text-indigo-500 rounded-xl text-2xl">🎓</div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Talabalar</p>
                                        <h3 class="text-2xl font-bold mt-1" x-text="stats.total_students || 0">0</h3>
                                    </div>
                                </div>
                                <div class="p-5 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
                                    <div class="p-3 bg-emerald-500/10 text-emerald-500 rounded-xl text-2xl">✓</div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Kelganlar</p>
                                        <h3 class="text-2xl font-bold mt-1 text-emerald-500" x-text="stats.present_today || 0">0</h3>
                                    </div>
                                </div>
                                <div class="p-5 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
                                    <div class="p-3 bg-red-500/10 text-red-500 rounded-xl text-2xl">✗</div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Kelmaganlar</p>
                                        <h3 class="text-2xl font-bold mt-1 text-red-500" x-text="stats.absent_today || 0">0</h3>
                                    </div>
                                </div>
                                <div class="p-5 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm flex items-center gap-4">
                                    <div class="p-3 bg-amber-500/10 text-amber-500 rounded-xl text-2xl">⏳</div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Kechikkanlar</p>
                                        <h3 class="text-2xl font-bold mt-1 text-amber-500" x-text="stats.late_today || 0">0</h3>
                                    </div>
                                </div>
                            </div>

                            <!-- Dashboard split grids: chart and list -->
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                                <!-- Chart panel (admin/teacher only) -->
                                <div x-show="user.role === 'admin' || user.role === 'teacher'" class="lg:col-span-2 p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                                    <h3 class="font-bold text-lg">Oylik Davomat Dinamikasi (Oxirgi 7 kun)</h3>
                                    <div class="h-64 flex items-end gap-3 px-2 pt-4 relative">
                                        <!-- Vertical Grid Lines -->
                                        <div class="absolute inset-y-4 left-0 right-0 flex flex-col justify-between pointer-events-none opacity-20 border-l border-slate-300">
                                            <div class="border-b border-slate-300 dark:border-slate-700 w-full"></div>
                                            <div class="border-b border-slate-300 dark:border-slate-700 w-full"></div>
                                            <div class="border-b border-slate-300 dark:border-slate-700 w-full"></div>
                                        </div>
                                        
                                        <!-- Bars -->
                                        <template x-for="day in stats.chart_data">
                                            <div class="flex-1 flex flex-col items-center justify-end h-full gap-2 relative group">
                                                <div class="w-full max-w-[40px] flex flex-col gap-1 z-10">
                                                    <!-- Present Bar Segment -->
                                                    <div :style="'height: ' + Math.max(10, Math.min(100, (day.present / (stats.total_students || 1)) * 100)) + 'px;'" class="bg-emerald-500 hover:bg-emerald-600 rounded-t transition-all duration-500 w-full"></div>
                                                    <!-- Late Segment -->
                                                    <div :style="'height: ' + Math.max(5, Math.min(100, (day.late / (stats.total_students || 1)) * 100)) + 'px;'" class="bg-amber-500 hover:bg-amber-600 rounded-t transition-all duration-500 w-full"></div>
                                                </div>
                                                <span class="text-[10px] font-semibold text-slate-400" x-text="day.day">Day</span>
                                                <!-- Tooltip -->
                                                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 bg-slate-900 text-white text-[10px] rounded p-2 opacity-0 group-hover:opacity-100 transition pointer-events-none z-20 space-y-0.5 whitespace-nowrap shadow-lg">
                                                    <div x-text="'Kelgan: ' + day.present"></div>
                                                    <div x-text="'Kechikkan: ' + day.late"></div>
                                                    <div x-text="'Kelmagan: ' + day.absent"></div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Recent attendance check-ins list -->
                                <div class="p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm space-y-4" :class="user.role === 'student' ? 'lg:col-span-3' : ''">
                                    <h3 class="font-bold text-lg" x-text="user.role === 'student' ? 'Mening davomat tarixim' : 'Bugungi Kirish/Chiqishlar'"></h3>
                                    <div class="divide-y divide-slate-100 dark:divide-slate-800 max-h-64 overflow-y-auto space-y-3">
                                        <template x-for="item in dailyAttendance.slice(0, 5)">
                                            <div class="flex items-center justify-between pt-3">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-bold">👤</div>
                                                    <div>
                                                        <h4 class="text-sm font-semibold" x-text="item.user_name">Ism</h4>
                                                        <p class="text-xs text-slate-400" x-text="item.group_name"></p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-sm font-semibold" x-text="item.check_in">Kirish</p>
                                                    <span :class="item.status === 'present' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500'" class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase" x-text="item.status">Holat</span>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="dailyAttendance.length === 0">
                                            <p class="text-center text-sm text-slate-400 py-6">Bugun hali hech kim kelmadi.</p>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: KIOSK CAMERA ATTENDANCE -->
                        <div x-show="activeTab === 'kiosk'" class="space-y-6">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                
                                <!-- Camera preview panel -->
                                <div class="lg:col-span-2 p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm space-y-4 flex flex-col items-center">
                                    <div class="w-full flex items-center justify-between mb-2">
                                        <h3 class="font-bold text-lg">Jonli Kamera (Real-time Kiosk)</h3>
                                        <span class="flex items-center gap-2 text-sm text-emerald-500"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> ONLINE</span>
                                    </div>
                                    
                                    <!-- Webcam Container -->
                                    <div class="relative w-full aspect-video bg-black rounded-2xl border-4 border-slate-800 overflow-hidden shadow-inner flex items-center justify-center">
                                        <video x-ref="kioskVideo" autoplay playsinline class="w-full h-full object-cover scale-x-[-1]"></video>
                                        
                                        <!-- Overlay face scan rectangle -->
                                        <div class="absolute inset-0 border-[3px] border-dashed border-blue-500/30 rounded-2xl pointer-events-none flex items-center justify-center">
                                            <div class="w-64 h-64 border-4 border-blue-500 rounded-2xl relative">
                                                <!-- Laser scan animation -->
                                                <div class="absolute left-0 right-0 h-0.5 bg-blue-400 shadow-[0_0_8px_rgba(59,130,246,0.8)] animate-pulse" style="animation: scan 2s linear infinite"></div>
                                            </div>
                                        </div>

                                        <!-- Recognition toast message -->
                                        <div x-show="kioskResult" class="absolute bottom-4 left-4 right-4 p-4 rounded-xl glass border shadow-xl flex items-center gap-3 transition transform duration-300" :class="kioskResult.success ? 'border-emerald-500 text-emerald-400' : 'border-red-500 text-red-400'">
                                            <div class="text-2xl" x-text="kioskResult.success ? '✅' : '❌'"></div>
                                            <div>
                                                <h4 class="font-bold text-sm" x-text="kioskResult.message">Natija</h4>
                                                <p class="text-xs text-slate-400" x-text="kioskResult.details"></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex gap-4 w-full mt-4">
                                        <button @click="startKioskStream()" class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">Kamerani Yoqish</button>
                                        <button @click="stopKioskStream()" class="flex-1 py-3 bg-slate-800 hover:bg-slate-700 rounded-lg transition">Kamerani O'chirish</button>
                                    </div>
                                </div>

                                <!-- Scan Logs / Feed Panel -->
                                <div class="p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col h-full space-y-4">
                                    <h3 class="font-bold text-lg">Oxirgi skanerlanganlar</h3>
                                    <div class="flex-1 overflow-y-auto space-y-4 max-h-[360px] pr-2">
                                        <template x-for="log in kioskLog">
                                            <div class="p-3 rounded-lg border border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs" :class="log.success ? 'bg-emerald-500/5' : 'bg-red-500/5'">
                                                <div>
                                                    <h4 class="font-semibold text-sm" x-text="log.name">Ism</h4>
                                                    <p class="text-slate-400 mt-0.5" x-text="log.time"></p>
                                                </div>
                                                <span :class="log.success ? 'text-emerald-500' : 'text-red-500'" class="font-bold" x-text="log.action">ACTION</span>
                                            </div>
                                        </template>
                                        <template x-if="kioskLog.length === 0">
                                            <p class="text-center text-sm text-slate-400 py-12">Hali skanerlash amalga oshirilmadi.</p>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: FACE REGISTRATION -->
                        <div x-show="activeTab === 'register_face'" class="space-y-6">
                            <div class="w-full max-w-2xl mx-auto p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm space-y-6">
                                <h3 class="font-bold text-lg">Yangi yuzni ro'yxatdan o'tkazish</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold uppercase tracking-wider mb-2">Foydalanuvchini tanlang</label>
                                        <select x-model="faceRegForm.userId" class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="">Foydalanuvchini tanlang...</option>
                                            <template x-for="user in listUsers">
                                                <option :value="user.id" x-text="user.name + ' (' + user.role + ')'"></option>
                                            </template>
                                        </select>
                                    </div>
                                </div>

                                <!-- Registration Video Feed -->
                                <div class="flex flex-col items-center gap-4">
                                    <div class="relative w-full max-w-md aspect-video bg-black rounded-xl border-4 border-slate-800 overflow-hidden shadow-inner flex items-center justify-center">
                                        <video x-ref="regVideo" autoplay playsinline class="w-full h-full object-cover scale-x-[-1]"></video>
                                        <div x-show="flash" class="absolute inset-0 bg-white animate-flash pointer-events-none"></div>
                                        <div x-show="regStatus" class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center text-white space-y-2">
                                            <div class="w-10 h-10 border-4 border-t-blue-500 border-r-blue-400 border-b-blue-200 border-l-slate-700 rounded-full animate-spin"></div>
                                            <p class="text-sm font-semibold" x-text="regStatus"></p>
                                        </div>
                                    </div>

                                    <!-- Progress status -->
                                    <div x-show="faceRegForm.capturing" class="w-full max-w-md space-y-2">
                                        <div class="flex items-center justify-between text-xs font-bold uppercase">
                                            <span>Rasm to'plash progressi:</span>
                                            <span x-text="faceRegForm.capturedCount + ' / 20'">0 / 20</span>
                                        </div>
                                        <div class="w-full bg-slate-200 dark:bg-slate-800 h-2.5 rounded-full overflow-hidden">
                                            <div class="bg-blue-500 h-full transition-all duration-300" :style="'width: ' + (faceRegForm.capturedCount / 20) * 100 + '%'"></div>
                                        </div>
                                    </div>

                                    <div class="flex gap-4 w-full max-w-md">
                                        <button @click="startRegStream()" class="flex-1 py-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-sm transition">Kamerani Yoqish</button>
                                        <button @click="captureRegistration()" :disabled="!faceRegForm.userId || faceRegForm.capturing" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-sm transition disabled:opacity-50 disabled:pointer-events-none">Ro'yxatga olishni boshlash</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: REPORTS -->
                        <div x-show="activeTab === 'reports'" class="space-y-6">
                            <div class="p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm space-y-6">
                                <!-- Filters -->
                                <div class="flex flex-col md:flex-row items-end gap-4">
                                    <div class="flex-1">
                                        <label class="block text-xs font-semibold uppercase tracking-wider mb-2">Boshlanish sanasi</label>
                                        <input type="date" x-model="reportForm.startDate" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:outline-none">
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-xs font-semibold uppercase tracking-wider mb-2">Tugash sanasi</label>
                                        <input type="date" x-model="reportForm.endDate" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:outline-none">
                                    </div>
                                    <button @click="loadReports()" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">Hisobotni shakllantirish</button>
                                    <button @click="exportReport()" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition">Excel/CSV eksport</button>
                                </div>

                                <!-- Attendance records table -->
                                <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800">
                                    <table class="w-full text-left border-collapse text-sm">
                                        <thead>
                                            <tr class="bg-slate-100 dark:bg-slate-800/60 font-semibold text-xs border-b border-slate-200 dark:border-slate-800">
                                                <th class="p-4">Ism (F.I.SH.)</th>
                                                <th class="p-4">Rol</th>
                                                <th class="p-4">Guruh</th>
                                                <th class="p-4">Student ID</th>
                                                <th class="p-4">Sana</th>
                                                <th class="p-4">Kirish</th>
                                                <th class="p-4">Chiqish</th>
                                                <th class="p-4 text-center">Holat</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                            <template x-for="item in reportData.records">
                                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20">
                                                    <td class="p-4 font-semibold" x-text="item.user_name">Ism</td>
                                                    <td class="p-4 capitalize" x-text="item.role">Rol</td>
                                                    <td class="p-4" x-text="item.group_name">Guruh</td>
                                                    <td class="p-4" x-text="item.student_number">Student ID</td>
                                                    <td class="p-4 text-xs" x-text="item.date">Sana</td>
                                                    <td class="p-4 text-xs font-mono" x-text="item.check_in">Kirish</td>
                                                    <td class="p-4 text-xs font-mono" x-text="item.check_out">Chiqish</td>
                                                    <td class="p-4 text-center">
                                                        <span :class="item.status === 'present' ? 'bg-emerald-500/10 text-emerald-500' : (item.status === 'late' ? 'bg-amber-500/10 text-amber-500':'bg-red-500/10 text-red-500')" class="text-[10px] px-2.5 py-1 rounded-full font-bold uppercase" x-text="item.status">Holat</span>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template x-if="reportData.records.length === 0">
                                                <tr>
                                                    <td colspan="8" class="text-center py-12 text-slate-400">Hech qanday ma'lumot topilmadi.</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: USER CRUD -->
                        <div x-show="activeTab === 'users'" class="space-y-6">
                            <div class="p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-bold text-lg">Foydalanuvchilar Ro'yxati</h3>
                                    <button @click="openCreateUserModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-sm transition">+ Foydalanuvchi Qo'shish</button>
                                </div>
                                <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800">
                                    <table class="w-full text-left border-collapse text-sm">
                                        <thead>
                                            <tr class="bg-slate-100 dark:bg-slate-800/60 font-semibold text-xs border-b border-slate-200 dark:border-slate-800">
                                                <th class="p-4">Ism</th>
                                                <th class="p-4">Email</th>
                                                <th class="p-4">Rol</th>
                                                <th class="p-4">Guruh</th>
                                                <th class="p-4 text-center">Yuz ID</th>
                                                <th class="p-4 text-center">Amallar</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                            <template x-for="item in listUsers">
                                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20">
                                                    <td class="p-4 font-semibold" x-text="item.name">Name</td>
                                                    <td class="p-4" x-text="item.email">Email</td>
                                                    <td class="p-4 capitalize" x-text="item.role">Role</td>
                                                    <td class="p-4" x-text="item.student && item.student.group ? item.student.group.name : 'N/A'">Group</td>
                                                    <td class="p-4 text-center">
                                                        <span :class="item.face_data ? 'text-emerald-500':'text-red-500'" class="font-bold" x-text="item.face_data ? '✓' : '✗'"></span>
                                                    </td>
                                                    <td class="p-4 text-center">
                                                        <button @click="editUser(item)" class="text-blue-500 hover:underline mr-3">Tahrirlash</button>
                                                        <button @click="deleteUser(item.id)" class="text-red-500 hover:underline">O'chirish</button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: GROUP CRUD -->
                        <div x-show="activeTab === 'groups'" class="space-y-6">
                            <div class="p-6 rounded-2xl glass border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-bold text-lg">Guruhlar Ro'yxati</h3>
                                    <button @click="openCreateGroupModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-sm transition">+ Guruh Qo'shish</button>
                                </div>
                                <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800">
                                    <table class="w-full text-left border-collapse text-sm">
                                        <thead>
                                            <tr class="bg-slate-100 dark:bg-slate-800/60 font-semibold text-xs border-b border-slate-200 dark:border-slate-800">
                                                <th class="p-4">Nom</th>
                                                <th class="p-4">Tavsif</th>
                                                <th class="p-4 text-center">Talabalar soni</th>
                                                <th class="p-4 text-center">Amallar</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                            <template x-for="item in listGroups">
                                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20">
                                                    <td class="p-4 font-semibold" x-text="item.name">Name</td>
                                                    <td class="p-4" x-text="item.description || 'Tavsifsiz'">Description</td>
                                                    <td class="p-4 text-center font-bold text-blue-500" x-text="item.students_count || 0">0</td>
                                                    <td class="p-4 text-center">
                                                        <button @click="editGroup(item)" class="text-blue-500 hover:underline mr-3">Tahrirlash</button>
                                                        <button @click="deleteGroup(item.id)" class="text-red-500 hover:underline">O'chirish</button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </main>
            </div>
        </template>
        
        <!-- MODALS -->
        <!-- User Form Modal -->
        <div x-cloak x-show="userModal.show" class="fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-40">
            <div class="w-full max-w-lg p-6 rounded-2xl glass border border-white/20 shadow-2xl space-y-6">
                <h3 class="font-bold text-xl" x-text="userModal.isEdit ? 'Foydalanuvchini tahrirlash' : 'Yangi foydalanuvchi qo\'shish'">Foydalanuvchi</h3>
                <form @submit.prevent="saveUser()" class="space-y-4 text-xs font-semibold">
                    <div>
                        <label class="block mb-2">Ism (F.I.SH.)</label>
                        <input type="text" x-model="userModal.form.name" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm">
                    </div>
                    <div>
                        <label class="block mb-2">Email</label>
                        <input type="email" x-model="userModal.form.email" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm">
                    </div>
                    <div>
                        <label class="block mb-2">Parol <span x-show="userModal.isEdit" class="text-slate-400 font-normal">(o'zgarishsiz qoldirish uchun bo'sh qo'ying)</span></label>
                        <input type="password" x-model="userModal.form.password" :required="!userModal.isEdit" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm">
                    </div>
                    <div>
                        <label class="block mb-2">Rol</label>
                        <select x-model="userModal.form.role" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm">
                            <option value="admin">Admin</option>
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                        </select>
                    </div>

                    <!-- Student specific fields -->
                    <div x-show="userModal.form.role === 'student'" class="space-y-4 border-t border-slate-200 dark:border-slate-800 pt-4 mt-4">
                        <p class="font-bold text-xs uppercase text-blue-500 tracking-wider">Student ma'lumotlari</p>
                        <div>
                            <label class="block mb-2">Guruh</label>
                            <select x-model="userModal.form.group_id" :required="userModal.form.role === 'student'" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm">
                                <option value="">Guruhni tanlang...</option>
                                <template x-for="group in listGroups">
                                    <option :value="group.id" x-text="group.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2">Student ID/Number</label>
                            <input type="text" x-model="userModal.form.student_number" :required="userModal.form.role === 'student'" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm">
                        </div>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="userModal.show = false" class="flex-1 py-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg font-semibold text-sm transition">Bekor qilish</button>
                        <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-sm transition">Saqlash</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Group Form Modal -->
        <div x-cloak x-show="groupModal.show" class="fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-40">
            <div class="w-full max-w-md p-6 rounded-2xl glass border border-white/20 shadow-2xl space-y-6">
                <h3 class="font-bold text-xl" x-text="groupModal.isEdit ? 'Guruhni tahrirlash' : 'Yangi guruh qo\'shish'">Guruh</h3>
                <form @submit.prevent="saveGroup()" class="space-y-4 text-xs font-semibold">
                    <div>
                        <label class="block mb-2">Guruh nomi</label>
                        <input type="text" x-model="groupModal.form.name" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm">
                    </div>
                    <div>
                        <label class="block mb-2">Guruh tavsifi</label>
                        <textarea x-model="groupModal.form.description" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 text-sm h-24"></textarea>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="groupModal.show = false" class="flex-1 py-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg font-semibold text-sm transition">Bekor qilish</button>
                        <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-sm transition">Saqlash</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- JS STATE APPLICATION ENGINE -->
    <script>
        function appState() {
            return {
                booted: false,
                darkMode: true,
                lang: 'uz',
                token: localStorage.getItem('token') || null,
                user: JSON.parse(localStorage.getItem('user')) || {},
                activeTab: 'dashboard',
                error: null,
                
                // Form models
                loginForm: { email: '', password: '' },
                reportForm: { startDate: '', endDate: '' },
                faceRegForm: { userId: '', capturing: false, capturedCount: 0, images: [] },
                
                // Stats, table models
                stats: { total_users: 0, total_students: 0, present_today: 0, late_today: 0, absent_today: 0, chart_data: [] },
                dailyAttendance: [],
                listUsers: [],
                listGroups: [],
                reportData: { records: [], summary: {} },
                
                // Webcam references
                kioskInterval: null,
                kioskStream: null,
                kioskLog: [],
                kioskResult: null,
                regStream: null,
                flash: false,
                regStatus: null,
                
                // Modals
                userModal: { show: false, isEdit: false, form: { id: '', name: '', email: '', password: '', role: 'student', group_id: '', student_number: '' } },
                groupModal: { show: false, isEdit: false, form: { id: '', name: '', description: '' } },
                
                // Language dictionary mappings
                translations: {
                    uz: {
                        login_title: 'Kirish',
                        login_subtitle: 'Smart Face ID Davomat',
                        email: 'Email manzili',
                        password: 'Parol',
                        login_btn: 'Tizimga kirish',
                        nav_dashboard: 'Bosh sahifa',
                        nav_kiosk: 'Jonli kamera',
                        nav_register_face: 'Yuzni ro\'yxatga olish',
                        nav_reports: 'Hisobotlar',
                        nav_users: 'Foydalanuvchilar',
                        nav_groups: 'Guruhlar',
                    },
                    en: {
                        login_title: 'Sign In',
                        login_subtitle: 'Smart Face ID Attendance',
                        email: 'Email address',
                        password: 'Password',
                        login_btn: 'Login to system',
                        nav_dashboard: 'Dashboard',
                        nav_kiosk: 'Live Kiosk',
                        nav_register_face: 'Face Registration',
                        nav_reports: 'Reports',
                        nav_users: 'Users',
                        nav_groups: 'Groups',
                    },
                    ru: {
                        login_title: 'Вход',
                        login_subtitle: 'Smart Face ID Посещаемость',
                        email: 'Email адрес',
                        password: 'Пароль',
                        login_btn: 'Войти в систему',
                        nav_dashboard: 'Панель',
                        nav_kiosk: 'Живая камера',
                        nav_register_face: 'Регистрация лица',
                        nav_reports: 'Отчеты',
                        nav_users: 'Пользователи',
                        nav_groups: 'Группы',
                    }
                },

                t(key) {
                    return this.translations[this.lang][key] || key;
                },

                init() {
                    // Set default dates
                    const today = new Date().toISOString().split('T')[0];
                    const firstDayOfMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 2).toISOString().split('T')[0];
                    this.reportForm.startDate = firstDayOfMonth;
                    this.reportForm.endDate = today;
                    
                    if (this.token) {
                        this.bootstrapApp();
                    } else {
                        this.booted = true;
                    }
                },

                async bootstrapApp() {
                    this.booted = false;
                    try {
                        const tasks = [];

                        if (this.user.role === 'admin' || this.user.role === 'teacher') {
                            tasks.push(this.loadStats(), this.loadDailyAttendance());
                        }

                        if (this.user.role === 'admin' || this.user.role === 'teacher') {
                            tasks.push(this.loadUsers());
                        }

                        if (this.user.role === 'admin') {
                            tasks.push(this.loadGroups());
                        }

                        if (this.user.role === 'student') {
                            tasks.push(this.loadStudentAttendance());
                        }

                        if (tasks.length > 0) {
                            await Promise.all(tasks);
                        }
                    } catch (e) {
                        console.error("App bootstrap error:", e);
                        this.logout();
                    }
                    this.booted = true;
                },

                async apiRequest(path, method = 'GET', body = null, isDownload = false) {
                    const headers = {
                        'Accept': 'application/json',
                    };
                    
                    if (!(body instanceof FormData)) {
                        headers['Content-Type'] = 'application/json';
                    }

                    if (this.token) {
                        headers['Authorization'] = `Bearer ${this.token}`;
                    }

                    const options = { method, headers };
                    if (body) {
                        options.body = body instanceof FormData ? body : JSON.stringify(body);
                    }

                    const response = await fetch(`/api${path}`, options);
                    
                    if (response.status === 401) {
                        this.logout();
                        throw new Error("Muddati o'tgan token.");
                    }

                    if (isDownload) {
                        return response.blob();
                    }

                    const json = await response.json();
                    if (!response.ok) {
                        throw new Error(json.message || 'API request failed');
                    }
                    return json;
                },

                async login() {
                    this.error = null;
                    try {
                        const res = await this.apiRequest('/auth/login', 'POST', this.loginForm);
                        if (res.success) {
                            this.token = res.token;
                            this.user = res.user;
                            localStorage.setItem('token', res.token);
                            localStorage.setItem('user', JSON.stringify(res.user));
                            await this.bootstrapApp();
                        }
                    } catch (err) {
                        this.error = err.message;
                    }
                },

                logout() {
                    localStorage.removeItem('token');
                    localStorage.removeItem('user');
                    this.token = null;
                    this.user = {};
                    this.stopKioskStream();
                    this.stopRegStream();
                    this.booted = true;
                },

                async loadStats() {
                    const res = await this.apiRequest('/dashboard/stats');
                    if (res.success) {
                        this.stats = res.data;
                    }
                },

                async loadDailyAttendance() {
                    const res = await this.apiRequest('/attendance');
                    if (res.success) {
                        this.dailyAttendance = res.data;
                    }
                },

                async loadUsers() {
                    const res = await this.apiRequest('/users');
                    if (res.success) {
                        this.listUsers = res.data;
                    }
                },

                async loadStudentAttendance() {
                    const res = await this.apiRequest('/student/attendance');
                    if (res.success) {
                        this.dailyAttendance = res.data.map(item => ({
                            user_name: this.user.name,
                            group_name: this.user.student?.group?.name || 'N/A',
                            check_in: item.check_in,
                            status: item.status,
                            date: item.date,
                        }));
                    }
                },

                async loadGroups() {
                    const res = await this.apiRequest('/admin/groups');
                    if (res.success) {
                        this.listGroups = res.data;
                    }
                },

                async loadReports() {
                    const { startDate, endDate } = this.reportForm;
                    const res = await this.apiRequest(`/reports?start_date=${startDate}&end_date=${endDate}`);
                    if (res.success) {
                        this.reportData = res.data;
                    }
                },

                async exportReport() {
                    const { startDate, endDate } = this.reportForm;
                    const blob = await this.apiRequest(`/reports/export?start_date=${startDate}&end_date=${endDate}`, 'GET', null, true);
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `davomat_hisoboti_${startDate}_to_${endDate}.csv`;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                },

                // Kiosk operations
                async startKioskStream() {
                    this.stopKioskStream();
                    try {
                        const devices = await navigator.mediaDevices.enumerateDevices();
                        this.kioskStream = await navigator.mediaDevices.getUserMedia({
                            video: { width: 640, height: 480, facingMode: 'user' }
                        });
                        this.$refs.kioskVideo.srcObject = this.kioskStream;
                        
                        // Start recognition interval every 2.5 seconds
                        this.kioskInterval = setInterval(() => this.captureKioskFrame(), 2500);
                    } catch (e) {
                        alert("Kamerani yoqishda xatolik: " + e.message);
                    }
                },

                stopKioskStream() {
                    if (this.kioskInterval) {
                        clearInterval(this.kioskInterval);
                        this.kioskInterval = null;
                    }
                    if (this.kioskStream) {
                        this.kioskStream.getTracks().forEach(t => t.stop());
                        this.kioskStream = null;
                    }
                },

                async captureKioskFrame() {
                    const video = this.$refs.kioskVideo;
                    if (!video || video.paused || video.ended) return;

                    const canvas = document.createElement('canvas');
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    const ctx = canvas.getContext('2d');
                    // Mirror image matching the video element visually
                    ctx.translate(canvas.width, 0);
                    ctx.scale(-1, 1);
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                    
                    const base64Image = canvas.toDataURL('image/jpeg', 0.85);

                    try {
                        const res = await this.apiRequest('/attendance/face-recognize', 'POST', { image: base64Image });
                        this.kioskResult = {
                            success: res.success,
                            message: res.success ? `Xush kelibsiz, ${res.user.name}!` : res.message,
                            details: res.success ? `${res.action === 'check_in' ? 'KIRISH':'CHIQISH'} qayd etildi. Status: ${res.status}` : ''
                        };

                        if (res.success) {
                            this.kioskLog.unshift({
                                name: res.user.name,
                                action: res.action === 'check_in' ? 'KIRDI' : 'CHIQDI',
                                time: res.time,
                                success: true
                            });
                            // Reload stats
                            await this.loadStats();
                            await this.loadDailyAttendance();
                        } else {
                            this.kioskLog.unshift({
                                name: 'Noma\'lum',
                                action: 'XATO',
                                time: new Date().toLocaleTimeString(),
                                success: false
                            });
                        }
                    } catch (e) {
                        this.kioskResult = { success: false, message: e.message, details: 'Tarmoq yoki tahlil xatosi.' };
                    }
                },

                // Face registration operations
                async startRegStream() {
                    this.stopRegStream();
                    try {
                        this.regStream = await navigator.mediaDevices.getUserMedia({
                            video: { width: 640, height: 480 }
                        });
                        this.$refs.regVideo.srcObject = this.regStream;
                    } catch (e) {
                        alert("Kamerani yoqishda xatolik: " + e.message);
                    }
                },

                stopRegStream() {
                    if (this.regStream) {
                        this.regStream.getTracks().forEach(t => t.stop());
                        this.regStream = null;
                    }
                },

                async captureRegistration() {
                    if (!this.faceRegForm.userId) return;
                    
                    this.faceRegForm.capturing = true;
                    this.faceRegForm.capturedCount = 0;
                    this.faceRegForm.images = [];
                    
                    const video = this.$refs.regVideo;
                    const captureInterval = setInterval(() => {
                        if (this.faceRegForm.capturedCount >= 20) {
                            clearInterval(captureInterval);
                            this.submitRegistration();
                            return;
                        }

                        // Play flash animation
                        this.flash = true;
                        setTimeout(() => this.flash = false, 150);

                        const canvas = document.createElement('canvas');
                        canvas.width = 320; // lower size for faster transmission
                        canvas.height = 240;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                        
                        const base64Image = canvas.toDataURL('image/jpeg', 0.85);
                        this.faceRegForm.images.push(base64Image);
                        this.faceRegForm.capturedCount++;
                    }, 250); // Take a picture every 250ms
                },

                async submitRegistration() {
                    this.regStatus = "AI modeliga saqlanmoqda (bu bir necha soniya olishi mumkin)...";
                    try {
                        const res = await this.apiRequest('/face/register', 'POST', {
                            user_id: this.faceRegForm.userId,
                            images: this.faceRegForm.images
                        });
                        
                        alert(res.message);
                        this.faceRegForm.capturing = false;
                        this.faceRegForm.capturedCount = 0;
                        this.faceRegForm.images = [];
                        this.regStatus = null;
                        this.stopRegStream();
                        await this.bootstrapApp();
                    } catch (e) {
                        alert("Ro'yxatdan o'tkazishda xatolik: " + e.message);
                        this.faceRegForm.capturing = false;
                        this.regStatus = null;
                    }
                },

                // User CRUD Helpers
                openCreateUserModal() {
                    this.userModal.show = true;
                    this.userModal.isEdit = false;
                    this.userModal.form = { id: '', name: '', email: '', password: '', role: 'student', group_id: '', student_number: '' };
                },

                editUser(user) {
                    this.userModal.show = true;
                    this.userModal.isEdit = true;
                    this.userModal.form = {
                        id: user.id,
                        name: user.name,
                        email: user.email,
                        password: '',
                        role: user.role,
                        group_id: user.student ? user.student.group_id : '',
                        student_number: user.student ? user.student.student_number : ''
                    };
                },

                async saveUser() {
                    const form = this.userModal.form;
                    const path = this.userModal.isEdit ? `/admin/users/${form.id}` : '/admin/users';
                    const method = this.userModal.isEdit ? 'PUT' : 'POST';

                    try {
                        const res = await this.apiRequest(path, method, form);
                        alert(res.message);
                        this.userModal.show = false;
                        await this.loadUsers();
                    } catch (e) {
                        alert("Foydalanuvchini saqlashda xatolik: " + e.message);
                    }
                },

                async deleteUser(id) {
                    if (!confirm("Foydalanuvchini o'chirmoqchimisiz? Ushbu amal ortga qaytarilmaydi!")) return;
                    try {
                        const res = await this.apiRequest(`/admin/users/${id}`, 'DELETE');
                        alert(res.message);
                        await this.loadUsers();
                    } catch (e) {
                        alert("Foydalanuvchini o'chirishda xatolik: " + e.message);
                    }
                },

                // Group CRUD Helpers
                openCreateGroupModal() {
                    this.groupModal.show = true;
                    this.groupModal.isEdit = false;
                    this.groupModal.form = { id: '', name: '', description: '' };
                },

                editGroup(group) {
                    this.groupModal.show = true;
                    this.groupModal.isEdit = true;
                    this.groupModal.form = {
                        id: group.id,
                        name: group.name,
                        description: group.description
                    };
                },

                async saveGroup() {
                    const form = this.groupModal.form;
                    const path = this.groupModal.isEdit ? `/admin/groups/${form.id}` : '/admin/groups';
                    const method = this.groupModal.isEdit ? 'PUT' : 'POST';

                    try {
                        const res = await this.apiRequest(path, method, form);
                        alert(res.message);
                        this.groupModal.show = false;
                        await this.loadGroups();
                        await this.loadUsers();
                    } catch (e) {
                        alert("Guruhni saqlashda xatolik: " + e.message);
                    }
                },

                async deleteGroup(id) {
                    if (!confirm("Guruhni o'chirmoqchimisiz?")) return;
                    try {
                        const res = await this.apiRequest(`/admin/groups/${id}`, 'DELETE');
                        alert(res.message);
                        await this.loadGroups();
                        await this.loadUsers();
                    } catch (e) {
                        alert("Guruhni o'chirishda xatolik: " + e.message);
                    }
                }
            }
        }
    </script>
</body>
</html>
