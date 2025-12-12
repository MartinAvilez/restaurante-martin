CREATE DATABASE restaurante;
USE restaurante;

CREATE TABLE categorias_menu (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255),
    orden_visualizacion INT,
    icono_url VARCHAR(255),
    activa BOOLEAN DEFAULT TRUE
);


CREATE TABLE productos_menu (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT,
    nombre_platillo VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    tiempo_preparacion_minutos INT,
    calorias INT,
    ingredientes_principales TEXT,
    alergenos VARCHAR(255),
    vegetariano BOOLEAN,
    vegano BOOLEAN,
    picante ENUM('No','Poco','Medio','Muy'),
    imagen_url VARCHAR(255),
    disponible BOOLEAN DEFAULT TRUE,
    destacado BOOLEAN DEFAULT FALSE,
    fecha_registro DATE,
    FOREIGN KEY (id_categoria) REFERENCES categorias_menu(id_categoria)
);

CREATE TABLE mesas (
    id_mesa INT AUTO_INCREMENT PRIMARY KEY,
    numero_mesa VARCHAR(10) UNIQUE NOT NULL,
    capacidad_personas INT NOT NULL,
    ubicacion ENUM('Interior','Terraza','Privado','Barra'),
    estado ENUM('Disponible','Ocupada','Reservada','Mantenimiento') DEFAULT 'Disponible',
    observaciones TEXT
);


CREATE TABLE reservas (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(200) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    numero_personas INT NOT NULL,
    fecha_reserva DATE NOT NULL,
    hora_reserva TIME NOT NULL,
    id_mesa INT,
    ocasion_especial VARCHAR(100),
    solicitudes_especiales TEXT,
    status ENUM('Pendiente','Confirmada','Sentada','Completada','Cancelada') DEFAULT 'Pendiente',
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mesa) REFERENCES mesas(id_mesa)
);


CREATE TABLE empleados (
    id_empleado INT AUTO_INCREMENT PRIMARY KEY,
    numero_empleado VARCHAR(20) UNIQUE,
    nombre_completo VARCHAR(200) NOT NULL,
    puesto ENUM('Mesero','Cocinero','Cajero','Hostess','Gerente','Ayudante cocina'),
    telefono VARCHAR(20),
    email VARCHAR(100),
    fecha_contratacion DATE,
    salario_base DECIMAL(10,2),
    turno ENUM('Matutino','Vespertino','Nocturno','Mixto'),
    status ENUM('Activo','Vacaciones','Baja') DEFAULT 'Activo',
    foto_perfil VARCHAR(255)
);

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_mesa INT,
    tipo_servicio ENUM('Mesa','Para llevar','Domicilio') NOT NULL,
    nombre_cliente VARCHAR(200),
    telefono_cliente VARCHAR(20),
    direccion_entrega VARCHAR(255),
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(10,2),
    propina DECIMAL(10,2) DEFAULT 0.00,
    total DECIMAL(10,2),
    metodo_pago ENUM('Efectivo','Tarjeta','Transferencia'),
    status_pedido ENUM('Tomado','En preparación','Listo','Entregado','Cancelado') DEFAULT 'Tomado',
    id_mesero INT,
    observaciones TEXT,
    FOREIGN KEY (id_mesa) REFERENCES mesas(id_mesa),
    FOREIGN KEY (id_mesero) REFERENCES empleados(id_empleado)
);

CREATE TABLE detalle_pedidos (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_producto INT,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2),
    modificaciones TEXT,
    subtotal DECIMAL(10,2),
    status_platillo ENUM('Pendiente','En cocina','Listo','Servido') DEFAULT 'Pendiente',
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_producto) REFERENCES productos_menu(id_producto)
);


CREATE TABLE ingredientes (
    id_ingrediente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_ingrediente VARCHAR(150) NOT NULL,
    unidad_medida VARCHAR(20),
    stock_actual DECIMAL(10,2),
    stock_minimo DECIMAL(10,2),
    costo_unitario DECIMAL(10,2),
    proveedor VARCHAR(150),
    fecha_ultima_compra DATE
);

CREATE TABLE recetas (
    id_receta INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT,
    id_ingrediente INT,
    cantidad_necesaria DECIMAL(10,2),
    FOREIGN KEY (id_producto) REFERENCES productos_menu(id_producto),
    FOREIGN KEY (id_ingrediente) REFERENCES ingredientes(id_ingrediente)
);
