# v0.4.3 — NFS-e nacional e validação por subitem

A calculadora passa a importar e calcular IBS/CBS de NFS-e nacional, mantendo o fluxo de NF-e modelo 55. O serviço usa NBS, indicador da operação, bases e totais próprios, com confirmação explícita dos dados e cálculo exclusivamente nos motores oficiais locais.

- Integração documento 91 nos motores Regular e Simples, sem reutilizar base IBS/CBS como receita bruta ao mudar de regime.
- Compatibilidade com validação pelo subitem LC 116, apenas para códigos relacionados no catálogo nacional oficial íntegro. Código completo preservado; tentativas, respostas e alcance limitado registrados no rastreio e no aviso.
- Interface, histórico, CSV, JSON e XML de simulação distinguem NFS-e de NF-e.
- Instalador dos XSD nacionais por HTTPS, com hashes SHA-256 e preservação dos arquivos oficiais existentes.

Validação no Apache/XAMPP: 204 verificações PHP, testes dos clientes oficiais/JSON/BCMath, nove suítes JavaScript e sintaxe PHP aprovados. Casos sintéticos com motores reais Regular/Simples e regressões NF-e passaram; cenários simulados estão identificados. XML privado do usuário importado e calculado sem alteração dos campos originais. Edge verificou o fluxo de cálculo e o aviso por subitem; axe-core do modal NFS-e passou nos três temas.

Pré-release: grupos e minuta fiscal de NFS-e permanecem bloqueados. A validação por subitem não comprova validação específica do desdobramento; as divergências XSD do documento original continuam registradas. Não há emissão, assinatura, autorização ou certificação tributária/acessibilidade universal. Layouts municipais e outros tipos de documentos ainda não foram implementados.

Detalhes: [NFS-e](NFSE.md), [validação por subitem](integracao/NFSE_VALIDACAO_SUBITEM.md) e [auditoria](AUDITORIA.md).
