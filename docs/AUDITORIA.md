# Auditoria técnica — 11/12/2026

A aplicação foi executada no Apache/XAMPP em http://localhost/calculadora-tributaria/. A revisão abrangeu PHP, JavaScript, rotas, sessão, contratos, precisão decimal e importações/exportações. Não se trata de certificação fiscal universal.

Ambiente: PHP 8.2.12, Apache 2.4.58, MariaDB 10.4.32 disponível mas não utilizado pela aplicação; extensões necessárias presentes. Upload PHP 10 MB, POST 16 MB, memória 512 MB e sessões fora do htdocs. Não foram alteradas configurações globais.

Motores: Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559, banco V0074 de 26/11/2026. O banco ativo corresponde aos downloads oficiais atuais: SHA-256 `507ad38e543894aae1cb69f3d4732df3889faee1760f1c0150c7de5e7d767a25`.

## Ampliação NFS-e nacional — 14/12/2026, após v0.4.2

Esta etapa substitui o impedimento inicial de importação de NFS-e registrado no diagnóstico. Mapeamento e limites detalhados em [NFSE.md](NFSE.md). A consulta por subitem oficial descrita abaixo resolve a recusa literal do desdobramento; o alcance limitado fica explícito. Não se declara homologação fiscal completa.

- Revisados os importadores, normalização, payloads, validação, exportações, rotas e UI alterados, além dos clientes e proteções existentes. DTD/XXE/rede continuam bloqueados; XML original permanece na sessão; parâmetros fiscais saem somente para motores loopback. Nenhum endpoint foi presumido: todos constam dos contratos locais versionados. Os cinco novos GETs de catálogos NFS-e têm lista permitida e validação contratual.
- Dinheiro continua em strings/BCMath; bases ISS, IBS/CBS e receita Simples são separadas. Não há alíquotas padrão ou fórmulas próprias. O cTribNac original é preservado; a consulta por subitem usa apenas a hierarquia obtida do catálogo nacional oficial. A mudança de regime limpa a base na tela. Ausência de tributo/frete não vira zero. Classes, indicador e contexto exigem conferência; a validação oficial da combinação antecede o cálculo e falha de conexão bloqueia o envio.
- Implementado serviço agregado do documento 91. Integrações reais Regular e Simples em cenários sintéticos explícitos coincidiram com respostas diretas dos mesmos payloads; confirmação, indisponibilidade, parâmetros extras, preservação do rastro e retorno à NF-e 55 testados. As alíquotas de exemplo só existem na fixture de teste Simples. O exemplo completo de construção civil do contrato não foi validado, pois seu NBS não foi encontrado pelo catálogo Regular.
- Pacotes XSD oficiais nacionais 1.01/1.02 obtidos por HTTPS, com manifesto de SHA-256. Instalador executado e conferiu todos os arquivos existentes sem alteração; extração limitada à pasta do projeto e recusa de divergências. Validador seleciona schemas 1.00, 1.01 ou 1.02 conforme a versão; rejeitou as fixtures deliberadamente incompletas. Grupos/minuta fiscal NFS-e bloqueados na interface e no servidor; não há XML fiscal novo sem validação.
- Os dois arquivos privados foram enviados por multipart em sessão própria no Apache: NF-e 55 e NFS-e 91 aceitas, com um item cada. Hashes dos arquivos de origem permaneceram iguais. Nenhum XML real foi adicionado ao Git. Na NFS-e original, o XSD reportou duas divergências (CEP e série); a validação literal do cTribNac de seis dígitos foi inicialmente recusada pelo motor. A inspeção posterior do fonte/banco oficiais e do Anexo B esclareceu a relação por subitem LC 116; o cálculo passou com essa validação de alcance explícito e com os campos originais preservados. Proveniência, hashes e condições em [NFSE_VALIDACAO_SUBITEM.md](integracao/NFSE_VALIDACAO_SUBITEM.md). Não houve troca do código do documento ou retirada do código da validação.
- Testes: 28 importação/segurança, 24 cálculo, 91 HTTP, 20 tratamentos e 41 NFS-e (204), mais clientes oficiais/JSON/BCMath. Nove suítes JS e sintaxe PHP/JS aprovadas. A suíte PHP usa motores reais e os XSD instalados; cenários simulados estão identificados. A CI continua somente com sintaxe e funções JS, sem declarar integração tributária real.
- Edge headless com perfil/sessão próprios: NFS-e em mobile, NBS obrigatório, indicador obrigatório, edição, modalidade de base bloqueada, troca Regular/Simples limpando base e revisão de contexto testados nos três temas. Axe-core real do modal NFS-e não encontrou violações automáticas nos três temas; capturas mobile claro e desktop contraste inspecionadas. Artefatos locais ficam em storage ignorado. Isso não certifica acessibilidade completa, outros navegadores ou todos os estados.

Pendências preservadas: validação específica do desdobramento pelo motor, resolver divergências XSD na origem sem modificar documentos assinados, homologar eventual geração fiscal NFS-e e ampliar cobertura de layouts/tratamentos. Nenhuma funcionalidade bloqueada é apresentada como concluída. Teste posterior à correção: Edge headless executou a ação de cálculo da tela com o XML privado, resultado CALCULADO, campos originais intactos e aviso de validação por subitem visível. Nenhum artefato privado foi versionado. Alterações locais, sem nova publicação.

## Evidências

| Área | Resultado |
| --- | --- |
| Importação | NFe/nfeProc, um/múltiplos itens, namespaces, tributos heterogêneos, com/sem IBS/CBS, JSON próprio e JSON NF-e conhecido, upload multipart real: testados |
| Segurança | Rejeição de XXE/DTD, XML/JSON inválidos, CSRF ausente, destinos remotos/userinfo e arquivos internos incluindo .git/config/JAR: testados |
| Código de proteção | Host/loopback, escaping, CSP, cookies Strict/HttpOnly, TLS verificado, sem redirects/proxy de saída, cURL fixado em loopback: revisados |
| Precisão | BCMath, strings monetárias, números grandes, frações e JSON sem float fiscal: testados. Percentual de divergência usa até 8 casas e não interfere nos tributos |
| Cálculos | Execuções reais Regular/Simples, erro isolado por item, indisponibilidade, base por componentes, redução, zero, diferimento, totalização e mudança de vigência: testados |
| IS | Execução real do motor com alíquotas EXEMPLO do contrato em 2027; CALCULO_SIMULADO e avisos preservados. Não atesta alíquotas legais futuras |
| Interface | Dashboard e conexões, importação JSON, cadastro manual em modal, tabela e cálculo pelo Edge: observados no XAMPP |
| Sessão | Edição invalida resultado antigo; histórico mantém recálculos separados; editar como nova limpa origem XML anterior; configuração salva atomicamente no Windows: testados |
| Exportações | JSON reimportável, XML de simulação, CSV, payload, resposta e rastreio via HTTP: testados |
| Grupos XML | Integral, zero, redução, diferimento e IS simulado aprovados pelos tipos XSD oficiais e pelo validador da API; alias de IS tratado conforme depreciação expressa no contrato |
| NF-e completa | Schema exige assinatura. Saída sem validação bloqueada; não se reutiliza assinatura/protocolo do original |
| Ambiente | PHP lint, sintaxe JS e Apache httpd -t: executados |

Suíte final: 99 verificações PHP (22 importação/segurança, 4 codec/conexões, 14 cálculo, 39 HTTP e 20 tratamentos/integração) e 16 verificações JavaScript. Os testes de interpretação com respostas simuladas estão identificados no próprio teste; não substituem execuções reais. Relatórios: `TESTES_FINAL.txt`, `TESTES_FRONTEND.txt`, `LINT_PHP.txt`. O caso XML com protocolo usa documento fictício e não atesta autenticidade criptográfica.

## Comparação com simulador e correções

No simulador web oficial foram escolhidos NF-e, Regular, RS/Porto Alegre, NCM 39269090, CST 000, cClassTrib 000001 e base 200,00 em 11/12/2026. O portal exibiu CBS 1,80, IBS 0,20 e total 2,00. Seu painel Chamadas de API confirmou o POST e o payload. A operação equivalente foi repetida no motor atualizado com os mesmos resultados.

O pacote WSL anterior retornava CBS 22,40 para essa operação e declarava vigências antecipadas para testes. Repetir o payload exato do portal confirmou a diferença. Os downloads oficiais atuais trouxeram o mesmo código e versão nominal V0074, mas banco com outro hash. Executá-los isoladamente resolveu a divergência. Nenhuma alíquota ou dado do banco foi alterado para fazer testes passarem. A instalação anterior foi preservada. O cache inclui o hash do artefato de referência, além da URL, versão e contexto. Veja `artefatos-oficiais.json` e `integracao/MOTOR_OFFLINE.md`.

Outras correções: leitura linear de JSON para reimportar rastreios grandes; datas inválidas/relativas rejeitadas; resultados importados descartados; gravação de itens na sessão; parâmetros duplicados rejeitados; validação de JSON dos grupos condicionais ao salvar; fórmulas CSV com espaços/tabulações neutralizadas; .git protegido; origem XML obsoleta removida ao editar histórico; exportação IS corrigida conforme o contrato e XSD, preservando a resposta original.

## Limites e pendências

