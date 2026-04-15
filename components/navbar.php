<!-- components/navbar.php -->
<nav class="bg-blue-600 text-white shadow-md fixed w-full z-10 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <span class="font-bold text-xl tracking-tight">ColeConnect</span>
            </div>
            <div class="flex items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="mr-4 text-sm font-medium">Hola, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="/logout" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition-colors">Salir</a>
                <?php else: ?>
                    <a href="/login" class="hover:text-blue-200 transition-colors">Iniciar sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
