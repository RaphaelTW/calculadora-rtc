# Consulta de novas versões dos motores

A aplicação consulta apenas metadados públicos de versão, usando GET em duas URLs oficiais fixas. Não envia notas, valores, chaves, documentos, cookies ou parâmetros fiscais. As operações GET correspondentes estão nos contratos OpenAPI já versionados.

Fontes verificadas em 16/12/2026 com HTTP 200:

- Regular: https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/api/calculadora/dados-abertos/versao (`api.json`: GET /calculadora/dados-abertos/versao).
- Simples: https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/api-simples-nacional/versao (`api-simples-nacional.json`: GET /versao).

Consulta automática na abertura, no botão Atualizar conexões e a cada seis horas enquanto a página permanece aberta. Respostas válidas são guardadas por seis horas; falhas por cinco minutos. Falha ou resposta inválida não gera aviso no topo e não é interpretada como confirmação de ambiente atualizado; o estado da consulta continua disponível na resposta de metadados. Não há instalação automática nem execução de código remoto.

O aviso de versão superior compara os três componentes numéricos (ex.: 1.10.0 é maior que 1.9.0) e mostra versão local e publicada. Uma revisão com o mesmo número e hash diferente não prova qual é mais recente: não gera aviso no topo. O popup usa SweetAlert2 e aparece uma vez por combinação de versões por sessão de navegador; o aviso permanece na tela. O usuário é orientado a aguardar a atualização e validação pela equipe responsável. Os cálculos locais não são bloqueados por falha de internet.

## Limite da fonte

A fonte identifica o serviço oficial online. Ela não é um manifesto de releases dos pacotes offline e não comprova que um download JAR já acompanha essa versão. Mudanças de banco ou de build sem incremento da versão numérica não podem ser classificadas automaticamente como atualização. Conferir o pacote, o banco, os contratos e os testes continua necessário antes de substituir o motor instalado.

Na consulta real, Regular publicou 1.7.3-a286b4b3, igual ao local; Simples publicou 1.0.2-3938484b, enquanto o local executava 1.0.2-89b6e559. O banco online Simples informado era V0073 de 09/11/2026. Essa diferença não foi anunciada como versão mais recente.

## Segurança e testes

URLs não são configuráveis pela requisição, TLS é verificado, redirecionamentos são recusados e tempo/tamanho de resposta são limitados. O cache fica em storage, protegido pelo Apache. O status local continua usando exclusivamente os motores locais.

12 verificações PHP com fontes simuladas cobriram comparação, cache, expiração, timeout e formato inválido. Testes JavaScript simulados verificaram aviso, repetição por sessão, recuperação e silêncio em caso de indisponibilidade. Consulta real pelo Apache retornou os dois metadados oficiais. Não foi publicada uma versão real nova para testar o alerta; esse cenário foi validado por simulação. Inspeção visual no navegador permanece pendente.
