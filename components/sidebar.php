<!-- components/sidebar.php -->
<?php
$role = $_SESSION['user_role'] ?? null;
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<aside class="w-64 bg-white shadow-xl h-screen fixed pt-16 z-0 hidden md:block">
    <div class="p-4">
        <ul class="space-y-2 mt-4">
            <li>
                <a href="/dashboard" class="flex items-center p-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md transition-colors <?php echo ($uri == '/dashboard' ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600' : 'border-l-4 border-transparent'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <?php if ($role === 'parent'): ?>
            <li>
                <a href="/notas" class="flex items-center p-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md transition-colors <?php echo ($uri == '/notas' ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600' : 'border-l-4 border-transparent'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Notas</span>
                </a>
            </li>
            <li>
                <a href="/asistencia" class="flex items-center p-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md transition-colors <?php echo ($uri == '/asistencia' ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600' : 'border-l-4 border-transparent'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Asistencia</span>
                </a>
            </li>
            <li>
                <a href="/comportamiento" class="flex items-center p-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md transition-colors <?php echo ($uri == '/comportamiento' ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600' : 'border-l-4 border-transparent'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span>Comportamiento</span>
                </a>
            </li>
            <?php endif; ?>
            
            <?php if ($role === 'admin'): ?>
            <li class="pt-4 mt-4 border-t border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                Administración
            </li>
            <li>
                <a href="/usuarios" class="flex items-center p-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md transition-colors <?php echo ($uri == '/usuarios' ? 'bg-blue-50 text-blue-600 font-bold border-l-4 border-blue-600' : 'border-l-4 border-transparent'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span>Usuarios</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</aside>
