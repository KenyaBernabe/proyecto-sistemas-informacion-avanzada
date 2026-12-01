# AgroCampo

Tienda web de insumos agrícolas (semillas, fertilizantes, herramientas, agroquímicos y riego), desarrollada para la materia **Sistemas de Información Avanzada** de la Universidad Agraria del Ecuador.

- Primera etapa: Sistema de ventas con inventario, compras, kárdex y reportes para Power BI.
- Segunda etapa : Módulo de comercio electrónico con catálogo, carrito de compras, pago simulado y registro de pedidos.

> Los pagos son **SIMULADOS**. El sistema no procesa pagos bancarios reales. Usar solo datos ficticios.

## Integrantes
Paralelo 6SA · Grupo 4
- Bernabé Herrera Kenya Doménica
- Burgos Mosquera José Isidro
- Guamán Toasa Franklin Steven
- Naranjo Mite Michelle Roberta
- Parrales Sánchez Marcos Steeven

## Tecnologías
PHP 8, MySQL (MariaDB), Apache (XAMPP), HTML, CSS y JavaScript. Chart.js para los gráficos del panel.

## Cómo ejecutarlo
1. Instalar **XAMPP** y dar Start a **Apache** y **MySQL**.
2. Copiar la carpeta del proyecto dentro de `htdocs` con el nombre `agroventas`.
3. Abrir `http://localhost/phpmyadmin`, ir a la pestaña **Importar** y cargar el archivo `sql/agroventas.sql`.
4. Crear en la carpeta del proyecto un archivo `config.local.php` con la clave del panel:
   ```php
   <?php
   define('ADMIN_USER', 'admin');
   define('ADMIN_PASS', 'ElegirUnaClave');
   ```
   Si no se crea, el panel usa la clave `cambiar-clave`.
5. Abrir la tienda en `http://localhost/agroventas/` y el panel en `http://localhost/agroventas/admin/`.
6. Para usar "Exportar a Excel", activar `extension=zip` en el archivo `php.ini` de XAMPP y reiniciar Apache.

## Funciones
- Catálogo con fotos, categorías, buscador, precios y unidades disponibles.
- Carrito lateral: agregar, cambiar cantidad y eliminar, con validación de stock.
- Subtotal, IVA 15 % y total.
- Datos del comprador y pago simulado (tarjeta, transferencia o contra entrega).
- Comprobante del pedido.
- Panel de administración: dashboard, pedidos y pagos, ventas en tienda, compras, productos, clientes, kárdex, reportes y exportación a Excel.

## Datos de prueba para el pago simulado
| Caso              | Datos                                     | Resultado                                |
|-------------------|-------------------------------------------|------------------------------------------|
| Tarjeta aprobada  | 4111 1111 1111 1111, vence 12/30, CVV 123 | Pedido Pagado                            |
| Tarjeta rechazada | 4000 0000 0000 0002                       | Pago rechazado, no se registra el pedido |
| Transferencia     | Comprobante de 6 o más caracteres         | Pedido Pendiente hasta que el administrador lo confirme |
| Contra entrega    | Sin datos de pago | Pedido Pendiente |

## Controles aplicados
- Los precios se leen de la base de datos, nunca del navegador.
- El stock se valida al agregar, al cambiar la cantidad y de nuevo al pagar, dentro de una transacción.
- El pedido se guarda completo (pedido, detalle y descuento de stock) o no se guarda nada.
- Solo se guardan los últimos 4 dígitos de la tarjeta.
- Las transferencias y los pagos contra entrega quedan pendientes hasta que el administrador los confirma.
- El panel exige usuario y contraseña.

## Limitaciones
No hay pasarela de pago real, envío de correos, registro de despacho, reserva de stock en el carrito, cuentas de cliente ni publicación con HTTPS. Todos los datos son de prueba.
