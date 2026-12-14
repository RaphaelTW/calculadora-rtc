# v0.4.4 — CT-e modelo 57 e cálculo oficial

A calculadora passa a importar CT-e modelo 57 versão 4.00 e calcular IBS/CBS nos motores oficiais locais, preservando os fluxos de NF-e e NFS-e.

- Importação XML CTe/cteProc e JSON conhecido/próprio, com tomador identificado e prestação agregada.
- Base IBS/CBS separada do valor da carga, base ICMS e valor recebido. Confirmações explícitas; mudança de regime limpa a base.
- Tipo 57 nos motores Regular e Simples, catálogo contextual CTE, histórico, totais originais e exportações de simulação adaptados.
- Schemas oficiais CT-e com manifesto de origem/SHA-256 e instalador que preserva os arquivos existentes.

Validação: 241 verificações PHP mais clientes oficiais/JSON/BCMath, dez suítes JavaScript e sintaxe PHP/JS aprovados no Apache/XAMPP. Integrações reais Regular/Simples coincidiram com chamadas diretas do mesmo payload. Fixtures sintéticas e alíquotas de exemplo dos testes estão identificadas. O XML privado passou no XSD oficial e no cálculo pela tela; nenhum documento privado foi incluído no repositório.

Pré-release: geração de grupos/minuta fiscal CT-e permanece bloqueada. Não há emissão, assinatura ou autorização; aprovação estrutural do original não comprova autorização ou homologação de uma nova saída. CT-e OS, Simplificado, outros modelos/versões e tratamentos não enumerados não foram homologados nesta implementação. Avaliação completa de acessibilidade permanece pendente.

Detalhes: [CT-e](https://github.com/RaphaelTW/calculadora-rtc/blob/v0.4.4/docs/CTE.md) e [auditoria](https://github.com/RaphaelTW/calculadora-rtc/blob/v0.4.4/docs/AUDITORIA.md).
