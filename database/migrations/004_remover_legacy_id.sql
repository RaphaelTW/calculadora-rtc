-- Remove o identificador antigo; a chave primária sequencial é mantida.
ALTER TABLE calculos
    DROP INDEX uq_calculos_legacy_id,
    DROP COLUMN legacy_id;
