#!/bin/bash

# Colores para la salida
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m'

echo "Iniciando verificación de servicios..."

# Verificar Apache
echo -n "Verificando Apache... "
if systemctl is-active --quiet apache2; then
    echo -e "${GREEN}OK${NC}"
    apache2 -v
else
    echo -e "${RED}ERROR${NC}"
    echo "Apache no está ejecutándose"
fi

# Verificar MySQL
echo -n "Verificando MySQL... "
if systemctl is-active --quiet mysql; then
    echo -e "${GREEN}OK${NC}"
    mysql --version
else
    echo -e "${RED}ERROR${NC}"
    echo "MySQL no está ejecutándose"
fi

# Verificar PHP
echo -n "Verificando PHP... "
if command -v php &> /dev/null; then
    echo -e "${GREEN}OK${NC}"
    php -v
    
    echo "Verificando extensiones PHP requeridas:"
    required_extensions=("pdo" "pdo_mysql" "mbstring" "xml")
    
    for ext in "${required_extensions[@]}"; do
        echo -n "  - $ext... "
        if php -m | grep -q "^$ext$"; then
            echo -e "${GREEN}OK${NC}"
        else
            echo -e "${RED}NO INSTALADA${NC}"
        fi
    done
else
    echo -e "${RED}ERROR${NC}"
    echo "PHP no está instalado"
fi

# Verificar phpMyAdmin
echo -n "Verificando phpMyAdmin... "
if [ -d "/usr/share/phpmyadmin" ]; then
    echo -e "${GREEN}OK${NC}"
else
    echo -e "${RED}NO INSTALADO${NC}"
fi

# Verificar la aplicación
echo -n "Verificando configuración de la aplicación... "
APP_DIR="/var/www/html"
CONFIG_FILE="$APP_DIR/config/database.php"

if [ -f "$CONFIG_FILE" ]; then
    echo -e "${GREEN}OK${NC}"
    echo "Archivo de configuración encontrado"
else
    echo -e "${RED}ERROR${NC}"
    echo "No se encuentra el archivo de configuración"
fi

# Verificar permisos
echo "Verificando permisos de directorios..."
directories=("$APP_DIR/config" "$APP_DIR/models" "$APP_DIR/controllers" "$APP_DIR/views")

for dir in "${directories[@]}"; do
    echo -n "  - $dir... "
    if [ -d "$dir" ]; then
        permissions=$(stat -c "%a" "$dir")
        if [ "$permissions" = "755" ]; then
            echo -e "${GREEN}OK${NC} (permisos: $permissions)"
        else
            echo -e "${RED}ADVERTENCIA${NC} (permisos: $permissions, deberían ser 755)"
        fi
    else
        echo -e "${RED}NO EXISTE${NC}"
    fi
done

# Verificar conectividad con la base de datos
echo -n "Verificando conexión a la base de datos... "
if php -r "
    require '$CONFIG_FILE';
    try {
        new PDO(
            \"mysql:host=\${config['host']};dbname=\${config['dbname']}\",
            \$config['username'],
            \$config['password']
        );
        echo 'OK';
    } catch(PDOException \$e) {
        echo \$e->getMessage();
        exit(1);
    }
"; then
    echo -e "${GREEN}OK${NC}"
else
    echo -e "${RED}ERROR${NC}"
    echo "No se pudo conectar a la base de datos"
fi

echo "Verificación completada."