- **Minuta de NF-e:** a cópia/substituição dos grupos foi implementada, mas a saída completa permanece bloqueada pela assinatura obrigatória no XSD. Sem assinatura por emissor apropriado, não há NF-e completa validada. Não se declara essa modalidade concluída para uso fiscal.
- Não há assinatura criptográfica, autorização SEFAZ ou implementação de todas as regras de negócio das NTs. XSD não substitui essas validações. As notas atuais, incluindo a NT 2025.002 v1.61 publicada depois do banco do motor, são registradas separadamente; não se presume cobertura de alterações novas pelo motor.
- Monofasia, créditos presumidos, compras governamentais e todos os tratamentos especiais não foram exauridos em testes reais. Retornos e erros do motor permanecem íntegros; NAO_IMPLEMENTADO não vira valor fictício.
- No Simples foi executado o exemplo oficial de NF-e, sem exaurir todos os anexos/atividades/modalidades. Não existe comparador automático entre regimes; cálculos separados permanecem no histórico da sessão.
- Histórico é temporário, até 20 cálculos na sessão. Não há MySQL, login multiusuário ou persistência definitiva. Editar como nova não recupera o arquivo XML da simulação de origem.
- O XSD instalado não certifica leiautes futuros que ainda não contenha. A aplicação bloqueia incompatibilidades e não altera schemas oficiais.
- O helper de motores pressupõe o WSL/Java encontrados nesta máquina. Não foram instalados novos componentes administrativos.

**Estado de entrega:** aplicação disponível e cenários enumerados validados; a conclusão integral do escopo fiscal permanece condicionada às pendências explícitas. Não foi registrada homologação completa ou conformidade universal.


## Correção da conferência após importação

O caso de cinco itens com CST/cClassTrib presentes, mas importados e sem incidência confirmada, foi reproduzido. Calcular todos agora abre uma revisão com escolha explícita do endereço de referência e confirmação dos códigos em lote, preservando classificações diferentes por item. Abrir a revisão não escolhe incidência nem confirma códigos. Alterar UF ou município remove a confirmação anterior. A validação de pré-cálculo não consulta o motor e não requer executar XSD; o botão Validar nota mantém a validação XSD habitual. O backend continua rejeitando pendências.

A revisão foi observada no Edge com os cinco itens do XML indicado pelo usuário. Não foram escolhidos local de incidência ou classificações pelo assistente, nem calculados os documentos reais durante essa verificação. O arquivo original não foi alterado. Regressões automatizadas usam somente dados fictícios.
Ajuste visual posterior: espaçamento compacto restrito à tabela de produtos; removido sufixo de classificação da célula de status, mantendo os dados e a revisão tributária. Testes frontend e validação de sintaxe aprovados.
Menu mobile: eventos de fechar, fundo, navegação, Escape e mudança de breakpoint verificados em tests/sidebar.cjs. O recolhimento desktop foi preservado. PHP/JS sem erros de sintaxe.
Tabela com três colunas finais fixas e total IBS + CBS no rodapé: verificados somatórios BCMath de 2 e 50 itens, independência de busca/paginação, exclusão de IS do total IBS + CBS e sinalização de operação incompleta ou cálculo individual. Testes de cálculo reais existentes e frontend aprovados.
Verificação visual no Edge: rolagem horizontal exercitada na tabela; IBS + CBS, Status e Ações permaneceram à direita, com o consolidado alinhado no rodapé. Nenhum cálculo novo do documento real foi executado nessa inspeção.

### Interface: bibliotecas, temas e acessibilidade — 11/12/2026

- Bootstrap 6.0.0-alpha.2 com ambos os SRI conferidos; SweetAlert2 11.26.26, Toastr 2.1.4, jQuery 3.7.1 e axe-core 4.14.1 locais. Manifesto SHA-384 testado; Git preserva os bytes dos fornecedores. Licenças preservadas. Loader 22 extraído do CSS do fornecedor, sem biblioteca remota em execução.
- Alertas/confirmacões migrados para SweetAlert2; pendências e campos inválidos para Toastr com escapeHtml. Loader suporta operações concorrentes e é suspenso enquanto a confirmação aguarda resposta. Temas aplicam tokens a painéis, tabelas fixas, formulários, diálogos e notificações. Alto contraste usa texto, símbolos e bordas; há foco visível e respeito a movimento reduzido.
- CSP permite estilos inline exigidos pelas bibliotecas; scripts e conexões continuam restritos à própria origem, sem unsafe-eval ou scripts inline. Nenhum documento é enviado a CDNs ou ao axe.
- Validação desta alteração: 97 verificações PHP passaram (22 importação, 16 cálculos, 39 HTTP, 20 tratamentos), mais os testes do cliente oficial; motores reais, Apache e XSD envolvidos. Passaram 23 verificações frontend, regressão do menu mobile e 5 grupos de testes UI (temas, concorrência/confirmações, escape/foco, formato de prompt, hashes).
- **Pendente:** inspeção visual e execução do axe-core em navegador, nos três temas e telas. O controle nativo retornou `failed to activate captured window` e falhou novamente após recuperação. Não há evidência de aprovação WCAG ou de todos os estados visuais. O botão de auditoria está disponível em Configurações. Esta etapa de acessibilidade não está declarada concluída.

### Correção de confirmação de incidência — 11/12/2026

Identificado conflito determinístico: Bootstrap 6 define `.check` com largura/altura de checkbox e appearance:none; o projeto aplicava essa classe a cinco labels. Renomeados todos para `.rtc-check`, preservando layout flex e largura natural do texto. Checkboxes nativos recebem dimensões de 16px, padding zero e flex-shrink zero para evitar compressão. Sintaxe PHP, 23 verificações frontend, cinco grupos UI e regressão sidebar passaram. Inspeção visual permanece pendente; nenhum cálculo foi alterado.
- Ajuste de importação JSON (11/12/2026): controles separados para remover arquivo selecionado e limpar conteúdo colado, sem exclusão do arquivo em disco nem da simulação. Ações com quebra responsiva e margem superior. Sintaxe PHP/JS e regressões frontend/UI passaram; conferência visual pendente.
- Refinamento da entrada JSON: remoção agora por × com nome acessível, visível somente com arquivo selecionado; seletor mantém comportamento nativo e navegação por teclado, com estilo por file-selector-button. Download usa botão de largura intrínseca. Sintaxe PHP/JS e regressões frontend, UI e sidebar passaram; inspeção visual pendente.
- Modal de produto: campos necessários ao fluxo manual marcados com asterisco e required; descrição exigida como identificação de cadastro, CST/cClassTrib com formato, base condicionada à modalidade e grupo IS, vIS no Simples e componentes quando selecionados. Confirmação fiscal continua explícita antes do cálculo. reportValidity bloqueia inclusão antes da alteração dos itens; regressão específica passou, assim como frontend/UI e sintaxe. Inspeção visual pendente.

### Campos obrigatórios e fato gerador — 11/12/2026

- Asteriscos e atributos required no fato gerador/regime; UF, município IBGE e confirmação de incidência obrigatórios no Regular. Campos de exemplo não foram convertidos indiscriminadamente em exigências fiscais; a obrigatoriedade do modal continua condicionada ao regime e à base escolhida.
- Fato gerador usa datetime-local, com segundos e indicação de fuso. O adaptador conserva o timestamp original até edição e recompõe ISO 8601 com o fuso de origem ao editar; em novas simulações o horário vem de America/Sao_Paulo. Não há conversão dependente do fuso do navegador nem substituição da data de XML/JSON importados.
- O horário atual é atribuído somente pela criação explícita de uma simulação (init sem sessão e clear). Document::blank e normalize continuam sem presumir data ausente; uma data apagada não é reposta automaticamente.
- Validação: frontend (28 verificações), sidebar e UI aprovados; suíte PHP real com 44 verificações HTTP, 22 importação, 16 cálculo e 20 tratamentos, mais clientes oficiais. Inclui persistência da data inicial, preservação de importados, ausência mantida pendente, nova simulação, edição em fusos distintos e sincronização do formulário. Sintaxe PHP/JS aprovada. Conferência visual no navegador permanece pendente.

### Local de incidência, placeholders e cálculos individuais — 11/12/2026

