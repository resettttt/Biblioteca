-- Crear tablas
CREATE TABLE autores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    biografia TEXT,
    fecha_nacimiento DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE libros (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(200) NOT NULL,
    autor_id INT,
    anio_publicacion INT,
    genero VARCHAR(50),
    isbn VARCHAR(13),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES autores(id)
);

-- Insertar algunos datos de ejemplo
INSERT INTO autores (nombre, biografia, fecha_nacimiento) VALUES
('Gabriel García Márquez', 'Escritor colombiano, premio Nobel de Literatura', '1927-03-06'),
('Jorge Luis Borges', 'Escritor argentino, conocido por sus cuentos', '1899-08-24');

INSERT INTO libros (titulo, autor_id, anio_publicacion, genero, isbn) VALUES
('Cien años de soledad', 1, 1967, 'Realismo mágico', '9780307474728'),
('El Aleph', 2, 1949, 'Ficción', '9788499089515');