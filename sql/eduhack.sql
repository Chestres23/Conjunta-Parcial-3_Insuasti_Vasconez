-- =========================================
-- EduHack - Esquema MySQL limpio
-- =========================================

-- Opcional: crea la BD si no existe
CREATE DATABASE IF NOT EXISTS eduhack
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE eduhack;

-- Evita errores por dependencias al dropear
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS equipo_reto;
DROP TABLE IF EXISTS equipo_participante;
DROP TABLE IF EXISTS equipos;
DROP TABLE IF EXISTS retos;
DROP TABLE IF EXISTS participantes;
DROP TABLE IF EXISTS hackathons;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================
-- Tabla: hackathons
-- =========================================
CREATE TABLE hackathons (
  id            VARCHAR(50)  NOT NULL,
  nombre        VARCHAR(150) NOT NULL,
  fecha_inicio  DATE         NOT NULL,
  fecha_fin     DATE         NOT NULL,
  lugar         VARCHAR(150) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =========================================
-- Tabla: participantes
-- =========================================
CREATE TABLE participantes (
  id                         VARCHAR(50)  NOT NULL,
  tipo                       ENUM('estudiante','mentorTecnico') NOT NULL,
  nombre                     VARCHAR(100) NOT NULL,
  email                      VARCHAR(100) NOT NULL,
  nivelHabilidad             VARCHAR(50)  NOT NULL,
  -- Específicos de estudiante
  grado                      VARCHAR(20)  NULL,
  institucion                VARCHAR(100) NULL,
  tiempoDisponibleSemanal    INT UNSIGNED NULL,
  -- Específicos de mentor
  especialidad               VARCHAR(100) NULL,
  experiencia                INT UNSIGNED NULL,
  disponibilidadHoraria      VARCHAR(100) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_part_email (email),
  KEY idx_part_tipo (tipo)
) ENGINE=InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =========================================
-- Tabla: retos
-- =========================================
CREATE TABLE retos (
  id                   VARCHAR(50)  NOT NULL,
  tipo                 ENUM('retoReal','retoExperimental') NOT NULL,
  titulo               VARCHAR(150) NOT NULL,
  descripcion          TEXT         NOT NULL,
  complejidad          ENUM('facil','media','dificil') NOT NULL,
  areasConocimiento    TEXT         NOT NULL,
  -- Campos extra según tipo
  entidadColaboradora  VARCHAR(100) NULL,
  enfoquePedagogico    VARCHAR(100) NULL,
  PRIMARY KEY (id),
  KEY idx_reto_tipo (tipo),
  KEY idx_reto_complejidad (complejidad)
) ENGINE=InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =========================================
-- Tabla: equipos
-- =========================================
CREATE TABLE equipos (
  id            VARCHAR(50)  NOT NULL,
  nombre        VARCHAR(100) NOT NULL,
  hackathon_id  VARCHAR(50)  NOT NULL,
  PRIMARY KEY (id),
  KEY idx_equipo_hack (hackathon_id),
  CONSTRAINT fk_equipo_hack FOREIGN KEY (hackathon_id)
    REFERENCES hackathons(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =========================================
-- Tabla puente: equipo_participante
-- =========================================
CREATE TABLE equipo_participante (
  equipo_id        VARCHAR(50) NOT NULL,
  participante_id  VARCHAR(50) NOT NULL,
  PRIMARY KEY (equipo_id, participante_id),
  KEY idx_ep_participante (participante_id),
  CONSTRAINT fk_ep_equipo FOREIGN KEY (equipo_id)
    REFERENCES equipos(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_ep_participante FOREIGN KEY (participante_id)
    REFERENCES participantes(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =========================================
-- Tabla puente: equipo_reto
-- =========================================
CREATE TABLE equipo_reto (
  equipo_id  VARCHAR(50) NOT NULL,
  reto_id    VARCHAR(50) NOT NULL,
  estado     ENUM('pendiente','en_progreso','completado') NOT NULL DEFAULT 'en_progreso',
  PRIMARY KEY (equipo_id, reto_id),
  KEY idx_er_reto (reto_id),
  CONSTRAINT fk_er_equipo FOREIGN KEY (equipo_id)
    REFERENCES equipos(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_er_reto FOREIGN KEY (reto_id)
    REFERENCES retos(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =========================================
-- Datos de prueba mínimos
-- =========================================
INSERT INTO hackathons (id, nombre, fecha_inicio, fecha_fin, lugar)
VALUES ('eduhack2025', 'EduHack Sostenibilidad 2025', '2025-04-15', '2025-04-16', 'Plataforma online + sedes presenciales');

-- Participante Estudiante
INSERT INTO participantes
(id, tipo, nombre, email, nivelHabilidad, grado, institucion, tiempoDisponibleSemanal)
VALUES
('estudiante_001', 'estudiante', 'Lucía Mendoza', 'lucia.mendoza@estudiante.edu', 'intermedio', '11', 'Colegio Innovación Futuro', 20);

-- Participante Mentor
INSERT INTO participantes
(id, tipo, nombre, email, nivelHabilidad, especialidad, experiencia, disponibilidadHoraria)
VALUES
('mentor_005', 'mentorTecnico', 'Dr. Carlos Rivas', 'carlos.rivas@mentor.edu', 'avanzado', 'Inteligencia Artificial', 8, 'viernes y sábados');

-- Reto Real
INSERT INTO retos
(id, tipo, titulo, descripcion, complejidad, areasConocimiento, entidadColaboradora)
VALUES
('reto_101', 'retoReal', 'App para monitoreo de basureros ilegales', 'Desarrollar una app móvil para reportar y geolocalizar basureros ilegales.', 'dificil', 'Geolocalización,Mobile,Medioambiente', 'GreenEarth ONG');

-- Reto Experimental
INSERT INTO retos
(id, tipo, titulo, descripcion, complejidad, areasConocimiento, enfoquePedagogico)
VALUES
('reto_102', 'retoExperimental', 'Simulador de ecosistemas con IA generativa', 'Usar IA para modelar cambios en ecosistemas ante el cambio climático.', 'media', 'IA generativa,Ecología,Simulación', 'ABP (Aprendizaje Basado en Proyectos)');

-- Equipo
INSERT INTO equipos (id, nombre, hackathon_id)
VALUES ('equipo_501', 'EcoHackers', 'eduhack2025');

-- Relación Equipo ↔ Participantes
INSERT INTO equipo_participante (equipo_id, participante_id)
VALUES ('equipo_501', 'estudiante_001'),
       ('equipo_501', 'mentor_005');

-- Relación Equipo ↔ Retos
INSERT INTO equipo_reto (equipo_id, reto_id, estado)
VALUES ('equipo_501', 'reto_101', 'en_progreso'),
       ('equipo_501', 'reto_102', 'en_progreso');
