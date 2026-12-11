# Histórico de versões

## [0.2.0] — 2026-12-11

### Melhorias

- Colunas IBS + CBS, Status e Ações fixas durante a rolagem horizontal.
- Rodapé alinhado a IBS + CBS com total de todos os itens, preservado ao filtrar e paginar; resultados incompletos identificados como parciais.
- Alertas e confirmações com SweetAlert2, validação com Toastr e carregamento com loader 22 do CSSPortal.
- Bootstrap 6.0.0-alpha.2 local com SRI verificado; dependências com versões, hashes e licenças preservados.
- Temas claro, escuro e alto contraste, preferência local, foco visível e suporte a movimento reduzido.
- Verificação local da tela com axe-core e relatório em Configurações.
- Importação JSON com seletor estilizado, remoção por × no campo, limpeza do texto e download de exemplo compacto.

### Correções e validação

- Eliminado conflito entre os rótulos de confirmação e a classe .check do Bootstrap.
- Corrigida interferência do Bootstrap nos avisos Toastr.
- Novos testes de totalização de 2 e 50 itens, filtros/paginação, temas, notificações, concorrência do loader e integridade das bibliotecas.
- Suíte PHP/XAMPP e integrações reais passaram; verificações frontend, sidebar e UI passaram.

### Limites conhecidos

Pré-release: inspeção visual e execução efetiva do axe-core nos três temas ainda pendentes por falha da ferramenta de controle do navegador. Não há certificação WCAG ou homologação tributária. Permanecem os limites fiscais documentados na auditoria da versão anterior.

## [0.1.0] — 2026-12-11

Primeira prévia pública da Calculadora RTC para execução local em PHP/XAMPP.

### Funcionalidades

- Importação de NF-e modelo 55, NFe/nfeProc, e JSON em formatos documentados.
- Cadastro, edição, duplicação e exclusão de produtos.
- Conferência guiada do local de incidência e das classificações, inclusive em lote.
- Clientes independentes para os motores oficiais offline do Regime Regular e do Simples Nacional.
- Consultas tributárias com contexto, vigência e cache identificado por versão e referência do banco.
- Base manual ou por componentes, cálculo por item/lote, resultados consolidados e memória de cálculo.
- Comparação com tributos originais, histórico temporário e invalidação de resultados após edição.
- Exportações XML de simulação, grupos tributários validados, JSON, CSV, payload e resposta.
- Interface responsiva com menu mobile, tabelas compactas e indicadores de conexão.

### Integridade e segurança

- Valores decimais exatos com BCMath, sem float fiscal.
- Proteções contra XXE, CSRF, XSS, SSRF e fórmulas em CSV.
- Acesso local, diretórios internos protegidos e originais preservados.
- Schemas e contratos identificados separadamente dos binários oficiais.

### Validação e limites

Testes locais reais das duas APIs e comparação de uma operação equivalente com o simulador web. Os cenários simulados são identificados expressamente. A suíte de CI verifica sintaxe e funções de interface; ela não executa os motores tributários.

A minuta completa de NF-e permanece bloqueada quando não satisfaz o XSD oficial, incluindo assinatura obrigatória. Não há transmissão SEFAZ, assinatura digital, homologação universal de tratamentos especiais ou persistência definitiva do histórico. Consulte [a auditoria](docs/AUDITORIA.md).
