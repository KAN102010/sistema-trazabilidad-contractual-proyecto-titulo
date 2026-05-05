<?php

declare(strict_types=1);

function fetch_options(string $table, string $labelColumn = 'name', string $where = 'is_active = 1'): array
{
    $sql = sprintf('SELECT id, %s AS label FROM %s WHERE %s ORDER BY %s', $labelColumn, $table, $where, $labelColumn);
    return query_all($sql);
}

function get_dashboard_stats(): array
{
    return [
        'empresas' => (int) (query_one('SELECT COUNT(*) AS total FROM companies WHERE is_active = 1')['total'] ?? 0),
        'contratos' => (int) (query_one('SELECT COUNT(*) AS total FROM contracts WHERE is_active = 1')['total'] ?? 0),
        'productos' => (int) (query_one('SELECT COUNT(*) AS total FROM products WHERE is_active = 1')['total'] ?? 0),
        'alertas' => (int) (query_one("SELECT COUNT(*) AS total FROM alerts WHERE status = 'Abierta'")['total'] ?? 0),
        'solicitudes' => (int) (query_one("SELECT COUNT(*) AS total FROM replenishment_requests WHERE status = 'Pendiente'")['total'] ?? 0),
    ];
}

function get_contract_product_stock(int $contractId, int $productId): float
{
    $row = query_one(
        'SELECT COALESCE(SUM(mt.direction * sm.quantity), 0) AS stock
         FROM stock_movements sm
         INNER JOIN movement_types mt ON mt.id = sm.movement_type_id
         INNER JOIN lots l ON l.id = sm.lot_id
         WHERE sm.contract_id = :contract AND l.product_id = :product',
        ['contract' => $contractId, 'product' => $productId]
    );

    return (float) ($row['stock'] ?? 0);
}

function get_contract_lot_stock(int $contractId, int $lotId): float
{
    $row = query_one(
        'SELECT COALESCE(SUM(mt.direction * sm.quantity), 0) AS stock
         FROM stock_movements sm
         INNER JOIN movement_types mt ON mt.id = sm.movement_type_id
         WHERE sm.contract_id = :contract AND sm.lot_id = :lot',
        ['contract' => $contractId, 'lot' => $lotId]
    );

    return (float) ($row['stock'] ?? 0);
}

