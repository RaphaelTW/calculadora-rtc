# Plano e andamento real — 11/12/2026

Especificação vigente: PHP/XAMPP, HTML/CSS/JS próprios, sem build, com as bibliotecas locais solicitadas pelo usuário. Pasta: C:/xampp/htdocs/calculadora-tributaria.

| Etapa | Estado | Evidência |
| --- | --- | --- |
| Ambiente | Validado | PHP 8.2.12, Apache 2.4.58; extensões presentes, sem alteração global |
| Documentos, OpenAPI e integração | Contratos utilizados verificados | Swagger online/local, manifests, guia ERP, NTs atuais, XSD PL010g v1.03; integração offline |
| Clientes PHP | Implementados/testados | Conexão real das duas APIs, validação contratual, timeout, erros e logs protegidos |
| Modelo, XML, JSON e cadastro manual | Implementados/testados | Sessões, namespaces, formatos conhecidos, upload multipart, conferência e edição |
| Catálogos | Implementados/testados | Consulta por vigência/documento; cache com versão e hash de referência; sem classificação automática por NCM |
| Cálculo e consolidação | Cenários enumerados validados | Motor real Regular/Simples; base detalhada; IS com parâmetros exemplo identificado como simulado; pendências e erros isolados |
| Interface e comparação | Implementadas/testadas | Edge/XAMPP; tabela, cadastro, cálculo, detalhes e divergências decimais |
| Exportações e XSD | Simulação/JSON/CSV/grupos validados; minuta bloqueada | XSD oficial e validador da API confirmam grupos; NF-e completa sem assinatura falha e não é exportada |
| NFS-e nacional (documento 91) | Importação e cenários de cálculo validados; impedimentos explícitos | Importador próprio, NBS/cIndOp, bases separadas, confirmações, validação prévia no motor; XML fiscal bloqueado; combinação original calculada com validação oficial por subitem e alcance explícito. Ver NFSE.md |
| Auditoria, correções e documentação | Executadas no alcance descrito | Relatórios de testes, comparação efetiva com simulador, artefatos oficiais atualizados |

A auditoria encontrou banco preexistente com vigências antecipadas e a mesma versão nominal V0074 do download atual. O novo download oficial, com outro hash, resolveu a divergência com o simulador. O pacote antigo foi preservado e nenhuma alíquota foi alterada.

A entrega não é marcada como homologação fiscal completa: minuta, todas as regras de negócio das NTs e todos os tratamentos especiais mantêm os limites registrados em AUDITORIA.md. Funcionalidades não validadas não são classificadas como concluídas.

