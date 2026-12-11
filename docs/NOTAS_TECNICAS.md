# Fontes fiscais consultadas em 11/12/2026

As fontes foram localizadas no [Portal Nacional da NF-e](https://www.nfe.fazenda.gov.br/portal/listaConteudo.aspx?tipoConteudo=04BIflQt1aY=), baixadas do próprio portal e seus textos extraídos para análise.

- [NT 2025.002 RTC v1.61](https://www.nfe.fazenda.gov.br/portal/exibirArquivo.aspx?conteudo=YtdheW9Fohk=), publicada em 09/12/2026: leiautes IBS/CBS/IS e regras condicionais. Há alterações de regras imediatas e alterações de leiaute da versão 1.60 previstas para 2027. Publicação não implica disponibilidade no motor instalado.
- [NT 2026.005 v1.01](https://www.nfe.fazenda.gov.br/portal/exibirArquivo.aspx?conteudo=zSgnErINMF8=), publicada em 02/12/2026: Simples Nacional. Utiliza-se o endpoint não assistido do contrato atual; o clássico está obsoleto.
- [NT 2026.006 v1.02](https://www.nfe.fazenda.gov.br/portal/exibirArquivo.aspx?conteudo=G/xTZsy3NEA=), publicada em 02/12/2026: vinculação a transações de pagamento. Não há transmissão de eventos nem execução de split payment neste projeto.
- [NT 2026.008 v1.02](https://www.nfe.fazenda.gov.br/portal/exibirArquivo.aspx?conteudo=rOcNQUi7Alw=), publicada em 02/12/2026: valores líquidos e ICMS previsto, com vigências e exceções próprias. Não se presume vItem/vNFTot nem adição automática de IBS/CBS ao valor comercial.

A [LC 214/2025 compilada](https://www.planalto.gov.br/ccivil_03/leis/lcp/lcp214compilado.htm) e o [portal de classificação da SVRS](https://dfe-portal.svrs.rs.gov.br/DFE/TabelaClassificacaoTributaria) foram consultados. Não há reimplementação local de fórmulas legais: motor e catálogos são consultados por vigência e contexto.

O pacote [XSD oficialmente listado em uso](https://www.nfe.fazenda.gov.br/portal/listaConteudo.aspx?tipoConteudo=BMPFMBoln3w%3D) obtido foi PL010g v1.03. Pacote XSD, NT e motor têm versões distintas. Validação XSD não certifica todas as regras de negócio nem a autorização fiscal.

## Adaptação rastreável do IS

O schema `ImpostoSeletivoDomain` do OpenAPI marca `pISEspec` como deprecated e instrui utilizar `adRemIS`. O tipo oficial `TIS` de `DFeTiposBasicos_v1.00.xsd` só admite adRemIS. O teste real de IS mostrou que enviar ambos ao gerador produz XML incompatível com esse XSD.

A exportação envia ao gerador oficial uma cópia sem pISEspec somente quando adRemIS também existe e é decimalmente equivalente. Divergência ou ausência do substituto bloqueia a exportação. Valores não são recalculados; o JSON de auditoria mantém os dois campos e o aviso é mostrado na simulação. Após essa adaptação documentada, o motor gera grupos aprovados pelo XSD e pelo validador oficial.

## Assinatura da minuta

TNFe exige `ds:Signature` em `leiauteNFe_v4.00.xsd`, linha 6729 do pacote instalado. A assinatura original é removida quando o conteúdo muda, não é reutilizada nem fabricada. Sem satisfazer o XSD, a saída da NF-e completa permanece bloqueada. Grupos e simulação são exportações separadas, sem autorização fiscal.
