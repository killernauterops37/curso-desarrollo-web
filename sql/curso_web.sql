CREATE TABLE proyectos (
    id_proyecto        INT IDENTITY(1,1) PRIMARY KEY,
    nombre_proyecto    NVARCHAR(150) NOT NULL,
    id_estado_proyecto INT NOT NULL,
    id_encargado       INT NOT NULL,
    fecha_inicio       DATE NOT NULL,
    fecha_termino      DATE,
    url_proyecto       NVARCHAR(255),
    id_empresa         INT NOT NULL,
    prioridad          NVARCHAR(20) NOT NULL,
    notas_proyecto     NVARCHAR(MAX),

    FOREIGN KEY (id_estado_proyecto) REFERENCES estado_proyecto(id_estado_proyecto),
    FOREIGN KEY (id_encargado)       REFERENCES encargados(id_encargado),
    FOREIGN KEY (id_empresa)         REFERENCES empresas(id_empresa)
);

INSERT INTO proyectos (nombre_proyecto, id_estado_proyecto, id_encargado, fecha_inicio, fecha_termino, url_proyecto, id_empresa, prioridad, notas_proyecto)
VALUES (N'Sitio web', 2, 1, '2026-10-01', NULL, N'https://andes.cl', 1, N'Alta', N'Rediseño completo'),
       (N'App movil', 1, 2, '2026-11-15', NULL, NULL, 2, N'Media', Null),
       (N'Intranet', 3, 3, '2026-08-01', '2026-10-30', NULL, 1, N'Alta', N'Proyecto finalizado'),
       (N'Tienda online', 1, 2, '2026-11-01', '2027-10-30', N'https://maconline.cl', 3, N'Baja', N'Pendiente'),
       (N'Sam computer', 3, 1, '2026-08-01', '2026-12-29', N'https://samuelcompuet.cl', 2, N'Alta', N'Rediseño completo');




SELECT * FROM proyectos;


SELECT p.nombre_proyecto, em.nombre_empresa
FROM proyectos AS p
INNER JOIN empresas AS em ON em.id_empresa = p.id_empresa;

SELECT p.id_proyecto , p.nombre_proyecto, e.estado_proyecto, en.nombre_encargado, em.nombre_empresa, p.prioridad 
FROM proyectos AS p
INNER JOIN estado_proyecto AS e ON e.id_estado_proyecto = p.id_estado_proyecto
INNER JOIN encargados AS en     ON en.id_encargado = p.id_encargado
INNER JOIN empresas AS em        ON em.id_empresa = p.id_empresa
WHERE p.prioridad = N'Alta' AND em.id_empresa = 1;


INSERT INTO proyectos (nombre_proyecto, id_estado_proyecto, id_encargado,
                       fecha_inicio, id_empresa, prioridad)
VALUES (N'Proyecto fantasma', 1, 1, '2026-11-24', 99, N'Baja');


SELECT * FROM proyectos;




