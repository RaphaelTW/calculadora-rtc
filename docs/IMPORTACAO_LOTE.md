# Importação em lote por XML

## Uso

Na Calculadora, a opção **Importar em lote por XML**, ao lado de Importar XML, abre uma tela própria. O lote aceita os tipos já suportados: NF-e, NFC-e, NFS-e nacional, CT-e, BP-e normal e NF3e normal. Podem ser misturados; os limites e layouts dos importadores individuais continuam válidos.

1. Arraste ou selecione vários XML. Limites iniciais: 100 arquivos, 10 MB de XML e 500 itens no total. Cada arquivo é enviado separadamente; um arquivo inválido não impede os demais. Erros aparecem na lista de arquivos não processados.
2. Clique em **Conferir** para abrir um documento na calculadora. A simulação individual anterior fica guardada. Confira regime, base, classificação, incidência e confirmações específicas do modelo. O lote não confirma códigos ou escolhe local automaticamente.
3. Use **Salvar conferência e voltar ao lote**. Validações pendentes impedem a confirmação. Cancelar restaura a simulação anterior sem guardar as alterações no documento do lote.
4. Use **Calcular conferidos**. Os documentos conferidos e ainda não concluídos são enviados um por vez ao respectivo motor local. O botão de interrupção para após o documento em andamento. Não cancela uma requisição já enviada.
5. Cada nota tem resultado e detalhes próprios. O registro no histórico depende do botão Salvar no histórico. O cálculo incompleto ou com erro não interrompe a fila. Documentos já concluídos não são calculados novamente pelo mesmo lote, evitando duplicação acidental. Para recalcular intencionalmente, abra e altere/confira os dados ou importe novamente.

A conferência usa a calculadora existente. Também é possível calcular o documento nela; ao salvar a conferência, o lote aproveita o resultado calculado no servidor, se o contexto continuar idêntico. Nenhum resultado vindo do navegador é aceito como cálculo oficial.

## Armazenamento e segurança

O lote fica na sessão PHP e é independente do histórico permanente e da simulação individual. Ao voltar da conferência, o documento individual anterior é restaurado. Recarregar a página mantém a fila enquanto a sessão existir; erros de upload apresentados no navegador não são persistidos após recarregar. Em nova sessão será necessário importar os arquivos novamente. Remover ou limpar o lote não exclui o histórico de cálculos.

O XML original, hash e dados importados são preservados por documento na sessão. IDs aleatórios pertencem somente à sessão atual. Alterações de contexto exigem nova confirmação. Tipo e chave não podem ser trocados durante a conferência; totais e tributos originais são restaurados a partir da origem mantida no servidor. Todas as ações de escrita exigem POST com CSRF. DTD/entidades/rede são bloqueados pelo importador existente. Totais permanecem strings decimais e todo cálculo é realizado no motor oficial local. Não existe soma fiscal entre notas nem exportação fiscal de um lote misto.

Limites adicionais de memória: 8 MB de documentos normalizados e 16 MB de resultados para o lote. Se excedidos, reduza a quantidade de documentos. Falha ao clicar em Salvar exibe erro e mantém o resultado disponível para nova tentativa. Verifique o banco antes de considerar o resultado arquivado.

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

## Conferência dos documentos calculados

Cada documento tem uma caixa de seleção; ela fica disponível somente após cálculo completo. A seleção geral atua apenas nos calculados visíveis. A pesquisa por documento, emitente, tomador e arquivo e o filtro de situação não alteram os resultados. As seleções são mantidas enquanto a página permanece aberta e removidas quando o documento deixa de estar calculado ou é removido do lote.

**Conferir todos os selecionados** abre uma tela própria com um cartão Produtos e tributos por documento escolhido. O servidor valida a seleção, a propriedade da sessão e o cálculo concluído antes de retornar os resultados. Não calcula de novo nem inclui documentos que não foram selecionados.