Correção posterior: implementada revisão guiada antes do cálculo para importações com confirmações pendentes. Regressão de cinco itens, seleção explícita de endereço e confirmação em lote sem alterar códigos testadas. O local de incidência continua sem inferência automática.
Ajuste visual: tabela de produtos com padding horizontal reduzido de 14 para 7 px, linhas mais compactas, selo de status com fonte de 9 px e remoção do sufixo de classificação apenas na tabela. Sintaxe JS/PHP e testes frontend aprovados.
Correção mobile: abertura separada do recolhimento desktop; fechamento pelo botão interno, fundo, navegação e Escape, com atualização aria e limpeza ao mudar a largura. Testes sidebar.cjs, frontend e sintaxe aprovados.
Tabela: colunas IBS + CBS, Status e Ações fixas à direita; total IBS + CBS no rodapé alinhado à coluna. O valor usa os totais decimais do servidor para a operação inteira, sem depender de busca ou paginação. Regressões de 2 e 50 itens e subtotal parcial aprovadas.
- Interface solicitada: bibliotecas locais verificadas, loader 22, três temas e auditoria axe integrados. Testes de lógica/hash e regressão fiscal passaram; validação visual e relatório real axe nos três temas pendentes por falha de ativação do navegador (detalhes em AUDITORIA.md).
- Corrigido conflito `.check` com Bootstrap 6 em todos os cinco rótulos de confirmação; dimensões dos checkboxes estabilizadas. Regressões automatizadas passaram; conferência visual pendente.
- Importação JSON: remover seleção de arquivo, limpar texto e espaçamento de 14px antes das ações; mantém a simulação importada. Sintaxe e regressões frontend/UI passaram.
- Refinada entrada JSON: botão × dentro do campo, oculto sem seleção, seletor nativo estilizado e download compacto alinhado ao campo.
- Modal manual bloqueia salvar com campos obrigatórios vazios, marca asteriscos e adapta base/componentes por modalidade; teste de inclusão inválida passou.
- Fato gerador em datetime-local com data/hora atual de São Paulo apenas em novas simulações e edição com fuso preservado; obrigatórios da operação sinalizados conforme regime. Regressões de datas/fusos, importação sem data, sessão e recálculo passaram no Apache e nos testes frontend; conferência visual pendente.
- Placeholders e seleção UF → município/IBGE via catálogo oficial local implantados, com proteção contra respostas atrasadas e sem município presumido. Cálculo individual preserva resultados compatíveis e rastreio por execução; lote obrigatório para XML. Regressões reais e de interface aprovadas; conferência visual pendente por indisponibilidade do navegador.
- Ícones padronizados com Phosphor (recomendação do Puppertino) e Bootstrap Icons para JSON/XML; SVGs locais, licenças e hashes. Regressões de interface e testes específicos passaram. Conferência visual interrompida pelo usuário com Escape.
- Recuperado erro de municípios causado por motores parados. Serviços iniciados em segundo plano e catálogos reais confirmados; Testar conexões recarrega municípios preservando seleção. Lista RJ conferida no navegador; ações por linha continuam sem nova inspeção por tabela vazia.
- Histórico: seleção individual/todos, contador, estado parcial e exclusão em lote confirmada. Endpoint valida todo o lote antes de remover IDs da sessão; CSRF, isolamento e documento atual preservados. 71 verificações HTTP e 6 grupos de testes de histórico passaram; browser conferido apenas no estado vazio da sessão do usuário.
- Preparada pré-release v0.3.0 com changelog, documentação e testes finais aprovados. Pendências visuais/axe e limites fiscais explicitados nas notas de publicação.
- 14/12/2026: Regular e Simples estavam parados; iniciados pelo script existente e confirmados pelo status HTTP e testes dos clientes. Orientado o procedimento manual de inicialização, sem mudanças globais.
- 14/12/2026: registrado plano futuro de motor PHP; corrigidos títulos cortados e cabeçalho com botões de tema em linha, seleção acessível e persistência. Regressões de rotas/temas aprovadas; conferência visual desktop/mobile pendente.
- 14/12/2026: corrigido SP ao separar registro distrital de nove dígitos sem bloquear municípios. Testado normalizador com catálogo real das 27 UFs; regressões aprovadas. Scrolls da aplicação com #193a3d; inspeção visual entre navegadores pendente.
- 14/12/2026: cor global das barras de rolagem atualizada para #087D75 e conferida no CSS servido pelo Apache.
- 14/12/2026: preparada a pré-release v0.3.1 com correções de SP/cabeçalho, botões de tema, scrolls e plano futuro de migração. Consulta por chave de acesso descartada pelo usuário, sem implementação. Validação final: 137 verificações PHP e clientes oficiais, sete suítes JavaScript, sintaxe e seletores reais das 27 UFs aprovados. Pendências visuais/axe e limites fiscais permanecem explícitos na auditoria e nas notas da versão.
- 14/12/2026: scrolls adaptados aos temas escuro/contraste; cabeçalho sticky e botão circular Voltar ao topo implementados. Altura do cabeçalho medida para compensar navegação/foco, com suporte a quebras de linha. Sete suítes JS, sintaxe PHP/JS e recursos servidos pelo Apache aprovados; inspeção visual desktop/mobile permanece pendente. Mudanças ainda não publicadas.
- 14/12/2026: botão Voltar ao topo movido para a margem direita, a 6 px da borda útil. Reservados 60 px no conteúdo (44 px do botão, 6 px da borda e 10 px de separação) para não cobrir ações dos painéis, inclusive no mobile; área segura do dispositivo considerada. Verificação do CSS servido no Apache e regressão do cabeçalho aprovadas; inspeção visual do novo posicionamento pendente.
- 14/12/2026: card Valor Total dos produtos renomeado e totais comerciais importados exibidos antes do cálculo. Valor Total da Nota ocupa a última coluna dos cards e a nova coluna entre IS e IBS + CBS na tabela. Usa vNFTot ou vNF original, sem somar tributos ou repetir sua soma por item. Sete suítes JS e 141 verificações PHP, além dos clientes oficiais, aprovadas com Apache, motores locais e XSD. Layout verificado por testes de markup/lógica; inspeção visual do novo posicionamento pendente.
- 14/12/2026: a pedido do usuário, nova ordem dos cards baseada em agrupamento/hierarquia pesquisados: Produtos e Nota lado a lado no início, seguidos por Frete e Descontos separados; base/tributos e detalhamentos depois. Removida a posição forçada que criava espaço vazio; 12 cards após cálculo. Quantidades formatadas só para apresentação, sem zeros decimais finais ou perda de precisão. Sete suítes JS, sintaxe e recursos no Apache aprovados. Regras fiscais não alteradas; inspeção visual da nova ordem pendente.
- 14/12/2026: corrigida a cor fixa dos valores do rodapé: totais da nota e IBS + CBS usam agora a variável do tema, incluindo amarelo no contraste e verde claro no escuro. Testes UI/frontend e CSS servido pelo Apache aprovados; conferência visual pendente.
- 14/12/2026: preparada a pré-release v0.4.0 com todas as melhorias de navegação, totais comerciais, quantidade e temas. Revisão final do diff concluída; 141 verificações PHP, clientes oficiais, sete suítes JS e sintaxe aprovados no XAMPP. Limites de totais originais, exportação e inspeção visual/axe explicitados no changelog e nas notas da versão.
- 14/12/2026: removida a coluna Valor Total da Nota apenas da tabela; card preservado e total original no rodapé alinhado a Produto. Total IBS + CBS e colunas fixas preservados. Frontend, ícones, UI, sintaxe JS e entrega pelo Apache aprovados; inspeção visual pendente. Ajuste posterior à v0.4.0 ainda não publicado.
- 14/12/2026: tabela compactada com padding horizontal menor, IBS + CBS ajustado ao conteúdo, Status de 84 px e Ações de 104 px. Offsets fixos e cores dos temas preservados. Regressões frontend/ícones/UI e CSS no Apache aprovados; conferência visual pendente. Sem nova publicação.
- 14/12/2026: datas do catálogo em dd-mm-yyyy com validação e conversão para ISO apenas na consulta; botões separados e alcance da API do catálogo esclarecido. Testadas 29 datas dos contratos, isolamento de regime/cálculo e duas consultas reais Regular/Simples via Apache. Oito suítes JS e sintaxe aprovadas; inspeção visual pendente. Sem alteração fiscal ou publicação.
- 14/12/2026: preparada a pré-release v0.4.1 com todas as melhorias de tabela e catálogos. Revisão do diff, 141 verificações PHP, clientes oficiais, oito suítes JS, sintaxe e consultas reais dos dois catálogos aprovados no XAMPP. Changelog, README, auditoria e notas de versão atualizados; pendências visuais/axe e limites fiscais explícitos.
- 14/12/2026: navbar mobile em uma linha, círculo de tema e status compactos, com desktop preservado. Oito suítes JS e sintaxe aprovadas. Edge headless conferiu 45 combinações entre 320 e 760 px; capturas nos três temas inspecionadas. Axe real do cabeçalho mobile sem violações/incompletos nos três temas. Avaliação completa da aplicação e outros navegadores seguem pendentes. Ajuste ainda não publicado.
- 14/12/2026: preparada a pré-release v0.4.2. Revisão integral do diff, 141 verificações PHP, clientes oficiais, oito suítes JS e sintaxe aprovados. Evidências das 45 combinações no Edge e axe real do cabeçalho revisadas; limites de escopo e da aplicação preservados nas notas de versão, changelog e auditoria.
- 14/12/2026: diagnosticados os dois XMLs do usuário: NF-e 55 suportada e NFS-e nacional não suportada. Implementado alerta específico, sem conversão indevida. Upload real de ambos, preservação da sessão/originais e 146 verificações PHP, mais clientes oficiais, aprovados no XAMPP. Suporte funcional à NFS-e permanece pendente de implementação própria e validação; não é tratado como concluído. Sem nova publicação.

