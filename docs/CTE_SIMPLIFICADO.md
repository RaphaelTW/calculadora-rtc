# CT-e Simplificado — importação e impedimento de cálculo

Implementado em 17/12/2026. Aceita `CTeSimp` e `cteSimpProc/CTeSimp`, namespace `http://www.portalfiscal.inf.br/cte`, `infCte/@versao=4.00`, `ide/mod=57`, `tpCTe=5` (simplificado) ou `6` (substituição). Não confundir o **modelo fiscal 57** com o **discriminador 97 do motor RTC**. CT-e comum continua no importador anterior.

## Contratos e schemas verificados

- Contrato local versionado: `docs/openapi/local-regular.json`, catálogo de documentos e endpoint já usado `/calculadora/observabilidade/regime-geral`. Simples usa o contrato versionado `local-simples.json`. Não foram inventados endpoints nem redirecionado o tipo 97 para 57.
- [OpenAPI oficial](https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/api/api-docs): enumera `cte-simplificado` entre os tipos XML. Isso não comprova cobertura das classificações do catálogo instalado.
- [Portal CT-e — esquemas oficiais](https://www.cte.fazenda.gov.br/portal/listaConteudo.aspx?tipoConteudo=0xlG1bdBass%3D): pacote NT 2026.005 RTC SN 1.00, origem/hash em `schemas/xsd/cte/manifest.json`. Já instalado: `cteSimp_v4.00.xsd`, `procCTeSimp_v4.00.xsd` e dependências. Nenhum XSD oficial modificado.
- Em outra instalação, usar `scripts/instalar-xsd-cte.ps1`. Não precisa repetir ao reiniciar; não há download de schemas no processamento fiscal.

## Mapeamento

| Aplicação | XML |
| --- | --- |
| Tipo interno/motor | `97`; modelo fiscal original `57` preservado separadamente |
| Identificação, emissão e natureza | `infCte/ide`, chave em `infCte/@Id` |
| Emitente e tomador | `emit`; `toma`, com `enderToma` disponível para conferência |
| Item da tabela | Cada `det`, identificado por `@nItem` original |
| Valor da prestação | `det/vPrest`; nunca carga, recebido ou total do documento |
| Base Regular | Somente `det/IBSCBS/gIBSCBS/vBC` |
| Classificação e comparação | `det/IBSCBS/CST`, `cClassTrib` e grupo tributário original |
| Percurso e referências | Preservados em `items[].cteSimplified`, sem transformar NF-e da carga em itens |
| Totais originais | `total/vTPrest`, `vTRec`, `vTotDFe` e demais campos, sem rateio ou recálculo |

Suporta importação individual/lote e adaptadores JSON próprios e `CTeSimp.infCte`/`cteSimpProc.CTeSimp.infCte` com atributos em `@attributes`. JSON/manual permanecem ocultos na interface conforme configuração anterior. Os limites gerais de arquivos/itens continuam aplicáveis (lote: 100 arquivos, 500 itens ao todo).

Base, regime, classificação e local de incidência exigem conferência. Um cálculo com várias prestações utiliza o contexto de incidência expressamente confirmado para todos os itens selecionados; o sistema não deduz incidência dos percursos. Se as incidências diferirem, conferir/calcular os itens separadamente no contexto adequado. Duplicação automática de prestações importadas indisponível. Valores ausentes permanecem ausentes; dinheiro em strings decimais/BCMath.

## Impedimento real no motor instalado

Não considerar cálculo CT-e Simplificado homologado:

1. Regular **1.7.3-a286b4b3 / V0074**, data de teste **2026-12-11**, CST `000`/classe `000001`: cada objeto retorna **REG-029**, classificação não vinculada ao tipo 97. Das **170** classificações consultadas nessa data, nenhuma está vinculada ao tipo 97. A consulta `.../cbs-ibs/CTESIMPLIFICADO/000001` também retorna `validoParaSiglaDfeInformado=false`.
2. Simples **1.0.2-89b6e559 / V0074**, data de teste **2027-03-15**: HTTP 422, **VSN-015**, tipo 97 não suportado.
3. Os testes usam dados fictícios identificados e chamadas reais, comparadas ao mesmo payload direto. Não se usou 57 como substituto para produzir um resultado. Não extrapolar esse diagnóstico para todas as datas ou versões futuras.
4. A interface preserva a rejeição, sem totais calculados nem salvamento como cálculo completo, e mostra aviso específico. É necessária compatibilidade oficial de motor/catálogo antes de validar cálculos deste tipo. Após atualização, repetir testes reais e conferir classificações efetivamente vinculadas.

## Segurança e validação

Mesmas barreiras de DTD/entidades/rede, CSRF, escaping e armazenamento de originais. Raiz/versão/modelo/finalidade incorretos, grupos singulares duplicados e `nItem` inválido/duplicado são rejeitados. XML original disponível para download somente após XSD. Grupos fiscais e minuta permanecem bloqueados: geração, assinatura e autorização não homologadas. Validação estrutural não comprova autenticidade, autorização nem correção tributária.

Fixture pública `samples/exemplo-cte-simplificado.xml`: duas prestações fictícias, sem validade fiscal, com assinatura não autêntica. Passa no XSD oficial, assim como seu envelope de protocolo fictício construído no teste. Nenhum XML autorizado real de CT-e Simplificado foi fornecido nesta etapa.

Testes: `php tests/cte-simplificado.php` (37 verificações), `node tests/cte.cjs` (DOM simulado, CT-e comum/Simplificado/NF-e) e `php tests/batch-http.php` (banco descartável, upload, conferência, rejeição real, bloqueio de salvar, download XSD e isolamento). Regressões adicionais registradas na auditoria. Conferência visual e axe no Edge real realizados em 17/12/2026, nos três temas e desktop/mobile, para os estados descritos em [AVALIACAO_VISUAL_ACESSIBILIDADE.md](AVALIACAO_VISUAL_ACESSIBILIDADE.md). O impedimento fiscal de cálculo e a necessidade de XML autorizado real continuam válidos.

**Pedágio permanece fora do escopo.**
