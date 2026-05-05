SET NAMES utf8mb4;

INSERT INTO roles (id, name, slug, description, created_at) VALUES
(1, 'Administrador de inventario', 'admin', 'Acceso total al sistema', '2026-04-09 12:00:00'),
(2, 'Operador de contrato', 'operator', 'Registra movimientos y solicita reposición', '2026-04-09 12:00:00');

INSERT INTO users (id, role_id, full_name, email, password_hash, is_active, created_at) VALUES
(1, 1, 'Administrador Académico', 'admin.demo@local.test', '$2y$12$CGRF8W8fmOnrStAM8m22rO8alBAKy2IRQP79B/QjLHXpJG85AQhvm', 1, '2026-04-09 12:00:00'),
(2, 2, 'Operador Académico', 'operador.demo@local.test', '$2y$12$DPswUjBXC2R3H4F.5aEN2epV9/Ps8OHrBhaied8m5LS6UNlsWbJqu', 1, '2026-04-09 12:00:00');

INSERT INTO companies (id, name, tax_id, contact_name, contact_email, phone, is_active, created_at) VALUES
(1, 'Compañía Minera Atacama', '76.111.111-1', 'Paula Rojas', 'paula@mineraatacama.cl', '+56 9 1111 1111', 1, '2026-04-09 12:00:00'),
(2, 'Servicios Portuarios del Norte', '76.222.222-2', 'Luis Vega', 'luis@portuariosnorte.cl', '+56 9 2222 2222', 1, '2026-04-09 12:00:00'),
(3, 'Constructora Cordillera SPA', '76.333.333-3', 'María Torres', 'maria@cordillera.cl', '+56 9 3333 3333', 1, '2026-04-09 12:00:00');

INSERT INTO contracts (id, company_id, name, code, priority, start_date, end_date, notes, is_active, created_at) VALUES
(1, 1, 'Contrato Planta Chancado', 'CT-CH-001', 'Alta', '2026-01-02', '2026-12-31', 'Operación crítica con reposición diaria', 1, '2026-04-09 12:00:00'),
(2, 2, 'Contrato Muelle de Carga', 'CT-MC-002', 'Media', '2026-02-01', '2026-12-31', 'Servicio portuario con alta rotación', 1, '2026-04-09 12:00:00'),
(3, 3, 'Contrato Obras Civiles', 'CT-OC-003', 'Baja', '2026-01-15', '2026-11-30', 'Frente de obra con consumo variable', 1, '2026-04-09 12:00:00');

INSERT INTO categories (id, name, description, is_active, created_at) VALUES
(1, 'Limpieza', 'Insumos de limpieza industrial', 1, '2026-04-09 12:00:00'),
(2, 'Seguridad', 'Elementos de protección personal', 1, '2026-04-09 12:00:00'),
(3, 'Ferretería', 'Materiales y herramientas menores', 1, '2026-04-09 12:00:00'),
(4, 'Oficina', 'Útiles y consumibles administrativos', 1, '2026-04-09 12:00:00'),
(5, 'Mantenimiento', 'Repuestos y consumibles de mantenimiento', 1, '2026-04-09 12:00:00');

