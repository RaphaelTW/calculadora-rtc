# Histórico de versões

## [0.14.1] — 2026-12-17

- Esclarece a execução local dos motores e a consulta de atualizações. Corrige o teste do cabeçalho para cobrir o resumo do histórico e sua indisponibilidade.

## [0.14.0] — 2026-12-17

- Visão geral compacta com lista Puppertino, resumo lado a lado, atalhos e fluxo de trabalho. Revisão em desktop/mobile nos três temas e estados de resumo.

## [0.13.0] — 2026-12-17

- Visão geral com resumo do histórico ativo e dos cálculos do dia em Brasília, atalhos para importação individual e em lote, fluxo atualizado e banner compacto. Inspeção visual real pendente.

## [0.12.3] — 2026-12-17

- README atualizado com documentos, histórico e limitações atuais.

## [0.12.2] — 2026-12-17

- Avaliação visual e acessibilidade nos três temas; correções de foco, formulários e layout mobile. Auditoria consolidada e evidências documentadas.

## [0.12.1] — 2026-12-17

- Ocorrências da mesma chave numeradas cronologicamente em todas as páginas e filtros.

## [0.12.0] — 2026-12-17

- Importador próprio de CT-e Simplificado 4.00, individual e em lote, com uma prestação por detalhamento, tomador, percursos, bases, classificações e totais originais preservados. Modelo fiscal 57 separado do discriminador 97 do motor.
- Validação pelos XSDs oficiais de CTeSimp e cteSimpProc, adaptador JSON e identificação nas tabelas, histórico e exportações de simulação. XML fiscal gerado continua bloqueado.
- Impedimento confirmado em chamadas reais: Regular 1.7.3-a286b4b3/V0074 retorna REG-029; Simples 1.0.2-89b6e559 retorna VSN-015. Cálculo do Simplificado ainda não homologado, sem substituição pelo tipo CT-e comum.
- 37 verificações específicas, 21 suítes JavaScript e regressões PHP/HTTP aprovadas. XML autorizado real e conferência visual/axe pendentes. Pedágio fora do escopo; detalhes em docs/CTE_SIMPLIFICADO.md.

## [0.11.0] — 2026-12-17

- Apuração oficial da base IBS/CBS da NFS-e Regular integrada ao editor, com componentes conferidos, prévia, aplicação explícita e rastro do servidor. Restrições de transição preservadas; receita do Simples permanece separada.
- Corrigidos caminhos dos scripts no PHP e adicionada regressão de renderização completa da página.

## [0.10.0] — 2026-12-17

- Formulários guiados substituem JSON avançado: alíquotas efetivas/anexos do Simples, compra governamental, grupos condicionais e dados das partes. Preservação de precisão, valores ausentes e dados importados; atividade consultada no catálogo e parâmetros separados por regime.
- Novos testes de interface simulada e integração real aprovados; inspeção visual/axe dos formulários pendente.

## [0.9.13] — 2026-12-17

- Corrigido envelope XSD próprio para compras governamentais usando TCompraGov oficial. Exportação validada nos casos compatíveis; divergências restantes do validador/motor mantêm bloqueio seguro.

- Ampliados testes de tratamentos especiais: 55 cenários e 407 verificações com motor local, comparações diretas, precisão e bloqueios seguros. Limitações de monofasia, créditos e exportação governamental documentadas.

## [0.9.12] — 2026-12-16

- Corrigida a legibilidade dos botões desabilitados da paginação nos temas claro, escuro e contraste.

## [0.9.11] — 2026-12-16

- Salvar atualiza apenas o cartão existente, preservando a rolagem. Salvar conferência após cálculo também registra o resultado no histórico.
- Testes automatizados aprovados; inspeção visual pendente por indisponibilidade do navegador.

## [0.9.10] — 2026-12-16

- Histórico carrega os 10 cálculos mais recentes por página via SQL, com filtros globais e controles Puppertino. Respostas atrasadas são ignoradas.
- Testes automatizados aprovados; inspeção visual pendente por indisponibilidade do navegador.

## [0.9.9] — 2026-12-16

- Histórico em lista responsiva; documentos salvos ocultos da lista operacional do lote. Rodapés exibem apenas valores e orientação junto à identificação.
- Testes automatizados aprovados; inspeção visual pendente por indisponibilidade do navegador.