Cada cartão oferece Dados da operação (somente leitura), Calcular todos e Salvar no histórico. As ações por item são Editar, Duplicar, Calcular item, Baixar XML original e Excluir, nesta ordem. Duplicar permanece desabilitado em CT-e, BP-e e NFS-e, que representam uma prestação agregada. O download exige validação no XSD oficial e conserva os bytes do XML importado; não incorpora alterações da simulação. O visualizador original permanece no código para diagnóstico. O documento original também pode ser consultado nas ações dos itens da calculadora. Quando não existe XML original na sessão, o sistema informa a indisponibilidade. A memória técnica permanece no código, protegida pela opção ENABLE_TECHNICAL_MEMORY=false, e o botão de rastreio técnico fica oculto. O histórico e os rastros salvos não são apagados.

Os botões Conferir, Detalhes, Baixar XML e Remover permanecem em linha na tabela; Detalhes fica desabilitado até existir resultado. Em telas estreitas, a tabela possui rolagem horizontal. As cores do tipo e número usam as variáveis dos temas, inclusive escuro e contraste.

Testes: seleção incompleta rejeitada no servidor, retorno só dos documentos selecionados, POST/CSRF, XML original idêntico ao arquivo de origem e rejeição em outra sessão, além de testes de seleção/interface e regressões JavaScript. Conferência visual em navegador permanece pendente.

A lista de documentos permite ordenar Documento, Emitente e arquivo, Nome do tomador, Situação, CBS, IBS e IBS + CBS clicando no cabeçalho. Novo clique inverte a direção. Valores ausentes ficam ao final e a ordenação não modifica cálculos nem a seleção. As colunas de seleção e ações mantêm seus controles próprios.

## Salvamento explícito e edição na conferência

No lote, calcular (inclusive na calculadora individual durante a conferência) não grava no histórico permanente nem no histórico da sessão. Clique em **Salvar no histórico** no cartão selecionado após concluir o cálculo. Repetir Salvar no mesmo resultado não duplica o registro. Se o banco falhar, o cartão permanece sem confirmação de salvamento.

Editar, duplicar ou excluir invalida os resultados da simulação daquele documento e exige novo cálculo; registros já arquivados permanecem intactos. Documentos alterados continuam acessíveis na conferência aberta mesmo enquanto pendentes. Ao voltar à lista, apenas documentos completos podem ser selecionados novamente. Fechar o editor sem salvar descarta a edição e restaura a simulação individual anterior. O cálculo individual preserva os resultados dos demais itens somente quando pertencem ao mesmo documento e parâmetros.

Validação desta etapa: testes JavaScript com ambiente simulado (ações e ciclo do editor), HTTP com motor local real e banco descartável (salvamento explícito/idempotência, falha de banco, edição/restauração, duplicar/excluir, cálculos individuais e download original com XSD). Nenhum cálculo de teste é salvo no banco do usuário. Inspeção visual bloqueada: navegador indisponível no provedor de automação em 16/12/2026.

## Novos envios e XML repetidos

Novos envios são acrescentados à fila da mesma sessão, sem limpar documentos anteriores. O limite de 100 é do lote acumulado (além dos limites de bytes e itens). Ao detectar conteúdo idêntico ou a mesma chave de acesso no mesmo modelo, o servidor não insere nada até a escolha: **Adicionar novamente**, **Substituir** ou **Cancelar este XML**. Cancelar ignora apenas aquele arquivo e continua a fila. O nome do arquivo não determina duplicidade.

Substituir troca somente a ocorrência mais recente correspondente, identificada no aviso. Se houver várias cópias, as demais continuam no lote. A troca é validada antes da gravação: mantém os outros documentos e o histórico permanente, mas reinicia conferência e cálculo da ocorrência substituída. Não permite substituir documento com conferência aberta. Funciona mesmo com 100 documentos, pois desconta o substituído na validação dos limites.

Testes HTTP em banco descartável: decisão sem inserção, repetição explícita, substituição do alvo, alvo incompatível, conferência aberta, preservação dos outros cálculos e substituição com lote cheio. Testes JS simulados verificam as três escolhas e a continuidade da fila. Inspeção visual do alerta segue pendente por indisponibilidade do navegador de automação.

Após salvar no histórico, o documento deixa de aparecer em Documentos do lote. O cartão da conferência permanece disponível na sessão, com indicação de salvamento; arquivos não salvos continuam na lista. A sessão ainda conserva os originais e resultados, respeitando os limites totais de memória e arquivos.
