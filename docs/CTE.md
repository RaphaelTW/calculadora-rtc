# CT-e modelo 57 — importação e cálculo

Implementação de 14/12/2026, posterior à v0.4.3. Aceita `CTe` ou `cteProc` no namespace `http://www.portalfiscal.inf.br/cte`, com `infCte` versão 4.00 e modelo 57. CT-e OS, outros modelos e versões continuam fora deste importador. O Simplificado possui [importador próprio e limitações do motor documentadas](CTE_SIMPLIFICADO.md).

## Dados preservados

| Campo da aplicação | Origem no CT-e |
| --- | --- |
| Número, série, referência inicial do fato gerador | `ide/nCT`, `serie`, `dhEmi` |
| Valor bruto da prestação | `vPrest/vTPrest` |
| Base IBS/CBS | `imp/IBSCBS/gIBSCBS/vBC` |
| CST e classificação | `imp/IBSCBS/CST` e `cClassTrib` |
| Total original | `imp/vTotDFe`; se ausente, referência identificada como `vPrest/vTPrest` |
| Valor recebido | `vPrest/vRec`, preservado separadamente |
| Tomador | `ide/toma3/toma`: 0 remetente, 1 expedidor, 2 recebedor, 3 destinatário; ou `ide/toma4` para 4 |

A prestação é um serviço agregado, sem criar produtos a partir de pesos, volumes, componentes de frete ou NF-e referenciadas. Valor da carga e base ICMS não substituem a base IBS/CBS. NCM/NBS não são deduzidos da mercadoria transportada. O original permanece integralmente na sessão; percurso e dados da carga ficam como contexto, sem escolher automaticamente a incidência.

Regime, fato gerador, tomador, classificação e incidência exigem conferência. O endereço oferecido para copiar na revisão é o do tomador identificado no XML, sem confundir expedidor/recebedor com o destinatário. Alterar Regular/Simples limpa a base e a confirmação do contexto.

## Cálculo e formatos

Os contratos versionados `docs/openapi/local-regular.json` e `local-simples.json` suportam `tpDoc` 57. Regular usa `/calculadora/observabilidade/regime-geral`; Simples usa `/calculadora/observabilidade/simples-nacional/nao-assistido`. O motor é a única fonte dos valores dos impostos.

No Regular, a base IBS/CBS pode vir do XML; se ausente, permanece pendente. No Simples, receita bruta, atividade, CRT, IS e alíquotas efetivas do contribuinte precisam ser conferidos conforme o contrato. Nada disso é escolhido automaticamente pela aplicação. O teste Simples usa atividade 05 do catálogo e alíquotas EXEMPLO dos contratos, exclusivamente na fixture, sem valores padrão de produção.

Além do XML, aceita JSON próprio reimportável, `CTe.infCte` ou `cteProc.CTe.infCte` com atributos em `@attributes`, e payload oficial identificado como 57. Payloads importados continuam exigindo a confirmação do contexto CT-e. JSON, CSV, XML de simulação, payload, resposta e memória podem ser exportados.

**Grupos e minuta de XML fiscal CT-e estão bloqueados no servidor e na tela.** Não foi homologada geração fiscal desse documento; não há emissão, assinatura ou autorização. A aprovação de XSD do original não significa que uma nova saída fiscal esteja validada.

## Schemas oficiais e instalação

Fonte: [Portal oficial do CT-e — Esquemas XML](https://www.cte.fazenda.gov.br/portal/listaConteudo.aspx?tipoConteudo=0xlG1bdBass%3D). Pacotes públicos NT 2026.004 RTC 1.01 e NT 2026.005 RTC SN 1.00 obtidos por HTTPS, com origem e SHA-256 em `schemas/xsd/cte/manifest.json`. O validador do original usa `cte_v4.00.xsd` ou `procCTe_v4.00.xsd` do pacote NT 2026.005. Arquivos originais não foram alterados; os XSD são instalados por nome, preservando suas referências relativas.

```powershell
& .\scripts\instalar-xsd-cte.ps1
```

O instalador confere os hashes, restringe arquivos à pasta de schemas e recusa substituição de arquivos existentes divergentes. Os pacotes não são versionados no Git. É instalação persistente: não precisa repetir após reiniciar o computador. Na rotina, inicie Apache e os motores normalmente. Sem schema instalado, a validação informa o impedimento, sem baixar arquivos durante a leitura fiscal.

## Evidências e limites

- XML privado enviado: importado como CT-e 57 versão 4.00, aprovado no XSD oficial instalado. Em cenário Regular com incidência de teste explicitamente confirmada: base original `94.68`, prestação `107.59`, CBS `0.85`, IBS `0.09`, IBS + CBS `0.94`. Não houve alteração de códigos, base, valores ou XML original. Não se afirma que o contexto de teste determine a incidência fiscal do contribuinte.
- Motores reais Regular `1.7.3-a286b4b3` e Simples `1.0.2-89b6e559`: respostas dos cenários testados coincidem com chamadas diretas do mesmo payload. Sem fórmula local ou float fiscal. Regime, classificação e nomenclatura continuam sujeitos às regras do motor, sem promessa de homologação de todos os tratamentos.
- Fixtures públicas fictícias e deliberadamente incompletas para autorização: 25 testes CT-e cobrem dados, JSON, namespace, versão, base/tomador duplicados, DTD/XXE, ausências, prestação única, mudança de base por regime, integrações e bloqueio fiscal. `tests/http.php` cobre upload multipart, validação, cálculo, exportações e retorno à NF-e.
- Edge headless em sessão/perfil próprios: tipo CT-e, modal sem peso/quantidade da carga, base conferida, bloqueio de componentes NF-e, prestação única, totais, cálculo real e mudança para Simples limpando base/confirmação. Não houve nova certificação ou avaliação completa de acessibilidade.

Comandos: `php tests/cte.php`, `node tests/cte.cjs` e `testar.bat` com Apache, motores e XSD instalados. Originais privados e artefatos de teste ficam fora do Git. A ampliação não altera os importadores/cálculos de NF-e 55 ou NFS-e 91.