## [0.9.8] — 2026-12-16

- Novos envios acumulam no lote. Repetidos permitem adicionar novamente, substituir ocorrência mais recente ou cancelar apenas o arquivo; histórico preservado.
- Testes automatizados aprovados. Inspeção visual pendente por indisponibilidade do navegador.

## [0.9.7] — 2026-12-16

- Editar, duplicar, calcular item, baixar XML validado no XSD e excluir. Histórico do lote gravado somente por Salvar; alterações invalidam cálculos.
- Testes automatizados aprovados. Inspeção visual pendente por indisponibilidade do navegador.

## [0.9.6] — 2026-12-16

- Ordenação crescente/decrescente nas colunas de dados, com comparação decimal sem float e preservação de ausências.
- Testes automatizados aprovados. Inspeção visual pendente por indisponibilidade do navegador.

## [0.9.5] — 2026-12-16

- Seleção de documentos calculados, cartões de produtos e tributos, dados da operação em diálogo, XML original e ações em linha nos temas.
- Testes automatizados aprovados. Inspeção visual pendente por indisponibilidade do navegador.

## [0.9.4] — 2026-12-16

- Revisão, edição e detalhes fecham ao clicar fora, sem salvar ou confirmar dados.
- Clique interno e arraste iniciado dentro não fecham o diálogo. Carregamento permanece bloqueado durante processamento. Testes de interação e regressão aprovados.

## [0.9.3] — 2026-12-16

- Calcular todos pré-seleciona os códigos preenchidos no formato aceito na revisão.
- Dados só são confirmados no envio pelo usuário; códigos ausentes continuam pendentes. Testes verificam ausência de mutação antes da confirmação.

## [0.9.2] — 2026-12-16

- Revisões diferentes com mesmo número e falhas de consulta deixam de gerar aviso no topo.
- Alerta preservado para versão numérica superior no serviço oficial. A fonte online não comprova disponibilidade do pacote offline; atualização continua sujeita à validação da equipe.

## [0.9.1] — 2026-12-16

- Migração 004 remove legacy_id e seu índice, preservando os IDs sequenciais e os cálculos.
- Testes de migração e reexecução aprovados. Para outra instalação, execute scripts/instalar-historico.php. Não há limpeza automática.

## [0.9.0] — 2026-12-16

- Tela própria para até 100 XML mistos, com conferência por documento e restauração da simulação individual.
- Filtros por tipo, origem do endereço, UF e município; confirmação explícita e cálculo separado nos motores oficiais.
- Nome do tomador, controles Puppertino locais e loader central com fundo bloqueado, progresso e interrupção.
- Limites totais mantidos: 10 MB de XML e 500 itens. Testes HTTP em banco isolado e testes JavaScript aprovados.

## [0.8.0] — 2026-12-16

- Consulta automática de versões publicadas no serviço oficial, com cache e aviso para aguardar atualização e validação de compatibilidade.
- Revisões diferentes com o mesmo número não são classificadas como atualização. Falhas de consulta são identificadas. Não instala motores automaticamente.
- Nomes completos de emitente/tomador com reticências pelo limite da coluna e tooltip.
- Testes PHP/JavaScript e consulta real via Apache aprovados; cenários de versão nova são simulados e inspeção visual permanece pendente. Limites da fonte online/offline em docs/ATUALIZACOES_MOTORES.md.

## [0.7.2] — 2026-12-16

- Coluna CNPJ do tomador antes de Nome do tomador, na calculadora e nos detalhes do histórico. Formatação apenas visual; CPF e ausência não viram CNPJ.
- Testes de apresentação e alinhamento aprovados; conferência visual pendente.

## [0.7.1] — 2026-12-16

- Área XML compacta e interativa; entradas JSON/manual ocultas e tabela após a importação.
- Totais CBS/IBS alinhados no rodapé, emitente abreviado com nome completo no tooltip e coluna Tomador.
- Testes de interface, alinhamento, busca e paginação aprovados. Inspeção visual permanece pendente.

## [0.7.0] — 2026-12-16