- 14/12/2026: aplicada ampliação autorizada para NFS-e nacional, preservando NF-e modelo 55. Testes por etapa, revisão de segurança/precisão, XSD nacionais por versão e instalação conferida. 198 verificações PHP mais clientes oficiais, nove suítes JS e sintaxe aprovados; Edge/axe do modal nos três temas verificados. Ambos os XMLs privados importados via multipart sem alterar originais. A combinação original NFS-e continua recusada pelo motor e duas divergências XSD permanecem registradas; XML fiscal NFS-e não liberado. Escopo e impedimentos em NFSE.md e AUDITORIA.md. Sem commit, tag ou release nesta etapa.

- 14/12/2026: esclarecida a recusa literal de cTribNac com seis dígitos no código-fonte/banco oficiais. Obtido Anexo B oficial com hash; implementada consulta ao subitem apenas para códigos nacionais catalogados, mantendo original, NBS, classificação, indicador e data. Ambas as respostas e o alcance ficam no rastro/aviso. XML privado calculado via Apache no motor real, sem alterar os campos originais; códigos desconhecidos e combinações incompatíveis permanecem bloqueados. Grupos/minuta fiscal e divergências XSD continuam com os limites anteriores. Evidências em integracao/NFSE_VALIDACAO_SUBITEM.md.

