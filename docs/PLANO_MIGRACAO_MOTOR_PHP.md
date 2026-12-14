# Possível migração dos motores tributários para PHP

Registro da conversa de 14/12/2026. **Planejamento futuro, sem implementação ou mudança da fonte de cálculo atual.**

## Motivação

Avaliar uma implementação integralmente em PHP para reduzir dependências de execução e estudar compatibilidade com hospedagem compartilhada, como o Plano M da HostGator. A hospedagem informa que Java/Tomcat não são compatíveis com esse plano; executar Java por PHP não elimina essa limitação.

Referências consultadas: [compatibilidades da HostGator](https://suporte.hostgator.com.br/hc/pt-br/articles/30811116692115-Quais-s%C3%A3o-as-compatibilidades-da-HostGator) e [termos de utilização, seção 9](https://www.hostgator.com.br/termos-de-servico). Revalidar essas condições quando o estudo começar.

## O que a migração significaria

O site já utiliza PHP. O componente a reimplementar seria a lógica dos motores oficiais Java, incluindo regras, catálogos, vigências, validações, resultados e memória de cálculo. Converter o script PowerShell de inicialização não substitui esse trabalho.

Uma reescrita própria não se torna automaticamente o componente oficial. A premissa atual do projeto é usar exclusivamente os motores oficiais locais. Mudar essa premissa exige uma decisão explícita de escopo e validação; este documento apenas registra a possibilidade.

## Escopo a investigar

- Regime Regular, Simples Nacional, IBS, CBS e IS; diferenças de contratos entre os motores.
- CST, cClassTrib, NCM/NBS, vigências, local de incidência e regras condicionais de cada operação.
- Base manual e por componentes, reduções, diferimentos, suspensão, monofasia, créditos e demais tratamentos documentados oficialmente.
- Precisão monetária, escalas e arredondamentos compatíveis com o comportamento oficial; valores decimais em strings e BCMath, sem passagem por float.
- Ausência de tributo distinta de zero; erros por item, execução em lote, consolidação e rastreabilidade das decisões.
- Grupos XML, schemas XSD oficiais, memória de cálculo, fundamentação e exportações. Preservar originais e manter bloqueios de assinatura e autorização fiscal.

Conferir licenças dos fontes e dados oficiais antes de definir como reaproveitá-los. O escopo real deve sair do inventário de contratos e fontes, sem regras presumidas.

## Etapas propostas para um estudo futuro

1. Inventariar fontes Java, dependências, contratos OpenAPI e bancos oficiais; registrar versões e hashes.
2. Mapear o comportamento necessário por regime, operação e vigência, incluindo casos não suportados.
3. Verificar extensões PHP, limites de memória/tempo, acesso a dados e desempenho no ambiente de hospedagem pretendido. Usar PHP não garante compatibilidade com o Plano M.
4. Criar um protótipo isolado de produção, usando exemplos oficiais e dados fictícios; manter os motores oficiais como referência comparativa.
5. Executar testes de equivalência de resultados, erros, arredondamentos, grupos XML e memória de cálculo. Cobrir casos limites e confirmar compatibilidade XSD.
6. Registrar divergências, cobertura e limitações. Exemplos coincidentes não comprovam equivalência universal. Bloquear cenários ainda não validados.
7. Definir atualização contínua de regras, catálogos, bancos e schemas, com regressões por versão, antes de decidir sobre uso efetivo.

## Condições para uma decisão

- Evidências de equivalência nos cenários explicitamente cobertos, revisão de segurança e validação tributária apropriada ao escopo.
- Responsável e processo definidos para acompanhar as atualizações oficiais e manter o motor próprio.
- Capacidade de diagnosticar divergências e retornar à execução oficial sem misturar resultados incompatíveis.
- Documentação clara de que a reimplementação é própria, com limites conhecidos e sem declaração indevida de homologação.

## Alternativas que continuam disponíveis

- Manter o uso local com XAMPP e os motores Java oficiais.
- Hospedar PHP e motores oficiais juntos em uma VPS compatível, com serviços iniciados automaticamente.
- Manter o Plano M para outros sites e hospedar a calculadora completa separadamente.

Não há prazo, orçamento ou compromisso de reescrita definido. Até uma nova decisão, **os motores oficiais continuam sendo a única fonte de cálculo do projeto**.
