<!-- views/dashboard.php -->
<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ColeConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <?php require_once 'components/navbar.php'; ?>

    <div class="flex flex-grow pt-16">
        <?php require_once 'components/sidebar.php'; ?>
        
        <main class="flex-grow p-6 md:ml-64 transition-all duration-300 overflow-y-auto">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">Panel de Control</h1>
                    <p class="text-gray-500 mt-1">Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition-shadow">
                        <div>
                            <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Estudiantes Activos</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2">1,245</p>
                        </div>
                        <div class="p-4 bg-blue-50 rounded-full">
                            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition-shadow">
                        <div>
                            <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Asistencia Hoy</p>
                            <p class="text-3xl font-bold text-green-600 mt-2">95%</p>
                        </div>
                        <div class="p-4 bg-green-50 rounded-full">
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition-shadow">
                        <div>
                            <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Eventos Próximos</p>
                            <p class="text-3xl font-bold text-yellow-600 mt-2">3</p>
                        </div>
                        <div class="p-4 bg-yellow-50 rounded-full">
                            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Actividad Reciente</h2>
                    <p class="text-gray-500 text-sm">Tu espacio principal está configurado. Las notificaciones y tareas pendientes aparecerán aquí.</p>
                </div>
            </div>
        </main>
    </div>

    <?php require_once 'components/footer.php'; ?>

</body>
</html>
