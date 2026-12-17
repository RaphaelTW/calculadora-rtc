# Histórico permanente de cálculos

O menu **Histórico de cálculos** é separado de **Cálculos da sessão**. Ele guarda os resultados de cálculo no MySQL 8+ ou MariaDB 10.2+ local (MariaDB do XAMPP validado), inclusive dados do documento, itens, resposta e versão do motor. Os dados permanecem depois do encerramento da sessão ou reinício do computador.

## Usar no XAMPP

Inicie **Apache e MySQL** no painel do XAMPP e, para calcular, também os motores oficiais. O banco `calculadora_rtc` e a tabela `calculos` já foram criados nesta instalação. Para instalar em outra cópia local:

```powershell
& C:\xampp\php\php.exe scripts\instalar-historico.php
```

Por padrão, o projeto usa MySQL em `127.0.0.1:3306`, banco `calculadora_rtc`, usuário local `root` e senha vazia, compatível com o ambiente XAMPP encontrado. Se sua instalação usar outras credenciais, crie `config/history.local.php`:

```php
<?php
return [
    'history_db_host' => '127.0.0.1',
    'history_db_name' => 'calculadora_rtc',
    'history_db_user' => 'usuario_local',
    'history_db_password' => 'senha_local',
];
```

O arquivo é ignorado pelo Git e protegido pelo Apache; não inclua credenciais no repositório. Use uma conta com permissão para criar banco e tabela durante a instalação e somente as permissões necessárias à operação depois. A aplicação aceita somente o host local para o histórico. Se o MySQL estiver desligado ou o banco inacessível, o cálculo pode continuar, mas exibe aviso de que não foi guardado no histórico permanente. Corrija a conexão e recalcule para gravá-lo.

## Registros e duplicidades

Um resultado com ao menos um item calculado é gravado como snapshot; resultados incompletos são identificados como parciais. Cada execução é um registro, inclusive cálculos individuais. A lista apresenta tipo/número, datas de emissão e cálculo no horário de Brasília, CNPJ/nome do emitente quando disponíveis, totais originais e calculados e a versão do motor efetivamente utilizada. A ausência de um valor não é convertida em zero.

**Detalhes** abre uma tabela de leitura com itens, impostos e status salvos. Não altera a simulação ativa nem oferece edição do registro. O histórico possui rótulos para NF-e, NFC-e, NFS-e, CT-e, CT-e Simplificado, BP-e e NF3e; a existência do rótulo não adiciona suporte de importação a documentos ainda não implementados.

Uma duplicidade é identificada **pela chave de acesso**, independentemente do número, série, tipo ou emitente. Chaves ausentes, com menos de 44 caracteres ou fora do formato alfanumérico não geram correspondência presumida. A busca ignora diferença entre maiúsculas/minúsculas, mas o valor mostrado e copiado preserva a forma original. Ao importar um documento com a mesma chave de um registro ativo, são mostradas até as 50 ocorrências mais recentes e o usuário pode optar por desativá-las; nenhuma é desativada automaticamente. No histórico, um registro único aparece sem sufixo. Havendo repetição da mesma chave, o cálculo ativo mais antigo recebe `(1)`, o seguinte `(2)` e assim por diante, usando a data do cálculo e o ID para desempatar horários iguais. A numeração é definida no banco antes de pesquisar ou paginar, embora a lista continue exibindo os mais recentes no topo. Exemplo: a ocorrência recente `(2)` pode aparecer acima da antiga `(1)`. Chaves diferentes com o mesmo número não formam um grupo. A exclusão lógica pode recompor a sequência dos registros ativos; os snapshots anteriores continuam intactos.

A chave aparece ao lado do status **Calculado** e pode ser copiada pelo botão. Se o navegador não oferecer acesso à área de transferência, selecione o texto da chave e copie manualmente. Resultados incompletos mantêm o status **Parcial**.

**Excluir** altera `ativo` de 1 para 0 e guarda a data de desativação; não apaga a linha. Registros inativos não aparecem na lista ativa nem nos detalhes ativos. O histórico da sessão mantém seu funcionamento anterior e é independente deste banco.

## Segurança e limites

Esta instalação é de acesso local e **não possui contas individuais**: o histórico é compartilhado por quem tiver acesso à aplicação nesta máquina. O banco guarda conteúdo fiscal integral das simulações; proteja também o acesso local e os backups do banco. A exclusão lógica não apaga dados do banco ou de backups. As credenciais do banco de histórico são separadas da rota de configurações da interface.

Os testes de banco usam tabela temporária por conexão e testes HTTP criam um banco descartável com nome aleatório `rtc_test_*` em servidor PHP de teste; os dados de teste não são adicionados ao histórico do usuário. Execute:

