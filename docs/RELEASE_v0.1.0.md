# Calculadora RTC v0.1.0 — Primeira prévia pública

Calculadora local de IBS, CBS e IS para PHP 8.2/XAMPP, integrada aos motores oficiais offline da Receita Federal. Interface em português, construída com HTML, CSS e JavaScript puro, sem frameworks ou processo de build.

## O que está disponível

- Importação de NF-e XML modelo 55 (NFe/nfeProc), JSON documentado e cadastro manual de produtos.
- Revisão do local de incidência e das classificações, com confirmação em lote sem sobrescrever códigos diferentes.
- Cálculo individual ou em lote, consultas oficiais, totalização, comparação com o documento original e memória de cálculo.
- Clientes separados para Regime Regular e Simples Nacional, com configuração e teste de conexão.
- Exportação XML de simulação, grupos tributários validados, JSON reimportável, CSV, payload e resposta do motor.
- Histórico temporário de sessão, tabela compacta e navegação mobile.
- Precisão decimal com BCMath, proteção dos originais e controles contra XXE, CSRF, XSS, SSRF e fórmulas em CSV.

## Instalação

Clone o repositório no htdocs, inicie o Apache e abra `http://localhost/calculadora-rtc/`. Instale os motores e o pacote XSD separadamente conforme o README. Não há dependência de MySQL, Composer ou npm para executar a aplicação.

Os binários/bancos oficiais, schemas de terceiros, configurações locais, logs e documentos fiscais reais não são distribuídos nesta release. A licença MIT cobre o código próprio; os componentes e documentos de terceiros mantêm seus próprios termos.

## Validação

Antes da publicação foram executados testes PHP, testes de interface JavaScript, navegação mobile e lint. Os testes locais incluem chamadas reais às duas APIs e comparação de uma operação equivalente com o simulador oficial. Os cenários com parâmetros de exemplo ou respostas simuladas são identificados nos relatórios.

Referências utilizadas: motor Regular 1.7.3-a286b4b3, Simples 1.0.2-89b6e559 e banco V0074, com os hashes dos artefatos registrados. A CI do GitHub verifica sintaxe e funções de interface; ela não executa os motores nem comprova conformidade tributária.

## Limites desta prévia

Não há autorização SEFAZ, assinatura digital, suporte multiusuário ou persistência definitiva do histórico. A minuta completa de NF-e permanece bloqueada quando não satisfaz o XSD oficial, incluindo a assinatura obrigatória. A validação de todos os tratamentos especiais e de todas as regras das Notas Técnicas não foi exaurida. Esta release não representa homologação fiscal universal.

## Documentação

- [Instalação e utilização](https://github.com/RaphaelTW/calculadora-rtc/blob/v0.1.0/README.md)
- [Auditoria, testes e limitações](https://github.com/RaphaelTW/calculadora-rtc/blob/v0.1.0/docs/AUDITORIA.md)
- [Integração e endpoints](https://github.com/RaphaelTW/calculadora-rtc/blob/v0.1.0/docs/INTEGRACAO.md)
- [Motor offline](https://github.com/RaphaelTW/calculadora-rtc/blob/v0.1.0/docs/integracao/MOTOR_OFFLINE.md)
- [Histórico de versões](https://github.com/RaphaelTW/calculadora-rtc/blob/v0.1.0/CHANGELOG.md)
