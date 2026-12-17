# NFS-e nacional — importação e cálculo

Implementação local de 14/12/2026, posterior à v0.4.2. A NF-e modelo 55 mantém seu importador, cálculo e validação. NFS-e usa documento 91 nos contratos oficiais versionados; não é convertida em NF-e.

## Formatos e dados

Aceita `NFSe` no namespace `http://www.sped.fazenda.gov.br/nfse`, versões 1.00, 1.01 e 1.02, com um `infNFSe` e uma `DPS/infDPS`. Outros layouts municipais e DPS avulsa não são suportados. XML é analisado sem DTD, entidades ou acesso à rede e preservado integralmente na sessão. Também há reimportação do JSON próprio e adaptação de `NFSe.infNFSe`, com atributos em `@attributes`.

| Informação | Origem no XML nacional |
| --- | --- |
| Número | `infNFSe/nNFSe` |
| Data/hora inicial | `DPS/infDPS/dhEmi`, como referência editável |
| Competência | `DPS/infDPS/dCompet`, separada da emissão |
| Serviço | `DPS/infDPS/serv/cServ/xDescServ` |
| NBS / código nacional | `serv/cServ/cNBS` / `cTribNac` |
| Indicador | `DPS/infDPS/IBSCBS/cIndOp` |
| CST e classificação | `DPS/infDPS/IBSCBS/valores/trib/gIBSCBS/CST` e `cClassTrib` |
| Valor bruto | `DPS/infDPS/valores/vServPrest/vServ` |
| Base IBS/CBS | **`infNFSe/IBSCBS/valores/vBC`** |
| Total original | `infNFSe/IBSCBS/totCIBS/vTotNF` |

Não se usa a base do ISS (`infNFSe/valores/vBC`), o líquido (`vLiq`) ou o valor bruto como substituto automático da base IBS/CBS. Ausência permanece pendência. Totais são preservados no grupo nativo `sourceTotals.NFSe`; não se fabrica `ICMSTot`. A DPS corresponde a um serviço agregado. É possível editar ou excluir esse item, mas calcular exige exatamente um serviço.

O usuário confirma regime IBS/CBS, competência, fato gerador, incidência e classificação. A emissão é apenas a referência inicial do fato gerador; não é apresentada como determinação automática da data tributária. A opção pelo Simples e `regApTribSN` importados não escolhem o regime IBS/CBS.

## Motor oficial e validação

Contratos utilizados: `docs/openapi/local-regular.json` e `local-simples.json`.

1. `POST /calculadora/nfse/indicador-operacao/validate`: valida data, NBS, cClassTrib, cIndOp e cTribNac quando informado. Exige resposta `valido: true`. Se o desdobramento completo for recusado, a relação expressa no catálogo nacional oficial pode permitir validar o seu subitem LC 116, sem alterar o documento. O rastreio e o aviso distinguem esse alcance. Indisponibilidade, código desconhecido ou recusa do subitem bloqueiam o cálculo. Ver [evidências e condições](integracao/NFSE_VALIDACAO_SUBITEM.md).
2. Regular: `POST /calculadora/observabilidade/regime-geral`, `tpDoc: 91`, base IBS/CBS conferida e incidência confirmada. A base pode ser informada manualmente ou apurada pelo serviço oficial integrado ao editor de item: [apuração da base da NFS-e](NFSE_BASE_OFICIAL.md).
3. Simples: `POST /calculadora/observabilidade/simples-nacional/nao-assistido`, `tpDoc: "91"`, opção/regimes específicos, atividade, **receita bruta do Simples** e alíquotas efetivas explicitamente informadas pelo contribuinte. CRT e `tpRegimeIBSCBS` não são enviados para NFS-e.

Ao mudar entre Regular e Simples, a tela limpa a base e exige nova conferência. Componentes de base exclusivos de NF-e não são aceitos. O importador não cria atividade, receita bruta, alíquotas efetivas ou IS. As alíquotas dos exemplos do OpenAPI são usadas somente em testes identificados, nunca como valores padrão de produção.

Os catálogos oficiais de indicadores, locais e situações/classificações da NFS-e estão disponíveis em Classificações tributárias. O seletor de API continua limitado à consulta; não altera o regime da simulação. A validação da combinação não substitui o enquadramento fiscal pelo responsável.

O rastreio mantém o pedido e a resposta da validação NFS-e, a versão do motor e a execução de cálculo. A comparação monetária usa os totais originais de IBS/CBS da NFS-e. Não existem fórmulas locais de impostos.

## XSD e exportação

Fontes e hashes: `schemas/xsd/nfse/manifest.json`, obtidos da [documentação oficial de produção](https://www.gov.br/nfse/pt-br/biblioteca/documentacao-tecnica/documentacao-atual). Instalação sem modificar schemas existentes:

```powershell
& .\scripts\instalar-xsd-nfse.ps1
```

O script baixa somente pacotes públicos oficiais, confere SHA-256, restringe a extração à pasta de schemas e recusa arquivos locais divergentes. Os pacotes de terceiros não são versionados. Sem XSD instalado, a validação informa o impedimento; não acessa rede durante a leitura de documentos fiscais.

**Validar nota** verifica o original com o schema correspondente a `NFSe/@versao`. Importar para conferência não equivale a passar no XSD, validar assinatura ou comprovar autorização. Assim como na NF-e, é possível simular cálculos sem emitir um documento fiscal.

JSON, CSV com NBS, XML de simulação, payload, resposta e memória estão disponíveis. **Grupos e minuta fiscal de NFS-e permanecem bloqueados**: geração e validação integral de saída ainda não foram homologadas nesta aplicação. Os controles da tela mostram essa limitação. Não há emissão, assinatura, autorização ou consulta por chave de acesso.

## Evidências e impedimentos

- Motores reais: Regular `1.7.3-a286b4b3`, Simples `1.0.2-89b6e559`, banco `DBV0074`. Os casos sintéticos Regular 91 e Simples 91 coincidiram integralmente com chamadas diretas do mesmo payload; NF-e 55 e exportação dos seus grupos continuam aprovadas.
- O XML privado enviado foi aceito pelo importador como NFS-e 1.01. A validação XSD original reportou duas divergências: formato de CEP e série da DPS. Nada foi preenchido, corrigido ou assinado automaticamente. O arquivo não foi copiado para o repositório.
- A recusa literal do cTribNac de seis dígitos foi esclarecida no código-fonte e banco oficiais: a relação está no nível do subitem LC 116. A hierarquia do Anexo B oficial permite consultar o subitem, mantendo o código original e exigindo aceitação do motor com os mesmos NBS, cClassTrib, cIndOp e data. O resultado registra que o desdobramento completo não foi validado especificamente. O XML privado passou nesse fluxo de simulação. [Diagnóstico, fontes, hashes e testes](integracao/NFSE_VALIDACAO_SUBITEM.md).
- O exemplo NFS-e de construção civil do contrato Simples contém NBS não encontrado pelo catálogo Regular na data do exemplo. O teste de integração usa uma variação sintética explícita com NBS/indicador aceitos e atividade de serviço do catálogo, mantendo as alíquotas de exemplo apenas na fixture. Não se declara validado aquele exemplo integral nem todos os enquadramentos NFS-e.

Testes específicos: `php tests/nfse.php`, `node tests/nfse.cjs` e os cenários NFS-e em `tests/http.php`. Fixtures em `samples/` são fictícias, incompletas para autorização e identificadas como sem validade fiscal. Novos cenários, layouts e geração fiscal continuam exigindo validação própria.
