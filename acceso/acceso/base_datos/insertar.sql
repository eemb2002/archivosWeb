INSERT INTO perfiles (nombre_perfil) VALUES ('Administrador'), ('Usuario');

INSERT INTO usuarios (username, password, perfil_id) 
VALUES 
('admin', SHA2('admin123', 256), 1),
('usuario1', SHA2('usuario123', 256), 2);