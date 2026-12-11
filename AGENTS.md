# Regras permanentes

- PHP 8.2, Apache/XAMPP e JavaScript próprio sem build. Por solicitação posterior do usuário: Bootstrap 6.0.0-alpha.2, SweetAlert2, Toastr (jQuery apenas como dependência), loader 22 do CSSPortal e axe-core. Bibliotecas locais, versões e integridade registradas; nenhum envio de dados fiscais a CDNs.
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
