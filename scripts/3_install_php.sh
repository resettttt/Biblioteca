#!/bin/bash

echo "Instalando PHP y extensiones necesarias..."
sudo apt install -y php libapache2-mod-php php-mysql php-mbstring php-xml php-curl

echo "Verificando la instalación de PHP..."
php -v

echo "Configurando PHP con Apache..."
sudo sed -i 's/index.html/index.php index.html/g' /etc/apache2/mods-enabled/dir.conf

echo "Reiniciando Apache..."
sudo systemctl restart apache2

echo "PHP instalado y configurado correctamente."