```powershell
& C:\xampp\php\php.exe tests\persistent-history.php
& C:\xampp\php\php.exe tests\persistent-http.php
node tests\persistent-history.cjs
```

Os testes usam os motores locais. Os testes HTTP isolados exigem permissão para criar e remover seu banco temporário. A inspeção visual do novo histórico e a auditoria de acessibilidade real ficam pendentes quando o navegador automatizado não estiver disponível. O CSS Puppertino 2.0.0 é local, com licença e hashes em `assets/vendor/puppertino/manifest.json`.

## Filtros e detalhes do histórico — 15/12/2026

O histórico ativo pode ser filtrado localmente por emitente, CNPJ, sigla e número, chave de acesso ou data apresentada. O período pode usar a data de emissão ou do cálculo, no fuso de São Paulo; os filtros não alteram o banco. O modal reutiliza o rodapé da calculadora com o total original e o IBS + CBS do registro salvo, e fecha ao clicar fora. Os cartões têm espaçamento reduzido. As imagens originais do favicon e do logotipo foram instaladas localmente.

Validação automatizada: `node tests/persistent-history.cjs`, `node tests/frontend.cjs`, `node tests/header.cjs`, `node --check assets/js/app.js` e `C:\xampp\php\php.exe -l index.php`. Validação visual em navegador, mobile e nos três temas permanece pendente nesta sessão.

Atualização: as imagens originais fornecidas foram instaladas em `assets/img/favicon.png` e `assets/img/logo.png`. Os hashes SHA-256 coincidem com os arquivos de origem e o Apache serviu ambos com HTTP 200 e `image/png`. Testes de cabeçalho e sidebar passaram; inspeção visual em navegador permanece pendente.

Validação da v0.5.0: suíte PHP completa e todas as suítes JavaScript aprovadas, incluindo motores reais, schemas oficiais e testes MySQL/HTTP isolados. A revisão visual e a avaliação real de acessibilidade do histórico permanecem pendentes.


## Migrações e IDs sequenciais — 16/12/2026

O ID do cálculo é BIGINT UNSIGNED AUTO_INCREMENT, gerado pelo banco (1, 2, 3...). A API mantém IDs como strings decimais para preservar números grandes no JavaScript. IDs antigos são mantidos em legacy_id; o JSON dos resultados não é reescrito. Exclusão pela interface continua lógica e não reutiliza números. AUTO_INCREMENT pode apresentar intervalos, por exemplo após falhas ou exclusões, e não representa uma contagem de registros.

O instalador scripts/instalar-historico.php executa as migrações de database/migrations em ordem, registra checksums em schema_migrations e usa trava para impedir duas execuções simultâneas. Reexecutar não reaplica migrações já concluídas. As verificações de integridade rejeitam ativo fora de 0/1 e JSON inválido. O índice de listagem inclui ativo, calculado_em e id. Nenhuma regra fiscal foi transferida para SQL.

Para instalar ou atualizar:

```powershell
& C:\xampp\php\php.exe scripts\instalar-historico.php
```

SQL avulso pode ser executado uma vez, em ordem, com o banco correto selecionado; prefira o instalador para registrar e conferir os checksums. Faça backup antes de aplicar alterações de estrutura em outra instalação. DDL do MySQL faz commit implícito; não há promessa de rollback geral. Depois da migração, atualize a página para descartar referências aos IDs antigos.

Para apagar definitivamente todos os cálculos (inclusive desativados) e reiniciar a sequência em 1, existe database/limpar_historico.sql. Esse arquivo não faz parte das migrações e nunca é chamado pelo instalador. Ele não apaga schema_migrations. A limpeza afeta o histórico permanente; a sessão aberta é independente.

Testes de migração em banco descartável verificaram preservação de IDs antigos/JSON/estados/datas, sequência, reexecução, checksums, integridade e reinício por limpeza. Testes HTTP em banco isolado verificaram o fluxo com IDs numéricos. Nesta instalação, três migrações foram aplicadas e três registros foram preservados com hashes e estados conferidos; nenhuma limpeza foi executada.


### Remoção da coluna legada

A migração 004_remover_legacy_id.sql remove a coluna legacy_id e seu índice. IDs sequenciais, registros, JSON, datas e estados permanecem. As migrações 001–003 são mantidas sem alteração, por já fazerem parte do histórico de instalações anteriores. O instalador aplica a 004 em bancos existentes e também em novas instalações. Testes de migração e reexecução conferem o esquema final sem legacy_id. A aplicação local preservou os registros existentes na execução dessa atualização.
