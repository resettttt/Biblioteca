#!/bin/bash

echo "Instalando MySQL Server..."
sudo apt install -y mysql-server

echo "Iniciando MySQL..."
sudo systemctl start mysql
sudo systemctl enable mysql

# Configurar MySQL de forma segura
echo "Configurando MySQL de forma segura..."
sudo mysql_secure_installation

# Crear base de datos y usuario para la aplicación
echo "Creando base de datos y usuario..."
sudo mysql -e "
CREATE DATABASE IF NOT EXISTS biblioteca;
CREATE USER IF NOT EXISTS 'biblioteca_user'@'localhost' IDENTIFIED BY 'biblioteca123';
GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca_user'@'localhost';
FLUSH PRIVILEGES;
"

echo "MySQL instalado y configurado correctamente."