- 14/12/2026: preparada a pré-release v0.4.3 com revisão das mudanças NFS-e, 204 verificações PHP mais clientes oficiais, nove suítes JS e lint aprovados. Fontes, hashes, alcance da validação por subitem e bloqueios fiscais documentados; dados privados, binários e schemas baixados excluídos do commit.

- 14/12/2026: CT-e modelo 57 versão 4.00 implementado e testado em Regular/Simples, com tomador e serviço agregado, base exclusiva IBS/CBS, JSON e UI próprios. XML privado passou no XSD original e no fluxo real da tela; 241 verificações PHP mais clientes oficiais, dez suítes JS e lint aprovados. Instalador XSD CT-e executado. Grupos/minuta fiscal permanecem bloqueados e outros modelos/versões não foram liberados. Sem commit/tag/release nesta etapa. Ver CTE.md.

- 14/12/2026: preparada a pré-release v0.4.4 com revisão das mudanças CT-e e repetição de 241 verificações PHP mais clientes oficiais, dez suítes JS e sintaxe PHP/JS. Manifesto e instalador XSD incluídos; documentos privados, schemas baixados, binários e relatórios locais excluídos do commit. Notas registram o alcance do cálculo e o bloqueio da geração fiscal CT-e.

- 15/12/2026: NF3e 66 normal v1.00 implementada no Regular com schemas oficiais instalados, valores/tipos conferidos e confirmação do contexto. Motor Simples recusa 66 (VSN-015), bloqueado explicitamente. Fixture separada válida no XSD e em cálculo real; exemplo enviado rejeitado com explicação e preservação da simulação. 286 verificações PHP mais clientes oficiais, 11 suítes JS e lint aprovados; conferência visual pendente por indisponibilidade do host de navegador. Casos especiais e saída XML fiscal não homologados. Ver NF3E.md; sem publicação.

- 15/12/2026: adicionadas à tabela as colunas CNPJ e nome do emitente, provenientes do documento da operação. CNPJ numérico ou alfanumérico formatado apenas na exibição; ausência permanece traço e CPF não é apresentado como CNPJ. Testes de apresentação cobrem os quatro modelos, escaping e alinhamento dos totais; conferência visual permanece pendente.

