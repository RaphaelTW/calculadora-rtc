-- Integridade e ordenação estável do histórico.
ALTER TABLE calculos
    DROP INDEX idx_ativo_data,
    ADD INDEX idx_ativo_data (ativo, calculado_em, id),
    ADD CONSTRAINT chk_calculos_ativo CHECK (ativo IN (0, 1)),
    ADD CONSTRAINT chk_calculos_json CHECK (JSON_VALID(resultado_json));
