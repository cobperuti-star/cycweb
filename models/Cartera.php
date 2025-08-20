<?php
require_once __DIR__ . '/Database.php';

/**
 * Modelo de Cartera y acceso a tabla dinámica.
 * Mejora de búsqueda: columnas visibles + sinónimos.
 */
class Cartera {
    public static function getCarteraById(int $idCartera): ?array {
        $pdo = Database::connection();
        $sql = "SELECT TOP 1 idCartera, NombreTablaC, Cartera
                  FROM ODS.Lista_Tabla_Carteras
                 WHERE idCartera = :id";
        $st = $pdo->prepare($sql);
        $st->execute([':id' => $idCartera]);
        return $st->fetch() ?: null;
    }

    public static function getTableColumns(string $table): array {
        $pdo = Database::connection();
        $sql = "SELECT COLUMN_NAME
                  FROM INFORMATION_SCHEMA.COLUMNS
                 WHERE TABLE_SCHEMA = 'ODS' AND TABLE_NAME = :t
                 ORDER BY ORDINAL_POSITION";
        $st = $pdo->prepare($sql);
        $st->execute([':t' => $table]);
        return array_column($st->fetchAll(), 'COLUMN_NAME');
    }

    public static function countAll(string $table): int {
        $pdo = Database::connection();
        $sql = "SELECT COUNT(*) AS c FROM ODS.[$table]";
        return (int)$pdo->query($sql)->fetch()['c'];
    }

    /** Devuelve lista de columnas a filtrar según existan en la tabla */
    private static function buildFilterColumns(array $cols): array {
        $map = [
            ['identificador','id','IDENTIFICADOR','ID'],
            ['documento','doc','DOCUMENTO','DOC'],
            ['nombre','NOMBRE','nombrecliente','NOMBRECLIENTE'],
            ['producto','PRODUCTO'],
            ['deudatotal','DEUDATOTAL'],
            ['capital','CAPITAL'],
            ['saldoporpagar','SALDOPORPAGAR','saldo_por_pagar','saldo_pagar'],
            ['montocampaña','MONTOCAMPANA','montocampana','monto_campaña'],
            ['numerocuenta','NUMEROCUENTA']
        ];
        $lower = array_map('strtolower', $cols);
        $picked = [];
        foreach ($map as $group) {
            foreach ($group as $alias) {
                $i = array_search(strtolower($alias), $lower, true);
                if ($i !== false) { $picked[] = $cols[$i]; break; }
            }
        }
        // Fallback: si no encontramos nada, usar todas
        return $picked ?: $cols;
    }

    public static function countFiltered(string $table, string $term, array $cols): int {
        $pdo = Database::connection();
        $where = '';
        $params = [];
        if ($term !== '') {
            $fcols = self::buildFilterColumns($cols);
            $parts = [];
            foreach ($fcols as $i => $c) {
                $ph = ':t' . $i;
                $parts[] = "TRY_CONVERT(VARCHAR(MAX), [$c]) LIKE $ph";
                $params[$ph] = '%' . $term . '%';
            }
            $where = ' WHERE ' . implode(' OR ', $parts);
        }
        $sql = "SELECT COUNT(*) AS c FROM ODS.[$table] $where";
        $st = $pdo->prepare($sql);
        foreach ($params as $k=>$v) { $st->bindValue($k, $v); }
        $st->execute();
        return (int)$st->fetch()['c'];
    }

    public static function listServerSide(string $table, array $cols, int $start, int $length, ?string $orderCol, string $orderDir, string $term): array {
        $pdo = Database::connection();
        $orderCol = ($orderCol && in_array($orderCol, $cols, true)) ? $orderCol : (in_array('id', $cols, true) ? 'id' : $cols[0]);
        $orderDir = strtoupper($orderDir) === 'DESC' ? 'DESC' : 'ASC';

        $params = [];
        $where = '';
        if ($term !== '') {
            $fcols = self::buildFilterColumns($cols);
            $parts = [];
            foreach ($fcols as $i => $c) {
                $ph = ':t' . $i;
                $parts[] = "TRY_CONVERT(VARCHAR(MAX), [$c]) LIKE $ph";
                $params[$ph] = '%' . $term . '%';
            }
            $where = ' WHERE ' . implode(' OR ', $parts);
        }

        $colList = implode(',', array_map(function($c){ return '['.$c.']'; }, $cols));
        $sql = "SELECT $colList
                  FROM ODS.[$table]
                  $where
                  ORDER BY [$orderCol] $orderDir
                  OFFSET :start ROWS FETCH NEXT :len ROWS ONLY";

        $st = $pdo->prepare($sql);
        foreach ($params as $k=>$v) $st->bindValue($k, $v);
        $st->bindValue(':start', $start, PDO::PARAM_INT);
        $st->bindValue(':len',   $length, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }
}
