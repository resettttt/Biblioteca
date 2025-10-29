# Sistema de Gestión de Biblioteca

Sistema CRUD de gestión de biblioteca desarrollado con PHP siguiendo el patrón MVC. Incluye gestión de libros y autores, con scripts de instalación automatizada para un servidor LAMP.

## Estructura del Proyecto

```
├── scripts/
│   ├── 1_install_apache.sh    # Instalación y configuración de Apache
│   ├── 2_install_mysql.sh     # Instalación y configuración de MySQL
│   ├── 3_install_php.sh       # Instalación de PHP y extensiones
│   ├── 4_install_phpmyadmin.sh# Instalación manual de phpMyAdmin
│   ├── 5_create_database.sql  # Script de creación de base de datos
│   ├── test_app.sh           # Pruebas de la aplicación
│   └── verify_services.sh    # Verificación de servicios
└── www/
    ├── index.php             # Front Controller
    ├── .htaccess            # Configuración de Apache
    ├── config/
    │   └── database.php     # Configuración de base de datos
    ├── controllers/
    │   ├── Controller.php   # Controlador base
    │   ├── LibroController.php
    │   └── AutorController.php
    ├── models/
    │   ├── Model.php        # Modelo base
    │   ├── Libro.php
    │   └── Autor.php
    ├── views/
    │   ├── layouts/
    │   │   └── main.php     # Plantilla principal
    │   ├── libros/
    │   │   ├── index.php
    │   │   └── form.php
    │   └── autores/
    │       ├── index.php
    │       └── form.php
```

## Requisitos Previos

- Sistema operativo Linux (probado en Ubuntu/Debian)
- Acceso root o privilegios sudo
- Conexión a Internet para descargar paquetes

## Instalación

1. **Clonar el repositorio**
   ```bash
   git clone <url-del-repositorio>
   cd biblioteca
   ```

2. **Dar permisos de ejecución a los scripts**
   ```bash
   chmod +x scripts/*.sh
   ```

3. **Ejecutar scripts de instalación en orden**
   ```bash
   sudo ./scripts/1_install_apache.sh
   sudo ./scripts/2_install_mysql.sh
   sudo ./scripts/3_install_php.sh
   sudo ./scripts/4_install_phpmyadmin.sh
   ```

4. **Crear la base de datos**
   ```bash
   sudo mysql < scripts/5_create_database.sql
   ```

5. **Configurar el archivo de base de datos**
   ```bash
   cp www/config/database.php.example www/config/database.php
   # Editar www/config/database.php con las credenciales correctas
   ```

6. **Configurar permisos**
   ```bash
   sudo chown -R www-data:www-data /var/www/html
   sudo chmod -R 755 /var/www/html
   ```

## Verificación de la Instalación

1. **Verificar servicios**
   ```bash
   ./scripts/verify_services.sh
   ```

2. **Probar la aplicación**
   ```bash
   ./scripts/test_app.sh
   ```

## Uso de la Aplicación

1. Acceder a la aplicación:
   - Aplicación principal: http://localhost/
   - phpMyAdmin: http://localhost/phpmyadmin

2. Funcionalidades:
   - Gestión de Autores: Crear, leer, actualizar y eliminar autores
   - Gestión de Libros: Crear, leer, actualizar y eliminar libros
   - Asociación de libros con autores

## Solución de Problemas Comunes

### Problemas de Permisos
```bash
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R 755 /var/www/html
```

### Error de Conexión a MySQL
1. Verificar servicio MySQL:
   ```bash
   sudo systemctl status mysql
   ```
2. Reiniciar MySQL:
   ```bash
   sudo systemctl restart mysql
   ```

### Error 500 en Apache
1. Verificar logs:
   ```bash
   sudo tail -f /var/log/apache2/error.log
   ```
2. Reiniciar Apache:
   ```bash
   sudo systemctl restart apache2
   ```

### PDO no disponible
```bash
sudo apt-get install php8.1-mysql
sudo systemctl restart apache2
```

## Seguridad

1. Cambiar contraseñas por defecto:
   - MySQL root
   - Usuario de la aplicación
   - phpMyAdmin

2. Actualizar regularmente:
   ```bash
   sudo apt update
   sudo apt upgrade
   ```

3. Proteger directorios sensibles:
   ```bash
   sudo chmod 750 /var/www/html/config
   ```

## Mantenimiento

1. **Backup de la base de datos**
   ```bash
   mysqldump -u root -p biblioteca > backup_biblioteca.sql
   ```

2. **Restaurar backup**
   ```bash
   mysql -u root -p biblioteca < backup_biblioteca.sql
   ```

3. **Limpiar logs**
   ```bash
   sudo truncate -s 0 /var/log/apache2/error.log
   sudo truncate -s 0 /var/log/apache2/access.log
   ```

## Contribuir

1. Fork el repositorio
2. Crear rama feature (`git checkout -b feature/NuevaCaracteristica`)
3. Commit cambios (`git commit -am 'Agregar nueva característica'`)
4. Push a la rama (`git push origin feature/NuevaCaracteristica`)
5. Crear Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para más detalles.