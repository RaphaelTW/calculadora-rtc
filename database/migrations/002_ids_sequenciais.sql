-- Preserva o identificador anterior e todo o conteúdo do histórico.
-- IDs novos são gerados pelo banco, inclusive para registros existentes.
ALTER TABLE calculos
    DROP PRIMARY KEY,
    CHANGE COLUMN id legacy_id CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT FIRST,
    ADD PRIMARY KEY (id),
    ADD UNIQUE KEY uq_calculos_legacy_id (legacy_id);
