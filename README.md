SIRESE - Sistema de Registro y Seguridad Residencial
SIRESE es una plataforma integral de control de acceso diseñada para condominios y recintos privados. El sistema optimiza la vigilancia y administración mediante el uso de llaves digitales QR, monitoreo en tiempo real y gestión financiera integrada.

Características Principales
Control de Acceso Inteligente
Llaves Digitales QR: Generación de códigos permanentes para residentes (Titulares e Inquilinos) con prefijos INQ- y para familiares con prefijos FAM-.

Visitas Programadas: Sistema para que los residentes generen invitaciones QR con ventanas de tiempo específicas (validez desde/hasta).

Escáner en Tiempo Real: Módulo operativo para guardias con integración de cámara para lectura de QR y validación instantánea de folios.

Dashboard Operativo (Nivel Ingeniería)
Monitor de Actividad: Seguimiento en vivo de entradas y salidas de peatones y vehículos.

Lista Negra (Blacklist): Bloqueo automático de acceso para personas o vehículos restringidos por la administración con alertas visuales inmediatas.

Contadores Dinámicos: Visualización de personas y vehículos actualmente en sitio utilizando Alpine.js para actualizaciones sin recarga de página.

Gestión Administrativa
Gestión de Áreas Comunes: Calendario interactivo (FullCalendar) para reservaciones de espacios.

Módulo de Pagos: Control de cargos y estados de cuenta de los residentes.

Segregación por Roles: Diferenciación estricta de funciones para Super Admin, Administradores de Seguridad, Guardias e Inquilinos.

Stack Tecnológico
Backend: Laravel (PHP).

Frontend: Tailwind CSS, Alpine.js y Blade Components.

Base de Datos: PostgreSQL.

Integraciones: FullCalendar API (Reservaciones) y API de Códigos QR.

Estructura del Proyecto (Mejores Prácticas)
El proyecto implementa una arquitectura modular para facilitar el mantenimiento:

Modales Desacoplados: Uso de @include y x-teleport para separar la lógica de los formularios de la vista principal, mejorando el rendimiento y la legibilidad.

Helpers de Folios: Funciones personalizadas para generar identificadores únicos (ej. RES-AÑOMESDIA-RANDOM), garantizando la unicidad de los registros en la base de datos.

Usuarios Iniciales:
Rol,Usuario,Email,Acceso Principal
Super Admin,Carlos Eduardo,carlos.eduardo@ejemplo.com,Gestión total y Bitácora
Admin Seguridad,Admin Seguridad,admin.seguridad@ejemplo.com,Auditoría y Bloqueos
Guardia de Acceso,Guardia Acceso,guardia.acceso@ejemplo.com,Escáner QR y Registro
Inquilino,Inquilino,inquilino@ejemplo.com,Llave Digital y Reservas
Recepción,Recepcionista,recepcion@ejemplo.com,Registro de Visitas Externas

Autor
Carlos Eduardo Delgado Domínguez
Ingenierío en Desarrollo y Gestión de Software.