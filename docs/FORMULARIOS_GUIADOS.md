# Formulários guiados de parâmetros tributários

## Uso

A calculadora mantém os dados importados e passa a oferecer campos comuns, seletores e grupos ativáveis no lugar dos editores JSON:

- **Parâmetros tributários adicionais**, em Dados da operação: compra governamental no Regular; opção IBS/CBS, ente público e linha de alíquotas efetivas no Simples. A seção abre automaticamente no Simples.
- **Enquadramento complementar**, ao editar item: tributação regular complementar, IS e alíquotas nominais. Grupos exigidos pelo catálogo ou pela data são sinalizados. Não se cria alíquota padrão.
- Emitente e destinatário/tomador: identificação e endereço em campos próprios. Informações importadas sem campo específico continuam preservadas.
- Atividade do Simples: seletor alimentado pelo catálogo oficial local, na data e no tipo de documento da operação. Nenhuma atividade é selecionada automaticamente. Código importado não listado continua explícito; indisponibilidade do catálogo permite conferência e entrada manual, sem fingir consulta aprovada.

No Simples, selecione os anexos efetivamente utilizados pelo contribuinte e informe as alíquotas do período fornecidas pela contabilidade. O sistema não calcula essas taxas a partir da nota. O fator R é uma escolha explícita (igual/superior ou inferior a 28%); não é presumido. A exigência do fator R para atividade 09 e a linha de alíquotas são verificadas antes do cálculo, observada a exceção de somente receita do contrato.

**Vazio, nulo, false e zero são distintos.** “Não se aplica (nulo)” envia null quando o campo admite esse valor. Para informar zero, digite zero. Campos opcionais vazios não ganham valores de exemplo. Decimal com vírgula é aceito na edição; valores monetários/alíquotas permanecem strings, sem arredondamento ou conversão fiscal para float.

Grupos condicionais podem ser ativados ou desativados. O envio de um item exige os campos obrigatórios dos grupos ativos. Rascunhos da operação podem permanecer incompletos enquanto o usuário edita; calcular continua sujeito às validações da interface e do motor.

Trocar o regime separa os parâmetros fiscais, limpa a confirmação da classificação dos itens e impede envio de grupos do Regular ao Simples. Enquanto o documento permanece aberto na página, a seleção anterior de parâmetros pode ser restaurada ao voltar ao regime. Essas cópias de edição são temporárias no navegador; o documento salvo contém o contexto atual. O XML original não é modificado.

## Implementação e limites

- Definições derivadas dos contratos já versionados e servidos localmente. Sem novas bibliotecas, endpoints tributários presumidos ou envio a CDNs.
- Interface normal sem editores JSON. Adaptadores internos continuam preservando o formato existente, importação/exportação e rastros; documentação técnica permanece acessível separadamente.
- Decimal validado e comparado sem float, booleanos usam seletores explícitos e códigos mantêm zeros iniciais. Conteúdo é inserido via DOM/textContent, sem executar HTML importado.
- Respostas atrasadas de contrato/catálogo não substituem contexto atual. Falhas do contrato impedem envio silencioso de formulários incompletamente carregados.
- Os seletores usam os domínios documentados. Exigências adicionais por enquadramento/vigência e demais validações do motor continuam valendo. A existência de um campo no contrato não comprova implementação de todo cenário no motor.
- Grupos e propriedades importadas não cobertos pelos campos apresentados são conservados no contexto atual; não existe editor técnico livre para alterá-los nesta interface.

## Testes e auditoria — 17/12/2026

- `node tests/guided.cjs`: contratos reais versionados, anexos, preenchimento de controles vazios, precisão, limites, false/nulo/zero, preservação de dados importados, obrigatórios, carregamento, falha de contrato, resposta atrasada e troca de regime (DOM simulado).
- `php tests/guided.php`: nove verificações reais no Simples, tributação regular complementar e compra governamental. Os objetos das fixtures são os mesmos construídos pelos controles nos testes JS. Respostas iguais à chamada direta; grupos Regular aprovados em XSD e no validador do motor.
- `tests/guided-fixtures.json`: exemplos fiscais fictícios, taxas do exemplo oficial apenas nos testes; não carregados pela aplicação em produção.
- Todas as suítes JavaScript existentes passaram; regressão HTTP realizada pelo runner `tests/persistent-http.php`, com banco descartável e sessão isolados.
- Novos testes integrados à CI JavaScript e ao testar.bat (PHP/motores). Nenhum cálculo de teste salvo no banco do usuário.
- Revisão visual e axe-core no Edge real concluídos em 17/12/2026 para os estados documentados, em desktop/mobile e três temas, com correção da grade e do foco. Ver [avaliação e limites](AVALIACAO_VISUAL_ACESSIBILIDADE.md). Não representa teste físico no Safari/leitor de tela ou certificação de acessibilidade.
