# Importação em lote por XML

## Uso

Na Calculadora, a opção **Importar em lote por XML**, ao lado de Importar XML, abre uma tela própria. O lote aceita os tipos já suportados: NF-e, NFC-e, NFS-e nacional, CT-e, BP-e normal e NF3e normal. Podem ser misturados; os limites e layouts dos importadores individuais continuam válidos.

1. Arraste ou selecione vários XML. Limites iniciais: 100 arquivos, 10 MB de XML e 500 itens no total. Cada arquivo é enviado separadamente; um arquivo inválido não impede os demais. Erros aparecem na lista de arquivos não processados.
2. Clique em **Conferir** para abrir um documento na calculadora. A simulação individual anterior fica guardada. Confira regime, base, classificação, incidência e confirmações específicas do modelo. O lote não confirma códigos ou escolhe local automaticamente.
3. Use **Salvar conferência e voltar ao lote**. Validações pendentes impedem a confirmação. Cancelar restaura a simulação anterior sem guardar as alterações no documento do lote.
4. Use **Calcular conferidos**. Os documentos conferidos e ainda não concluídos são enviados um por vez ao respectivo motor local. O botão de interrupção para após o documento em andamento. Não cancela uma requisição já enviada.
5. Cada nota tem resultado, detalhes e registro de histórico próprios. O cálculo incompleto ou com erro não interrompe a fila. Documentos já concluídos não são calculados novamente pelo mesmo lote, evitando duplicação acidental. Para recalcular intencionalmente, abra e altere/confira os dados ou importe novamente.

A conferência usa a calculadora existente. Também é possível calcular o documento nela; ao salvar a conferência, o lote aproveita o resultado calculado no servidor, se o contexto continuar idêntico. Nenhum resultado vindo do navegador é aceito como cálculo oficial.

## Armazenamento e segurança

O lote fica na sessão PHP e é independente do histórico permanente e da simulação individual. Ao voltar da conferência, o documento individual anterior é restaurado. Recarregar a página mantém a fila enquanto a sessão existir; erros de upload apresentados no navegador não são persistidos após recarregar. Em nova sessão será necessário importar os arquivos novamente. Remover ou limpar o lote não exclui o histórico de cálculos.

O XML original, hash e dados importados são preservados por documento na sessão. IDs aleatórios pertencem somente à sessão atual. Alterações de contexto exigem nova confirmação. Tipo e chave não podem ser trocados durante a conferência; totais e tributos originais são restaurados a partir da origem mantida no servidor. Todas as ações de escrita exigem POST com CSRF. DTD/entidades/rede são bloqueados pelo importador existente. Totais permanecem strings decimais e todo cálculo é realizado no motor oficial local. Não existe soma fiscal entre notas nem exportação fiscal de um lote misto.

Limites adicionais de memória: 8 MB de documentos normalizados e 16 MB de resultados para o lote. Se excedidos, reduza a quantidade de documentos. Falha ao gravar no histórico permanente gera aviso explícito junto ao resultado. Verifique o banco antes de considerar o resultado arquivado.

Duplicidades por chave são sinalizadas no lote e na consulta do histórico, sem apagar ou desativar registros automaticamente. O usuário deve conferir antes de calcular novamente uma mesma nota.

## Aparência

Puppertino 2.0.0 completo já instalado localmente, com origem, licença e hashes no manifesto existente. Utilizadas classes p-card, p-button, p-button-touch e p-table, combinadas com componentes próprios e variáveis dos temas claro/escuro/contraste. As páginas usam cartões agrupados, botões arredondados e alvos de toque de 44px no celular. Não são carregados recursos externos durante o uso.

Referências consultadas: https://puppertino.com/docs/desktop/ e https://github.com/codedgar/Puppertino . O bundle completo local atende desktop e mobile.

## Validação