- Campos gerados receberam placeholders; exemplos não atribuem valores nem classificações. UFs brasileiras conferidas no endpoint local GET /calculadora/dados-abertos/ufs (a entrada EX do catálogo não é uma UF brasileira). Municípios carregados por GET /calculadora/dados-abertos/ufs/municipios?siglaUf=UF, contrato OpenAPI e respostas reais conferidos. Nenhuma UF implica município/capital: a escolha da cidade define o código IBGE. Mesma seleção na revisão; importados mantêm código e confirmação até mudança explícita. Falha de catálogo exibe motivo, respostas atrasadas são ignoradas e troca de UF exige nova cidade/confirmação.
- Corrigida substituição do resultado ao calcular item: API retém resultados anteriores apenas para o mesmo fingerprint do documento, versão do motor, referência de banco e conexão. Totais consolidados em BCMath, sem duplicação em recálculo; alteração de documento ou contexto impede reaproveitamento. Resultado novo com falha substitui o resultado do item da execução, sem manter imposto antigo como válido.
- Cada item preservado referencia sua execução original (payload, resposta, rastreio e horário); somente execuções ainda referenciadas são retidas. Exportações de payload/resposta/rastreio de individuais entregam um conjunto de execuções, identificado como tal. A resposta mais recente e seus totais oficiais não são apresentados como resposta consolidada. XML de grupos e minuta exigem Calcular todos, com lote oficial e validação XSD. Memória por item mostra a execução correspondente.
- Testes: 24 cálculos, 55 HTTP, 22 importação/segurança, 20 tratamentos, clientes reais, frontend (28 verificações), sidebar, UI e localities.cjs (5 grupos). Cenários incluem dois plays seguidos, recálculo sem duplicação, lote seguido de play, nova versão/contexto, persistência na sessão, exportações auditáveis, bloqueio de grupos para consolidação individual e catálogos reais SP/RS/DF. Catálogos de municípios retornaram os códigos 3554102, 4314902 e 5300108.
- Verificado no motor REAL: cenário 000001 com base manual 200 e valor comercial 999, sem NCM, resultou CBS 1.80. Isso descreve esse contrato/cenário; não autoriza omitir NCM ou dados comerciais exigidos pelo enquadramento ou por documento fiscal. Modo por componentes usa o grupo oficial; nenhuma fórmula tributária local acrescentada.
- Inspeção visual continua pendente: nova tentativa do navegador retornou The browser access host is unavailable. Não há nova evidência de auditoria visual/axe-core.

### Ícones da interface — 11/12/2026

- Substituídos caracteres usados como ícones na sidebar, ações da tabela, menus, fechamento, atualização, upload, adição, paginação, links externos, ordenação e indicadores de status. A biblioteca principal é Phosphor Icons Core 2.1.1 (Regular), recomendada pela documentação de ícones do Puppertino; Bootstrap Icons 1.13.2 complementa JSON/XML. CSS do framework Puppertino não foi carregado.
- SVGs oficiais selecionados em assets/vendor/icons, licenças MIT e manifesto SHA-384 preservados. Máscaras locais com currentColor acompanham os temas. Sem CDN, fonte de ícones ou código externo em execução. Controles mantêm nomes acessíveis; ícones decorativos têm aria-hidden e paginação recebeu rótulos explícitos.
- Testes icons.cjs: hashes e origem dos SVGs, ausência de scripts e referências externas nos arquivos, resolução dos caminhos CSS, seis links da sidebar e cinco ações com nomes acessíveis. Frontend, UI, sidebar e localidades passaram. PHP/JS válidos; Apache serve CSS e SVGs (image/svg+xml) com HTTP 200.
- Conferência visual não concluída: o acesso nativo ao Edge voltou a responder e permitiu leitura da árvore acessível. A sessão apresentou um seletor de arquivos aberto; a captura visual foi interrompida pelo usuário com Escape. Nenhuma confirmação tributária, importação ou exclusão foi executada nessa conferência.

### Recuperação do catálogo de municípios — 11/12/2026

- Reproduzido erro de conexão: os dois motores estavam parados, confirmado pelo status da aplicação. Iniciados com o script existente scripts/iniciar-motores.ps1 em segundo plano; Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559 voltaram a responder, banco V0074. Nenhuma configuração global alterada e nenhum endpoint presumido.
- Testar conexões agora tenta novamente os catálogos de municípios quando o Regular responde, preservando UF, município e confirmação. A mensagem de falha orienta a recuperação por esse botão. Teste automatizado cobre indisponibilidade seguida de recuperação sem alteração do código selecionado.
- Verificação real pelo Apache: catálogos SP (646 entradas), RJ (92), CE (184) e RS (497). A contagem descreve o banco oficial local consultado. Clientes oficiais, testes frontend/UI/sidebar/localidades e hashes de ícones aprovados.
- Conferência no Edge: indicadores passaram a conectado; UF RJ carregou a lista com nomes e códigos IBGE, incluindo Angra dos Reis, Niterói, Petrópolis e Rio de Janeiro. Seleção de teste devolvida ao estado vazio e página atualizada sem confirmar incidência, importar ou calcular documentos. A sidebar continuou visível. A tabela atual estava sem itens, portanto as ações por linha não tiveram nova inspeção visual. Houve interferência de uso simultâneo antes da recuperação do controle.
- O catálogo continua dependente do motor Regular: não foi introduzido fallback com dados ou municípios presumidos. O script de inicialização foi executado novamente e reconheceu os dois serviços ativos, sem duplicá-los.

### Seleção e exclusão em lote do histórico — 11/12/2026

- Histórico com checkbox por cálculo, Selecionar todos, estado parcial (indeterminate), contador acessível e Excluir selecionados desabilitado sem seleção. A confirmação SweetAlert2 informa a quantidade e permite cancelar sem perder a seleção. Exclusão individual mantida. Layout usa os tokens dos temas e reorganiza ações no mobile.
- POST history-delete aceita lista explícita de 1 a 20 IDs; mantém compatibilidade com id individual. Valida tipo, formato, existência e escopo da sessão antes de remover qualquer registro; IDs repetidos contam uma vez. Não há comando irrestrito para apagar tudo: a seleção total envia os IDs apresentados. CSRF continua obrigatório.
- Testes HTTP reais em sessão própria de teste: seleção parcial, permanência dos não selecionados, exclusão total, compatibilidade individual, IDs duplicados, lista vazia/tipo incorreto/excesso, lote com ID inexistente sem exclusão parcial, isolamento entre sessões, CSRF e preservação do documento/cálculo atuais. 71 verificações HTTP aprovadas.
- tests/history.cjs aprovado (6 grupos): markup e escaping, estado vazio, selecionar/desmarcar todos, estado parcial, contador, cancelamento, lote único e exclusão individual. Regressões frontend, UI, sidebar, localidades e ícones aprovadas; sintaxe PHP/JS válida. CI inclui o teste novo.
- No navegador, a sessão do usuário estava sem registros; foi conferida a mensagem vazia e a nova orientação. Não foram criados nem excluídos registros na sessão do usuário. A aparência da lista preenchida e das seleções no mobile não teve nova inspeção visual; comportamento validado por testes automatizados.

### Verificação para publicação v0.3.0 — 11/12/2026

137 verificações PHP (22 importação, 24 cálculo, 71 HTTP, 20 tratamentos), clientes oficiais e seis suítes JavaScript aprovados novamente no estado preparado para publicação. Sintaxe PHP/JS e diff sem erros. Ambos os motores ativos nas versões registradas. Revisão do lote do histórico, preservação de execuções individuais e restrição de XML concluída no código e nos testes. Mantidos os limites visuais e de acessibilidade já documentados; distribuição como pré-release.

### Recuperação operacional após indisponibilidade — 14/12/2026

- Status pelo Apache confirmou Regular e Simples desconectados. Executado o script existente scripts/iniciar-motores.ps1, sem alteração de configurações globais ou de código tributário.
- Após inicialização, ambos responderam conectados: Regular 1.7.3-a286b4b3, Simples 1.0.2-89b6e559, banco V0074. tests/clients.php aprovado (JSON exato, BCMath e versões reais).
- O diagnóstico confirma a indisponibilidade dos processos; a causa de sua parada não foi determinada. O iniciar.bat atual abre a aplicação e orienta iniciar os motores separadamente. Nenhum documento do usuário foi importado, alterado ou calculado nesta recuperação.

### Cabeçalho e registro de migração futura — 14/12/2026

- Registrado docs/PLANO_MIGRACAO_MOTOR_PHP.md como possibilidade futura. Contém motivação, escopo tributário, precisão monetária, equivalência, manutenção, critérios de hospedagem e limites. Não implementa port nem altera a fonte oficial dos cálculos.
- Corrigido o corte da primeira letra de todas as telas: route ainda descartava um caractere do texto do link, remanescente dos antigos ícones Unicode. O título usa agora o texto completo da navegação. Removido o prefixo Reforma Tributária do cabeçalho.
- Substituído o label/select por grupo de botões Claro, Escuro e Contraste, com ícones Phosphor locais, indicação aria-pressed, foco de teclado e preferência persistida. Cabeçalho reorganizado em linha com quebra responsiva; nomes longos podem quebrar linha sem perda de texto. O relatório axe consulta o tema ativo, preservando a integração após a remoção do select.
- Adicionados sun, moon e circle-half do Phosphor Core 2.1.1, com hashes SHA-384 e licença existente. CSS/JS próprios continuam locais; ui.js recebe versão por filemtime para evitar cache de código que procurava o select removido.
- tests/header.cjs aprovado (4 grupos): seis rotas com título completo, markup dos controles, troca dos três temas/estado ativo, persistência e integração do relatório axe (axe simulado neste teste). Regressões frontend, sidebar, UI, histórico, localidades e ícones aprovadas; sintaxe PHP/JS válida. Conferência visual desktop/mobile e avaliação real com axe nesta alteração permanecem pendentes.

### Correção do catálogo SP e barras de rolagem — 14/12/2026

