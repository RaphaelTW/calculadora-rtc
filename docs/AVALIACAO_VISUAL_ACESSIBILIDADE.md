# Avaliação visual e de acessibilidade — 17/12/2026

Avaliação do estado de desenvolvimento posterior à v0.12.0. Foram usadas **capturas renderizadas no Edge real**, inspeção visual dessas capturas, navegação por teclado/mouse via CDP e axe-core local. Esta rodada não se limita aos testes de DOM simulado anteriores.

## Ambiente e método

- Edge **159.0.4402.55**, modo headless, perfil próprio em `storage/visual-audit/edge-profile`; Node **26.15.0**, PHP **8.2.12** e banco descartável MariaDB do XAMPP. Sem instalações npm ou alterações globais.
- Desktop **1440 × 1000**, mobile emulado **390 × 844**, temas claro, escuro e alto contraste. Conferência adicional de refluxo em **320 × 740** e preferência de movimento reduzido.
- Doze snapshots de histórico e XMLs fictícios do repositório. Os cálculos necessários ao cenário do lote foram feitos pelo motor local com parâmetros de teste explícitos. Nenhum documento real do usuário ou credencial está nas capturas versionadas.
- O servidor PHP de teste usa banco `rtc_test_*` exclusivo. O navegador não usa o perfil habitual do usuário. O Apache/XAMPP foi consultado separadamente para verificar renderização e recursos.
- Abertura/entrada dos cenários foi automatizada; a inspeção visual verificou hierarquia, leitura, quebra de linhas, largura dos campos, tabelas, estados, temas, posicionamento e sobreposição. Os painéis de capturas servem para comparar as seis combinações de tema/dispositivo; não são um algoritmo de aprovação visual.
- Axe **4.14.1**, local, tags `wcag2a`, `wcag2aa`, `wcag21aa`. A verificação aguarda estabilização das transições: uma leitura durante a animação de entrada do SweetAlert produzia contraste intermediário que não persistia no estado estável. Esse caso foi repetido após a animação, sem alterar cores para mascará-lo.

## Cobertura

Cada linha abaixo foi exercitada nos três temas, em desktop e mobile. Rodada final: **120 combinações de tela/estado/tema/dispositivo**, com as verificações automáticas registradas em `scan.json` e `states.json`.

| Tela/estado | Inspeção e foco da avaliação |
| --- | --- |
| Visão geral | Marca, navegação, cartões explicativos, botão principal e contraste |
| Calculadora com XML | Abas, área de upload, tabela, parâmetros, mensagens e dados originais |
| Importação em lote | Área de upload, filtros, campos obrigatórios e disposição responsiva |
| Histórico permanente | Lista, filtros, chave, datas, valores, botões e paginação |
| Cálculos da sessão | Estado da sessão e consistência dos temas |
| Classificações tributárias | Rótulos, data brasileira, filtros e distância entre ações |
| Configurações | Formulário, retorno das conexões, teclado e explicação da persistência |
| Documentação das APIs | Contratos com rolagem, link distinguível e responsividade |
| Documentos do lote preenchido | Sigla/número, nomes longos, seleção, ações e rolagem local |
| Conferência de vários documentos | Cartões separados, itens, totais, salvar e dados da operação |
| Detalhes do histórico | Tabela somente leitura, rodapé, foco e rolagem horizontal |
| Editor Regular | Formulário, grupos condicionais e dados do item |
| Parâmetros do Simples | Grupos/anexos abertos, rótulos, campos, instruções e grade |
| Base oficial NFS-e | Componentes abertos, textos longos, confirmação e ações |
| CT-e Simplificado | Identificação própria, prestações distintas, contexto e avisos |
| Revisão antes do cálculo | Campos, confirmações, avisos e diálogo longo |
| XML original | Conteúdo preservado como texto, leitura e rolagem |
| SweetAlert2 | Texto, tema, botão, modal e foco |
| Toastr obrigatório | Mensagem, leitura e cores nos três temas |
| Loader | Fundo, indicador, leitura e movimento reduzido; diálogo do lote protegido |

## Problemas encontrados e corrigidos

