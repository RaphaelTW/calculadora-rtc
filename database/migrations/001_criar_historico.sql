-- Estrutura original; compatível com instalações anteriores.
CREATE TABLE IF NOT EXISTS calculos (
    id CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL PRIMARY KEY,
    documento_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    calculado_em DATETIME(6) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    desativado_em DATETIME(6) NULL,
    resultado_json LONGTEXT NOT NULL,
    INDEX idx_documento_ativo (documento_hash, ativo),
    INDEX idx_ativo_data (ativo, calculado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
