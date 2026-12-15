# NF3e modelo 66 — leitura, cálculo e schemas

Implementação local de 15/12/2026, após v0.4.4. Suporte inicial a NF3e normal, modelo 66, versão `1.00`, com um grupo `NFdet` e múltiplos itens correntes. Raízes aceitas: `NF3e` e `nf3eProc`, namespace `http://www.portalfiscal.inf.br/nf3e`.

## Fontes verificadas e instalação

- [Portal SVRS — Consulta Schema](https://dfe-portal.svrs.rs.gov.br/NF3E/ConsultaSchema): consulta interativa dos schemas.
- [Portal SVRS — Documentos NF3e](https://dfe-portal.svrs.rs.gov.br/Nf3e/Documentos): pacote **PL NF3E 1.00a / NT 2026.004 RTC 1.02**, publicado em 02/12/2026. O download foi obtido pela função de download da própria página, sem presumir endereço.
- Pacote ZIP público de 47.920 bytes, SHA-256 `a4849898e2b43a8e742afeda752378a9354af334880a4485b50c777e254a0836`. Origem, versão e data em `schemas/xsd/nf3e/manifest.json`. Conteúdo oficial preservado sem modificações.
- Motores locais Regular `1.7.3-a286b4b3` e Simples `1.0.2-89b6e559`, banco V0074. Contratos utilizados continuam em `docs/openapi/local-regular.json` e `local-simples.json`. O catálogo Regular confirmou NF3E/66 suportado e compatibilidade de cClassTrib 000001; a nomenclatura retornada foi “NBS ou NCM”. Não se atribui NCM automaticamente.

O instalador abaixo já foi executado nesta máquina, conferindo os hashes e os arquivos existentes. A instalação persiste após reiniciar o computador; os motores e o Apache seguem precisando ser iniciados normalmente.

```powershell
& .\scripts\instalar-xsd-nf3e.ps1
```

O script limita a extração à pasta do projeto, instala apenas XSD e recusa arquivos existentes divergentes. O pacote baixado fica fora do Git. A validação usa `nf3e_v1.00.xsd` ou `procNF3e_v1.00.xsd` locais com `LIBXML_NONET`; não baixa conteúdo durante o processamento fiscal.

## Mapeamento

| Informação | Origem oficial |
| --- | --- |
| Número, série e referência inicial do fato gerador | `infNF3e/ide/nNF`, `serie`, `dhEmi` |
| Finalidade normal | `ide/finNF3e = 1` |
| Itens correntes | `NFdet/det[@nItem]/detItem` |
| Código e descrição | `detItem/prod/cProd`, `xProd` |
| Quantidade | `detItem/prod/qFaturada` |
| Unidade | `detItem/prod/uMed`: 1 kW, 2 kWh, 3 kVAr, 4 kVArh, 5 UN; código original preservado |
| Valor unitário | `detItem/prod/vItem` |
| Valor total do item | `detItem/prod/vProd` |
| Base IBS/CBS | `detItem/imposto/IBSCBS/gIBSCBS/vBC` |
| Classificação tributária IBS/CBS | `detItem/imposto/IBSCBS/CST`, `cClassTrib` |
| Classificação elétrica | `detItem/prod/cClass`, preservada separadamente; não é cClassTrib |
| Totais originais | `total/vProd`; `total/vTotDFe` quando presente, ou `total/vNF` |

Não se calcula `vProd` multiplicando quantidade/tarifa nem se usa a base ICMS como base IBS/CBS. Ausências permanecem pendências. Endereço e `cMunFG` não confirmam incidência automaticamente. Regime Regular, fato gerador, instalação, incidência e classificação exigem conferência explícita. Quantidades, valores e alíquotas continuam em strings; BCMath consolida os retornos oficiais.

JSON próprio reimportável, `NF3e.infNF3e` e `nf3eProc.NF3e.infNF3e` com atributos em `@attributes` também são reconhecidos. O payload oficial identificado como 66 pode ser importado, exigindo base e contexto conferidos. Na interface, NF3e tem identificação, catálogo, histórico e totais próprios, mantendo vários itens e cálculos individuais compatíveis.

## Alcance do motor

O cálculo usa o endpoint Regular já documentado `/calculadora/observabilidade/regime-geral`, com `tpDoc = 66`. Nenhuma fórmula ou alíquota fiscal foi implementada a partir da lei ou copiada do simulador. As páginas de documentação, Swagger, simulador e LC 214 fornecidas pelo usuário foram consultadas como referências; não receberam XML ou dados fiscais.

**O motor Simples atual recusa 66 com HTTP 422 e código VSN-015: tipo de documento não suportado.** O catálogo de atividades também não oferece 66 nas listas admissíveis. A aplicação bloqueia essa combinação, sem remapear NF3e para NF-e/CT-e ou inventar atividade. O seletor da operação apresenta somente Regular para NF3e.

Estão bloqueados nesta etapa: finalidade diferente de normal, vários grupos NFdet/notas anteriores, substituição, ajustes, decisões judiciais, SCEE, processo referenciado, devolução, antecipação de pagamento, doação e estorno. Esses elementos não podem ser ignorados e somados como faturamento corrente. Novos cenários exigem implementação e validação próprias. Não há homologação de todos os enquadramentos ou regras de negócio.

JSON, CSV, XML de simulação, payload, resposta e rastreio estão disponíveis. **Grupos/minuta de XML fiscal NF3e continuam bloqueados.** Aprovação estrutural do original não valida assinatura criptográfica ou autorização e não homologa emissão de um novo documento.

## Avaliação do exemplo enviado

O arquivo `teste-nf3e.xml` fornecido como exemplo da internet não atende ao leiaute oficial instalado. A validação reportou cinco divergências nesta execução; outras podem aparecer após corrigir as primeiras:

- `cNF` tem oito dígitos; o tipo exige sete.
- `finNF3e` foi informado como 0; o schema enumera 1/2/3 e normal é 1.
- Estrutura do grupo acessante incompatível com os campos esperados.
- Itens colocados em `det/prod` diretamente em `infNF3e`, sem `NFdet/det/detItem`.
- Assinatura em namespace incorreto e ausência de `infNF3eSupl` na posição esperada.

Além disso, o exemplo não contém a base/classificação IBS/CBS, usa `vItem` como se fosse o total e descreve kWh com código de unidade 1 (kW). Nada disso foi convertido ou preenchido automaticamente. O arquivo original foi preservado; importá-lo gera erro explicando a estrutura esperada e mantém a simulação anterior intacta.

Foi criado **outro arquivo**, `samples/exemplo-nf3e.xml`, fictício e identificado como sem validade fiscal, com estrutura aprovada no XSD e assinatura deliberadamente fictícia `AA==`. Ele demonstra o formato sem se passar pelo original nem por documento autorizado. Códigos/valores do exemplo não são orientação de enquadramento. No cenário de teste confirmado: quantidade `250.0000`, valor unitário `0.8000000000`, vProd/base `200.00`; o motor retornou CBS `1.80`, IBS `0.20`, total `2.00`.

## Evidências e pendências

Testes específicos `php tests/nf3e.php` e `node tests/nf3e.cjs`, mais fluxo multipart/validação/cálculo/exportações em `tests/http.php`. Cálculo com um e vários itens, retenção de individuais, igualdade com chamada direta, zero/ausência, dinheiro exato, namespaces, duplicidade, versões, DTD/XXE, casos especiais bloqueados e impedimento do Simples foram verificados. O exemplo da internet foi rejeitado via Apache com preservação do arquivo; a fixture separada passou em XSD e cálculo reais.

Conferência visual em navegador permanece pendente: a ferramenta retornou `The browser access host is unavailable`, e o inventário não ofereceu navegadores automatizáveis. Não foi contornada essa falha com outra tecnologia de automação. Testes da apresentação usam DOM simulado; não se declara inspeção visual ou certificação de acessibilidade para esta ampliação. Nenhum dado fiscal privado foi adicionado ao Git. Sem commit/tag/release nesta etapa.
