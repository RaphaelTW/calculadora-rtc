# Plano e andamento real — 11/12/2026

Especificação vigente: PHP/XAMPP, HTML/CSS/JS puro, sem frameworks. Pasta: C:/xampp/htdocs/calculadora-tributaria.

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