- 15/12/2026: implantado histórico persistente em MySQL do XAMPP, separado do histórico de sessão, com snapshot auditável, detalhes somente leitura, emissão/cálculo em horário brasileiro, duplicidade por chave de acesso e desativação lógica. Integração e regressões HTTP executadas com banco isolado de teste, testes de banco com tabela temporária; Puppertino 2.0.0 local/integridade e navegação verificados por DOM simulado. Sidebar reordenada, ícones distintos, cópia de chave e cartões inspirados no iOS; registros anteriores reconhecidos sem migração destrutiva. Revisão visual e acessibilidade reais pendentes devido à indisponibilidade do host do navegador. Ver HISTORICO.md.

- 15/12/2026: histórico recebeu filtros locais, cartões compactos, rodapé compartilhado nos detalhes e fechamento pelo fundo do modal. Testes automatizados: `tests/persistent-history.cjs`, `tests/frontend.cjs`, `tests/header.cjs`, sintaxe JS e PHP. Verificação visual em navegador e arquivos originais das imagens para identidade visual pendentes.

- Identidade visual: favicon e logotipo originais instalados; hashes conferidos e arquivos acessíveis no Apache (HTTP 200). Inspeção visual em navegador pendente.

- Sidebar: logo reduzido e identificação do ambiente e versões reorganizada. A última release publicada fica em `config/version.php`, com indicação de desenvolvimento; as versões Regular e Simples vêm da consulta de status dos motores. Atualizar esse arquivo ao publicar uma nova release. Testes de cabeçalho/sidebar e sintaxe PHP/JS passaram; inspeção visual em navegador pendente.

- Sidebar: marca e navegação aproximadas do topo; rótulo “Área de trabalho” removido. Sintaxe PHP e testes automatizados da sidebar passaram; inspeção visual em navegador pendente.

- Release v0.5.0 (15/12/2026): suíte PHP completa aprovada com motores Regular/Simples reais, validações XSD e histórico MySQL/HTTP isolado; todas as suítes JavaScript aprovadas, incluindo os filtros e a sidebar. Testes simulados permanecem identificados. Revisão visual e axe real do histórico permanecem pendentes.

- Histórico: espaçamentos dos cartões reduzidos e ação Excluir destacada para os temas claro, escuro e contraste. Logo substituído pelo arquivo fornecido; integridade da cópia e acesso HTTP conferidos. Testes de histórico/sidebar passaram; inspeção visual em navegador pendente.

- Datas do histórico posicionadas ao lado da chave quando a largura do cartão permite, com quebra responsiva em cartões estreitos. Testes de histórico e sintaxe JavaScript passaram; conferência visual pendente.

- Logo atualizado com a versão mais recente fornecida; cópia verificada por SHA-256, Apache retornou HTTP 200 e teste da sidebar passou. Conferência visual pendente.

- Cabeçalho reúne título e descrição de cada tela em linguagem simples; títulos repetidos foram removidos, mantendo os botões de ação. Marca menor e sem fundo branco. Testes de navegação, sidebar, histórico, frontend e sintaxe passaram; Apache confirmou a página. Inspeção visual e acessibilidade reais permanecem pendentes.

- Visão geral: removidos botão duplicado de nova simulação e cartões da simulação atual; acesso pela calculadora mantido. Testes frontend e cabeçalho e sintaxe PHP aprovados; inspeção visual pendente.

- Calculadora: botão Limpar simulação movido para o cartão de importação e destacado nos três temas, preservando a confirmação existente. Teste frontend e sintaxe PHP passaram; conferência visual pendente.

- Preparação da v0.5.1: testes de frontend, cabeçalho, histórico e sidebar, além das verificações de sintaxe PHP e JavaScript, aprovados. Verificação visual e acessibilidade reais continuam pendentes.

