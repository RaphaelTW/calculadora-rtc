# Auditoria técnica — 11/12/2026

A aplicação foi executada no Apache/XAMPP em http://localhost/calculadora-tributaria/. A revisão abrangeu PHP, JavaScript, rotas, sessão, contratos, precisão decimal e importações/exportações. Não se trata de certificação fiscal universal.

Ambiente: PHP 8.2.12, Apache 2.4.58, MariaDB 10.4.32 disponível mas não utilizado pela aplicação; extensões necessárias presentes. Upload PHP 10 MB, POST 16 MB, memória 512 MB e sessões fora do htdocs. Não foram alteradas configurações globais.

Motores: Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559, banco V0074 de 26/11/2026. O banco ativo corresponde aos downloads oficiais atuais: SHA-256 `507ad38e543894aae1cb69f3d4732df3889faee1760f1c0150c7de5e7d767a25`.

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