- Reproduzido o erro de SP na validação do cliente. A resposta real do motor contém 646 entradas: 645 códigos municipais de sete dígitos e Ibitiúva, código 353950910 de nove dígitos. A Prefeitura de Pitangueiras identifica Ibitiúva como distrito: https://pitangueiras.sp.gov.br/dados-da-cidade%E2%80%8B/ . O mapa do IBGE também registra esse geocódigo como distrital: https://geoftp.ibge.gov.br/cartas_e_mapas/mapas_para_fins_de_levantamentos_estatisticos/censo_demografico_2010/mapas_municipais_estatisticos/sp/pitangueiras_v2.pdf .
- A normalização do cliente separa as entradas de nove dígitos, preserva o catálogo original e permite selecionar os municípios de sete dígitos. Não corta códigos, não converte distrito para município e não presume outro local de incidência. A interface informa a omissão. Catálogo vazio, código malformado, nome ausente e códigos municipais duplicados continuam bloqueados.
- A verificação anterior de SP no teste HTTP comprovava a existência de um município, sem passar o conjunto completo pela validação do cliente. Acrescentada regressão para a mistura município/distrito e teste real opcional tests/localities-real.cjs, que consulta o PHP com sessão própria e aplica o normalizador às 27 UFs.
- Validação: teste real das 27 UFs aprovado; SP resultou em 645 opções municipais e uma exclusão distrital. Regressões frontend, UI, sidebar, localidades, ícones, histórico e cabeçalho aprovadas. Sintaxe JS e serviço HTTP dos recursos atualizados verificados.
- Barras de rolagem do documento e contêineres usam polegar #193a3d, trilho claro e regras padrão scrollbar-color e WebKit para ambos os eixos. O modo de cores forçadas do sistema mantém suas cores nativas. Menus/painéis nativos controlados pelo sistema operacional podem não aceitar o CSS da página. Aparência visual dos scrolls em diferentes navegadores permanece pendente de inspeção manual.
- 14/12/2026: a pedido do usuário, a variável global dos scrolls foi alterada de #193a3d para #087D75. CSS atualizado confirmado por HTTP no Apache; trilho e comportamento de cores forçadas preservados.

### Validação para publicação v0.3.1 — 14/12/2026

- Revisado o diff de produção: alterações restritas ao cabeçalho, temas, ícones, barras de rolagem e normalização do catálogo de municípios. Nenhuma mudança nos serviços PHP de cálculo, precisão monetária, clientes oficiais ou exportação fiscal. Não foi implementada consulta/importação pela chave de acesso; a funcionalidade foi descartada pelo usuário.
- Executado testar.bat no Apache/XAMPP: 22 verificações de importação/segurança, 24 de cálculo, 71 HTTP e 20 de tratamentos (137), além dos testes dos clientes/JSON exato/BCMath. Aprovados com motores oficiais Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559. Grupos tributários passaram por XSD local e validador oficial; minuta completa sem assinatura continuou bloqueada. Cenários simulados permanecem identificados nos testes.
- Sete suítes JavaScript aprovadas: frontend, sidebar, UI, localidades, ícones, histórico e cabeçalho. Sintaxe PHP/JS e integridade dos SVGs/bibliotecas locais aprovadas. O teste de acessibilidade do cabeçalho utiliza axe simulado e não equivale a uma avaliação real da tela.
- Executado tests/localities-real.cjs com sessão de teste própria e catálogo real das 27 UFs: todas aprovadas. SP ofereceu 645 códigos municipais e omitiu o registro distrital de nove dígitos, preservando a resposta de origem.
- Preparados changelog e notas da pré-release. Inspeção visual completa nos navegadores/desktop/mobile e execução real do axe-core continuam pendentes; não se declara homologação fiscal ou certificação de acessibilidade. A migração para PHP está apenas documentada como possibilidade futura, sem substituição dos motores oficiais.

### Navegação durante a rolagem e cores por tema — 14/12/2026

- Mantido #087D75 sobre #e7efef no tema claro. No escuro, o polegar usa o verde do tema (#64d8c7) sobre #203141; no contraste, amarelo #ffe600 sobre preto. Regras aplicadas ao documento, contêineres e eixos; cores forçadas do sistema preservadas.
- Cabeçalho com position:sticky, top:0 e camada acima das tabelas, abaixo do menu mobile e seus overlays. Permanece no fluxo do documento; ResizeObserver e resize atualizam a altura usada no scroll-padding, inclusive com quebra de linha.
- Botão circular de 44 px aparece após 300 px de rolagem. Ícone reutiliza SVG local já verificado. Clique devolve foco ao conteúdo e volta ao topo com animação apenas se o usuário não solicitar movimento reduzido. Botão é ocultado durante o menu mobile e ao retornar ao início.
- Testados aparecimento/ocultação no limite de rolagem, restauração de página, foco, movimento reduzido e atualização da altura do cabeçalho. Sete suítes JS, sintaxe JS/PHP e integridade dos ícones aprovadas. Conferidos por HTTP no Apache o HTML, CSS dos temas/cabeçalho e JavaScript atualizados.
- Alterações limitadas à interface, sem mudanças fiscais ou de integração. Não houve nova execução da suíte fiscal por esse ajuste. Conferência visual desktop/mobile e axe real seguem pendentes; verificações de comportamento acima usam DOM simulado. Commit/tag/release não realizados nesta etapa.
- Ajuste após imagem do usuário: o botão sobrepunha ações da tabela. Movido para 6 px da borda útil e reservado espaço lateral de 60 px no conteúdo, mantendo 10 px entre o botão de 44 px e os painéis. A regra também vale no mobile e soma a área segura do dispositivo. Alteração apenas em CSS; teste do cabeçalho e entrega do CSS atualizado pelo Apache aprovados. Posicionamento ainda sem inspeção visual no navegador.

### Totais comerciais importados nos cards e na tabela — 14/12/2026

- Conferido o XSD oficial local PL010g v1.03: ICMSTot/vProd identifica os produtos; ICMSTot/vNF identifica o total da NF-e; total/vNFTot considera IBS, CBS e IS por fora. O importador já preservava esses campos em sourceTotals como texto. A interface usa vNFTot quando o campo existe, ou vNF no leiaute anterior, sem reconstruir regras de totalização. Campo novo malformado não provoca fallback silencioso para o legado.
- Card Produtos renomeado para Valor Total dos produtos; antes do cálculo usa o total original importado disponível, e após o cálculo conserva a soma comercial existente em BCMath. Card Valor Total da Nota mostra o total original, identificado como não recalculado, na última coluna da linha. Não há duplicação do antigo card Não determinado.
- Coluna Valor Total da Nota posicionada entre IS e IBS + CBS conforme imagem do usuário. Cada linha exibe a mesma referência da nota inteira, com identificação no cabeçalho e descrição; não é o valor individual do produto. Rodapé exibe esse total uma única vez, sem somar repetições. Colunas fixas de impostos/status/ações e alinhamento do rodapé preservados; colspan acompanha a estrutura da tabela.
- Leitura monetária aceita strings decimais sem conversão para float, preserva zero e precisão e mantém ausências/valores incompatíveis como não informados. Não soma frete, produtos ou impostos para inventar vNF/vNFTot. XML original, exportações fiscais e serviços de cálculo não foram alterados.
- Testes de interface cobrem cards antes/depois de calcular, precedência vNFTot/vNF, zero, ausência, dado malformado, valores além de float, posição da coluna, alinhamento, 50 itens, busca/paginação e estado vazio. Fixtures sintéticas para vNFTot estão identificadas nos testes; não atestam autorização fiscal do documento.
- Validação final: sete suítes JS, sintaxe PHP/JS e testar.bat aprovados. São 25 verificações de importação/segurança, 24 de cálculo, 72 HTTP e 20 de tratamentos (141), além dos testes de clientes/BCMath/JSON exato. Motores locais reais Regular/Simples e validações XSD de grupos aprovados; cenários simulados seguem identificados. Apache confirmou a entrega dos totais comerciais em strings e dos recursos atualizados. Inspeção visual desktop/mobile dos novos cards/coluna continua pendente. Alterações desta etapa ainda não publicadas.

### Diagnóstico de XML NF-e versus NFS-e — 14/12/2026

- Comparados os arquivos fornecidos pelo usuário, sem publicar seu conteúdo: sobe.xml tem raiz nfeProc no namespace http://www.portalfiscal.inf.br/nfe e importa como modelo 55; nao-sobe.xml tem raiz NFSe no namespace http://www.sped.fazenda.gov.br/nfse. Trata-se de outra família de documento, e não de uma variante de NFe/nfeProc. Identificação de tipo não atesta validade fiscal, assinatura ou conformidade XSD da NFS-e.
- Escopo atual confirmado no importador e no modelo: somente NF-e 55. Documentação oficial própria da NFS-e consultada em https://www.gov.br/nfse/pt-br/biblioteca/documentacao-tecnica . Não foram presumidos mapeamentos, códigos, incidência ou regras para converter o documento de serviço em NF-e. Suporte funcional à NFS-e continua ausente, exigindo implementação específica e validação dos contratos/schemas pertinentes.
- Adicionado alerta específico para a raiz/namespace nacional de NFS-e, ainda como erro 422. Parsing seguro, bloqueio de DTD/entidades/rede e verificações normais de NF-e preservados; detecção ocorre depois do parser seguro. Não houve implementação de cálculo/importação de NFS-e nem troca de namespace dos arquivos.
- Testes sintéticos de identificação com/sem prefixo, DTD anterior à identificação, HTTP 422 e preservação de documento/cálculo passaram. Os dois arquivos reais também foram enviados por upload ao Apache, em sessão própria: NF-e importada com um item, NFS-e rejeitada com o alerta específico e documento anterior preservado. Hashes antes/depois confirmaram que ambos os arquivos originais ficaram intactos. Arquivos privados não foram adicionados ao repositório nem enviados a serviços externos; o teste não calculou seus tributos.
- Executado testar.bat: 28 verificações de importação/segurança, 24 de cálculo, 74 HTTP e 20 de tratamentos (146), além dos clientes oficiais/BCMath/JSON exato, todos aprovados no XAMPP com motores locais. Validação XSD dos grupos NF-e preservada; casos simulados identificados. Sintaxe PHP aprovada. Não se declara a NFS-e importável ou homologada; o impedimento funcional permanece explícito. Alterações ainda não publicadas.