- 16/12/2026: adicionada leitura NFC-e 65 e BP-e 63 normal, com identificação própria, totais preservados e cálculo exclusivo nos motores oficiais. Pacote XSD BP-e instalado por HTTPS e hash; fixtures fictícias de ambos aprovadas nos schemas. Suíte PHP completa e JavaScript aprovadas; 32 verificações específicas com motores reais. Documentos reais do usuário e revisão visual ainda pendentes. Ver docs/NFCE_BPE.md para escopo e limites.

- 16/12/2026: banco do histórico atualizado por migrações SQL versionadas, IDs BIGINT AUTO_INCREMENT, IDs antigos preservados em legacy_id e verificações de ativo/JSON. Migração local preservou os três registros com hashes/estados conferidos; sem limpeza. Testes de migração em banco descartável, histórico com tabela temporária e HTTP isolado aprovados. SQLs protegidos pelo Apache (403). Ver HISTORICO.md.

- 16/12/2026: abas JSON/manual ocultas (funcionalidades mantidas), área XML centralizada/compacta e com estados de arraste/importação, tabela posicionada após importação. Rodapé compartilhado exibe CBS e IBS nas colunas corretas; nome do emitente abreviado com tooltip e coluna Tomador incluída. Suítes JavaScript e sintaxe PHP aprovadas; testes de alinhamento cobrem 50 itens, busca, paginação, zero e ausência. Revisão visual pendente. A pedido do usuário, calculos foi truncada (zero registros, próximo ID 1); schema_migrations preservada com três versões.

- 16/12/2026 / v0.7.2: coluna CNPJ do tomador inserida antes de Nome do tomador na calculadora e detalhes salvos. CNPJ vem do tomador/destinatário importado; formatação numérica/alfanumérica apenas visual. Ausência permanece traço; CPF não é usado como CNPJ. Testes de frontend, histórico e sintaxe JavaScript passaram; inspeção visual pendente.

- Nomes de emitente/tomador: conteúdo completo preservado nas células e no tooltip; CSS aplica reticências no limite da coluna dimensionada pelo cabeçalho, na calculadora e detalhes do histórico. Testes frontend/histórico e sintaxe JavaScript aprovados; conferência visual pendente.

- 16/12/2026: consulta de versões públicas oficiais, cache e alerta de versão superior; build diferente com número igual é tratado como diferença sem afirmar atualização. Testes de comparação/cache/falha e interface simulados aprovados; consulta real via Apache aprovada. Não instala o motor. Fonte online não atesta versão do pacote offline; inspeção visual pendente. Ver ATUALIZACOES_MOTORES.md.

- 16/12/2026: adicionada tela própria de lote acessível ao lado de Importar XML, com classes Puppertino locais e temas. Fila de até 10 XML/10MB/500 itens, conferência individual reaproveitando calculadora com restauração da simulação anterior e cálculo sequencial nos motores oficiais. Teste HTTP com seis modelos, banco isolado, erros e separação de sessões passou; teste de interface simulado aprovado. Conferência visual e acessibilidade reais pendentes por host de navegador indisponível. Ver IMPORTACAO_LOTE.md.

- Ajuste solicitado: navegação Importar XML/Importar em lote retornou ao estilo de abas com sublinhado, mantendo o destaque vermelho de Limpar simulação. Testes de lote/cabeçalho e sintaxe PHP passaram. Limites iniciais permanecem 10 documentos, 10 MB e 500 itens; conferência visual ainda pendente.

- Ajustes de lote/avisos: capacidade 100 XML com limites totais anteriores, loader circular solicitado e progresso. Alerta de versão restrito a versão numérica superior. Migração 004 aplicada, coluna legada removida e registro existente preservado. Testes de migração, interface e fluxo HTTP com 100 arquivos; conferência visual pendente.

- Validação final destes ajustes: suíte PHP completa aprovada (incluindo migrações, histórico e lote HTTP em banco descartável), todas as suítes JavaScript e lint passaram. Teste de capacidade aceitou 100 XML e rejeitou o 101º; testes de interface verificaram loader durante o processamento e limite no cliente. Nenhuma limpeza adicional do banco foi realizada.

