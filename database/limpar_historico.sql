-- LIMPEZA DEFINITIVA: apaga todos os cálculos, inclusive os desativados,
-- e reinicia os IDs em 1. Faça backup se precisar manter o histórico.
-- Não execute automaticamente nem inclua este arquivo nas migrações.
USE calculadora_rtc;
TRUNCATE TABLE calculos;
