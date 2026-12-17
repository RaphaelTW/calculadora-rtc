# Apuração oficial da base IBS/CBS da NFS-e

## Como usar

Na Calculadora ou na conferência do lote, abra **Editar** no serviço de uma NFS-e nacional no **Regime Regular**. Na seção **Apurar base de IBS/CBS no motor oficial**:

1. Confira o fato gerador e os componentes: valor do serviço, desconto incondicional, reembolsos/repasses/ressarcimentos, deduções/reduções específicas e os tributos permitidos no ano. Valor e desconto podem vir dos campos já importados/editados. Não se infere zero para os outros componentes: preencha-o expressamente quando aplicável.
2. Marque a confirmação e clique em **Apurar base no motor**. A resposta é apenas uma prévia; a base anterior permanece intacta.
3. Clique em **Usar esta base**. Valor do serviço, desconto e base do item recebem os componentes conferidos e a resposta oficial. A classificação precisa ser reconfirmada. Salve o item e execute o cálculo dos tributos.

A apuração não substitui a confirmação de incidência, enquadramento ou validação NBS/cIndOp/cTribNac. Não soma tributos à nota nem altera o XML original ou seus totais. Apurar a base não grava automaticamente cálculo no histórico; o fluxo existente de cálculo/salvamento continua válido.

## Contrato e regras de envio

Serviço já versionado em `docs/openapi/local-regular.json`: **POST /calculadora/nfse/base-calculo**, com NfseBaseCalculoInput e NfseBaseCalculoOutput. Conferido também no [OpenAPI público oficial](https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/api/api-docs) em 17/12/2026. A chamada com os componentes ocorre **exclusivamente no motor Regular local**, nunca no portal remoto.

- O ano é extraído do fato gerador selecionado, não da data atual do computador ou da competência da nota.
- PIS/COFINS só são enviados até 2026; são omitidos a partir de 2027. ISS é omitido a partir de 2033. O servidor rejeita componentes vedados mesmo quando enviados como zero.
- A API torna explícita a conferência de todos os componentes aplicáveis, embora alguns tenham default no contrato. Ausência não é transformada em zero pela aplicação.
- Dinheiro em strings decimais; serialização contratual exata. A base vem integralmente do motor. Não há fórmula de subtração de base em PHP/JavaScript nem arredondamento tributário próprio.
- A base de IBS/CBS é distinta da base de ISS e da receita bruta do Simples. Por isso a seção não aparece no Simples, e a rota rejeita esse regime e outros modelos de documento.
- A modalidade manual continua disponível. Falha, timeout, confirmação ausente ou resposta inválida não substituem a base atual. Alteração durante a requisição invalida a prévia; aplicação não é automática.

## Rastreabilidade e segurança

A rota PHP usa POST/CSRF e o cliente local já restrito a loopback. Não lê endpoints recebidos do navegador. O servidor mantém até 100 comprovantes de apuração na sessão, com entrada, resposta, versão e rastro da chamada. O item referencia um token; ao salvar/calcular, a evidência só é vinculada se modelo, regime, fato gerador, serviço, desconto e base corresponderem ao comprovante guardado no servidor.

Rastros forjados enviados pelo navegador/JSON são removidos, nunca aceitos como prova de execução oficial. Uma edição que deixa de corresponder ao comprovante remove esse vínculo e mantém o valor como base manual; o cálculo segue exigindo as confirmações normais. Se o comprovante expirar/sair da sessão, é possível apurar novamente. Snapshots já gravados no histórico conservam as evidências existentes no momento do cálculo. O original da importação permanece preservado.

## Validação — 17/12/2026

- `php tests/nfse-base.php`: **29 verificações**, com chamadas reais para 2026, 2027, 2032 e 2033, igualdade com chamada direta, precisão, confirmação, dados inválidos, componente ausente/vedado, origem de rastro e indisponibilidade. Fluxo integrado da base ao cálculo de IBS/CBS da NFS-e aprovado com fixture fictícia; arquivo e totais originais intactos.
- `node tests/nfse-base.cjs`: DOM simulado verifica componentes sem default, prévia sem aplicação automática, aplicação explícita, edição/resposta atrasada, restrições de ano e separação do Simples.
- Testes HTTP em `tests/persistent-http.php`: CSRF, apuração real, prévia sem alteração da simulação ou histórico, vínculo de evidência confiável e edição manual; servidor e banco descartáveis.
- Regressão NFS-e: **41 verificações aprovadas**. Todas as suítes JS passaram. Testes integrados à CI JS e ao testar.bat PHP.
- Apache/XAMPP: página e script retornaram HTTP 200 e o painel consta do HTML. Nesta verificação foi corrigida uma concatenação incorreta nos caminhos de cache dos scripts; `tests/http.php` agora verifica a renderização completa, além das rotas da API.
- Inspeção visual e axe no Edge real concluídos em 17/12/2026 para o painel aberto nos três temas e desktop/mobile; corrigida a grade que comprimia os componentes. Evidências e limites em [AVALIACAO_VISUAL_ACESSIBILIDADE.md](AVALIACAO_VISUAL_ACESSIBILIDADE.md). Sem certificação WCAG ou teste físico no iPhone.

Não se declara homologação de todos os cenários NFS-e ou de enquadramentos reais. As restrições de XML fiscal e os demais limites do motor continuam preservados.
