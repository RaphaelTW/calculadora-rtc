# Integração verificada em 11/12/2026

Aplicação PHP → PHP cURL → motor local. O browser só chama a aplicação PHP por Fetch e JSON. Não há chamadas fiscais remotas no fluxo normal.

## Descoberta dos contratos

Prefixo público documental: `https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/`.

1. `api/swagger-ui/swagger-initializer.js` indicou `api/api-docs/swagger-config`.
2. O `swagger-config` indicou `api/api-docs`.
3. Mesma sequência para `api-simples-nacional/swagger-ui/swagger-initializer.js`, `api-simples-nacional/api-docs/swagger-config` e `api-simples-nacional/api-docs`.
4. Os contratos foram obtidos também das instalações locais em `/api/api-docs` nas portas 8080 e 8082. Cópias integrais e hashes em `docs/openapi/`.

OpenAPI `info.version` é `v0`. As versões de execução são outras: Regular `1.7.3-a286b4b3`, Simples `1.0.2-89b6e559`, banco `V0074`, data de banco `2026-11-26`. Os documentos OpenAPI não declaram autenticação para os endpoints utilizados.

O [manual oficial da Plataforma CBS, página 21](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/manuais/reforma-tributaria-do-consumo/manual-plataforma-cbs-21-maio-2026-07h40.pdf) descreve integração sistêmica por componente offline, sem API pública hospedada para cálculo remoto. O [guia de ERP](https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/calculadora/documentacao/guia-integracao) foi consultado, inclusive seus exemplos, e o painel Chamadas de API do simulador foi observado diretamente. O guia ainda apresenta `dataHoraEmissao`, atualmente deprecated no contrato; a aplicação usa `dhFatoGerador`.

## Endpoints usados

Todos os caminhos abaixo são relativos à URL base local configurada. Parâmetros completos, schemas, exemplos oficiais e respostas estão em `ENDPOINTS_CONTRATOS.md` e nos JSON OpenAPI. O código rejeita métodos/caminhos ausentes desses contratos.

| API | Método e caminho | Finalidade e parâmetros |
| --- | --- | --- |
| Regular | GET `/calculadora/dados-abertos/versao` | Conexão e identificação do motor/banco |
| Simples | GET `/versao` | Conexão e identificação do motor/banco |
| Regular | POST `/calculadora/observabilidade/regime-geral` | Cálculo em lote, estado e erros por item. `OperacaoInput`: id, versao, municipio, itens; contexto adicional dhFatoGerador, uf, tpDoc, gCompraGov. `ItemOperacaoInput`: numero, cst, cClassTrib, base informada ou gComponentesBC e demais condições verificadas pelo motor |
| Simples | POST `/calculadora/observabilidade/simples-nacional/nao-assistido` | `OperacaoSimplesNaoAssistidaInput`: data, tpDoc, CRT ou campos próprios de NFS-e, aliquotasEfetivas e itens. NF-e usa CRT e IS informado. Valores e estados NAO_CALCULADO/SOMENTE_RECEITA não são convertidos em tributos fictícios |
| Regular | POST `/calculadora/xml/generate?tipo=nfe` | Converte ROCDomain retornado em grupos XML. Estados e erros do envelope de observabilidade são retirados antes do envio; resultados tributários permanecem intactos |
| Regular | POST `/calculadora/xml/validate?tipo=nfe&subtipo=grupo` | Validação dos grupos produzidos pelo próprio motor |
| Regular | GET `/calculadora/dados-abertos/*` documentados | CST, cClassTrib, NCM, NBS, fundamentações, alíquotas, UFs, municípios, atores, benefícios/grupos disponíveis. Requer parâmetros específicos por endpoint; tipicamente data e nomenclatura |
| Regular | GET `/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/{siglaDfe}/{cClassTrib}` | Indicadores da classificação contextualizados pelo documento e data. Formulário usa NFE, sem inferir enquadramento por NCM |
| Regular | GET `/calculadora/dados-abertos/classificacoes-tributarias/ncm-aplicavel` | Aplicabilidade de NCM: cClassTrib, ncm, dataOcorrenciaFatoGerador |
| Simples | GET `/calculadora/simples-nacional/atividades` e `/{codigo}` | Atividades e suas informações do contrato |

O motor Regular aceita `gComponentesBC` no item e calcula a base internamente. A aplicação usa esse recurso documentado em vez de manter uma fórmula genérica. Os endpoints autônomos de base de cálculo permanecem registrados no contrato; não são chamados redundantes no mesmo fluxo.

O endpoint clássico de Simples marcado OBSOLETO no OpenAPI não é usado. O Simples retorna IBS agregado, sem rateio estadual/municipal: a aplicação não inventa essa separação.

## Exemplo verificável do Regular

Entrada fictícia equivalente à observada no simulador web, em 11/12/2026:

```json
{"id":"teste","versao":"1.0.0","dhFatoGerador":"2026-12-11T03:00:00-03:00","municipio":4314902,"uf":"RS","tpDoc":55,"itens":[{"numero":1,"ncm":"39269090","quantidade":1,"unidade":"UN","cst":"000","baseCalculo":200,"cClassTrib":"000001"}]}
```

Retorno real relevante do pacote atualizado: `estadoItem=CALCULADO`, `gIBSCBS.vBC=200.00`, `gCBS.vCBS=1.80`, `gIBSUF.vIBSUF=0.20`, `gIBSMun.vIBSMun=0.00`, `vIBS=0.20`. No portal foram observados CBS 1,80, IBS 0,20 e total 2,00. A requisição exibida no portal usa o campo legado `dataHoraEmissao` e alguns opcionais nulos; a fixture normalizada usa `dhFatoGerador` e omite esses opcionais. O payload original e a resposta do pacote antigo estão preservados nos testes, distinguindo a evidência anterior.

## JSON interno

Versão `1.0`: operation, issuer, recipient, items, sourceTotals e schemaVersion. Valores fiscais são strings decimais. Campos `apiExtra` aceitam somente propriedades que o contrato permite no nível correspondente. Consulte `samples/exemplo-nfe.json` e `schemas/json/document-v1.schema.json`.

Adaptadores: JSON próprio; NFe.infNFe ou nfeProc.NFe.infNFe com atributos em `@attributes` e arrays para repetições; payload oficial com versao/itens. Formatos desconhecidos são rejeitados com suas chaves identificadas. Resultados importados não são aceitos como execução oficial. Exporte/reimporte a simulação e execute o motor novamente.

## Rastreabilidade e erro

Sessão guarda original, hash do original, parâmetros, requisição exata, resposta exata, headers, versão e horário. A referência SHA-256 do banco baixado é registrada adicionalmente: a versão V0074 sozinha não distingue conjuntos de dados diferentes. Ela identifica o artefato instalado pelo procedimento deste projeto; se URLs forem redirecionadas para outra instalação, é necessário confirmar o banco efetivamente carregado.

Falhas HTTP/timeout não geram fallback. `estadoItem` é analisado mesmo em HTTP 200. Avisos `x-warning-dados-simulados` e estados de cálculo simulado são preservados. Edição invalida resultados pelo fingerprint dos dados no servidor, além da invalidação visual.
