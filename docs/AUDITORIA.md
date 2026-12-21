# Auditoria técnica consolidada — 17/12/2026

Estado da versão publicada **0.12.0**, acrescido da revisão visual/documental e da correção de numeração do histórico em desenvolvimento nesta data. Esta auditoria registra evidências e impedimentos; não constitui certificação fiscal ou declaração de conformidade universal.

O [registro histórico de 11 a 17/12](AUDITORIA_HISTORICA_2026-12.md) conserva as verificações anteriores. Descrições antigas como “não há MySQL”, “histórico apenas temporário” e “campos JSON avançados” foram superadas pelas implementações abaixo. Números de testes de uma etapa histórica não são contagens atuais do projeto.

## Ambiente e persistência atuais

- PHP 8.2, Apache/XAMPP e JavaScript próprio sem build. Recursos de interface e axe-core são locais. Não há Composer/npm obrigatório para a aplicação.
- **MySQL/MariaDB local é utilizado pelo Histórico de cálculos.** `database/migrations/*.sql` e `HistoryMigrations` versionam a estrutura; instalação em `scripts/instalar-historico.php`. Credenciais locais não são versionadas.
- Histórico permanente: snapshots do documento normalizado, itens, resultado, payload, resposta e versão do motor. Paginação de 10 registros, pesquisa por emitente/CNPJ/documento/chave/data e exclusão lógica (`ativo=0`). Não há edição destrutiva do snapshot.
- Duplicidade usa a chave de acesso, sem diferenciar letras maiúsculas/minúsculas; número e sigla sozinhos não comprovam identidade. Ocorrências são numeradas pela data do cálculo crescente, com ID crescente para desempate, antes dos filtros e da paginação. A lista continua do mais recente ao mais antigo. A numeração considera os registros ativos; excluir pode recompor a sequência ativa. Chave ausente/inválida não agrupa registros.
- A numeração usa funções de janela SQL, verificadas no MariaDB do XAMPP (requer MariaDB 10.2+ ou MySQL 8+). Somente os dez resumos da página são enviados ao navegador. Filtros em JSON e ordenação global das ocorrências ainda podem exigir varredura no banco; índices/campos de pesquisa dedicados são uma evolução para históricos grandes.
- Sessão: simulação atual, originais XML e até 20 cálculos temporários permanecem separados da persistência. Expiração da sessão pode remover os originais. Um snapshot no histórico não equivale a arquivo permanente do XML original; manter exportações e backup do banco.
- No lote, calcular não grava automaticamente no histórico: é necessário Salvar no histórico, com resultado completo. Documento salvo deixa a lista operacional do lote; desativar histórico não apaga o resultado fisicamente.

## Integração oficial e alcance fiscal

Motores efetivamente usados nos testes: Regular **1.7.3-a286b4b3**, Simples **1.0.2-89b6e559**, referência **V0074**. Compatibilidade deve ser revalidada após atualização; o monitor de versões não instala nem homologa automaticamente o motor.

| Área | Evidência atual | Limite |
| --- | --- | --- |
| NF-e 55 / NFC-e 65 | Importação, cálculo e cenários XSD testados | Não abrange todas as classificações, NTs ou situações fiscais |
| CT-e 57 | Importador próprio e chamadas Regular/Simples verificadas | Uma prestação agregada; geração fiscal não homologada |
| BP-e 63 | Importação, motor e XSD em fixtures identificadas | Não representa autorização nem cobertura integral |
| NFS-e nacional 91 | Importação, catálogos/combinação oficial e cálculos documentados | Não implementa todos os padrões municipais; geração fiscal bloqueada |
| Base NFS-e | Serviço oficial no editor, prévia e aplicação explícita com evidência do servidor | Transição por ano; base ISS e receita Simples são distintas |
| NF3e 66 | Importação/XSD e integração Regular em fixture | Falta XML autorizado real; Simples atual recusa 66 |
| CT-e Simplificado | Importador 4.00 individual/lote, modelo fiscal 57 e tipo de motor 97; fixture passa em XSD | **Cálculo não homologado:** Regular REG-029 e Simples VSN-015 nos testes descritos em CTE_SIMPLIFICADO.md |
| Pedágio | Serviço consta do contrato | Não integrado; ampliação separada |

Formulários guiados substituem os editores JSON avançados para grupos condicionais, alíquotas/anexos do Simples e dados das partes. Nenhum exemplo é convertido em valor fiscal padrão. A revisão visual encontrou e corrigiu a grade aninhada que comprimia esses formulários; detalhes em [avaliação visual](AVALIACAO_VISUAL_ACESSIBILIDADE.md).

