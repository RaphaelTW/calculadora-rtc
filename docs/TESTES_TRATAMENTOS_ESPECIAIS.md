# Tratamentos especiais — ampliação de testes em 17/12/2026

Executar: `C:\xampp\php\php.exe tests/special-treatments.php` ou `testar.bat`.

Motor real: Regular **1.7.3-a286b4b3**, offline, banco **V0074 de 26/11/2026**. Contrato: `docs/openapi/local-regular.json`; hash registrado na evidência. Endpoints utilizados já constam desse contrato. Não foram alterados motores, alíquotas, regras de produção ou bancos do usuário.

## Resultado inicial, antes da correção do envelope

**54 cenários / 367 verificações novas aprovadas.** Chamadas reais ao motor local com fixtures sintéticas de contrato. Cada cenário compara a resposta integral com uma chamada direta do mesmo payload. Para resultados completos, totais CBS/IBS são comparados com os totais oficiais via BCMath. Não há taxas fiscais fixas ou cálculo substituto em PHP.

| Cobertura | Cenários | Resultado e alcance |
| --- | ---: | --- |
| Monofasia 620001 a 620007 | 7 | Todas retornaram NAO_IMPLEMENTADO / CAL-007; ausência preservada como null e exportação bloqueada. Não foi homologado cálculo monofásico. |
| Crédito ZFM 810001 | 1 | NAO_IMPLEMENTADO; ausência e bloqueio de exportação preservados. |
| Indicador de crédito fornecedor 000003/000004 | 2 | Tributação calculada; indicador de crédito no catálogo não produz grupo de crédito presumido no retorno. Grupos tributários passam em XSD/validador oficial. Não homologa apuração de crédito. |
| ZFM 200022 / suspensão 550001 | 4 | Sem tributação regular: INCONSISTENCIA_ENTRADA / REG-009. Com grupo regular: cálculo e XML validados. |
| Diferimento 510001 | 1 | Grupos de diferimento CBS/IBS UF/IBS municipal preservados; XML validado. |
| Compra governamental | 30 | Seis tipos de ente × cinco tipos de operação aceitos pelo motor na data da fixture; grupo governamental retornado. Não comprova que cada tipo altere o resultado nem enquadramento de operação real. |
| Compra governamental + diferimento | 1 | Cálculo aceito e diferimento preservado; limite de exportação abaixo. |
| Operação mista com item não implementado ou grupo ausente | 2 | Um item válido preservado; subtotal incompleto e erro do outro item permanecem explícitos. |
| Fronteiras de base: zero, centavo e 999999999.99 | 6 | Redução e diferimento; precisão e totais iguais ao motor. NCM 34011190/redução 200035 conferidos no catálogo na mesma data. |

No agregado: 42 operações completas e 12 incompletas (incluindo dois casos mistos com primeiro item calculado). Os estados de item/erros e avisos originais são conservados na evidência.

## Correção do envelope e limites externos — 17/12/2026

O impedimento inicial por elemento `ide` foi corrigido exclusivamente no envelope próprio `schemas/xsd/grupos-nfe.xsd`: ele agora aceita `ide/gCompraGov` opcional, usando o tipo oficial `TCompraGov` já incluído. Não foi utilizado `xs:any`, nem removido campo, nem alterado XSD oficial, motor, valor ou alíquota.

Nova execução: **55 cenários / 407 verificações aprovadas**. A matriz governamental verifica exportação nos 30 casos, além de uma combinação adicional com diferimento e quatro mutações negativas (ente inválido, redutor inválido, campo livre em ide e grupo duplicado). O grupo do motor é preservado integralmente. As 54 situações iniciais permanecem cobertas; agora a suíte exige sucesso onde antes havia a falha do envelope.

| Tipo de ente / operação | Resultado XML após correção |
| --- | --- |
| Entes 1–4, operações 1–2 | 8 combinações aprovadas no XSD instalado e no validador oficial do motor. |
| Entes 1–4, operações 3–4 | 8 combinações passam no XSD instalado, mas o validador interno do motor retorna HTTP 422 (enumeração de operação limitada a 1/2). Exportação bloqueada. |
| Entes 5–6, operações 1–4 | 8 combinações passam no XSD instalado, mas o validador interno do motor retorna HTTP 422 (enumeração de ente limitada a 1–4). Exportação bloqueada. |
| Operação 5, todos os entes | 6 combinações recusadas no XSD instalado (operação limitada a 1–4). Exportação bloqueada. |
| Ente 1 / operação 1 + diferimento | XML aprovado no XSD e no motor. |

O gerador aceita mais combinações do que os validadores disponíveis. Não foi contornada essa divergência para liberar XML. O suporte às combinações restantes depende de alinhamento de contrato, gerador, pacote XSD e validador oficial. Aprovação estrutural de fragmentos não valida regras de negócio completas (inclusive referências a documentos anteriores), assinatura, autorização ou minuta completa da NF-e.

Monofasia e crédito ZFM continuam NAO_IMPLEMENTADO no motor testado; a correção do envelope não implementa esses cálculos. Os testes de bloqueio são expectativas explícitas da versão instalada, não homologação das funcionalidades pendentes.

## Limites

- Fixtures de contrato não comprovam enquadramento legal de documentos reais. Os casos sem NCM testam o tratamento do contrato, não a aplicabilidade de mercadoria específica.
- O catálogo foi consultado para existência/vínculo com NF-e e indicadores. Não foi feita atribuição automática de classificação por NCM.
- Não há cenário positivo de valor de crédito presumido apurado nem de monofasia calculada nesse motor. Esses requisitos permanecem pendentes de suporte/contrato e teste específico.
- Não esgota todos os enquadramentos, datas, UFs, modelos, regimes ou combinações. Simples não integra esta ampliação.
- O redutor governamental consultado na instalação para 2026 é zero; a execução não homologa redutores futuros. Taxas de exemplos futuros continuam identificadas como simulação na suíte anterior.
- Expectativas estritas sobre CAL-007, REG-009 e bloqueios específicos de XSD/validador são fotografias da instalação testada. Se o motor/envelope mudar, a suíte deve falhar para exigir revisão, em vez de aceitar qualquer resultado como sucesso.

Evidência completa: `storage/test-special-treatments.json`, protegida e ignorada pelo Git; contém versões, hash do contrato, catálogos, entradas, respostas, totais e erros. Testes não gravam histórico nem alteram documentos do usuário.

Regressões executadas: `tests/treatments.php` (20 verificações) e `tests/calculations.php` (24 verificações), aprovadas; casos simulados da suíte antiga permanecem identificados. Total da execução inicial: **411 verificações**, sendo 367 novas. Após a correção do envelope, a suíte ampliada passou a **407 verificações**, somando **451** com essas duas regressões, além do fluxo HTTP isolado.

Após a correção: regressões de tratamentos (20 verificações), cálculos (24) e fluxo HTTP via servidor/banco descartáveis aprovadas. A chamada direta a tests/http.php foi recusada pela proteção que exige isolamento; o fluxo foi executado pelo runner correto tests/persistent-http.php. Evidência JSON regravada apenas após aprovação da nova suíte.