### Validação para publicação v0.4.2 — 14/12/2026

- Revisado o diff completo: navbar, apresentação dos status, controles de tema, testes e documentação. Nenhuma alteração de serviços PHP de cálculo, contratos, precisão monetária ou exportação fiscal. Textos dos status no HTML são fixos/escapados; detalhes de versão/erro continuam como texto no title. Configurações locais, documentos privados, logs e artefatos do navegador ficam fora da publicação.
- Executado testar.bat no XAMPP: 25 verificações de importação/segurança, 24 de cálculo, 72 HTTP e 20 de tratamentos (141), mais clientes oficiais, BCMath e JSON exato, todos aprovados. Motores reais Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559; grupos tributários aprovados no XSD local e validador oficial. NF-e completa sem assinatura permanece bloqueada; cenários simulados identificados.
- Oito suítes JS e sintaxe PHP/JS aprovadas. Revisadas as evidências reais de Edge headless descritas abaixo: 45 combinações mobile, três capturas inspecionadas, controles desktop preservados e axe real do cabeçalho sem violações/incompletos nos três temas.
- Preparados README, changelog e notas da pré-release v0.4.2. Os testes reais de apresentação usam estados de conexão simulados no DOM; não simulam resultados fiscais. A avaliação com axe é limitada ao cabeçalho, não certifica a aplicação inteira. Outros navegadores, tecnologias assistivas e validação completa das demais telas continuam pendentes.

### Navbar mobile em uma linha — 14/12/2026

- Até 760 px, cabeçalho sem quebra de linha: menu, botão circular dos três temas, status Regular/Simples e atualizar conexões. Título da tela e sufixos de status ficam visualmente ocultos, preservados para leitura assistiva; nome da página continua no conteúdo. Nome e ícone indicam a conexão, sem depender apenas de cor. Desktop conserva título, três botões e status completos.
- Círculo reutiliza SVGs locais, informa tema atual/próxima ação, aplica e salva a preferência imediatamente e sincroniza aria-pressed dos controles desktop. Menu, círculo e atualizar têm área de 44 px.
- Testes unitários cobrem ciclo, ícone, nome acessível, persistência, sincronização desktop e estados/detalhes de conexão. Oito suítes JS e sintaxe PHP/JS aprovadas; sem mudança de serviços de cálculo ou fórmulas fiscais.
- Edge headless em sessão/perfil próprios: 320, 360, 390, 480 e 760 px × três temas × três estados (45 casos). Estados verificando/conectado/indisponível simulados no DOM, sem parar motores. Todos os controles ficaram alinhados em uma linha, sem sobreposição ou saída da viewport; cabeçalho de 64 px. Em 1440 px, círculo oculto, título e seletor desktop visíveis.
- Inspecionadas capturas reais de 360 px nos três temas. Axe-core real, limitado ao cabeçalho mobile e às tags WCAG 2 A/AA e 2.1 AA: nenhuma violação ou verificação incompleta nos três temas. Isso não certifica a aplicação inteira nem substitui avaliação assistiva/manual. Outros navegadores e avaliação completa das demais telas seguem pendentes.
- Artefatos locais não versionados em storage/navbar-check-zA9B9m/: report.json e três PNGs. Perfil temporário de teste encerrado/removido, sem usar a sessão do usuário. Suíte fiscal não repetida por este ajuste de interface. Alterações ainda não publicadas.

### Validação para publicação v0.4.1 — 14/12/2026

- Revisado o diff completo: interface, testes, CI e documentação; nenhuma alteração dos serviços PHP de cálculo, contratos OpenAPI, precisão monetária ou exportação fiscal. Configurações locais, documentos de usuários, logs e relatórios gerados continuam fora da publicação.
- Executado testar.bat: 25 verificações de importação/segurança, 24 de cálculo, 72 HTTP e 20 de tratamentos (141), mais testes dos clientes, BCMath e JSON exato, todos aprovados. Apache/XAMPP com motores reais Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559. Grupos tributários aprovados no XSD local e validador oficial; NF-e completa sem assinatura continua bloqueada. Cenários simulados permanecem identificados nos testes.
- Oito suítes JS e sintaxe PHP/JS aprovadas. Teste novo de catálogo cobre 29 parâmetros de data dos contratos versionados, isolamento da simulação e respostas atrasadas. Modo real opcional executado com sessão própria e duas consultas aos motores Regular/Simples via Apache, aceitando as datas convertidas para ISO.
- Preparados README, changelog e notas da pré-release v0.4.1. Testes de interface usam DOM/respostas simulados; consultas reais dos catálogos estão discriminadas. Inspeção visual completa, estados longos das colunas compactas e execução real com axe-core continuam pendentes. Não há certificação de acessibilidade ou homologação tributária.

### Datas e seletor de API dos catálogos — 14/12/2026

- Conferidos os GETs de catálogos nos contratos docs/openapi/local-regular.json e local-simples.json: 29 parâmetros em formato date, incluindo dataOcorrenciaFatoGerador. Esses campos passam a mostrar dd-mm-yyyy em inputs de texto com placeholder, padrão, teclado numérico e limite de dez caracteres. A data inicial vem do fato gerador existente, sem novo fuso ou data atual presumidos.
- Conversão brasileira → ISO restrita à montagem dos parâmetros da consulta. Validação de calendário, anos e bissextos sem Date.parse; obrigatoriedade segue o contrato. Datas inválidas ou obrigatórias vazias bloqueiam a consulta e identificam o campo. Datas opcionais vazias são omitidas. O fato gerador do documento e os valores fiscais não são reformatados nem alterados.
- Seletor identificado como API do catálogo, com texto acessível esclarecendo o alcance. Troca da API/consulta limpa resultados anteriores; resposta atrasada de outra API/path é ignorada. O regime e cálculo da simulação permanecem preservados. Botões agrupados em flex com gap de 10 px e quebra em telas pequenas.
- Novo tests/catalog.cjs: calendário/bissextos, 29 campos dos contratos reais, ISO no payload, cache, obrigatoriedade, opcionais, isolamento da simulação e resposta atrasada. Testes normais usam DOM/respostas simulados; CI inclui essa suíte. Modo opcional RTC_TEST_CATALOG_REAL=1 executado e aprovado com sessão própria no Apache: consulta real de situações CBS/IBS no Regular e atividades no Simples, ambas aceitando a data convertida. Nenhum tributo calculado por esse teste.
- Oito suítes JavaScript, sintaxe JS/PHP e recursos servidos pelo Apache aprovados. Sem alteração de serviços PHP, contratos ou fórmulas fiscais; não houve nova execução da suíte fiscal completa nesta etapa. Conferência visual nos navegadores e axe real permanecem pendentes. Alterações ainda não publicadas.

### Compactação das colunas da tabela — 14/12/2026

- Reduzido padding horizontal das células de 7 para 4 px e para 2 px nas três colunas fixas. Removida a largura mínima reservada de 120 px para IBS + CBS: a coluna usa largura preferencial de 1%, respeitando o tamanho intrínseco do cabeçalho, rodapé e valores sem limite máximo ou corte monetário.
- Status reduzido de 145 para 84 px e Ações de 118 para 104 px, suficientes para os cinco botões existentes de 20 px mais padding. Offsets sticky seguem calculados pelas mesmas variáveis, e a grade usa essas dimensões também no mobile. Títulos completos dos estados e ações preservados.
- Regressões frontend, ícones e UI aprovadas; CSS compacto conferido pelo Apache. Sem alterações de valores, cálculo ou PHP. Inspeção visual de espaçamento/estados longos nos navegadores permanece pendente; não foi repetida a suíte fiscal por essa alteração de CSS. Ajuste ainda não publicado.

### Ajuste do total da nota na tabela após v0.4.0 — 14/12/2026

- Por solicitação do usuário, removida a coluna Valor Total da Nota do cabeçalho e das linhas. Mantidos o card e o total original no rodapé, agora sob a coluna Produto. IBS + CBS permanece na sua coluna fixa; espaços e colspan derivados dos índices das colunas, sem totalização adicional.
- Ajustado o rótulo geral do rodapé para Totais da operação, pois ele contém o total original da nota e o total dos impostos. Removido CSS do subtítulo da coluna excluída.
- Testes frontend verificam ausência da coluna e da repetição por item, alinhamento efetivo do rodapé com Produto e IBS + CBS, 22 colunas, 50 itens, busca, paginação e estado vazio. Card da nota e valores monetários preservados. Frontend, ícones, UI, sintaxe JS e recursos servidos pelo Apache aprovados.
- Alteração apenas de apresentação, sem serviços PHP, fórmulas fiscais ou exportações alterados. Não houve nova execução da suíte fiscal por esse ajuste. Testes da tabela usam DOM simulado; inspeção visual do novo posicionamento permanece pendente. Ajuste ainda não publicado.