- Histórico com IDs BIGINT AUTO_INCREMENT e preservação dos identificadores antigos em legacy_id.
- Migrações SQL versionadas com checksums e trava de execução; restrições para ativo/JSON e índice de listagem atualizado.
- Script de limpeza definitiva separado das migrações, sem execução automática. Migração local preservou os três registros existentes; testes de migração, histórico e HTTP isolado aprovados.

## [0.6.0] — 2026-12-16

- Leitura XML NFC-e 65 v4.00 e BP-e 63 v1.00 normal, preservando modelo e totais nativos; cálculo real nos motores oficiais Regular e Simples testado com fixtures fictícias.
- XSD BP-e oficial instalado por manifesto/hash, fixtures dos novos modelos aprovadas em XSD e testes de regressão executados. Limites, instalação e pendências em docs/NFCE_BPE.md.

## [0.5.1] — 2026-12-15

- Histórico mais compacto, datas ao lado da chave quando há espaço e botão de exclusão destacado.
- Logo atualizado; cabeçalho reúne nome e descrição simples de cada tela, com navegação adaptada para celular.
- Visão geral simplificada e botão de limpar simulação movido para o cartão de importação, com destaque nos temas.
- Testes de interface, histórico e navegação aprovados; conferência visual e acessibilidade reais permanecem pendentes.

## [0.5.0] — 2026-12-15

- Histórico com pesquisa por emitente, documento, chave e período, detalhes com totais, fechamento pelo fundo e cartões compactos.
- Identidade visual local, favicon e sidebar reorganizada com versões do projeto e dos motores.

- Histórico persistente local em MySQL, com datas, emitente, totais, versão do motor, detalhes somente leitura e exclusão lógica. O histórico da sessão foi mantido.
- Duplicidade conferida pela chave de acesso, com cópia e identificação visual; registros anteriores só são desativados após confirmação. Biblioteca Puppertino 2.0.0 local aplicada à sidebar; histórico em cartões inspirados no iOS.
- CNPJ e nome do emitente adicionados às linhas da tabela. Ver docs/HISTORICO.md para instalação, testes e limites.


- NF3e normal 66 v1.00: leitura XML/JSON no leiaute oficial NFdet/det/detItem, valores unitário/total separados, unidades oficiais e contexto confirmado.
- Cálculo exclusivamente no motor Regular com tipo 66; Simples bloqueado conforme rejeição real VSN-015. Catálogo, interface, histórico e exportações de simulação adaptados.
- Schemas oficiais NT 2026.004 RTC 1.02 baixados e instalados com SHA-256. Fixture fictícia separada aprovada no XSD e em cálculo real. Exemplo da internet avaliado e rejeitado por divergências estruturais, sem correção automática.
- Ajustes e demais cenários especiais, emissão e XML fiscal NF3e permanecem bloqueados. Conferência visual pendente por indisponibilidade do host do navegador. Detalhes em docs/NF3E.md.

## [0.4.4] — 2026-12-14

- CT-e modelo 57 versão 4.00: importação XML/JSON, tomador próprio, prestação agregada e base IBS/CBS separada da carga, ICMS e valor recebido.
- Cálculo nos motores oficiais Regular/Simples com tipo 57; confirmação do contexto e nova base ao mudar de regime. Interface, catálogo, histórico, totais e exportações de simulação adaptados.
- Instalador e manifesto dos XSD oficiais CT-e com integridade SHA-256. XML privado aprovado no XSD e calculado no motor; regressões NF-e/NFS-e e testes específicos executados. Geração de XML fiscal CT-e permanece bloqueada. Detalhes em docs/CTE.md.

## [0.4.3] — 2026-12-14

- Importação de NFS-e nacional com serviço agregado e contexto próprio, preservando NF-e modelo 55. NBS, indicador, valores e totais nativos em strings decimais, sem converter serviço em produto ou base ISS em base IBS/CBS.
- Cálculo documento 91 nos motores locais Regular/Simples, precedido de validação oficial dos códigos. Confirmações explícitas; mudança de regime limpa a base, sem reutilizar base IBS/CBS como receita do Simples.
- Interface distingue NFS-e, NBS, serviços e regimes; CSV/JSON/simulação e rastreio compatíveis. XML fiscal NFS-e permanece bloqueado enquanto geração e validação não forem homologadas.
- XSD nacionais versionados por manifesto e instalador com SHA-256; testes de segurança, regressão NF-e e integração NFS-e real. Compatibilidade com o catálogo do motor no nível do subitem LC 116, com relação obtida do Anexo B oficial, código completo preservado e rastro das duas validações. O XML privado importa e calcula nesse alcance; o XSD ainda reporta duas divergências. Nenhuma correção automática ou certificação fiscal. Detalhes: [NFS-e](docs/NFSE.md).

