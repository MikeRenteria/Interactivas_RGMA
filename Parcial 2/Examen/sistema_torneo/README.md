# Sistema de Gestión de Torneos con Roles
# Elaborado por Miguel Angel Renteria Gonzalez
# Aplicaciones web interactivas
# Semestre 2026-2027 I

Aplicación web desarrollada en Laravel para la gestión de torneos deportivos o de videojuegos y el control de inscripciones de jugadores con acceso basado en roles (Admin / Jugador).

# Requisitos del Sistema
- PHP >= 8.2 con extensión `pdo_sqlite` habilitada
- Composer
- Node.js & NPM

# Instrucciones de Instalación y Configuración Local

1. Clonar el repositorio
   ```bash
   git clone https://github.com/MikeRenteria/Interactivas_RGMA.git
   cd /parcial 2/Examen/sistema_torneo

2. Instalar dependencias de PHP y JavaScript con los siguientes comandos
    composer install
    npm install

3. Configurar el archivo de entorno
    crear el archivo .env asegurandose que en el apartado de la base de datos quede asi: DB_CONNECTION=sqlite

4. Ejecutar migraciones y sembrar la base de datos con el comando:
    php artisan migrate:fresh --seed

5. Por ultimo, Iniciar el servidor local y el compilador de assets con dos comandos, uno en una terminal diferente
    php artisan serve (termianl 1)
    php artisan serve (termianl 2)

# Cuentas demo para pruebas
# Cuenta Admin
    Correo:admin@torneos.com
    Contrseña:admin123

# Cuenta Usuario
    Correo:ejemplo@hotmail.com
    Contrseña:user1234
    Nota: cualquier registro que se haga de cualquier correo y contraseña sera un usuario normal

# Guía de Pruebas Paso a Paso
1. Consulta Pública como visitante:
-Entra a http://127.0.0.1:8000/ sin iniciar sesión.
-Observa la lista de torneos disponibles. Solo torneos abiertos, con fecha futura y cupo libre ordenados por fecha próxima.

2. Acciones como Jugador
-Inicia sesión o regístrate como Jugador.
-Entra al detalle de un torneo y presiona el botón Inscribirme.
-Intenta inscribirte de nuevo para verificar el aviso de duplicado.
-Dirígete a Mis Torneos para verificar tu lista y probar la opción de Cancelar Inscripción.

3. Acciones como Administrador
-Inicia sesión con la cuenta de Administrador.
-Accede a Gestionar Torneos.
-Crea un nuevo torneo validando reglas de campos obligatorios, fecha futura y cupo (2-100).
-Intenta reducir el cupo por debajo del número de inscritos actuales en un torneo activo para probar la validación de seguridad.
-Entra al detalle de un torneo con inscritos y presiona Dar de baja en un participante.