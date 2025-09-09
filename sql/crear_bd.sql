CREATE DATABASE libreria;
USE libreria;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  contrasena VARCHAR(255),
  direccion VARCHAR(255),
  telefono VARCHAR(20)
);

CREATE TABLE libros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200),
  autor VARCHAR(100),
  precio DECIMAL(10,2),
  cantidad INT
);

CREATE TABLE carrito (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT,
  id_libro INT,
  cantidad INT,
  monto_total DECIMAL(10,2),
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  FOREIGN KEY (id_libro) REFERENCES libros(id)
);

INSERT INTO usuarios (nombre, email, contrasena, direccion, telefono) VALUES
('Juan Pérez', 'juan.perez@gmail.com', '$2y$10$eyJsfQTcKu51E.L5WSzgIegGD4MGANUp7DqaLNJfKtArX.MKLWD1a', 'Calle Falsa 123', '912345678'),
('María López', 'maria.lopez@yahoo.com', '$2y$10$S6MX78fHtSjKfN.YQaxs4OV2nACxE6mbVGi9J/PuNiBEcduUpgoXe', 'Av. Libertad 456', '923456789')
('María López', 'maria.lopez@iacc.com', '$2y$10$A1CcTLlFL9I5K0aa7V9I6u4U31rBgnBRpnywmhdUPwKKF6aashPHa', 'Av. Libertad 456', '923456789')

INSERT INTO libros (titulo, autor, precio, cantidad) VALUES
('Cien Años de Soledad', 'Gabriel García Márquez', 12000, 10),
('El Principito', 'Antoine de Saint-Exupéry', 8000, 15),
('La Sombra del Viento', 'Carlos Ruiz Zafón', 15000, 8),
('Don Quijote de la Mancha', 'Miguel de Cervantes', 18000, 5),
('1984', 'George Orwell', 10000, 12),
('El Alquimista', 'Paulo Coelho', 9000, 20),
('Harry Potter y la Piedra Filosofal', 'J.K. Rowling', 20000, 7),
('El Hobbit', 'J.R.R. Tolkien', 17000, 6),
('Moby Dick', 'Herman Melville', 14000, 4),
('Orgullo y Prejuicio', 'Jane Austen', 11000, 10);

