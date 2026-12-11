# Regras permanentes

- PHP 8.2, Apache/XAMPP, HTML/CSS/JavaScript puro; sem frameworks e sem build.
- Trabalhar somente neste projeto. Não alterar configurações globais sem autorização.
- Não delegar a outros agentes sem solicitação do usuário.
- Integrações somente com contratos OpenAPI efetivamente obtidos e versionados em docs/openapi.
- Motor oficial local é a única fonte de cálculo. Nunca usar alíquotas fixas ou resultados simulados em produção.
- Dinheiro e alíquotas em strings decimais; BCMath para operações. Preservar números JSON sem passagem por float.
- Ausência de tributo não significa zero. Exigir confirmação de parâmetros e local de incidência.
- Proteger XML contra DTD, entidades e rede; preservar original. XML fiscal só sai após XSD oficial.
- Bloquear destinos remotos para dados fiscais; não desativar TLS. CSRF, escaping e proteção de arquivos internos obrigatórios.
- Testar a cada etapa; distinguir testes simulados, reais e pendentes. Atualizar docs/PLANO_IMPLEMENTACAO.md e auditoria.
- Não declarar conclusão com requisitos essenciais sem validação. Registrar impedimentos com evidências.