INSERT INTO products (id, category_id, name, sku, unit, min_stock, description, is_active, created_at) VALUES
(1, 1, 'Detergente industrial', 'LIM-001', 'litro', 20, 'Detergente industrial para operación contractual', 1, '2026-04-09 12:00:00'),
(2, 1, 'Desengrasante concentrado', 'LIM-002', 'litro', 15, 'Desengrasante concentrado para operación contractual', 1, '2026-04-09 12:00:00'),
(3, 1, 'Cloro gel', 'LIM-003', 'litro', 12, 'Cloro gel para operación contractual', 1, '2026-04-09 12:00:00'),
(4, 1, 'Paños de microfibra', 'LIM-004', 'unidad', 50, 'Paños de microfibra para operación contractual', 1, '2026-04-09 12:00:00'),
(5, 1, 'Bolsas de basura 120L', 'LIM-005', 'rollo', 18, 'Bolsas de basura 120L para operación contractual', 1, '2026-04-09 12:00:00'),
(6, 1, 'Jabón líquido', 'LIM-006', 'litro', 10, 'Jabón líquido para operación contractual', 1, '2026-04-09 12:00:00'),
(7, 2, 'Guantes de nitrilo', 'SEG-001', 'caja', 25, 'Guantes de nitrilo para operación contractual', 1, '2026-04-09 12:00:00'),
(8, 2, 'Mascarilla KN95', 'SEG-002', 'unidad', 80, 'Mascarilla KN95 para operación contractual', 1, '2026-04-09 12:00:00'),
(9, 2, 'Lentes de seguridad', 'SEG-003', 'unidad', 18, 'Lentes de seguridad para operación contractual', 1, '2026-04-09 12:00:00'),
(10, 2, 'Chaleco reflectante', 'SEG-004', 'unidad', 12, 'Chaleco reflectante para operación contractual', 1, '2026-04-09 12:00:00'),
(11, 2, 'Casco blanco', 'SEG-005', 'unidad', 10, 'Casco blanco para operación contractual', 1, '2026-04-09 12:00:00'),
(12, 2, 'Protector auditivo', 'SEG-006', 'unidad', 20, 'Protector auditivo para operación contractual', 1, '2026-04-09 12:00:00'),
(13, 3, 'Disco de corte 7 pulgadas', 'FER-001', 'unidad', 15, 'Disco de corte 7 pulgadas para operación contractual', 1, '2026-04-09 12:00:00'),
(14, 3, 'Broca SDS 10mm', 'FER-002', 'unidad', 8, 'Broca SDS 10mm para operación contractual', 1, '2026-04-09 12:00:00'),
(15, 3, 'Cinta aislante', 'FER-003', 'unidad', 25, 'Cinta aislante para operación contractual', 1, '2026-04-09 12:00:00'),
(16, 3, 'Silicona industrial', 'FER-004', 'cartucho', 12, 'Silicona industrial para operación contractual', 1, '2026-04-09 12:00:00'),
(17, 3, 'Pernos galvanizados', 'FER-005', 'caja', 14, 'Pernos galvanizados para operación contractual', 1, '2026-04-09 12:00:00'),
(18, 3, 'Tuercas hexagonales', 'FER-006', 'caja', 14, 'Tuercas hexagonales para operación contractual', 1, '2026-04-09 12:00:00'),
(19, 4, 'Resma carta', 'OFI-001', 'resma', 12, 'Resma carta para operación contractual', 1, '2026-04-09 12:00:00'),
(20, 4, 'Tóner impresora HP', 'OFI-002', 'unidad', 4, 'Tóner impresora HP para operación contractual', 1, '2026-04-09 12:00:00'),
(21, 4, 'Archivador oficio', 'OFI-003', 'unidad', 10, 'Archivador oficio para operación contractual', 1, '2026-04-09 12:00:00'),
(22, 4, 'Marcador permanente', 'OFI-004', 'unidad', 20, 'Marcador permanente para operación contractual', 1, '2026-04-09 12:00:00'),
(23, 4, 'Etiquetas adhesivas', 'OFI-005', 'caja', 6, 'Etiquetas adhesivas para operación contractual', 1, '2026-04-09 12:00:00'),
(24, 4, 'Cinta de embalaje', 'OFI-006', 'unidad', 15, 'Cinta de embalaje para operación contractual', 1, '2026-04-09 12:00:00'),
(25, 5, 'Aceite hidráulico', 'MAN-001', 'litro', 18, 'Aceite hidráulico para operación contractual', 1, '2026-04-09 12:00:00'),
(26, 5, 'Grasa multipropósito', 'MAN-002', 'cartucho', 16, 'Grasa multipropósito para operación contractual', 1, '2026-04-09 12:00:00'),
(27, 5, 'Filtro de aire', 'MAN-003', 'unidad', 6, 'Filtro de aire para operación contractual', 1, '2026-04-09 12:00:00'),
(28, 5, 'Correa en V', 'MAN-004', 'unidad', 8, 'Correa en V para operación contractual', 1, '2026-04-09 12:00:00'),
(29, 5, 'Ampolleta LED industrial', 'MAN-005', 'unidad', 20, 'Ampolleta LED industrial para operación contractual', 1, '2026-04-09 12:00:00'),
(30, 5, 'Spray anticorrosivo', 'MAN-006', 'unidad', 10, 'Spray anticorrosivo para operación contractual', 1, '2026-04-09 12:00:00');

