# Calculadora RTC

[![Sintaxe e interface](https://github.com/RaphaelTW/calculadora-rtc/actions/workflows/checks.yml/badge.svg)](https://github.com/RaphaelTW/calculadora-rtc/actions/workflows/checks.yml)
[![Licença MIT](https://img.shields.io/badge/licen%C3%A7a-MIT-green.svg)](LICENSE)

**Simulação de IBS, CBS e IS com XML fiscal e motores oficiais locais, histórico permanente e conferência individual ou em lote.**

Aplicação independente em PHP, HTML, CSS e JavaScript para simular tributos da Reforma Tributária do Consumo. Usa os motores oficiais executados localmente e preserva os dados da nota original. A simulação não emite ou autoriza documentos fiscais. [Versão publicada e notas de release](https://github.com/RaphaelTW/calculadora-rtc/releases/latest).

## Instalar no Windows

### 1. Preparar o ambiente

- Instale o **Git** e o **XAMPP com PHP 8.2** em C:\xampp. Use o Apache para a aplicação e o serviço MySQL/MariaDB para o histórico. [Download do XAMPP](https://www.apachefriends.org/download.html).
- Para usar o script de inicialização, prepare a distribuição WSL **calculadora** conforme o guia do motor offline. O script espera Java compatível com os pacotes oficiais (21 ou superior conforme o guia), o executável em /opt/java/openjdk/bin/java, o usuário Linux calculadora, su-exec e a unidade C: montada em /c/. Uma distribuição WSL genérica precisa dessa preparação. [Guia do motor offline](docs/integracao/MOTOR_OFFLINE.md).
- As bibliotecas da interface já vêm no repositório. Composer e npm não são necessários para rodar o projeto.

Confira a versão e as extensões PHP antes de prosseguir. São necessárias bcmath, curl, dom, libxml, mbstring, openssl, pdo_mysql, simplexml e xmlreader. Se alguma delas estiver desativada, ajuste C:\xampp\php\php.ini e reinicie o Apache.

~~~powershell
& "C:\xampp\php\php.exe" -v
& "C:\xampp\php\php.exe" -m
wsl --list --verbose
~~~

### 2. Clonar o projeto e instalar o histórico

~~~powershell
Set-Location C:\xampp\htdocs
git clone https://github.com/RaphaelTW/calculadora-rtc.git calculadora-tributaria
Set-Location .\calculadora-tributaria
~~~

No painel do XAMPP, inicie **Apache** e **MySQL**. Em seguida execute a migração do histórico na raiz do projeto. Se o MySQL usa credenciais diferentes das padrão, configure-as antes de rodar o instalador. [Configuração do histórico](docs/HISTORICO.md).

~~~powershell
& "C:\xampp\php\php.exe" .\scripts\instalar-historico.php
~~~

### 3. Baixar os motores oficiais

Em uma instalação nova, rode o bloco abaixo na raiz do projeto. Ele usa URLs e hashes do manifesto versionado e confere os JARs e seus bancos **antes** de copiá-los para o projeto. Se o fornecedor atualizar um pacote no mesmo endereço, a verificação interrompe a cópia. [Guia de atualização dos motores](docs/integracao/MOTOR_OFFLINE.md).

~~~powershell
& {
    $ErrorActionPreference = 'Stop'
    $artifacts = (Get-Content .\docs\artefatos-oficiais.json -Raw | ConvertFrom-Json).artifacts
    $download = New-Item -ItemType Directory (Join-Path ([IO.Path]::GetTempPath()) ("rtc-" + [guid]::NewGuid()))
    foreach ($engine in $artifacts) {
        $dest = Join-Path .\tools\official $engine.regime
        if (Test-Path -LiteralPath $dest) { throw "Já existe uma instalação em $dest." }
    }
    foreach ($engine in $artifacts) {
        $zip = Join-Path $download.FullName ($engine.regime + '.zip')
        $files = Join-Path $download.FullName $engine.regime
        Invoke-WebRequest $engine.source -OutFile $zip
        Expand-Archive $zip -DestinationPath $files
        if ((Get-FileHash (Join-Path $files $engine.jar)).Hash -ne $engine.jarSha256 -or
            (Get-FileHash (Join-Path $files 'calculadora/db/calculadora-pro.db')).Hash -ne $engine.databaseSha256) {
            throw "O pacote oficial de $($engine.regime) difere do manifesto."
        }
    }
    New-Item -ItemType Directory .\tools\official -Force | Out-Null
    foreach ($engine in $artifacts) {
        Copy-Item -LiteralPath (Join-Path $download.FullName $engine.regime) -Destination .\tools\official -Recurse
    }
}
~~~

### 4. Iniciar e parar os motores

~~~powershell
& "C:\xampp\htdocs\calculadora-tributaria\scripts\iniciar-motores.ps1"
~~~

Abra [a calculadora no XAMPP](http://localhost/calculadora-tributaria/) e clique em **Testar conexões**. As URLs padrão são http://127.0.0.1:8080/api para o Regular e http://127.0.0.1:8082/api para o Simples.

Para desligar os motores no fim do uso:

~~~powershell
wsl --terminate calculadora
~~~

O comando encerra todos os processos da distribuição calculadora. O Apache e o MySQL do XAMPP continuam em execução.

## Obter os schemas oficiais

O repositório inclui o envelope próprio e o manifesto de origem/hash. O pacote XSD de terceiros é obtido separadamente, sem alterar seus arquivos:

```powershell
$schemaManifest = Get-Content schemas/xsd/manifest.json -Raw | ConvertFrom-Json
Invoke-WebRequest $schemaManifest.source -OutFile schemas/xsd/PL010g.zip
if ((Get-FileHash schemas/xsd/PL010g.zip -Algorithm SHA256).Hash -ne $schemaManifest.sha256) {
    throw 'O pacote oficial mudou. Revise a origem, versão e manifesto antes de continuar.'
}
Expand-Archive schemas/xsd/PL010g.zip -DestinationPath schemas/xsd/PL010g
```

O caminho esperado é `schemas/xsd/PL010g/PL_010g_v1.03/NFe/nfe_v4.00.xsd`. Sem esse pacote, a interface e as importações continuam disponíveis, mas validações e exportações que dependem de XSD não podem ser concluídas. Não apague uma instalação existente para contornar divergência de hash; revise a atualização.

### Scripts PowerShell de instalação

Na raiz do projeto, execute os instaladores dos schemas que você precisa. Os arquivos ficam no disco e os comandos não precisam ser repetidos a cada vez que você abre a calculadora.

```powershell
Set-Location C:\xampp\htdocs\calculadora-tributaria

& .\scripts\instalar-xsd-nfse.ps1
& .\scripts\instalar-xsd-cte.ps1
& .\scripts\instalar-xsd-nf3e.ps1
& .\scripts\instalar-xsd-bpe.ps1
```

| Script | O que instala |
| --- | --- |
| [instalar-xsd-nfse.ps1](scripts/instalar-xsd-nfse.ps1) | Schemas da [NFS-e nacional](docs/NFSE.md). |
| [instalar-xsd-cte.ps1](scripts/instalar-xsd-cte.ps1) | Schemas do [CT-e comum](docs/CTE.md) e do [CT-e Simplificado](docs/CTE_SIMPLIFICADO.md), versão 4.00. |
| [instalar-xsd-nf3e.ps1](scripts/instalar-xsd-nf3e.ps1) | Schemas da [NF3e](docs/NF3E.md). O motor Simples instalado recusa o documento 66. |
| [instalar-xsd-bpe.ps1](scripts/instalar-xsd-bpe.ps1) | Schemas do BP-e. |

O [iniciar-motores.ps1](scripts/iniciar-motores.ps1) inicia os dois motores após a preparação do WSL e o download dos pacotes oficiais, conforme a etapa 4.

## Documentos e uso

| Documento | Importação XML | Cálculo e limites conhecidos |
| --- | --- | --- |
| NF-e 55 / NFC-e 65 | `NFe` ou `nfeProc` | Integrações oficiais testadas em cenários identificados; não equivale a homologação de todas as classificações |
| CT-e 57 | `CTe` ou `cteProc` | Prestação agregada; base e contexto específicos de transporte |
| BP-e 63 | `BPe` ou `bpeProc` | Prestação agregada; XSD por `scripts/instalar-xsd-bpe.ps1` |
| NF3e 66 | `NF3e` ou `nf3eProc` | Integração Regular testada com fixture; exemplo autorizado real pendente. Simples instalado recusa 66 |
| NFS-e nacional | `NFSe` | Tipo 91 no motor, com NBS/indicador/cTribNac validados; não abrange todos os padrões municipais |
| CT-e Simplificado | `CTeSimp` ou `cteSimpProc` | Importação própria, uma prestação por `det`; cálculo pendente: Regular retorna REG-029 e Simples VSN-015 nos casos documentados |

O CT-e Simplificado mantém modelo fiscal 57 e usa discriminador 97 no motor. Não é enviado como CT-e comum para contornar rejeições. Leia [CTE_SIMPLIFICADO.md](docs/CTE_SIMPLIFICADO.md).

- Na Calculadora, use **Importar XML** ou **Importar em lote por XML**. O lote aceita até 100 arquivos, 10 MB somados e 500 itens; pode misturar os tipos suportados. Cada documento conserva sua conferência, resultado e original. Novos envios acumulam; repetidos exigem escolher adicionar novamente, substituir ou cancelar apenas o arquivo.
- Importar JSON e Preenchimento manual estão ocultos na interface por escolha do projeto; os adaptadores e fluxos internos foram preservados. Não há consulta/importação somente pela chave de acesso.
- Confira fato gerador, regime, base, classificação e local de incidência. Copiar endereço do emitente ou tomador apenas ajuda a preencher: não determina a regra fiscal. CRT não escolhe o regime automaticamente e NCM não atribui classificação.
- Parâmetros condicionais, dados das partes e opções do Simples utilizam **formulários guiados pelos contratos**, com grupos opcionais e obrigatoriedades condicionais. Alíquotas efetivas são informadas pelo contribuinte; não há fórmula própria para apurá-las.
- Na NFS-e Regular, o editor permite solicitar ao motor a **apuração oficial da base IBS/CBS**, conferir a prévia e aplicar expressamente. Essa base não substitui a base do ISS nem a receita do Simples. [Detalhes e restrições de transição](docs/NFSE_BASE_OFICIAL.md).
- Calcular item preserva resultados compatíveis dos demais itens. Para consolidar uma operação inteira no mesmo contexto, use Calcular todos. Ausências e rejeições continuam visíveis; não se presume zero.
- O **Histórico de cálculos** guarda snapshots no MySQL/MariaDB, com pesquisa e 10 registros por página. No lote, o histórico só recebe o resultado após **Salvar no histórico**. Excluir desativa o registro (`ativo=0`). Duplicidade é identificada pela chave de acesso; a ocorrência mais antiga recebe (1), inclusive ao filtrar ou paginar.
- **Cálculos da sessão** é temporário e separado do histórico permanente. Exporte XML de simulação, JSON, CSV e dados de rastreio pelos recursos disponíveis; o original e seus totais são preservados.

## Precisão e validade

Dinheiro e alíquotas são strings decimais no modelo, na sessão e nos arquivos. BCMath soma e compara sem float. O serializer envia números JSON exigidos pelo contrato mantendo seus dígitos. Valores e arredondamentos dos tributos vêm exclusivamente do motor.

Ausência de valor não equivale a zero. Itens com erro e cálculos individuais produzem avisos de consolidado parcial. Não se adicionam automaticamente tributos ao total original da nota. Os valores calculados e as pendências do Simples permanecem separados no retorno.

**A minuta completa de NF-e possui um bloqueio estrutural:** o tipo oficial `TNFe` exige `ds:Signature`. A assinatura do XML original é removida ao alterar o conteúdo; a aplicação não solicita certificado nem fabrica assinatura. Sem satisfazer o XSD oficial, a minuta não é disponibilizada. Exportações de simulação e grupos permanecem disponíveis. Ver [auditoria](docs/AUDITORIA.md).

## Segurança e dados

Acesso PHP restrito a loopback e Host local; CSRF nas mutações; sessões HttpOnly/SameSite Strict; CSP e escaping; XML sem DTD, entidades externas ou rede; URLs de motores restritas a loopback, sem redirects e com TLS validado. Diretrizes internas, configurações, logs, contratos e artefatos são bloqueados por `.htaccess`.

Originais ficam integralmente na sessão PHP (fora de htdocs, no diretório de sessões do XAMPP), sem sobrescrita. Cálculos da sessão conserva até 20 registros temporários; Histórico de cálculos guarda snapshots no MySQL local. Use exportações para conservar o trabalho. O PHP pode expirar sessões segundo sua configuração. Logs técnicos guardam somente método, endpoint, status, tamanho e horário. Payload e resposta completos ficam no rastreio da sessão e são exportados por ação explícita.

## Testes e documentação

Com Apache, motores e schemas oficiais instalados, execute `testar.bat`. Os testes JavaScript em `tests/*.cjs` distinguem DOM simulado de navegador real. Execute HTTP por `php tests/persistent-http.php` e `php tests/batch-http.php`, que criam bancos descartáveis; não rode `tests/http.php` contra o banco de uso. A revisão visual real, seus cenários e limitações estão em [AVALIACAO_VISUAL_ACESSIBILIDADE.md](docs/AVALIACAO_VISUAL_ACESSIBILIDADE.md).

A GitHub Actions executa lint PHP e testes JavaScript. Ela não instala motores oficiais nem declara testes tributários reais como aprovados. Relatórios locais com os cenários efetivamente executados estão em `docs/`.

- [Histórico permanente e MySQL](docs/HISTORICO.md)
- [Plano e estado de validação](docs/PLANO_IMPLEMENTACAO.md)
- [Auditoria consolidada e limites atuais](docs/AUDITORIA.md)
- [Avaliação visual e de acessibilidade](docs/AVALIACAO_VISUAL_ACESSIBILIDADE.md)
- [Formulários guiados](docs/FORMULARIOS_GUIADOS.md)
- [Base oficial da NFS-e](docs/NFSE_BASE_OFICIAL.md)
- [CT-e Simplificado e impedimento do motor](docs/CTE_SIMPLIFICADO.md)
- [NF3e modelo 66: mapeamento e limites](docs/NF3E.md)
- [CT-e modelo 57: mapeamento e limites](docs/CTE.md)
- [NFS-e nacional: mapeamento e limites](docs/NFSE.md)
- [Integração e endpoints](docs/INTEGRACAO.md)
- [Instalação e atualização do motor](docs/integracao/MOTOR_OFFLINE.md)
- [Contratos completos, parâmetros e respostas](docs/ENDPOINTS_CONTRATOS.md)
- JSON próprio: `schemas/json/document-v1.schema.json`; exemplos fictícios: `samples/`.

## Estrutura

`index.php` contém as telas; `api/index.php` roteia ações JSON; `src/Api` contém contratos e clientes independentes; `src/Services` separa documentos, importação, cálculo, catálogos, exportação e validação; `src/Helpers` contém decimais e codec JSON; `assets/` não exige build; `docs/`, `schemas/`, `tests/` e `samples/` registram contratos e evidências. `tools/official/` guarda os pacotes oficiais baixados, com acesso HTTP bloqueado e ignorados pelo Git.

As versões e os resultados exatos validados estão registrados no relatório de auditoria. Não se trata de certificação fiscal nem de homologação para todas as classificações possíveis.

## Licença e contribuição

Código próprio sob [licença MIT](LICENSE). Consulte [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md) para componentes e documentos oficiais, que mantêm seus próprios termos. Binários, bancos, configurações locais, logs e documentos reais não são versionados.

Veja [CONTRIBUTING.md](CONTRIBUTING.md) para contribuir e [SECURITY.md](SECURITY.md) para relatar problemas de segurança. Não publique XML de clientes, certificados ou credenciais em issues ou pull requests.

### Interface e acessibilidade

Bootstrap 6.0.0-alpha.2, SweetAlert2, Toastr com jQuery e axe-core são distribuídos localmente, com versões fixas e hashes no manifesto. Não é necessário npm ou build. Os hashes SRI do Bootstrap correspondem aos arquivos CDN solicitados. Veja `THIRD_PARTY_NOTICES.md` para licenças.

Os botões **Claro**, **Escuro** e **Contraste** no cabeçalho aplicam o tema imediatamente; a preferência fica neste navegador. Estados também possuem texto e símbolos, com foco visível e suporte a movimento reduzido. Alertas e confirmações usam SweetAlert2; pendências de preenchimento usam Toastr; o carregamento usa o loader 22 do CSSPortal.

A barra superior permanece visível durante a rolagem. O botão circular **Voltar ao topo** aparece no canto inferior direito ao descer a página. As barras de rolagem acompanham o tema: verde no claro, verde claro no escuro e amarelo sobre preto no contraste; as cores forçadas do sistema são respeitadas.

No mobile, a barra superior ocupa uma linha: menu, botão circular de tema, status Regular/Simples e atualização das conexões. Toque no círculo para alternar **Claro → Escuro → Contraste**; a preferência permanece salva e sincronizada com os controles desktop. Os status usam nome e ícone, mantendo o estado completo disponível para leitura assistiva.

Em **Configurações → Verificar acessibilidade com axe-core**, a análise ocorre localmente e exibe relatório da tela atual. Ela não substitui avaliação manual nem certifica conformidade WCAG ou adequação a todas as formas de daltonismo. Testes adicionais: `node tests/ui.cjs`.

No preenchimento manual, o fato gerador usa um seletor de data e hora editável. Novas simulações começam com o horário atual de São Paulo. Documentos importados mantêm o fato gerador e seu fuso; o campo exibe o fuso utilizado. Asteriscos indicam os campos obrigatórios conforme o regime e a modalidade da base.

A UF de incidência oferece as 27 UFs brasileiras; ao escolher uma delas, selecione o município no catálogo do motor local para definir o código IBGE. A seleção da UF não presume uma cidade. Alterar UF ou município exige confirmar novamente o local.

O botão de cálculo por item preserva resultados anteriores compatíveis com os mesmos dados e contexto. O rodapé soma os itens calculados e identifica pendências. Alterações no documento invalidam resultados anteriores. Execuções individuais ficam auditáveis separadamente; para gerar grupos XML ou minuta, use **Calcular todos**, que obtém uma resposta oficial de lote.

Na base manual, o motor utiliza a base de cálculo conferida. O valor comercial do produto não substitui automaticamente essa base; no modo por componentes, informe o grupo oficial completo para que o motor determine a base. NCM/NBS e CST/cClassTrib devem ser compatíveis com o enquadramento da operação.

Os ícones usam SVGs locais do Phosphor Icons (família recomendada pelo Puppertino), com Bootstrap Icons para arquivos JSON/XML. Cores acompanham o tema. Fontes e integridade: `assets/vendor/icons/manifest.json`. Verificação: `node tests/icons.cjs`.

O catálogo de municípios depende do motor Regular local ativo. Se aparecer erro de conexão, inicie os motores com `scripts/iniciar-motores.ps1` e use **Testar conexões (↻)**; o botão atualiza o status e tenta carregar novamente as cidades da UF selecionada, preservando o código já informado.

Em **Cálculos desta sessão**, marque os registros desejados ou **Selecionar todos** e clique em **Excluir selecionados**. A confirmação informa quantos cálculos serão removidos. O histórico mantém até 20 registros por sessão; a exclusão não pode ser desfeita. A simulação atual permanece disponível. Teste específico da interface: `node tests/history.cjs`.

Planejamento de uma possível reimplementação do motor em PHP: [PLANO_MIGRACAO_MOTOR_PHP.md](docs/PLANO_MIGRACAO_MOTOR_PHP.md). O documento registra escopo e critérios para um estudo futuro.

Teste opcional dos seletores com dados reais do motor local: `node tests/localities-real.cjs` (exige Apache e motor Regular ativos). A seleção usa códigos municipais de sete dígitos; entradas distritais de nove dígitos retornadas pelo catálogo são omitidas com aviso, sem alteração do código de origem.

Os cards **Valor Total dos produtos** e **Valor Total da Nota** exibem os valores comerciais disponíveis no documento importado antes de calcular tributos. O total da nota usa `total/vNFTot`, quando presente, ou `total/ICMSTot/vNF`; fica identificado como original e não é recalculado pela aplicação. Na tabela, esse total aparece somente no rodapé, abaixo da coluna Produto, sem repetição por item. O total dos impostos permanece alinhado à coluna IBS + CBS. Valores ausentes permanecem como “—”.

Produtos e Nota ficam lado a lado no início do resumo, seguidos por Frete e Descontos em cards separados. Após calcular, o resumo possui 12 cards organizados por assunto. A quantidade na tabela é apresentada sem zeros decimais finais (`2.0000` → `2`; `2.5000` → `2,5`), preservando as casas significativas e os valores originais do documento.

Em **Classificações tributárias**, as datas são preenchidas como `dd-mm-yyyy` (ex.: `14-12-2026`) e enviadas à API no formato ISO exigido pelo contrato. O seletor **API do catálogo** escolhe apenas os catálogos consultados; não altera o documento, resultados ou regime da simulação. Para mudar o motor de cálculo, use **Regime de apuração** em Dados da operação, na Calculadora. **Atualizar cache** refaz a consulta ao motor local, sem recalcular a nota.

Teste dos catálogos e datas: `node tests/catalog.cjs`. As verificações normais usam DOM/respostas simulados e contratos locais. A variável de ambiente `RTC_TEST_CATALOG_REAL=1` habilita também duas consultas reais via Apache, exigindo ambos os motores locais; o teste cria sua própria sessão e não calcula tributos.

Leitura de **NFC-e (65)** e **BP-e normal (63)**: instalação dos schemas, testes e limites em [docs/NFCE_BPE.md](docs/NFCE_BPE.md). BP-e aéreo/metropolitano e substituição permanecem fora do escopo. Os novos modelos não oferecem geração de XML fiscal.

Avisos de versões oficiais: consulta automática de metadados públicos, sem envio de documentos. Comportamento, cache, testes e limites da comparação online/offline em [docs/ATUALIZACOES_MOTORES.md](docs/ATUALIZACOES_MOTORES.md).

Importação em lote por XML: tela própria com documentos mistos, conferência individual e cálculo sequencial. Limites, uso e validação em [docs/IMPORTACAO_LOTE.md](docs/IMPORTACAO_LOTE.md).