## [0.4.2] — 2026-12-14

- Navbar mobile em uma linha: menu, botão circular de tema, status compactos Regular/Simples e atualização das conexões; controles desktop preservados.
- Círculo alterna Claro → Escuro → Contraste, com ícone, nome acessível, preferência salva e sincronização com os botões desktop.
- Estados completos de conexão preservados para leitura assistiva e detalhes. Edge headless validou 45 combinações de largura, tema e estado simulado; axe-core real do cabeçalho mobile passou nos três temas.

Validação final: 141 verificações PHP, testes dos clientes oficiais, oito suítes JavaScript e sintaxe PHP/JS aprovados no XAMPP, incluindo motores reais e XSD dos grupos tributários. Cenários simulados permanecem identificados nos testes.

Pré-release: a verificação real de acessibilidade desta alteração abrange somente o cabeçalho mobile. Avaliação completa da aplicação, tecnologias assistivas e outros navegadores permanecem pendentes; não há certificação de acessibilidade ou homologação tributária. Mantidos os limites de cálculo/exportação em docs/AUDITORIA.md.

## [0.4.1] — 2026-12-14

- Datas dos parâmetros de Classificações tributárias em dd-mm-yyyy, com validação de calendário e conversão ISO apenas no envio às APIs.
- Botões Consultar fonte oficial e Atualizar cache separados; seletor identificado como API do catálogo com explicação de que não altera o regime da simulação.
- Tabela mais compacta, com redução do padding horizontal e das larguras reservadas para IBS + CBS, Status e Ações.
- Removida a coluna Valor Total da Nota das linhas da tabela. Total original mantido no card e no rodapé, alinhado à coluna Produto; IBS + CBS mantém seu alinhamento e colunas fixas.

Validação: 141 verificações PHP, testes dos clientes oficiais, oito suítes JavaScript e sintaxe PHP/JS aprovados. Testadas as datas dos 29 parâmetros dos contratos e duas consultas reais dos catálogos via Apache/XAMPP, Regular e Simples. Cálculos reais e grupos XML passaram pelos motores locais e XSD; cenários simulados seguem identificados.

Pré-release: inspeção visual completa em desktop/mobile e execução real com axe-core permanecem pendentes. O total original da nota não é recalculado após edição. Mantidos os limites fiscais e de exportação descritos em docs/AUDITORIA.md.

## [0.4.0] — 2026-12-14

- Valores do rodapé da tabela acompanham os temas, incluindo amarelo no alto contraste e verde claro no escuro.
- Card Produtos renomeado para Valor Total dos produtos. Primeira linha com Produtos, Nota, Frete e Descontos, seguida pela base e tributos e depois seus detalhamentos; 12 cards após calcular, sem espaço vazio forçado. Nova coluna entre IS e IBS + CBS identificada como valor da nota inteira.
- Quantidade na tabela sem zeros decimais finais: 2.0000 aparece como 2 e 2.5000 como 2,5. Casas significativas e valor original preservados sem conversão para float.
- Valor da nota lido do vNFTot importado, quando presente, ou do ICMSTot/vNF. Total original preservado, sem cálculo local de uma nova nota ou multiplicação pela quantidade de itens.
- Scrolls adaptados aos temas: verde #087D75 no claro, verde claro sobre trilho escuro no modo escuro e amarelo sobre preto no contraste.
- Barra superior permanece visível durante a rolagem, com espaço de navegação ajustado à altura real do cabeçalho.
- Botão circular Voltar ao topo aparece após 300 px de rolagem, usa ícone local e respeita movimento reduzido e navegação por teclado.

Validação: 141 verificações PHP (importação/segurança, cálculo, HTTP e tratamentos), testes dos clientes oficiais, sete suítes JavaScript e sintaxe PHP/JS aprovados. Integrações reais executadas no Apache/XAMPP com os motores locais Regular/Simples e validação XSD dos grupos tributários. Cenários simulados permanecem identificados nos testes.

