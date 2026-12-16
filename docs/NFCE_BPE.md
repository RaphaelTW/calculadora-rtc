# NFC-e e BP-e — leitura e cálculo

## Escopo implementado

- NFC-e modelo 65, leiaute 4.00, nas raízes NFe e nfeProc do namespace oficial da NF-e. Mantém produtos, quantidades, valores, tributos originais e totais; não é convertida para modelo 55.
- BP-e modelo 63, versão 1.00, raízes BPe e bpeProc. Suporte inicial ao bilhete normal (tpBPe=0), modais rodoviário, aquaviário e ferroviário. A passagem é uma prestação agregada, sem dividir componentes da tarifa em produtos.
- JSON próprio reimportável; adaptador JSON BPe.infBPe e bpeProc.BPe. Modelos identificados no catálogo, interface, histórico e arquivos de simulação.

BP-e aéreo/metropolitano, substituição, doação, estorno, compra governamental e multa/juros não são tratados neste escopo. XML fiscal e minuta de NFC-e/BP-e continuam bloqueados; simulação, JSON e CSV não comprovam autorização fiscal.

## Valores e confirmações

No BP-e, a base vem somente de imp/IBSCBS/gIBSCBS/vBC. Valores vBP, vBPLiq, vPgto, ICMS e os componentes não substituem a base IBS/CBS. O total original usa imp/vTotDFe quando presente e vBP como referência do bilhete no leiaute anterior. Os valores originais são preservados separadamente em sourceTotals.BPe. Ausência não vira zero. Não há soma automática dos tributos ao bilhete.

A emissão é referência inicial de data; regime, classificação e incidência exigem conferência. BP-e também exige confirmação do contexto/comprador. Alterar o regime limpa a base anterior para impedir reutilização da base IBS/CBS como receita do Simples. No Simples, atividade, receita e alíquotas efetivas precisam ser informadas e validadas pelo motor.

## Fontes e instalação

A NFC-e compartilha o leiaute oficial da NF-e: https://www.nfe.fazenda.gov.br/Portal/listaConteudo.aspx?tipoConteudo=04BIflQt1aY%3D . A validação estrutural utiliza o pacote PL010g já instalado; a fixture NFC-e foi aprovada nesse XSD.

BP-e: https://dfe-portal.svrs.rs.gov.br/Bpe/Documentos . Pacote NT 2026.004 RTC 1.02 obtido por HTTPS e instalado com SHA-256 no manifesto schemas/xsd/bpe/manifest.json. Reinstalação em outra cópia:

```powershell
powershell -NoProfile -File scripts/instalar-xsd-bpe.ps1
```

O instalador confere o hash, restringe origem/diretório e não substitui schemas divergentes. Os XSD baixados não são versionados; o manifesto e o instalador são.

## Evidências e limites da validação — 16/12/2026

O catálogo local /calculadora/dados-abertos/dfe/grupos retornou NFCE/65 e BPE/63 como suportados. Foram usados exclusivamente endpoints dos contratos versionados em docs/openapi. Os motores Regular 1.7.3-a286b4b3 e Simples 1.0.2-89b6e559 realizaram cálculos reais dos dois modelos. Respostas Regular foram comparadas com chamadas diretas do mesmo payload; alíquotas EXEMPLO do contrato são usadas somente nas fixtures Simples.

As fixtures samples/exemplo-nfce.xml e samples/exemplo-bpe.xml são fictícias, possuem assinatura de teste sem validade criptográfica e não foram autorizadas pela SEFAZ. Ambas passaram no XSD local. Isso não representa certificação fiscal nem validação com documentos reais do usuário.

32 verificações específicas em tests/consumer-tickets.php passaram: layouts, segurança XML, valores/base separados, confirmações, cálculo real Regular/Simples e bloqueio de exportação fiscal. A suíte PHP completa, incluindo regressões NF-e/NFS-e/CT-e/NF3e, histórico e HTTP isolado, passou. Todas as suítes JavaScript e a sintaxe PHP passaram. Testes de interface cobrem rótulos, totais, zero e agregação. Validação visual em navegador, documentos reais do usuário e cenários fora do escopo permanecem pendentes.
