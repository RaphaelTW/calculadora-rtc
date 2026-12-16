# Componentes e documentação de terceiros

A licença MIT na raiz cobre o código próprio deste projeto. Ela não concede direitos sobre componentes, documentos, marcas ou serviços de terceiros.

| Artefato | Origem e tratamento |
| --- | --- |
| Motores Java e bancos oficiais | Receita Federal/Portal Nacional de Tributação sobre Consumo. Não distribuídos neste repositório; obter no portal oficial e observar seus termos |
| Pacote XSD oficial da NF-e | Portal Nacional da NF-e, PL010g v1.03 registrado no manifesto. O pacote não é distribuído neste repositório; baixar da fonte oficial conforme o README |
| Especificações OpenAPI e exemplos oficiais | Cópias documentais identificadas em docs/openapi e arquivos de integração, com origem, versão e hashes. Não são código autoral licenciado por este projeto |
| Legislação e Notas Técnicas referenciadas | Fontes oficiais vinculadas na documentação. Os PDFs baixados e textos extraídos localmente não são distribuídos |
| XAMPP, PHP, Java e demais ferramentas | Componentes externos, não incorporados à licença MIT deste projeto |

O envelope `schemas/xsd/grupos-nfe.xsd` é próprio da aplicação e referencia tipos do pacote oficial sem modificá-los. A aplicação é independente e não representa uma ferramenta publicada ou homologada pela Receita Federal, SEFAZ ou SERPRO.

## Bibliotecas da interface

Cópias locais em `assets/vendor`, sem requisições externas durante o uso. Fontes e hashes SHA-384 estão em `assets/vendor/manifest.json`; os arquivos `*.LICENSE.txt` preservam as licenças dos fornecedores.

| Componente | Versão | Licença |
| --- | --- | --- |
| Bootstrap | 6.0.0-alpha.2 | MIT |
| SweetAlert2 | 11.26.26 | MIT |
| jQuery (dependência do Toastr) | 3.7.1 | MIT |
| Toastr | 2.1.4 | MIT |
| axe-core | 4.14.1 | MPL-2.0 |

Loader adaptado do exemplo **22 / sp-22**, seção Dot Loaders do [CSSPortal](https://www.cssportal.com/css-loader-generator/): dimensões e animação preservadas; cores e nome do seletor adaptados em `assets/css/appearance.css`. Essa atribuição não relicencia o conteúdo do fornecedor. Licença do Toastr obtida no repositório upstream CodeSeven/toastr, arquivo LICENSE.

### Ícones

A documentação do [Puppertino](https://puppertino.com/docs/icons/) recomenda Phosphor Icons e informa que não distribui uma família própria. O framework CSS Puppertino não foi incorporado nesta alteração.

| Componente | Versão | Licença e arquivos |
| --- | --- | --- |
| Phosphor Icons Core, peso Regular | 2.1.1 | MIT; SVGs selecionados e `assets/vendor/icons/phosphor.LICENSE.txt` |
| Bootstrap Icons, arquivos JSON/XML | 1.13.2 | MIT; SVGs selecionados e `assets/vendor/icons/bootstrap-icons.LICENSE.txt` |

Fontes exatas e hashes SHA-384 de cada SVG estão em `assets/vendor/icons/manifest.json`. Os arquivos originais são preservados; a aplicação usa máscaras CSS com currentColor, sem fontes ou requisições externas durante o uso.


Schemas nacionais de NFS-e: pacotes oficiais públicos 1.01 e 1.02, obtidos separadamente da documentação de produção do Portal NFS-e. Origem, data e SHA-256 em `schemas/xsd/nfse/manifest.json`; arquivos mantidos sem modificações e sob seus termos originais. O instalador não transfere documentos fiscais.

Catálogo de serviços nacionais de NFS-e: dados de hierarquia/descrição extraídos do Anexo B oficial v1.01 (22/01/2026), aba LISTA.SERV.NAC., com origem e hash do XLSX em `schemas/catalogos/nfse-servicos-nacionais-v1.01.json`. Proveniência e transformação documentadas em `docs/integracao/NFSE_VALIDACAO_SUBITEM.md`. Não contém alíquotas.

Schemas CT-e 4.00: pacotes oficiais NT 2026.004 RTC 1.01 e NT 2026.005 RTC SN 1.00, obtidos separadamente do Portal CT-e. Origem e SHA-256 em schemas/xsd/cte/manifest.json; arquivos preservados sob seus termos originais, sem modificação.

Schemas NF3e 1.00a / NT 2026.004 RTC 1.02: pacote oficial público da SVRS, obtido separadamente. Origem e SHA-256 em schemas/xsd/nf3e/manifest.json; arquivos preservados sem modificações e sob seus termos originais.

Puppertino 2.0.0 — CSS local, licença MIT; fontes e SHA-256 em assets/vendor/puppertino/manifest.json.

Schemas BP-e: pacote oficial SVRS NT 2026.004 RTC 1.02, preservado sem alteração, com manifesto e instalador em schemas/xsd/bpe e scripts/instalar-xsd-bpe.ps1. Mantém os termos do publicador; não é código próprio sob MIT.
