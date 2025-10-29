#!/bin/bash

# Colores para la salida
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m'

# Rutas de prueba
TEST_ROUTES=(
    "/"
    "/index.php?controller=libro&action=index"
    "/index.php?controller=autor&action=index"
    "/index.php?controller=libro&action=create"
    "/index.php?controller=autor&action=create"
)

echo "Iniciando pruebas de la aplicación..."

# Obtener la URL base del servidor
SERVER_URL="http://localhost"

# Función para realizar la prueba HTTP
test_route() {
    local route=$1
    local url="${SERVER_URL}${route}"
    local response=$(curl -s -w "%{http_code}" "$url")
    local http_code=${response: -3}
    local body=${response:0:${#response}-3}
    
    echo -n "Probando $url... "
    if [ "$http_code" = "200" ]; then
        if echo "$body" | grep -q "<!DOCTYPE html>"; then
            echo -e "${GREEN}OK${NC}"
            # Verificar elementos específicos según la ruta
            case "$route" in
                "/index.php?controller=libro&action=index")
                    if echo "$body" | grep -q "Listado de Libros"; then
                        echo "  - Contenido de libros encontrado"
                    else
                        echo -e "  - ${RED}Contenido de libros no encontrado${NC}"
                    fi
                    ;;
                "/index.php?controller=autor&action=index")
                    if echo "$body" | grep -q "Listado de Autores"; then
                        echo "  - Contenido de autores encontrado"
                    else
                        echo -e "  - ${RED}Contenido de autores no encontrado${NC}"
                    fi
                    ;;
            esac
        else
            echo -e "${RED}ERROR - No se encontró el DOCTYPE HTML${NC}"
        fi
    else
        echo -e "${RED}ERROR - Código HTTP: $http_code${NC}"
    fi
}

# Probar cada ruta
for route in "${TEST_ROUTES[@]}"; do
    test_route "$route"
done

# Probar formularios
echo "Probando formularios..."

# Probar creación de autor
echo "Probando creación de autor..."
AUTOR_RESPONSE=$(curl -s -X POST \
    -d "nombre=Autor Test&pais=Pais Test" \
    "${SERVER_URL}/index.php?controller=autor&action=create")

if echo "$AUTOR_RESPONSE" | grep -q "error"; then
    echo -e "${RED}Error al crear autor${NC}"
else
    echo -e "${GREEN}Autor creado correctamente${NC}"
fi

# Probar creación de libro
echo "Probando creación de libro..."
LIBRO_RESPONSE=$(curl -s -X POST \
    -d "titulo=Libro Test&autor_id=1&isbn=1234567890&anio=2023" \
    "${SERVER_URL}/index.php?controller=libro&action=create")

if echo "$LIBRO_RESPONSE" | grep -q "error"; then
    echo -e "${RED}Error al crear libro${NC}"
else
    echo -e "${GREEN}Libro creado correctamente${NC}"
fi

echo "Pruebas de la aplicación completadas."