1. **Grade dos formulários guiados:** a raiz e o corpo aplicavam grades simultaneamente. O corpo ocupava só a primeira coluna e comprimiam-se de novo os grupos internos. A inspeção visual detectou campos de aproximadamente uma fração da largura esperada, embora o axe não reportasse violação. Corrigida a raiz e a ocupação dos grupos; Simples e base NFS-e voltaram a usar a largura disponível e a empilhar no mobile.
2. **Regiões com rolagem:** retorno das conexões, contrato, XML e tabela de detalhes precisavam de acesso por teclado. Receberam foco e nome acessível. A memória técnica preservada também recebeu regiões nomeadas quando aberta.
3. **Link da documentação:** passou a ter sublinhado, para ser reconhecido sem depender somente da diferença de cor.
4. **Menu mobile:** abrir agora move o foco para o menu; o conteúdo de fundo fica inerte e Tab circula nos controles do menu. Escape/fechar devolve foco ao botão de abertura. Desktop mantém seu recolhimento anterior.
5. **Diálogos:** Tab/Shift+Tab circulam nos controles visíveis; Escape e clique no fundo fecham os diálogos permitidos. O diálogo de processamento do lote continua protegido contra fechamento acidental.
6. **Paginação:** ao navegar pelo teclado, o foco vai para a indicação atualizada da página, em vez de desaparecer com a substituição dos botões.
7. **Texto de uso:** Configurações diferencia sessão temporária e histórico permanente. Datas do catálogo exibem instrução brasileira coerente com o formato de entrada.
8. **Ações da conferência no mobile:** o botão Salvar no histórico podia ultrapassar o cartão. As três ações agora ocupam uma grade com colunas iguais e texto em até duas linhas, sem cortar o botão. Reavaliadas as seis combinações de tema/dispositivo após o ajuste.
9. **Ocorrências do histórico:** a numeração vinha da ordem da página. Agora o banco define `(1)` para o cálculo ativo mais antigo da mesma chave, antes de filtrar/paginar. A lista mantém os mais recentes no topo; portanto `(2)` aparece acima de `(1)` quando houver dois registros. Snapshots não foram reescritos.

## Teclado e interação

**74 verificações no navegador real**, registradas em `interaction.json`, cobrem os três temas e as duas dimensões: foco visível; alternância de tema por teclado; menu mobile e retorno do foco; paginação por Enter; abrir detalhes; Tab no diálogo; tabela por setas; Escape; fechamento pelo fundo sem confirmar parâmetros; numeração correta após pesquisa; contrato por PageDown; proteção do loader; refluxo em 320 px e movimento reduzido.

Regressões complementares: **32 verificações MySQL em tabela temporária**, incluindo repetição em páginas diferentes, filtros, desempate por ID, chaves ausentes e outra chave com o mesmo número; **21 suítes JavaScript com DOM simulado**; fluxo HTTP com banco descartável, incluindo histórico e a regressão HTTP completa. Esses resultados complementam a avaliação visual, sem substituí-la.

## Evidências e reprodução

As capturas e relatórios completos ficam localmente em `storage/visual-audit/`, ignorados pelo Git. Uma seleção com dados fictícios e o resumo verificável são mantidos em [evidencias/2026-12-17](evidencias/2026-12-17/manifest.json).

Em uma cópia local preparada, com motores, XSDs e MariaDB ativos:

```powershell
# Terminal 1: cria banco temporário e servidor de revisão.
& C:\xampp\php\php.exe tests\visual\server.php

# Terminal 2: inicia Edge com perfil próprio e gera as evidências.
node tests/visual/runner.cjs start
node tests/visual/scan.cjs
node tests/visual/states.cjs
node tests/visual/interaction.cjs
node tests/visual/gallery.cjs

# Solicita encerramento do servidor e remoção somente do banco descartável.
node tests/visual/runner.cjs stop
```

Os scripts geram evidências; a inspeção das imagens continua necessária. O Edge deve estar instalado no caminho configurado em `runner.cjs`; o navegador e o banco de teste devem ser encerrados ao finalizar a revisão. Não reutilizar URLs ou credenciais do banco de uso nos testes.

## Resultado e limites

A rodada foi concluída para os estados enumerados, com correções verificadas no navegador e sem violações automáticas nas regras executadas no estado estável. Resultados `incomplete` do axe são pedidos de revisão, não aprovações automáticas; as capturas foram usadas na avaliação de leitura, foco, sobreposição e hierarquia.

Não se declara certificação WCAG, teste físico no iPhone/Safari, uso de leitor de tela nem cobertura de todas as combinações possíveis dos contratos. Essas modalidades permanecem fora da evidência desta rodada. Os impedimentos fiscais de CT-e Simplificado, emissão/assinatura e demais limites da [auditoria consolidada](AUDITORIA.md) continuam válidos.