function recalculate_alerts(): void
{
    db()->beginTransaction();

    try {
        execute_sql("DELETE FROM alerts WHERE generated_by_system = 1 AND status = 'Abierta'");

        $stockRows = query_all(
            'SELECT c.id AS contract_id, c.name AS contract_name, c.priority AS contract_priority,
                    p.id AS product_id, p.name AS product_name, p.min_stock,
                    COALESCE(SUM(mt.direction * sm.quantity), 0) AS stock
             FROM contracts c
             INNER JOIN (SELECT DISTINCT product_id FROM lots WHERE is_active = 1) lp ON 1 = 1
             INNER JOIN products p ON p.id = lp.product_id
             LEFT JOIN lots l ON l.product_id = p.id AND l.is_active = 1
             LEFT JOIN stock_movements sm ON sm.contract_id = c.id AND sm.lot_id = l.id
             LEFT JOIN movement_types mt ON mt.id = sm.movement_type_id
             WHERE c.is_active = 1 AND p.is_active = 1
             GROUP BY c.id, c.name, c.priority, p.id, p.name, p.min_stock'
        );

        foreach ($stockRows as $row) {
            $stock = (float) $row['stock'];
            $minStock = (float) $row['min_stock'];
            if ($minStock > 0 && $stock <= $minStock) {
                $priority = $row['contract_priority'];
                $suggestion = build_redistribution_suggestion((int) $row['contract_id'], (int) $row['product_id'], $minStock);
                execute_sql(
                    'INSERT INTO alerts (contract_id, product_id, lot_id, type, priority, title, message, suggestion, status, generated_by_system, created_at)
                     VALUES (:contract_id, :product_id, NULL, :type, :priority, :title, :message, :suggestion, :status, 1, :created_at)',
                    [
                        'contract_id' => $row['contract_id'],
                        'product_id' => $row['product_id'],
                        'type' => 'stock_minimo',
                        'priority' => $priority,
                        'title' => 'Stock bajo por contrato',
                        'message' => sprintf('El contrato %s tiene %.2f unidades de %s y el mínimo definido es %.2f.', $row['contract_name'], $stock, $row['product_name'], $minStock),
                        'suggestion' => $suggestion,
                        'status' => 'Abierta',
                        'created_at' => now(),
                    ]
                );
            }

            if ($minStock > 0 && $stock > ($minStock * 3)) {
                execute_sql(
                    'INSERT INTO alerts (contract_id, product_id, lot_id, type, priority, title, message, suggestion, status, generated_by_system, created_at)
                     VALUES (:contract_id, :product_id, NULL, :type, :priority, :title, :message, :suggestion, :status, 1, :created_at)',
                    [
                        'contract_id' => $row['contract_id'],
                        'product_id' => $row['product_id'],
                        'type' => 'sobrestock',
                        'priority' => 'Baja',
                        'title' => 'Sobrestock detectado',
                        'message' => sprintf('El contrato %s acumula %.2f unidades de %s, por sobre el umbral operativo esperado.', $row['contract_name'], $stock, $row['product_name']),
                        'suggestion' => 'Revisar redistribución interna o disminuir la próxima compra para este producto.',
                        'status' => 'Abierta',
                        'created_at' => now(),
                    ]
                );
            }
        }

        $lotRows = query_all(
            'SELECT l.id AS lot_id, l.lot_code, l.expiry_date, p.id AS product_id, p.name AS product_name,
                    c.id AS contract_id, c.priority AS contract_priority, c.name AS contract_name,
                    COALESCE(SUM(mt.direction * sm.quantity), 0) AS stock
             FROM lots l
             INNER JOIN products p ON p.id = l.product_id
             LEFT JOIN stock_movements sm ON sm.lot_id = l.id
             LEFT JOIN movement_types mt ON mt.id = sm.movement_type_id
             LEFT JOIN contracts c ON c.id = sm.contract_id
             WHERE l.is_active = 1
             GROUP BY l.id, l.lot_code, l.expiry_date, p.id, p.name, c.id, c.priority, c.name'
        );

        $today = new DateTimeImmutable(today());
        foreach ($lotRows as $row) {
            if (empty($row['expiry_date']) || empty($row['contract_id'])) {
                continue;
            }
            $expiry = new DateTimeImmutable($row['expiry_date']);
            $days = (int) $today->diff($expiry)->format('%r%a');
            $stock = (float) $row['stock'];
            if ($stock <= 0) {
                continue;
            }

            if ($days <= 30) {
                execute_sql(
                    'INSERT INTO alerts (contract_id, product_id, lot_id, type, priority, title, message, suggestion, status, generated_by_system, created_at)
                     VALUES (:contract_id, :product_id, :lot_id, :type, :priority, :title, :message, :suggestion, :status, 1, :created_at)',
                    [
                        'contract_id' => $row['contract_id'],
                        'product_id' => $row['product_id'],
                        'lot_id' => $row['lot_id'],
                        'type' => $days < 0 ? 'lote_vencido' : 'vencimiento',
                        'priority' => $days <= 7 ? 'Alta' : ($row['contract_priority'] ?: 'Media'),
                        'title' => $days < 0 ? 'Lote vencido' : 'Lote próximo a vencer',
                        'message' => $days < 0
                            ? sprintf('El lote %s de %s ya venció y todavía mantiene %.2f unidades asociadas al contrato %s.', $row['lot_code'], $row['product_name'], $stock, $row['contract_name'])
                            : sprintf('El lote %s de %s vence en %d días y mantiene %.2f unidades para el contrato %s.', $row['lot_code'], $row['product_name'], $days, $stock, $row['contract_name']),
                        'suggestion' => $days < 0
                            ? 'Bloquear uso del lote, revisar merma y registrar salida o ajuste según corresponda.'
                            : 'Priorizar consumo del lote, monitorear rotación y evitar reposición duplicada.',
                        'status' => 'Abierta',
                        'created_at' => now(),
                    ]
                );
            }
        }

        db()->commit();
    } catch (Throwable $exception) {
        db()->rollBack();
        throw $exception;
    }
}

function build_redistribution_suggestion(int $currentContractId, int $productId, float $minStock): string
{
    $rows = query_all(
        'SELECT c.name AS contract_name,
                COALESCE(SUM(mt.direction * sm.quantity), 0) AS stock
         FROM contracts c
         INNER JOIN stock_movements sm ON sm.contract_id = c.id
         INNER JOIN movement_types mt ON mt.id = sm.movement_type_id
         INNER JOIN lots l ON l.id = sm.lot_id
         WHERE c.id <> :contract_id AND l.product_id = :product_id AND c.is_active = 1
         GROUP BY c.id, c.name
         HAVING stock > :threshold
         ORDER BY stock DESC',
        [
            'contract_id' => $currentContractId,
            'product_id' => $productId,
            'threshold' => $minStock * 1.5,
        ]
    );

    if (!$rows) {
        return 'No se encontró redistribución sugerida. Se recomienda generar reposición.';
    }

    $parts = [];
    foreach ($rows as $row) {
        $parts[] = sprintf('%s (%.2f u.)', $row['contract_name'], (float) $row['stock']);
    }

    return 'Redistribución sugerida desde: ' . implode(', ', $parts) . '.';
}

function movement_would_cause_negative_stock(int $contractId, int $lotId, int $movementTypeId, float $quantity): bool
{
    $movementType = query_one('SELECT direction FROM movement_types WHERE id = :id', ['id' => $movementTypeId]);
    if (!$movementType) {
        return true;
    }

    $direction = (int) $movementType['direction'];
    if ($direction >= 0) {
        return false;
    }

    return get_contract_lot_stock($contractId, $lotId) - $quantity < 0;
}