INSERT INTO suppliers (id, name, tax_id, contact_name, contact_email, phone, is_active, created_at) VALUES
(1, 'Proveedora Atacama SpA', '77.101.101-1', 'Camila Muñoz', 'camila@proveatacama.cl', '+56 9 4444 1111', 1, '2026-04-09 12:00:00'),
(2, 'Industrial Norte Ltda.', '77.202.202-2', 'Javier Soto', 'javier@industrialnorte.cl', '+56 9 4444 2222', 1, '2026-04-09 12:00:00'),
(3, 'SegurLab Chile', '77.303.303-3', 'Daniela Pérez', 'daniela@segurlab.cl', '+56 9 4444 3333', 1, '2026-04-09 12:00:00'),
(4, 'Distribuciones Mineras SPA', '77.404.404-4', 'Felipe Núñez', 'felipe@dismineras.cl', '+56 9 4444 4444', 1, '2026-04-09 12:00:00'),
(5, 'Suministros del Valle', '77.505.505-5', 'Natalia Díaz', 'natalia@valle.cl', '+56 9 4444 5555', 1, '2026-04-09 12:00:00'),
(6, 'Mantenimiento Integral Norte', '77.606.606-6', 'Rodrigo Herrera', 'rodrigo@minorte.cl', '+56 9 4444 6666', 1, '2026-04-09 12:00:00');

INSERT INTO lots (id, product_id, supplier_id, lot_code, expiry_date, unit_cost, notes, is_active, created_at) VALUES
(1, 1, 1, 'LOT-2026-001', '2026-02-23', 2030, 'Lote inicial para Detergente industrial', 1, '2026-04-09 12:00:00'),
(2, 2, 2, 'LOT-2026-002', '2026-03-04', 2260, 'Lote inicial para Desengrasante concentrado', 1, '2026-04-09 12:00:00'),
(3, 3, 3, 'LOT-2026-003', '2026-03-13', 2490, 'Lote inicial para Cloro gel', 1, '2026-04-09 12:00:00'),
(4, 4, 4, 'LOT-2026-004', '2026-03-22', 2720, 'Lote inicial para Paños de microfibra', 1, '2026-04-09 12:00:00'),
(5, 5, 5, 'LOT-2026-005', '2026-03-31', 2950, 'Lote inicial para Bolsas de basura 120L', 1, '2026-04-09 12:00:00'),
(6, 6, 6, 'LOT-2026-006', '2026-04-09', 3180, 'Lote inicial para Jabón líquido', 1, '2026-04-09 12:00:00'),
(7, 7, 1, 'LOT-2026-007', '2026-04-18', 3410, 'Lote inicial para Guantes de nitrilo', 1, '2026-04-09 12:00:00'),
(8, 8, 2, 'LOT-2026-008', '2026-04-27', 3640, 'Lote inicial para Mascarilla KN95', 1, '2026-04-09 12:00:00'),
(9, 9, 3, 'LOT-2026-009', '2026-05-06', 3870, 'Lote inicial para Lentes de seguridad', 1, '2026-04-09 12:00:00'),
(10, 10, 4, 'LOT-2026-010', '2026-05-15', 4100, 'Lote inicial para Chaleco reflectante', 1, '2026-04-09 12:00:00'),
(11, 11, 5, 'LOT-2026-011', '2026-05-24', 4330, 'Lote inicial para Casco blanco', 1, '2026-04-09 12:00:00'),
(12, 12, 6, 'LOT-2026-012', '2026-06-02', 4560, 'Lote inicial para Protector auditivo', 1, '2026-04-09 12:00:00'),
(13, 13, 1, 'LOT-2026-013', '2026-06-11', 4790, 'Lote inicial para Disco de corte 7 pulgadas', 1, '2026-04-09 12:00:00'),
(14, 14, 2, 'LOT-2026-014', '2026-06-20', 5020, 'Lote inicial para Broca SDS 10mm', 1, '2026-04-09 12:00:00'),
(15, 15, 3, 'LOT-2026-015', '2026-06-29', 5250, 'Lote inicial para Cinta aislante', 1, '2026-04-09 12:00:00'),
(16, 16, 4, 'LOT-2026-016', '2026-07-08', 5480, 'Lote inicial para Silicona industrial', 1, '2026-04-09 12:00:00'),
(17, 17, 5, 'LOT-2026-017', '2026-07-17', 5710, 'Lote inicial para Pernos galvanizados', 1, '2026-04-09 12:00:00'),
(18, 18, 6, 'LOT-2026-018', '2026-07-26', 5940, 'Lote inicial para Tuercas hexagonales', 1, '2026-04-09 12:00:00'),
(19, 19, 1, 'LOT-2026-019', '2026-08-04', 6170, 'Lote inicial para Resma carta', 1, '2026-04-09 12:00:00'),
(20, 20, 2, 'LOT-2026-020', '2026-08-13', 6400, 'Lote inicial para Tóner impresora HP', 1, '2026-04-09 12:00:00');

