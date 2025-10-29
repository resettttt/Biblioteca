#!/bin/bash

echo "Actualizando lista de paquetes..."
sudo apt update

echo "Instalando Apache2..."
sudo apt install -y apache2

echo "Habilitando módulos necesarios..."
sudo a2enmod rewrite

echo "Configurando permisos..."
sudo chown -R $USER:$USER /var/www/html

echo "Reiniciando Apache..."
sudo systemctl restart apache2

echo "Verificando estado de Apache..."
sudo systemctl status apache2

echo "Apache instalado y configurado correctamente."