### Validação para publicação v0.4.0 — 14/12/2026

- Revisado o diff integral: somente interface, testes e documentação. Não houve alteração dos serviços de cálculo, clientes, contratos OpenAPI ou exportação fiscal. Valores originais continuam separados dos tributos recalculados; dados fiscais privados, configurações locais, logs e relatórios gerados permanecem excluídos da publicação.
- Executado testar.bat: 25 verificações de importação/segurança, 24 de cálculo, 72 HTTP e 20 de tratamentos (141), além dos testes dos clientes oficiais, BCMath e JSON exato. Aprovados no Apache/XAMPP com Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559. Grupos tributários passaram no XSD local e validador oficial; NF-e completa sem assinatura permaneceu bloqueada. Cenários simulados estão identificados nos testes.
- Sete suítes JavaScript e sintaxe PHP/JS aprovadas; integridade das bibliotecas/ícones locais preservada. Os testes de comportamento da interface usam DOM simulado, e o teste do relatório de acessibilidade usa axe simulado.
- Preparados README, changelog e notas da pré-release v0.4.0. Inspeção visual completa em desktop/mobile e execução real de axe-core permanecem pendentes. Não há declaração de certificação de acessibilidade ou homologação tributária. Total da nota é referência original importada e não é totalização fiscal de uma nota modificada.

### Cores dos valores no rodapé — 14/12/2026

- Identificada cor fixa #087d75 em .products-panel tfoot strong, que impedia os totais da nota e IBS + CBS de acompanharem o tema. Substituída por var(--teal): verde no claro, verde claro #64d8c7 no escuro e amarelo #ffe600 no contraste, sobre o fundo já adaptado do rodapé.
- Ajuste apenas em CSS. Testes UI e frontend aprovados; CSS atualizado e variáveis dos temas conferidos via Apache. Sem alteração de valores, somas ou regras fiscais. Inspeção visual no navegador permanece pendente.

### Quantidades e organização dos cards — 14/12/2026