INSERT INTO movement_types (id, name, slug, direction, created_at) VALUES
(1, 'Ingreso', 'ingreso', 1, '2026-04-09 12:00:00'),
(2, 'Salida', 'salida', -1, '2026-04-09 12:00:00'),
(3, 'Redistribución entrada', 'redistribucion_entrada', 1, '2026-04-09 12:00:00'),
(4, 'Redistribución salida', 'redistribucion_salida', -1, '2026-04-09 12:00:00');

INSERT INTO stock_movements (id, contract_id, lot_id, movement_type_id, quantity, movement_date, responsible_user_id, notes, created_at) VALUES
(1, 2, 1, 1, 16, '2026-02-24 12:00:00', 1, 'Ingreso inicial lote 1', '2026-02-24 12:00:00'),
(2, 2, 1, 2, 5, '2026-03-21 12:00:00', 2, 'Salida operativa lote 1', '2026-03-21 12:00:00'),
(3, 3, 2, 1, 22, '2026-02-25 12:00:00', 2, 'Ingreso inicial lote 2', '2026-02-25 12:00:00'),
(4, 3, 2, 2, 8, '2026-03-22 12:00:00', 1, 'Salida operativa lote 2', '2026-03-22 12:00:00'),
(5, 1, 3, 1, 28, '2026-02-26 12:00:00', 1, 'Ingreso inicial lote 3', '2026-02-26 12:00:00'),
(6, 1, 3, 2, 11, '2026-03-23 12:00:00', 2, 'Salida operativa lote 3', '2026-03-23 12:00:00'),
(7, 2, 4, 1, 34, '2026-02-27 12:00:00', 2, 'Ingreso inicial lote 4', '2026-02-27 12:00:00'),
(8, 2, 4, 2, 26, '2026-03-24 12:00:00', 1, 'Salida operativa lote 4', '2026-03-24 12:00:00'),
(9, 3, 5, 1, 10, '2026-02-28 12:00:00', 1, 'Ingreso inicial lote 5', '2026-02-28 12:00:00'),
(10, 3, 5, 2, 2, '2026-03-25 12:00:00', 2, 'Salida operativa lote 5', '2026-03-25 12:00:00'),
(11, 1, 6, 1, 16, '2026-03-01 12:00:00', 2, 'Ingreso inicial lote 6', '2026-03-01 12:00:00'),
(12, 1, 6, 2, 2, '2026-03-26 12:00:00', 1, 'Salida operativa lote 6', '2026-03-26 12:00:00'),
(13, 2, 7, 1, 22, '2026-03-02 12:00:00', 1, 'Ingreso inicial lote 7', '2026-03-02 12:00:00'),
(14, 2, 7, 2, 5, '2026-03-20 12:00:00', 2, 'Salida operativa lote 7', '2026-03-20 12:00:00'),
(15, 3, 8, 1, 28, '2026-03-03 12:00:00', 2, 'Ingreso inicial lote 8', '2026-03-03 12:00:00'),
(16, 3, 8, 2, 20, '2026-03-21 12:00:00', 1, 'Salida operativa lote 8', '2026-03-21 12:00:00'),
(17, 1, 9, 1, 34, '2026-03-04 12:00:00', 1, 'Ingreso inicial lote 9', '2026-03-04 12:00:00'),
(18, 1, 9, 2, 23, '2026-03-22 12:00:00', 2, 'Salida operativa lote 9', '2026-03-22 12:00:00'),
(19, 2, 10, 1, 10, '2026-03-05 12:00:00', 2, 'Ingreso inicial lote 10', '2026-03-05 12:00:00'),
(20, 2, 10, 2, 2, '2026-03-23 12:00:00', 1, 'Salida operativa lote 10', '2026-03-23 12:00:00'),
(21, 3, 11, 1, 16, '2026-03-06 12:00:00', 1, 'Ingreso inicial lote 11', '2026-03-06 12:00:00'),
(22, 3, 11, 2, 2, '2026-03-24 12:00:00', 2, 'Salida operativa lote 11', '2026-03-24 12:00:00'),
(23, 1, 12, 1, 22, '2026-03-07 12:00:00', 2, 'Ingreso inicial lote 12', '2026-03-07 12:00:00'),
(24, 1, 12, 2, 14, '2026-03-25 12:00:00', 1, 'Salida operativa lote 12', '2026-03-25 12:00:00'),
(25, 2, 13, 1, 28, '2026-03-08 12:00:00', 1, 'Ingreso inicial lote 13', '2026-03-08 12:00:00'),
(26, 2, 13, 2, 17, '2026-03-26 12:00:00', 2, 'Salida operativa lote 13', '2026-03-26 12:00:00'),
(27, 3, 14, 1, 34, '2026-03-09 12:00:00', 2, 'Ingreso inicial lote 14', '2026-03-09 12:00:00'),
(28, 3, 14, 2, 20, '2026-03-20 12:00:00', 1, 'Salida operativa lote 14', '2026-03-20 12:00:00'),
(29, 1, 15, 1, 10, '2026-03-10 12:00:00', 1, 'Ingreso inicial lote 15', '2026-03-10 12:00:00'),
(30, 1, 15, 2, 2, '2026-03-21 12:00:00', 2, 'Salida operativa lote 15', '2026-03-21 12:00:00'),
(31, 2, 16, 1, 16, '2026-03-11 12:00:00', 2, 'Ingreso inicial lote 16', '2026-03-11 12:00:00'),
(32, 2, 16, 2, 8, '2026-03-22 12:00:00', 1, 'Salida operativa lote 16', '2026-03-22 12:00:00'),
(33, 3, 17, 1, 22, '2026-03-12 12:00:00', 1, 'Ingreso inicial lote 17', '2026-03-12 12:00:00'),
(34, 3, 17, 2, 11, '2026-03-23 12:00:00', 2, 'Salida operativa lote 17', '2026-03-23 12:00:00'),
(35, 1, 18, 1, 28, '2026-03-13 12:00:00', 2, 'Ingreso inicial lote 18', '2026-03-13 12:00:00'),
(36, 1, 18, 2, 14, '2026-03-24 12:00:00', 1, 'Salida operativa lote 18', '2026-03-24 12:00:00'),
(37, 2, 19, 1, 34, '2026-03-14 12:00:00', 1, 'Ingreso inicial lote 19', '2026-03-14 12:00:00'),
(38, 2, 19, 2, 17, '2026-03-25 12:00:00', 2, 'Salida operativa lote 19', '2026-03-25 12:00:00'),
(39, 3, 20, 1, 10, '2026-03-15 12:00:00', 2, 'Ingreso inicial lote 20', '2026-03-15 12:00:00'),
(40, 3, 20, 2, 2, '2026-03-26 12:00:00', 1, 'Salida operativa lote 20', '2026-03-26 12:00:00'),
(41, 1, 1, 3, 6, '2026-04-08 12:00:00', 1, 'Movimiento adicional 1', '2026-04-08 12:00:00'),
(42, 2, 1, 4, 6, '2026-04-07 12:00:00', 2, 'Movimiento adicional 2', '2026-04-07 12:00:00'),
(43, 2, 7, 3, 8, '2026-04-06 12:00:00', 1, 'Movimiento adicional 3', '2026-04-06 12:00:00'),
(44, 1, 7, 4, 8, '2026-04-05 12:00:00', 2, 'Movimiento adicional 4', '2026-04-05 12:00:00'),
(45, 3, 13, 3, 5, '2026-04-04 12:00:00', 1, 'Movimiento adicional 5', '2026-04-04 12:00:00'),
(46, 2, 13, 4, 5, '2026-04-03 12:00:00', 2, 'Movimiento adicional 6', '2026-04-03 12:00:00'),
(47, 1, 19, 1, 15, '2026-04-02 12:00:00', 1, 'Movimiento adicional 7', '2026-04-02 12:00:00'),
(48, 1, 19, 2, 4, '2026-04-01 12:00:00', 2, 'Movimiento adicional 8', '2026-04-01 12:00:00'),
(49, 3, 5, 1, 12, '2026-03-31 12:00:00', 1, 'Movimiento adicional 9', '2026-03-31 12:00:00'),
(50, 3, 5, 2, 10, '2026-03-30 12:00:00', 2, 'Movimiento adicional 10', '2026-03-30 12:00:00');

INSERT INTO replenishment_requests (id, contract_id, product_id, requested_by_user_id, priority, requested_quantity, reason, status, created_at, updated_at) VALUES
(1, 1, 7, 2, 'Alta', 12, 'Stock crítico para guantes de nitrilo en contrato de chancado', 'Pendiente', '2026-04-07 12:00:00', '2026-04-07 12:00:00'),
(2, 2, 13, 2, 'Media', 6, 'Reposición por desgaste de discos de corte', 'Aprobada', '2026-04-04 12:00:00', '2026-04-05 12:00:00'),
(3, 3, 5, 2, 'Baja', 4, 'Reposición preventiva de bolsas de basura', 'Pendiente', '2026-04-08 12:00:00', '2026-04-08 12:00:00');

