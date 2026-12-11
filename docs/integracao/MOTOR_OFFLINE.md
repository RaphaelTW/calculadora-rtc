# Motor oficial: instalação e atualização

## Ambiente encontrado e artefatos ativos

A máquina já tinha XAMPP e a distribuição WSL `calculadora`, com Java 25.0.5.1 em `/opt/java/openjdk/bin/java`. A documentação oficial permite Java 21 ou superior compatível para os JARs; o Java 17 do Windows não foi usado. Não foram instalados componentes administrativos.

O pacote WSL preexistente `20261127-212049` informava literalmente “Banco: vigências antecipadas para testes”. Esse banco produziu divergência contra o simulador para 11/12/2026, mesmo usando a mesma versão V0074. Ele não foi alterado nem substituído.

Foram baixados os pacotes JAR atualmente indicados pela [página oficial](https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/calculadora/calculadora-offline), em `tools/official/regular` e `tools/official/simples`. A origem foi descoberta no serviço de download referenciado pelo JavaScript dessa página (`/calculadora/download/url?platform=jar` e `platform=jar-simples`). Esse serviço só foi usado para obter artefatos públicos, sem envio de dados fiscais.

URLs de download retornadas:

- `https://obs-13277-calc-pro.obsv3.br-df-1.hcs.serpro.gov.br/calculadora-jar.zip`
- `https://obs-13277-calc-pro.obsv3.br-df-1.hcs.serpro.gov.br/calculadora-simples-jar.zip`

Os pacotes preservam `api-*.jar` e `calculadora/db/calculadora-pro.db`. Os hashes e URLs constam em `docs/artefatos-oficiais.json`.

Banco antigo WSL SHA-256: `5a612bf34024f4f0331623d099088e7c6da102e34062db9f7eb9139e516e718e`.

Banco dos dois downloads atuais SHA-256: `507ad38e543894aae1cb69f3d4732df3889faee1760f1c0150c7de5e7d767a25`.

## Executar nesta máquina

Execute `pwsh -File .\scripts\iniciar-motores.ps1` na pasta do projeto. O script copia os artefatos para `/tmp/rtc-calculadora-tributaria` da distribuição existente e inicia os JARs como usuário `calculadora`, em janelas ocultas, sem iniciar o portal Nginx da imagem. O Apache continua na porta 80; motores nas portas 8080 e 8082. Não há alteração de configuração global.

O diretório Linux temporário evita a inicialização lenta de JARs sobre NTFS e pode ser recriado pelo script. Os artefatos Windows permanecem guardados e protegidos contra HTTP. O automount desta distribuição usa `/c/`, conforme `/etc/wsl.conf`; adapte a conversão de caminho se outra instalação usar `/mnt/c/`.

O script não sobrescreve os artefatos temporários se já detectar motor ativo. Para atualizar, encerre as instâncias deste projeto, atualize os pacotes e inicie novamente. Não encerre processos de outros projetos. Se uma porta já responder por outra instalação, verifique-a antes de usar: um status conectado não atesta qual banco foi carregado.

## Nova instalação em outra máquina

1. Leia as [instruções oficiais atuais](https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/calculadora/calculadora-offline/calculadora-offline-instrucoes).
2. Escolha JAR/Java 21+, Docker ou WSL conforme os pré-requisitos disponíveis. Instalações administrativas dependem de autorização do responsável pela máquina.
3. Preserve os pacotes e o banco que acompanham cada distribuição. Não modifique dados fiscais para fazer testes passarem.
4. Os JARs são iniciados com `--spring.profiles.active=offline`; no Simples, `--server.port=8082` permite a porta usada pela imagem. A execução JAR padrão do Simples pode usar 3000.
5. Configure as URLs reais em Configurações. Teste versão, catálogos, cálculo, erro isolado e grupos XML.

O helper fornecido é específico do WSL já encontrado; a aplicação PHP não depende desse helper nem do WSL se os motores forem executados por outro método suportado.

## Atualização segura

Baixe novamente da página oficial, registre hashes e mantenha backup dos artefatos anteriores. Compare contratos do Swagger real da nova instalação; não substitua contratos no código sem revisar o diff e repetir os testes. Reinicie o motor com o banco correspondente, limpe o cache, repita `testar.bat` e a comparação com o simulador usando entradas equivalentes. O histórico não deve ser recalculado silenciosamente.

**Versão nominal igual não garante banco idêntico.** A divergência descoberta nesta implementação mostrou a necessidade de registrar SHA-256 e proveniência. Nenhuma alíquota foi alterada no código ou no banco para corrigir a diferença: a solução foi usar o download oficial atual.