Pré-release: inspeção visual completa em desktop/mobile e avaliação real com axe-core permanecem pendentes. A coluna Valor Total da Nota repete a referência do documento inteiro; o rodapé não soma essas repetições. Totais originais não são recalculados após alterar itens ou impostos. Controles nativos podem ignorar as cores de scroll da página. Permanecem os limites fiscais e de exportação descritos em docs/AUDITORIA.md.

## [0.3.1] — 2026-12-14

### Correções e interface

- Corrigido o carregamento dos municípios de SP: o distrito de Ibitiúva retornado pelo catálogo oficial não bloqueia mais a lista dos 645 municípios. Entradas de nove dígitos são omitidas com aviso, sem truncar ou remapear códigos.
- Corrigido o corte da primeira letra nos títulos de todas as telas e removido o prefixo Reforma Tributária do cabeçalho.
- Seletor de aparência substituído por botões Claro, Escuro e Contraste, com ícones locais, estado acessível e preferência persistida. Cabeçalho permite quebra de linha em telas menores.
- Barras de rolagem da aplicação padronizadas em #087D75; cores forçadas do sistema preservadas.

### Documentação e validação

- Registrado plano para um possível estudo futuro de reimplementação do motor em PHP, sem alteração da fonte oficial dos cálculos.
- Acrescentados testes de títulos/temas ao CI, regressão do catálogo de SP e teste opcional dos seletores com dados reais das 27 UFs.
- Aprovadas 137 verificações PHP, testes dos clientes oficiais, sete suítes JavaScript e sintaxe PHP/JS. Integrações reais executadas no Apache/XAMPP com os dois motores locais e validação XSD dos grupos tributários.

Importações continuam por XML, JSON ou preenchimento manual. Não foi implementada consulta ou importação pela chave de acesso.

Pré-release: inspeção visual completa em desktop/mobile e avaliação real com axe-core permanecem pendentes. Menus e controles nativos podem não aceitar a cor de rolagem definida por CSS. Permanecem os limites fiscais e de exportação registrados em docs/AUDITORIA.md; esta versão não representa homologação tributária ou certificação de acessibilidade.

## [0.3.0] — 2026-12-11

### Funcionalidades e interface

- Seleção individual, selecionar todos, contador e exclusão em lote confirmada no histórico da sessão.
- Campos obrigatórios sinalizados e validação antes de salvar produtos; placeholders nos formulários.
- Fato gerador em datetime-local editável. Novas simulações usam data/hora de São Paulo; importações preservam a data e o fuso de origem.
- Seletores de UF e município/IBGE com catálogo oficial local, proteção contra respostas atrasadas e recuperação por Testar conexões.
- Ícones locais Phosphor (recomendação do Puppertino), complementados por Bootstrap Icons para JSON/XML, com licenças e manifesto SHA-384.

### Correções e integridade

- Calcular um item preserva resultados compatíveis dos demais; recalcular substitui o resultado sem duplicar totais.
- Cada resultado individual aponta para sua execução original, com payload, resposta, versão, horário e rastreio.
- Consolidação monetária exata em BCMath; alterações de documento, versão, banco ou conexão impedem reaproveitamento incompatível.
- Exclusão em lote valida todos os IDs antes de remover registros, com CSRF, limite de 20 e isolamento por sessão. A simulação atual é preservada.

### Validação e limites

137 verificações PHP de importação/segurança, cálculo, HTTP e tratamentos aprovadas, além dos testes dos clientes oficiais. Suítes JavaScript frontend, sidebar, UI, localidades, ícones e histórico aprovadas. Cálculos e grupos XML testados com motores oficiais locais e XSD; cenários simulados continuam identificados.

Exportações de payload/resposta/rastreio de cálculos individuais retornam um conjunto de execuções originais, em vez de uma resposta consolidada. Para grupos XML e minuta, use **Calcular todos**. A exportação de NF-e completa permanece condicionada ao XSD e à assinatura exigida.

Pré-release: sidebar conferida nos três temas e catálogo de municípios verificado no navegador; a inspeção visual de todos os estados, da lista preenchida no mobile e a execução completa do axe-core continuam pendentes. Não representa certificação de acessibilidade ou homologação tributária. Detalhes em docs/AUDITORIA.md.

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