Tratamentos especiais: [TESTES_TRATAMENTOS_ESPECIAIS.md](TESTES_TRATAMENTOS_ESPECIAIS.md) registra 55 cenários/407 verificações da etapa específica, com compras governamentais, diferimento e combinações. Monofasia 620001–620007 e crédito ZFM 810001 continuam dependentes do suporte do motor. Das combinações governamentais documentadas, 22 continuam bloqueadas na exportação por divergências entre contrato/gerador/XSD/validador. Isso não foi convertido em sucesso simulado.

## Segurança e precisão

- Dinheiro/alíquotas em strings decimais; operações com BCMath e codec JSON preservando dígitos. Ausência não significa zero. Cálculo e arredondamento dos tributos vêm exclusivamente do motor.
- Dados fiscais saem somente para motores locais permitidos. Sem alíquotas fixas de produção, TLS desativado, redirecionamento remoto ou proxy fiscal presumido. Consultas de atualização usam somente metadados públicos.
- CSRF nas mutações, controle de sessão, escaping, CSP e proteção Apache dos diretórios internos. Revisão visual usa perfil próprio do navegador e banco descartável com documentos fictícios.
- XML rejeita DTD/entidades/rede; original preservado. Validação usa XSD oficial instalado por manifesto/hash. XSD prova estrutura, não assinatura autêntica, autorização ou correção tributária.
- Alterações não reaproveitam assinatura/protocolo do original. Minuta completa sem assinatura exigida permanece bloqueada; geração fiscal de NFS-e, CT-e, BP-e, NF3e e Simplificado não é declarada homologada. Exportação de simulação não possui validade fiscal.

## Interface, acessibilidade e verificações

A avaliação atual e suas evidências estão em [AVALIACAO_VISUAL_ACESSIBILIDADE.md](AVALIACAO_VISUAL_ACESSIBILIDADE.md). Substitui a pendência genérica de indisponibilidade do navegador das etapas anteriores, somente para os estados efetivamente inspecionados. Capturas visuais, teclado e axe são evidências distintas; nenhuma substitui integralmente as demais.

Correções desta revisão: grade dos formulários guiados; regiões roláveis acessíveis por teclado e nomeadas; link da documentação reconhecível sem depender apenas da cor; texto de armazenamento em Configurações atualizado; numeração global das ocorrências do histórico conforme a ordem cronológica real; ações da conferência do lote que passam a caber integralmente no cartão mobile.

Testes devem ser reproduzidos com dados fictícios: suítes PHP/JS em `tests/`, HTTP em banco descartável e revisão no Edge real. Não executar testes de cálculo HTTP contra o histórico do usuário. A revisão não limpou o banco de uso nem alterou configurações globais.

## Impedimentos e limites que permanecem

1. Compatibilidade oficial de cálculo do CT-e Simplificado; não trocar o discriminador por CT-e comum para contornar rejeições.
2. XML autorizado real de NF3e e CT-e Simplificado, ampliação das combinações fiscais e validação de leiautes futuros.
3. Assinatura/emissão/autorização fiscal e as exportações bloqueadas descritas acima.
4. Comparação automática integral de regimes, login multiusuário e integração de pedágio não implementados.
5. Revisão em Edge com viewport mobile não equivale a teste físico no iPhone/Safari ou a avaliação com leitor de tela. Não se declara certificação WCAG nem suporte universal de tecnologias assistivas.

Guias de escopo: [HISTORICO.md](HISTORICO.md), [CTE_SIMPLIFICADO.md](CTE_SIMPLIFICADO.md), [NFSE_BASE_OFICIAL.md](NFSE_BASE_OFICIAL.md), [FORMULARIOS_GUIADOS.md](FORMULARIOS_GUIADOS.md) e [PLANO_IMPLEMENTACAO.md](PLANO_IMPLEMENTACAO.md).

- Visão geral: resumo de registros ativos do histórico, inclusive parciais, e registros do dia em Brasília; erro do banco não aparece como zero. Atalhos para importação individual e em lote; fluxo de quatro etapas e banner compacto. Testes MySQL e HTTP em banco isolado; inspeção visual real pendente.

- 17/12/2026 — Visão geral v0.14.0 compacta: lista Puppertino, resumo lado a lado, fluxo e transparência. Edge real em desktop/mobile nos três temas, axe sem violações detectadas após estabilização, resumo com banco descartável e falha simulada. Sem certificação WCAG ou teste físico iPhone.

- 17/12/2026 — Texto de transparência esclarece cálculo local e consulta online de atualizações. Corrigido DOM simulado de tests/header.cjs, com teste do resumo e falha do banco. Cabeçalho e sintaxe PHP aprovados.

- 18/12/2026 — Lote consulta duplicidades atuais do histórico ao listar, sem depender da contagem guardada na sessão. Avisos distinguem chave no histórico de chave no lote; falha de consulta informa indisponibilidade. Testes HTTP com banco descartável verificam desativação e repetição em sessão preservada; usuário e banco de uso não alterados.