- Formatação de quantidade restrita à apresentação da tabela. Operações de texto removem apenas zeros finais da parte fracionária, usam vírgula decimal e ponto de milhar, sem Number/parseFloat, arredondamento ou alteração de state.doc. Exemplos: 2.0000 → 2; 2.5000 → 2,5; 0.0010 → 0,001. Ausência permanece “—”.
- Pesquisadas recomendações de hierarquia, resumo antes dos detalhes e agrupamento por assunto: [Turas/NHS, Dashboard layout](https://www.turasdesignsystem.nhs.scot/design/data-visualisation/data-dashboards/dashboard-layout/) e [NN/g, Visual Hierarchy](https://www.nngroup.com/articles/visual-hierarchy-ux-definition/). Essas referências orientam a organização; não estabelecem uma ordem tributária obrigatória ou comprovam usabilidade específica desta tela.
- Nova sequência: Produtos, Nota, Frete e Descontos; Base de cálculo, CBS, IBS total e IBS + CBS; IBS estadual, IBS municipal, IS e Total de tributos. Totais de produtos/nota ficam adjacentes em desktop e na grade de duas colunas. Removida a regra de coluna forçada do card da nota. O resumo calculado tem 12 cards, sem preenchimentos artificiais; antes do cálculo mostra os quatro comerciais.
- Frete e Descontos usam as somas BCMath já disponíveis após calcular; quando ausentes, exibem o total original importado em ICMSTot/vFrete e ICMSTot/vDesc, identificado como tal. Ausência não vira zero. Não há nova fórmula de nota ou de imposto.
- Testes cobrem quantidades inteiras/fracionárias, valores além de float, zero, ausência e preservação do dado original; cards comerciais adjacentes, 12 cards após cálculo, fallback de frete/descontos e prioridade de zero explícito. Sete suítes JavaScript e sintaxe aprovadas; JS/CSS atualizados conferidos via Apache. Testes de renderização usam DOM simulado; inspeção visual desktop/mobile permanece pendente. Sem mudanças PHP/fiscais ou nova execução da suíte fiscal nesta etapa; resultados anteriores continuam registrados acima. Alterações ainda não publicadas.

- 14/12/2026: preparada a pré-release v0.4.3 com revisão das mudanças NFS-e, 204 verificações PHP mais clientes oficiais, nove suítes JS e lint aprovados. Fontes, hashes, alcance da validação por subitem e bloqueios fiscais documentados; dados privados, binários e schemas baixados excluídos do commit.


## Ampliação CT-e — 14/12/2026, após v0.4.3

- Revisados importador, normalização, rotas, payloads, serialização, UI e bloqueios de exportação. Tipos permitidos limitados a 55/57/91; nenhum endpoint novo foi presumido. Payloads 57 e classificação contextual CTE conferidos nos contratos/catálogo oficiais. Tomador 1 é expedidor, sem inferir destinatário como tomador; grupos ambíguos, base duplicada, namespace, versão e DTD/XXE rejeitados.
- Valores fiscais continuam strings/BCMath. Base CT-e somente em imp/IBSCBS/gIBSCBS/vBC; ICMS, carga, recebido e componentes de frete não viram base presumida. Não foram criados NCM/NBS, quantidade de serviço ou alíquotas padrão. Mudança de regime limpa a base. Componentes NF-e bloqueados no CT-e; parâmetros extras não podem contornar essa restrição. As duas APIs calculam com tipo 57 e mantêm rastreio/comparação nativos.
- Pacotes oficiais NT 2026.004/005 obtidos e instalados com SHA-256 e conferência dos bytes existentes; uso exclusivo dos XSD locais, LIBXML_NONET e original preservado. XML privado passou em procCTe_v4.00.xsd, sem alteração de assinatura ou schema. Não houve validação criptográfica/autorização nem geração de XML fiscal; grupos/minuta CT-e bloqueados no cliente e servidor.
- Executadas 28 verificações de importação, 24 de cálculo, 103 HTTP, 20 de tratamentos, 41 NFS-e e 25 CT-e (241), mais clientes oficiais/JSON/BCMath. Dez suítes JS e sintaxe PHP aprovadas. Integrações Regular e Simples reais comparadas a chamadas diretas idênticas; alíquotas EXEMPLO Simples usadas apenas na fixture. Regressões NF-e e NFS-e passaram. Edge headless validou o fluxo real com XML privado, valores oficiais 0.85/0.09 e alteração de regime limpando base/contexto.
- Nenhum documento privado, binário ou banco incluído no Git; instalações/reports limitados ao projeto e sessões de teste próprias. Sem alteração global ou publicação. Limites: CT-e padrão 57 v4.00, cenários enumerados; Simplificado/OS/outros documentos e homologação de saída fiscal não implementados. Acessibilidade completa não foi certificada. Ver CTE.md para mapeamento e fontes.

- 14/12/2026: preparada a pré-release v0.4.4 com revisão das mudanças CT-e e repetição de 241 verificações PHP mais clientes oficiais, dez suítes JS e sintaxe PHP/JS. Manifesto e instalador XSD incluídos; documentos privados, schemas baixados, binários e relatórios locais excluídos do commit. Notas registram o alcance do cálculo e o bloqueio da geração fiscal CT-e.


## Ampliação NF3e — 15/12/2026, após v0.4.4

- Revisados importador, normalização, payloads, seleção do modelo, exportação, validação, JSON e UI alterados. Integração somente com contratos versionados: Regular confirma NF3E/66; Simples responde VSN-015, sem remapeamento ou escolha de atividade artificial. Lei/documentação/simulador consultados como referência, sem envio de documentos e sem fórmula fiscal própria.
- Novo importador usa o leiaute do XSD efetivamente baixado: NFdet/det/detItem, vItem unitário versus vProd total, cClass elétrico separado do cClassTrib IBS/CBS, domínio uMed verificado e código original preservado. Base exclusivamente IBSCBS/gIBSCBS/vBC; ausência não vira ICMS, tarifa ou zero. Confirmação de contexto/incidência/classificação obrigatória; componentes NF-e e bypass por extras bloqueados. Ajustes/notas anteriores, substituição, SCEE, decisões/processos, devolução, antecipação, doação e estorno não são ignorados para calcular notas normais.
- Schemas SVRS NT 2026.004 RTC 1.02 obtidos por URL descoberta na página oficial, SHA-256 a4849898e2b43a8e742afeda752378a9354af334880a4485b50c777e254a0836; instalador executado e bytes existentes conferidos. Parser XML continua sem DTD/entidades/rede e XSD somente local com LIBXML_NONET. Original privado não foi modificado. XML fiscal NF3e bloqueado na interface e servidor; fixture com assinatura fictícia identifica explicitamente ausência de autorização/validade fiscal.
- Exemplo da internet apresentou cinco divergências XSD nesta execução e falta de campos IBS/CBS; importação via Apache rejeita com explicação, preservando documento/cálculo anteriores. Uma fixture distinta, inteiramente fictícia, foi gerada a partir dos tipos do XSD e aprovada estruturalmente; suas respostas de cálculo Regular coincidiram com chamada direta do mesmo payload. Valores CBS 1.80, IBS 0.20 com base 200.00 são evidência desse cenário confirmado, não fórmula padrão nem cálculo do arquivo inválido do usuário.
- Testes: 28 importação/segurança, 24 cálculo, 118 HTTP, 20 tratamentos, 41 NFS-e, 25 CT-e e 30 NF3e (286), além dos clientes oficiais/JSON/BCMath; 11 suítes JavaScript e sintaxe PHP/JS aprovados. Testes simulados de DOM e fixtures identificados; integrações de motores/XSD reais. Conferência visual/axe desta ampliação permanece pendente: tentativa de navegador retornou The browser access host is unavailable, inventário browsers vazio. Sem uso de tecnologia alternativa de automação para contornar o impedimento.
- Não foram alterados JAR, bancos, contratos, regras globais, parâmetros legais ou alíquotas. Nenhum documento privado, schema baixado, relatório local ou script de exploração foi acrescentado à publicação. Escopo inicial é NF3e normal Regular; demais cenários continuam explicitamente pendentes em NF3E.md. Sem commit/tag/release neste atendimento.


### Emitente na tabela — 15/12/2026

- Acrescentadas colunas de CNPJ e nome do emitente usando os dados preservados da operação; formatação apenas visual, sem alterar o documento ou cálculo. Informação ausente aparece como traço e CPF não é rotulado como CNPJ. CNPJ alfanumérico é preservado. Texto e atributos passam por escaping.
- Testes de frontend, NF-e, NFS-e, CT-e, NF3e, interface e ícones passaram com DOM simulado, incluindo paginação, totais, colunas fixas e alinhamento. A alteração não modifica fórmulas tributárias. Inspeção visual no navegador permanece pendente.


## Histórico persistente MySQL e sidebar Puppertino — 15/12/2026

- O banco local `calculadora_rtc` foi criado no MariaDB do XAMPP sem alterar configurações globais. Snapshots guardam documento e resultado/versão do motor em JSON exato, sem float; dados fiscais e banco permanecem locais e fora do Git. Registro ativo=1; exclusão é atualização transacional para ativo=0, sem DELETE. A instalação é compartilhada por sessões locais, como solicitado, e não possui autenticação individual.
- Duplicidade exige a mesma chave de acesso; chave ausente ou incompleta não gera correspondência presumida. Importação informa até 50 correspondências ativas e pergunta antes de desativá-las. Um documento com mesmo número e outra chave permanece independente; registros antigos são consultados sem alteração dos dados. Gravação de cálculo parcial fica sinalizada; falha sem item calculado não é gravada. Falha no MySQL não inventa histórico salvo e produz aviso.
- Rotas de detalhes/desativação são POST com CSRF; somente registros ativos aparecem na consulta. Identificadores são aleatórios; prepared statements, transação e verificação prévia garantem que lote inválido não desative parcialmente. Saída da tabela é escapada. Banco remoto é bloqueado; credenciais opcionais ficam em config/history.local.php ignorado e não são expostas pela rota de configurações. MySQL padrão do XAMPP usa root local sem senha quando não configurado, conforme ambiente existente; a aplicação permanece restrita ao host local e sem isolamento entre usuários locais.
- Testes reais com motor Regular e tabela MySQL temporária verificaram gravação, compatibilidade, ausência de duplicidade entre documentos distintos, valores exatos, lote inválido e retenção ativo=0. Testes HTTP com processo e banco descartável rtc_test_ aleatório verificaram importação, confirmação, CSRF, detalhes, exclusão lógica e regressão HTTP, sem adicionar registros ao histórico do usuário. O roteador PHP de teste simula bloqueios HTTP; proteção .htaccess do Apache permanece como validada anteriormente.
- Puppertino 2.0.0 CSS completo foi obtido de fonte oficial versionada, armazenado localmente com licença MIT e hashes SHA-256; apenas as classes de sidebar aplicáveis foram adicionadas. Ícones existentes e recursos Bootstrap permanecem locais. Sem URLs externas no CSS. Testes de navegação, roteamento, temas e integridade aprovados com DOM simulado. Tentativa de usar o navegador retornou falha do módulo/host; revisão visual e axe real continuam pendentes e não são declarados concluídos.
- O histórico lista registros ativos e mostra totais/versão originais, sem recalcular nem alterar a simulação ativa. Documentos NFC-e, CT-e Simplificado e BP-e têm rótulos para eventual suporte futuro; seus importadores não foram implementados nesta etapa. Sem commit/tag/release. Detalhes em HISTORICO.md.

- Correção posterior: sidebar reordenada com ícones distintos; cartões do histórico usam status Calculado/Parcial, chave ao lado do status e botão de cópia com alternativa de seleção manual. Duplicatas por chave, não por número; ausência ou chave curta não é presumida. Testes cobrem registros com hash legado sem migração, diferenças de chave, chave incompleta, preservação da grafia original, cópia, fallback e temas; 17 verificações MySQL temporárias, 10 HTTP isoladas com regressão completa e 12 suítes JavaScript aprovadas; revisão visual permanece pendente.

- 15/12/2026: alterações do histórico não modificam registros nem valores fiscais; filtros são aplicados aos resumos ativos retornados pelo servidor e o rodapé reutiliza os totais salvos, sem recalcular. Testes locais de filtros, datas em São Paulo, totais e clique fora passaram; inspeção visual em navegador e aplicação do favicon/logotipo com imagens originais estão pendentes.

- Identidade visual: imagens locais copiadas sem alteração e verificadas por SHA-256; Apache retornou HTTP 200 para ambas. Testes automatizados de cabeçalho e sidebar passaram; verificação visual permanece pendente.

- Sidebar: versões dos motores exibidas conforme retorno atual do status, com indicação de indisponibilidade; versão do projeto identifica a última release publicada e desenvolvimento em andamento. Testes de status, sidebar e sintaxe passaram; inspeção visual em navegador pendente.

- Ajuste de espaçamento e remoção de rótulo da sidebar: lint PHP e testes da sidebar passaram; inspeção visual em navegador pendente.

- Preparação da v0.5.0: `testar.bat` e todas as suítes `tests/*.cjs` passaram, incluindo motores reais, XSD e MySQL/HTTP isolado. Não houve validação visual ou de acessibilidade real nesta sessão; limites dos documentos e exportação permanecem conforme acima.

- Ajuste visual dos cartões e troca do logo: testes automatizados de histórico e sidebar passaram; imagem conferida por SHA-256 e Apache (HTTP 200). Revisão visual dos três temas permanece pendente.

- Histórico: ajuste responsivo de posição das datas; testes de histórico e sintaxe JavaScript passaram, sem inspeção visual em navegador nesta sessão.

- Substituição do logo: integridade da cópia e disponibilidade no Apache conferidas; teste automatizado da sidebar aprovado. Conferência visual pendente.

- Ajuste visual de cabeçalho e marca: testes de rotas, sidebar, frontend e histórico passaram e página foi servida pelo Apache. Conferência visual e avaliação de acessibilidade reais ainda pendentes.

- Visão geral simplificada sem alterar cálculo ou histórico; testes de apresentação e sintaxe PHP passaram. Revisão visual pendente.

- Ajuste visual do botão de limpeza: teste frontend e sintaxe PHP passaram; verificação visual em navegador pendente.

- Release v0.5.1: testes de frontend, cabeçalho, histórico e sidebar e sintaxe PHP/JavaScript passaram. Nenhuma nova validação visual ou de acessibilidade real foi realizada nesta etapa.

- 16/12/2026 — NFC-e/BP-e: revisão dos importadores, validação dos modelos, base/receita, confirmações, exportações e histórico. DTD/XXE/namespace falso bloqueados; valores em strings e XML original preservado pelo fluxo existente. BP-e usa somente a base IBS/CBS explícita; prestações e valores pagos não viram base. Suíte PHP completa e regressões passaram, com 32 verificações específicas e todas as suítes JavaScript. Fixtures fictícias aprovadas em XSD, cálculos reais nos dois motores; não implica assinatura válida ou autorização. Exportações fiscais dos novos modelos bloqueadas. Inspeção visual e validação com XML reais do usuário pendentes. Ver NFCE_BPE.md.

- 16/12/2026: revisão da mudança de IDs e das migrações. Prepared statements, CSRF, restrição local e exclusão lógica preservados; IDs da API são strings decimais, com validação de formato e faixa BIGINT unsigned. DDL protegido por trava e controle de checksums; arquivos SQL inacessíveis via HTTP. Migração aplicada preservou três registros e os IDs legados. Testes isolados de integridade, reexecução, retenção de dados, sequência e HTTP passaram. Limpeza definitiva fornecida em arquivo separado, sem execução no banco do usuário.

- 16/12/2026: apresentação usa totais calculados existentes em strings, sem nova fórmula; alinhamento CBS/IBS validado em testes. Tomador usa destinatário/tomador já importado, sem determinar incidência; nome completo do emitente permanece no documento e tooltip escapado. Testes JavaScript e sintaxe PHP aprovados; inspeção visual pendente. Limpeza explicitamente solicitada executou apenas TRUNCATE calculos no banco configurado, com conferência de zero linhas e sequência 1; migrações mantidas.

- v0.7.2: CNPJ do tomador exibido a partir dos dados preservados, com escaping, sem modificar documento ou regras de incidência. Testes cobrem colunas/totais alinhados, CNPJ alfanumérico e ausência/CPF. Frontend, histórico e sintaxe aprovados; conferência visual pendente.

- Exibição de nomes ajustada para truncamento visual por CSS, com escaping e nome integral preservado. Testes frontend/histórico e sintaxe passaram; inspeção visual em navegador permanece pendente.

- Consulta de versões: apenas GET de metadados em URLs HTTPS oficiais fixas, sem informações fiscais, cookies ou parâmetros locais. TLS, timeout, tamanho e recusa de redirecionamentos revisados. Nova versão numérica gera aviso; mesma versão com hash distinto não presume ordem. Metadados indisponíveis não viram estado atualizado. Testes PHP/JS simulados e consulta real Apache passaram; fonte online não comprova release offline nem substitui validação de compatibilidade. Conferência visual pendente.

- Importação em lote: limites de quantidade/tamanho/itens e memória, propriedade por sessão, POST/CSRF, original/hash preservados por documento e restauração do contexto individual. Tipo/chave e totais/tributos de origem protegidos na confirmação. Cálculo não aceita resultados do cliente; usa motor e histórico por nota, sem consolidação fiscal entre documentos. Testes HTTP isolados cobriram seis modelos, falhas, confirmação obrigatória, sessão distinta, resultado real e falha de banco. Teste JS de erro isolado/escaping/contexto passou. Visual e axe real pendentes: navegador retornou host indisponível. Detalhes em IMPORTACAO_LOTE.md.

- Aparência das abas restaurada e limpeza com cores destrutivas por tema; testes de navegação/lote e lint PHP aprovados. Nenhuma alteração nos limites ou nas regras de cálculo. Inspeção visual pendente pelo impedimento de navegador já registrado.

- Migração 004 remove legacy_id e seu índice sem tocar em IDs/JSON/estados; preservação local conferida. Ampliação para 100 arquivos mantém limites de bytes/itens e fila sequencial. Alertas silenciam revisões/falhas e só anunciam versão superior; sem afirmar ambiente atualizado quando fonte indisponível. Loader respeita movimento reduzido e tema de contraste. Testes específicos executados; inspeção visual ainda pendente.

- Regressões finais aprovadas: PHP completo, teste HTTP de 100 documentos em banco isolado e testes JavaScript, incluindo limite no cliente e loader. Nenhum documento fiscal foi enviado a serviço remoto; registro local existente preservado na remoção da coluna legada. Verificação visual continua pendente.

- Nome do tomador no resumo do lote: origem no tomador/destinatário preservado, saída escapada e coluna alinhada no estado vazio. Validações de resumo, lote e sintaxe aprovadas; inspeção visual pendente.

- Loader de lote movido para diálogo modal nativo com fundo inerte e descrição acessível. Fechamento garantido em finally, inclusive em falha da atualização da lista; interrupção aguarda a requisição atual. Testes de interface simulados e sintaxe passaram. Sem mudança tributária; verificação visual real pendente.

- Cor do loader vinculada à variável de tema existente, sem alteração de comportamento ou cálculos. Diff CSS verificado; inspeção visual pendente.

- Grupo por endereço: correspondência conferida no servidor contra XML de origem, confirmação explícita de local/regime/fato gerador/base/classificação, sem inventar códigos, valores ou endereços. Validações existentes e motor oficial mantidos; outros documentos não são alterados. Pré-seleção da revisão individual só muda a interface antes da confirmação. Testes de filtro incorreto, confirmação ausente, preservação de outros grupos e cálculo real passaram em banco isolado. Conferência visual pendente.

- Fechamento de diálogos pelo fundo centralizado com proteção contra registro duplicado e arraste interno. Não envia formulários nem confirma parâmetros. Carregamento excluído para evitar encerramento aparente durante requisição ativa. Testes JS de interações/regressão passaram; conferência visual pendente.

- Ajuste de disposição dos filtros e marcadores obrigatórios, sem mudanças de cálculo. Lint PHP e teste JS do lote aprovados; conferência visual pendente.

- Conferência selecionada: backend exige IDs da sessão e cálculo completo; não recalcula nem retorna documentos não selecionados. Visualizador mostra XML original preservado como texto, sem gerar/exportar documento fiscal novo. Memória técnica oculta, sem apagar rastreio. Testes de CSRF, sessão distinta, original idêntico e seleção inválida aprovados; todas as suítes JavaScript passaram. Conferência visual/contraste real permanece pendente.

- Ordenação do lote atua somente na apresentação, sem alterar registros, seleção ou cálculos. Comparação monetária textual preserva precisão e diferencia ausência de zero. Testes JS de ordenação e lint passaram; conferência visual pendente.

- 16/12/2026 — Ações da conferência por item: editar, duplicar (bloqueado para prestação agregada), calcular, baixar XML original e excluir. Salvar explícito no lote é a única gravação em histórico; exige cálculo completo e é idempotente para o mesmo resultado. Mutação invalida cálculos, preserva XML e snapshots anteriores; editor restaura contexto individual. Download valida XSD oficial. Testes JavaScript e HTTP com motor real/banco descartável aprovados. Inspeção visual pendente por indisponibilidade do browser access host.

- 16/12/2026 — Novos envios acumulam no lote; XML repetido exige escolha explícita (adicionar novamente/substituir/cancelar só arquivo). Identificação por hash ou chave/modelo, independente do nome. Substituição valida alvo e limites antes de gravar, bloqueia conferência aberta e preserva demais documentos/histórico. Testes HTTP reais com banco isolado e JS simulados aprovados; validação visual pendente por indisponibilidade do navegador.

- 16/12/2026 — Histórico permanente em lista responsiva; documentos salvos não aparecem na lista operacional do lote, mas o resultado continua acessível na conferência da sessão e no histórico. Rodapés exibem somente valores nas respectivas colunas, mantendo rótulos e estado parcial acessíveis por aria-label. Orientação da conferência movida para junto da sigla/número. Testes frontend/lote/histórico e HTTP com motor real e banco descartável aprovados. Inspeção visual pendente: ferramenta de navegador indisponível nesta sessão.

- 16/12/2026 — Histórico carrega 10 registros por página via consulta SQL LIMIT/OFFSET, ordenados por data de cálculo e ID decrescentes. Contagem e filtros são feitos no banco; não baixa mais todo o histórico para renderizar. Datas convertidas para UTC-03:00; busca parametrizada por emitente, CNPJ, sigla/número, chave e data. Controles Anterior/Próxima com classes Puppertino locais, indicação de página e temas. Nova busca volta à página 1; respostas antigas são ignoradas. Testes MySQL em tabela temporária (23 registros), HTTP isolado e JS simulado aprovados. Inspeção visual pendente por indisponibilidade da ferramenta de navegador. Consultas com filtros em JSON ainda exigem varredura de metadados; índices de busca dedicados são uma evolução para grandes volumes.

- 16/12/2026 — Salvar na conferência do lote atualiza somente o botão e a indicação do histórico no cartão existente, sem substituir a página por carregamento/reconstruir tabelas; evita salto de rolagem e preserva posições horizontais. Salvar conferência de um documento já calculado também chama o salvamento persistente; conferência sem cálculo continua apenas rascunho. Falhas não mostram sucesso. Teste JS simulado confirma ausência de reconstrução e chamada ao histórico; fluxo HTTP real com banco isolado aprovado. Inspeção visual pendente pela indisponibilidade da ferramenta de navegador.

- 16/12/2026 — Corrigida legibilidade de Anterior/Próxima desabilitados na paginação do histórico: cores explícitas do tema, opacidade integral e borda tracejada. Preservado disabled nativo nos limites; sem mudanças nas consultas ou navegação. Testes existentes de paginação e temas aprovados. Imagens do usuário evidenciaram a falha nos três temas; conferência visual após ajuste pendente por indisponibilidade da ferramenta de navegador.

- 17/12/2026 — Ampliada cobertura de tratamentos especiais: 54 cenários / 367 verificações novas em tests/special-treatments.php, integrados ao testar.bat; regressões existentes somam 44 verificações aprovadas. Motor Regular real 1.7.3-a286b4b3 / V0074. Monofasia 620001–620007 e crédito ZFM 810001 permanecem NAO_IMPLEMENTADO; indicadores de crédito não foram confundidos com apuração. Compras governamentais (30 combinações), diferimento, suspensão, grupos obrigatórios, operações mistas e fronteiras decimais comparados com chamadas diretas. Descoberto bloqueio do envelope XSD na saída governamental com ide: registrado como impedimento, não como exportação aprovada. Escopo/evidências/limites em TESTES_TRATAMENTOS_ESPECIAIS.md. Regras de produção e banco do usuário preservados.

- 17/12/2026 — Corrigido envelope próprio grupos-nfe.xsd para ide/gCompraGov opcional com TCompraGov oficial. Nova suíte: 55 cenários / 407 verificações aprovadas, incluindo validação de todos os 30 XML governamentais e mutações negativas. Oito combinações governamentais (entes 1–4/operações 1–2) e combinação com diferimento agora exportam com dupla validação. Outras 22 continuam bloqueadas por divergências entre contrato/gerador/XSD/validador oficial; diagnóstico em TESTES_TRATAMENTOS_ESPECIAIS.md. Monofasia e crédito ZFM permanecem dependentes do motor. Nenhum XSD oficial ou regra tributária alterado.