`tests/batch-http.php` executa em servidor e banco descartável isolados: seis tipos de XML, CSRF, arquivo inválido, limites, separação por sessão, cancelamento/restauração, confirmação por documento, cálculos reais NFC-e/BP-e, gravação no histórico, repetição sem duplicar e indisponibilidade do banco. Nenhum registro de teste é inserido no banco do usuário.

`tests/batch.cjs` simula a interface para verificar processamento após erro, escaping, controles e contexto. Suítes existentes continuam cobrindo importação e cálculo individual. O cenário visual no navegador não foi validado: a ferramenta retornou 'The browser access host is unavailable'. Teste visual mobile/desktop e auditoria real de acessibilidade ficam pendentes. Os documentos mistos são fixtures fictícias; XML reais do usuário em lote ainda precisam ser conferidos.


Atualização de capacidade: o limite de quantidade foi ampliado para 100 XML. Permanecem 10 MB de XML, 500 itens, 8 MB de documentos normalizados e 16 MB de resultados. O processamento continua sequencial, com loader circular 22 fornecido pelo usuário, progresso e interrupção após o documento atual. O teste HTTP aceitou 100 arquivos e rejeitou o 101º.

O carregamento do lote aparece em diálogo centralizado, com fundo fosco e interação de fundo bloqueada pelo modal nativo. Há mensagem de aguarde, progresso e botão de interrupção após o documento atual. O modal só fecha após concluir ou interromper o processamento e atualizar a fila, inclusive em caso de erro; Escape não descarta uma operação em andamento.

## Cálculo por grupo de endereço

Os filtros seguem a ordem tipo de documento, endereço do emitente ou destinatário/tomador, UF e município IBGE. Somente endereços completos presentes na origem do XML participam das opções. Não são presumidos capital, UF por prefixo ou local tributário a partir do endereço. A escolha do endereço é uma decisão expressa do usuário sobre a incidência.

O sistema prepara uma revisão do grupo com documento, regime, data, bases e classificações de cada item. O usuário confirma os parâmetros e o local selecionado antes de iniciar. Códigos ausentes ou malformados e bases/parametrizações pendentes não são preenchidos; esses documentos permanecem para revisão individual. O motor oficial continua validando os códigos e calculando cada nota separadamente.

Documentos concluídos saem das opções dos filtros e continuam na lista com resultado. Um grupo só desaparece quando não houver documentos pendentes correspondentes. Arquivos de outros tipos, origens ou municípios não são alterados. Uma conferência individual aberta deve ser concluída ou cancelada antes de calcular um grupo.

Na calculadora individual, Calcular todos pré-seleciona as classificações com códigos preenchidos no formato aceito. Isso não confirma nem altera o documento até o usuário enviar a revisão. Códigos ausentes ficam desabilitados; a conferência manual e o cálculo de um item mantêm seu comportamento anterior.

Testes novos: pré-seleção de revisão sem mutação, filtro exato de grupo, exigência de confirmação, rejeição de outro modelo/município, cálculo real de dois documentos independentes e remoção dos concluídos das opções, preservando outros grupos. Testes HTTP em banco descartável e todas as suítes JavaScript passaram. Conferência visual permanece pendente.

- 0.9.5 — Conferência dos documentos selecionados: Seleção de documentos calculados, cartões de produtos e tributos, dados da operação em diálogo, XML original e ações em linha nos temas. Testes automatizados aprovados; inspeção visual pendente por indisponibilidade do navegador.

- 0.9.6 — Ordenação dos documentos do lote: Ordenação crescente/decrescente nas colunas de dados, com comparação decimal sem float e preservação de ausências. Testes automatizados aprovados; inspeção visual pendente por indisponibilidade do navegador.

- 0.9.7 — Ações dos itens e salvamento manual: Editar, duplicar, calcular item, baixar XML validado no XSD e excluir. Histórico do lote gravado somente por Salvar; alterações invalidam cálculos. Testes automatizados aprovados; inspeção visual pendente por indisponibilidade do navegador.