- Coluna Nome do tomador adicionada aos documentos do lote, a partir dos dados importados; ausência permanece traço e tooltip preserva nome completo. Teste de resumo, testes JS do lote e sintaxe PHP/JS aprovados; conferência visual pendente.

- Carregamento em lote centralizado em diálogo modal com fundo fosco, mensagem de aguarde, progresso e interrupção após o documento atual. O diálogo torna o fundo inerte e permanece aberto até finalizar a atualização da fila; Escape não encerra o processamento. Testes JS verificaram abertura/fechamento, bloqueio de cancelamento, processamento de 100 itens e fechamento mesmo quando a atualização da lista falha. Sintaxe PHP/JS aprovada; conferência visual pendente.

- Loader circular passou a usar a cor de destaque do sistema (var(--teal)), acompanhando claro, escuro e contraste. Alteração CSS conferida sem erros de formatação; conferência visual pendente.

- Revisão de Calcular todos pré-seleciona somente classificações com códigos no formato aceito, sem confirmar antes do envio. Lote recebeu filtros por modelo/origem/UF/município e confirmação explícita com parâmetros do grupo; motor calcula cada documento separadamente. Concluídos saem dos filtros; outros grupos e pendências permanecem. Testes de revisão, interface e HTTP com cálculo real em banco isolado aprovados; inspeção visual pendente.

- Diálogos de revisão, edição, memória e histórico agora fecham ao clicar no fundo externo, sem salvar/confirmar. Cliques internos e arraste iniciado dentro não fecham; carregamento do lote permanece protegido. Testes de interação, histórico e revisão e sintaxe JS aprovados; inspeção visual pendente.

- Filtros de grupo: quatro campos com largura igual em uma linha no desktop, duas colunas em telas intermediárias e uma no celular. Asteriscos junto ao texto da label. Sintaxe PHP e testes de lote aprovados; conferência visual pendente.

- Lote: seleção apenas de calculados, pesquisa/filtro e conferência de selecionados em cartões por documento. Dados da operação nas ações da nova conferência e XML original em visualizador; memória técnica oculta, preservada no código. Ações em linha e cores explícitas nos temas. Testes HTTP isolados (seleção/CSRF/original/sessão), frontend, histórico e ícones aprovados; inspeção visual pendente.

- Documentos do lote: ordenação crescente/decrescente nas sete colunas de dados, cabeçalhos com botões e aria-sort. Valores monetários comparados como strings decimais, sem float; ausências permanecem ao final. Testes de valores acima da precisão de Number, frações, texto, direção e preservação da ordem de origem aprovados. Sintaxe PHP/JS aprovada; conferência visual pendente.

- 16/12/2026 — Ações da conferência por item: editar, duplicar (bloqueado para prestação agregada), calcular, baixar XML original e excluir. Salvar explícito no lote é a única gravação em histórico; exige cálculo completo e é idempotente para o mesmo resultado. Mutação invalida cálculos, preserva XML e snapshots anteriores; editor restaura contexto individual. Download valida XSD oficial. Testes JavaScript e HTTP com motor real/banco descartável aprovados. Inspeção visual pendente por indisponibilidade do browser access host.

- 16/12/2026 — Novos envios acumulam no lote; XML repetido exige escolha explícita (adicionar novamente/substituir/cancelar só arquivo). Identificação por hash ou chave/modelo, independente do nome. Substituição valida alvo e limites antes de gravar, bloqueia conferência aberta e preserva demais documentos/histórico. Testes HTTP reais com banco isolado e JS simulados aprovados; validação visual pendente por indisponibilidade do navegador.

- 0.9.9 — Histórico em lista responsiva; documentos salvos ocultos da lista operacional do lote. Rodapés exibem apenas valores e orientação junto à identificação. Testes automatizados aprovados; inspeção visual pendente pela indisponibilidade da ferramenta de navegador.

- 0.9.10 — Histórico carrega os 10 cálculos mais recentes por página via SQL, com filtros globais e controles Puppertino. Respostas atrasadas são ignoradas. Testes automatizados aprovados; inspeção visual pendente pela indisponibilidade da ferramenta de navegador.
