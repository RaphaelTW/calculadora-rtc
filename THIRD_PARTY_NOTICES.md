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
