# Compatibilidade da validação NFS-e por subitem — 14/12/2026

## Diagnóstico reproduzido

O motor Regular `1.7.3-a286b4b3`, banco oficial V0074, retorna `valido: false` para a combinação NBS `115013000`, cClassTrib `000001`, cIndOp `050101`, cTribNac `010701`, data `2026-12-01`. A mesma combinação com `cTribNac: 0107` retorna `true`.

O código-fonte oficial obtido com a distribuição explica a diferença:

- ZIP `tools/official/regular/codigo-fonte-backend.zip`, SHA-256 `3cb7b2206521aca48e1c87a79a3864c8ccf21abc64641e0c596e1984588384dd`.
- `domain/service/nfse/NfseService.java`, método `formatarCTribNac`: quatro dígitos se tornam `1.07`; seis dígitos se tornam `1.07.01`.
- `domain/repository/IndicadorOperacaoRepository.java`, método `validarCombinacaoExiste`: compara o texto resultante por igualdade com `CLASSIF_NBS_INDOP_LC.CNIL_LSLC_CD`.
- Consulta **somente leitura** ao SQLite oficial encontrou, para esse NBS, o subitem `1.07`. Não há equivalência automática para seu desdobramento `1.07.01` nessa relação. Banco e JAR não foram alterados.

Isso não demonstra que o documento fiscal está errado. A aplicação estava exigindo aceitação literal do desdobramento em uma relação cadastrada no nível do subitem.

## Relação oficial entre os códigos

O XSD nacional 1.01, `tiposComplexos_v1.01.xsd`, elemento `cTribNac`, documenta seis dígitos: dois para item LC 116, dois para subitem e dois para desdobro nacional. A [documentação oficial de produção](https://www.gov.br/nfse/pt-br/biblioteca/documentacao-tecnica/documentacao-atual) disponibiliza o Anexo B com a lista nacional.

Fonte usada: [Anexo B, Lista de Serviço Nacional v1.01, 22/01/2026](https://www.gov.br/nfse/pt-br/biblioteca/documentacao-tecnica/documentacao-atual/anexo-b-nbs2-lista-servico-nacional-snnfse-v1.01-20260122.xlsx). Download público por HTTPS com `?download=1`; SHA-256 `e74b0be8ad204e458932efb1716225a3fb5703a84e5475ce5c4c6789d1c61b1a`. Aba `LISTA.SERV.NAC.`: A código nacional, B item, C subitem, D desdobro, E descrição.

Foram extraídos 338 códigos presentes na coluna A. Zeros iniciais dos códigos numéricos da planilha foram recompostos em seis posições, e cada código foi conferido com a concatenação B+C+D, em dois dígitos por componente; duplicatas ou divergências interrompem a extração. A relação de `010701` com `0107` consta dessa lista. O catálogo derivado está em `schemas/catalogos/nfse-servicos-nacionais-v1.01.json`, com origem e hash do XLSX. Ele contém hierarquia e descrição, sem alíquotas ou fórmulas.

## Comportamento implementado

1. Consultar o endpoint já documentado `POST /calculadora/nfse/indicador-operacao/validate` com os códigos informados integralmente. Se o motor aceitar, preservar essa validação direta.
2. Quando o motor recusar, considerar consulta por subitem apenas se o código nacional tiver seis dígitos e estiver no catálogo oficial local íntegro, com seu subitem explicitamente relacionado.
3. Repetir a validação com esse subitem de quatro dígitos, formato admitido pelo OpenAPI. NBS, cClassTrib, cIndOp e data permanecem idênticos. Exigir `valido: true` do motor. Não há tentativa removendo `cTribNac`, escolha de outro subitem ou atribuição de classificação/NBS.
4. Manter código completo, documento e XML originais intactos. Guardar as duas chamadas e respostas, escopo `subitem-lc116`, hierarquia e hash do catálogo na memória. O aviso informa que o motor validou o subitem e **não validou especificamente o desdobramento**.

Código nacional desconhecido, classificação incompatível, recusa do subitem, ausência/divergência do catálogo ou motor indisponível continuam bloqueando o cálculo. A integridade do JSON derivado é fixada no serviço, SHA-256 `c2343f80ab393383f9ccd14df86098cd225ba2f4f587b624f64d165b96ec0a0b`; atualização exige revisão do catálogo e dos testes.

O cálculo de impostos continua exclusivamente no motor oficial e requer as confirmações já existentes. Não houve modificação de alíquotas, base, regras fiscais, OpenAPI, JAR ou banco. Esta adaptação documenta uma validação de alcance limitado, sem alegar homologação do desdobramento ou do XML fiscal.

## Verificação

- Integrações reais Regular e Simples com seis dígitos, validação direta com quatro dígitos, preservação do código completo, duas respostas oficiais e aviso de alcance: aprovados em `tests/nfse.php`.
- Código desconhecido `010799`, mesmo com subitem que seria aceito, permanece bloqueado; classificação incompatível também. API indisponível não permite cálculo.
- HTTP/Apache: importação, cálculo com seis dígitos, exportação do rastreio com ambas as respostas, histórico e retorno à NF-e 55: aprovados.
- XML privado do usuário calculado no motor real via Apache em sessão de teste própria e contexto Regular explicitamente confirmado: base original `375.00`, CBS `3.38`, IBS `0.38`, IBS + CBS `3.76`. Campos fiscais originais preservados. O teste não constitui determinação do regime/local de incidência para o contribuinte.

As duas divergências XSD anteriormente encontradas no XML privado permanecem registradas. Grupos/minuta fiscal de NFS-e continuam bloqueados. Esta correção permite a simulação validada por subitem; não corrige nem emite um XML fiscal.
