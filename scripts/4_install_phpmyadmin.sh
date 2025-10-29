#!/bin/bash

# Descargar la última versión de phpMyAdmin
echo "Descargando phpMyAdmin..."
cd /tmp
wget https://www.phpmyadmin.net/downloads/phpMyAdmin-latest-all-languages.tar.gz
tar xvf phpMyAdmin-latest-all-languages.tar.gz

# Mover a la carpeta de Apache
sudo mv phpMyAdmin-*-all-languages /usr/share/phpmyadmin

# Crear directorio para almacenar temporales
sudo mkdir -p /var/lib/phpmyadmin/tmp
sudo chown -R www-data:www-data /var/lib/phpmyadmin

# Crear configuración de Apache para phpMyAdmin
echo "Configurando Apache para phpMyAdmin..."
sudo tee /etc/apache2/conf-available/phpmyadmin.conf << EOF
Alias /phpmyadmin /usr/share/phpmyadmin
<Directory /usr/share/phpmyadmin>
    Options SymLinksIfOwnerMatch
    DirectoryIndex index.php
    Require all granted
</Directory>
EOF

# Habilitar configuración
sudo a2enconf phpmyadmin
sudo systemctl reload apache2

echo "phpMyAdmin instalado y configurado correctamente."
echo "Accede a http://tu-servidor/phpmyadmin"