- 18/12/2026 — Importação em lote filtra a tabela por tipo, UF e município do endereço escolhido. Ao concluir cálculos de grupo, abre a conferência com os documentos calculados. A cópia entra após a origem, exige nova conferência e preserva resultados dos demais itens. O Regime Regular envia a incidência por item em chamadas oficiais quando há locais editados. O histórico recebe somente resultados completos após salvar. Fluxo real no Edge com banco descartável e regressão HTTP com motor local validados.

- 18/12/2026 — Regressão HTTP em banco descartável confirmou NFS-e fictícia com e sem endereço nacional do tomador, proteção CSRF da edição geral, rejeição de origem ausente no XML e compatibilidade entre UF e município. O motor local recebeu todos os itens em uma única chamada após aplicar a incidência comum. O Edge verificou a lista de origens, os rótulos em desktop e mobile e o fluxo de edição, recálculo e salvamento. A UF do tomador da NFS-e pode ser identificada pelo prefixo municipal quando o XML informa somente `cMun`. [Leiaute nacional da NFS-e](https://www.gov.br/nfse/pt-br/biblioteca/documentacao-tecnica/rtc/nt-008-se-cgnfse-danfse-v1-03.pdf#page=32), [Códigos dos Municípios do IBGE](https://www.ibge.gov.br/explica/codigos-dos-municipios.php).

- 18/12/2026 — A conferência individual do lote permite editar UF e município manualmente ou copiar os endereços disponíveis com confirmação explícita. O teste HTTP isolado conferiu o destinatário do CT-e separado do tomador, a ausência da opção na prestação sem destinatário e a NFS-e com destinatário distinto ou identificado como o tomador. Os testes do CT-e, CT-e Simplificado e NFS-e usaram os motores locais e fixtures sintéticas. No Edge, as opções da conferência foram verificadas e o Manual passou no axe em desktop e mobile nos três temas. As orientações do Manual usam o local de entrega na venda comum de bens. [LC 214/2025, art. 11](https://www.planalto.gov.br/ccivil_03/leis/lcp/lcp214compilado.htm) · [Cronograma e leiautes da NFS-e](https://www.gov.br/nfse/pt-br/biblioteca/documentacao-tecnica/atualizacoes-e-implantacoes/cronograma-das-releases-da-nota-tecnica-009).

- 18/12/2026 — O limite de 44 caracteres afeta só a exibição das descrições. O texto completo foi conferido nos botões da calculadora, da revisão e dos detalhes do histórico no Edge, com área de transferência simulada. As suítes JavaScript cobriram a tabela compartilhada com a conferência do lote, a descrição com acento combinado e o escape de HTML.

- 18/12/2026 — Rodapé da barra lateral renderizado sem a frase sobre armazenamento. Verificações de sintaxe PHP e navegação da barra lateral aprovadas.

- 18/12/2026 — Menu lateral usa marca de seleção e `aria-current` para identificar a página aberta. O Edge confirmou cores distintas de hover e seleção nos três temas, rolagem e navegação em uma tela mobile de 360 px. O menu mobile usa um elemento que admite o papel de diálogo. Axe sem violações detectadas na barra lateral. [Componentes Puppertino](https://puppertino.com/docs/).

- 18/12/2026 — O Edge confirmou o brilho da seleção nos temas claro e escuro, o contorno no modo Contraste, as cores distintas de hover e seleção e a rolagem do menu mobile. Axe sem violações detectadas na barra lateral. O teste da barra lateral verifica que os ícones das opções são distintos.

- 18/12/2026 — O Edge verificou as cores do rodapé da barra lateral no modo Contraste em desktop e mobile, incluindo rótulos, versões, divisor e indicador. Axe sem violações detectadas na barra lateral.

- 18/12/2026 — Simplificação das ações gerais na importação individual de XML. As suítes JavaScript de frontend, revisão e lote passaram, e o CSS atualizado foi servido pelo XAMPP.

- 18/12/2026 — Testes JavaScript cobrem a conferência dos calculados visíveis sem seleção manual e a abertura da revisão no cálculo. O teste HTTP do lote verifica que Detalhes pode abrir um documento pendente sem apresentar tributos calculados.

- 18/12/2026 — A posição das ações da conferência foi conferida no HTML servido pelo XAMPP. A suíte do lote confirma que as ações aparecem no contexto da conferência individual.

- 21/12/2026 — Suíte do cabeçalho aprovada e requisição real no XAMPP confirmou os dois motores conectados. A verificação de status libera a sessão antes das chamadas locais. A sequência de desligar e religar os motores não foi reproduzida.
