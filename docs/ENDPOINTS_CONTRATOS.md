# Catálogo dos contratos verificados
Obtidos em 11/12/2026. info.version v0 identifica o documento OpenAPI, não a versão de execução. Os JSON originais incluem todos os schemas, constraints e exemplos.

## regular

### GET /calculadora/xml/validate
Tipos de DFe

```json
{
  "tags": [
    "Calculadora - VERSÃO BETA"
  ],
  "summary": "Tipos de DFe",
  "description": "Tipos de DFe para validação de XML",
  "operationId": "getDocumentosValidacao",
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/TipoDocumentoDTO"
          },
          "examples": {
            "Tipos de DFe Example": {
              "description": "Tipos de DFe Example",
              "value": [
                {
                  "nome": "NFe",
                  "mnemonico": "nfe",
                  "versaoNotaTecnica": "v1.30"
                },
                {
                  "nome": "NFCe",
                  "mnemonico": "nfce",
                  "versaoNotaTecnica": "v1.30"
                },
                {
                  "nome": "NFSe",
                  "mnemonico": "nfse",
                  "versaoNotaTecnica": "ND"
                },
                {
                  "nome": "CTe",
                  "mnemonico": "cte",
                  "versaoNotaTecnica": "v1.10"
                },
                {
                  "nome": "CTe Simplificado",
                  "mnemonico": "cte-simplificado",
                  "versaoNotaTecnica": "v1.10"
                },
                {
                  "nome": "BPe",
                  "mnemonico": "bpe",
                  "versaoNotaTecnica": "v1.10"
                },
                {
                  "nome": "NF3E",
                  "mnemonico": "nf3e",
                  "versaoNotaTecnica": "v1.10"
                }
              ]
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/xml/validate"
              }
            }
          }
        }
      }
    }
  }
}
```

### POST /calculadora/xml/validate
Validação de XML

```json
{
  "tags": [
    "Calculadora - VERSÃO BETA"
  ],
  "summary": "Validação de XML",
  "description": "Valida os dados no formato XML",
  "operationId": "validate",
  "parameters": [
    {
      "name": "tipo",
      "in": "query",
      "description": "Tipo do XML",
      "required": true,
      "schema": {
        "type": "string",
        "enum": [
          "nfe",
          "nfce",
          "nfse",
          "cte",
          "cte-simplificado",
          "bpe",
          "bpe-tm",
          "nf3e"
        ]
      }
    },
    {
      "name": "subtipo",
      "in": "query",
      "description": "Subtipo do XML",
      "required": true,
      "schema": {
        "type": "string",
        "enum": [
          "grupo",
          "nota"
        ]
      }
    }
  ],
  "requestBody": {
    "description": "XML a ser validado",
    "content": {
      "application/xml": {
        "schema": {
          "type": "string"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Validação realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "type": "boolean"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/xml/generate
Tipos de DFe

```json
{
  "tags": [
    "Calculadora - VERSÃO BETA"
  ],
  "summary": "Tipos de DFe",
  "description": "Tipos de DFe para geração de XML",
  "operationId": "getDocumentosGeracao",
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/TipoDocumentoDTO"
          },
          "examples": {
            "Tipos de DFe Example": {
              "description": "Tipos de DFe Example",
              "value": [
                {
                  "nome": "NFe",
                  "mnemonico": "nfe",
                  "versaoNotaTecnica": "v1.30"
                },
                {
                  "nome": "NFCe",
                  "mnemonico": "nfce",
                  "versaoNotaTecnica": "v1.30"
                },
                {
                  "nome": "CTe",
                  "mnemonico": "cte",
                  "versaoNotaTecnica": "v1.10"
                },
                {
                  "nome": "CTe Simplificado",
                  "mnemonico": "cte-simplificado",
                  "versaoNotaTecnica": "v1.10"
                },
                {
                  "nome": "BPe",
                  "mnemonico": "bpe",
                  "versaoNotaTecnica": "v1.10"
                },
                {
                  "nome": "NF3E",
                  "mnemonico": "nf3e",
                  "versaoNotaTecnica": "v1.10"
                }
              ]
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/xml/generate"
              }
            }
          }
        }
      }
    }
  }
}
```

### POST /calculadora/xml/generate
Geração de XML

```json
{
  "tags": [
    "Calculadora - VERSÃO BETA"
  ],
  "summary": "Geração de XML",
  "description": "Converte os dados para o formato XML",
  "operationId": "generate",
  "parameters": [
    {
      "name": "tipo",
      "in": "query",
      "description": "Tipo do documento",
      "required": true,
      "schema": {
        "type": "string",
        "enum": [
          "nfe",
          "nfce",
          "nfse",
          "cte",
          "cte-simplificado",
          "bpe",
          "bpe-tm",
          "nf3e"
        ]
      }
    }
  ],
  "requestBody": {
    "description": "Dados do CBS/IBS/IS",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/ROCDomain"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Conversão realizada com sucesso",
      "content": {
        "application/xml": {
          "schema": {
            "type": "string"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/regime-geral
Cálculo do tributo

```json
{
  "tags": [
    "Calculadora - VERSÃO BETA"
  ],
  "summary": "Cálculo do tributo",
  "description": "Calcula os tributos a partir dos dados de uma operação de consumo",
  "operationId": "calcularTributos",
  "requestBody": {
    "description": "Dados de uma operação de consumo",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/OperacaoInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Cálculo realizado com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis:<ul><li>1 - alíquotas da CBS e do IBS ainda não definidas em lei<li>2 - alíquotas da CBS e do IBS e redutor em Compras Governamentais ainda não definidos em lei<li>3 - alíquotas da CBS e do IBS, alíquotas e Classificações Tributárias do IS ainda não definidos em lei<li>4 - alíquotas da CBS e do IBS, redutor em Compras Governamentais fictícios, alíquotas e Classificações Tributárias do IS ainda não definidos em lei<li>5 - para o cClassTrib informado a alíquota ainda não foi definida em lei<li>6 - alíquotas da CBS, do IBS e do IS informadas pelo usuário e redutor em Compras Governamentais não definido</ul>",
          "style": "simple",
          "schema": {
            "type": "integer",
            "example": 1
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ROCDomain"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/pedagio
Cálculo do tributo

```json
{
  "tags": [
    "Pedágio - VERSÃO BETA"
  ],
  "summary": "Cálculo do tributo",
  "description": "Calculo do pedágio",
  "operationId": "calcularTributo",
  "requestBody": {
    "description": "Dados para cálculo do pedágio",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/PedagioInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Cálculo realizado com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis: 1 (alíquotas da CBS e do IBS ainda não definidas em lei).",
          "style": "simple",
          "schema": {
            "type": "integer",
            "example": 1
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/PedagioOutput"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/observabilidade/regime-geral
Cálculo com observabilidade

```json
{
  "tags": [
    "Observabilidade - Calculadora - VERSÃO BETA"
  ],
  "summary": "Cálculo com observabilidade",
  "description": "Processa todos os itens acumulando erros individuais. Retorna resultado parcial com estado de cada item.",
  "operationId": "calcularTributosObservabilidade",
  "requestBody": {
    "description": "Dados de uma operação de consumo",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/OperacaoInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Processamento realizado (itens podem ter erros individuais)",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis:<ul><li>1 - alíquotas da CBS e do IBS ainda não definidas em lei<li>2 - alíquotas da CBS e do IBS e redutor em Compras Governamentais ainda não definidos em lei<li>3 - alíquotas da CBS e do IBS, alíquotas e Classificações Tributárias do IS ainda não definidos em lei<li>4 - alíquotas da CBS e do IBS, redutor em Compras Governamentais fictícios, alíquotas e Classificações Tributárias do IS ainda não definidos em lei<li>5 - para o cClassTrib informado a alíquota ainda não foi definida em lei<li>6 - alíquotas da CBS, do IBS e do IS informadas pelo usuário e redutor em Compras Governamentais não definido</ul>",
          "style": "simple",
          "schema": {
            "type": "integer",
            "example": 1
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ObservabilidadeROCDomain"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação global (UF, Município, data do fato gerador)",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/nfse/indicador-operacao/validate
Validação de Indicador de Operação

```json
{
  "tags": [
    "NFS-e - VERSÃO BETA"
  ],
  "summary": "Validação de Indicador de Operação",
  "description": "Valida se o cIndOp é compatível com cClassTrib, NBS e cTribNac (opcional)",
  "operationId": "validarIndicadorOperacao",
  "requestBody": {
    "description": "Dados para validação: cIndOp, cClassTrib, NBS e cTribNac (opcional)",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/NfseValidacaoIndicadorOperacaoInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Validação realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NfseValidacaoIndicadorOperacaoOutput"
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/nfse/base-calculo
Base de Cálculo NFS-e

```json
{
  "tags": [
    "NFS-e - VERSÃO BETA"
  ],
  "summary": "Base de Cálculo NFS-e",
  "description": "Afere a Base de Cálculo de uma NFS-e no período de transição. ATENÇÃO: Os campos PIS e COFINS não podem ser informados a partir de 2027. O campo ISS não pode ser informado a partir de 2033.",
  "operationId": "calcularBaseCalculo",
  "requestBody": {
    "description": "Dados da base de cálculo da NFS-e",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/NfseBaseCalculoInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Cálculo realizado com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NfseBaseCalculoOutput"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido ou campos incompatíveis com o ano do fato gerador informado (PIS e COFINS a partir de 2027; ISS a partir de 2033)",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/base-calculo/is-mercadorias
Imposto Seletivo

```json
{
  "tags": [
    "Base de Cálculo - VERSÃO BETA"
  ],
  "summary": "Imposto Seletivo",
  "description": "Afere a Base de Cálculo do Imposto Seletivo de uma operação de consumo. ATENÇÃO: Os campos ICMS e ISS não podem ser informados a partir de 2033.",
  "operationId": "calcularISMercadorias",
  "requestBody": {
    "description": "Dados da base de cálculo do Imposto Seletivo",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/BaseCalculoISMercadoriasInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Cálculo realizado com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/BaseCalculoISMercadoriasModel"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido ou campos incompatíveis com o ano do fato gerador informado (ICMS e ISS a partir de 2033)",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/base-calculo/cbs-ibs-mercadorias
CIBS

```json
{
  "tags": [
    "Base de Cálculo - VERSÃO BETA"
  ],
  "summary": "CIBS",
  "description": "Afere a Base de Cálculo da CBS/IBS de uma operação de consumo. ATENÇÃO: Os campos PIS, COFINS, PIS Importação e COFINS Importação não podem ser informados a partir de 2027. Os campos ICMS e ISS não podem ser informados a partir de 2033.",
  "operationId": "calcularCibs",
  "requestBody": {
    "description": "Dados da base de cálculo do CIBS",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/BaseCalculoCibsInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Cálculo realizado com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/BaseCalculoCibsModel"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido ou campos incompatíveis com o ano do fato gerador informado (PIS, COFINS, PIS Importação e COFINS a partir de 2027; ICMS e ISS a partir de 2033)",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/base-calculo/base-calculo-unificada
Cálculo Base Unificada

```json
{
  "tags": [
    "Base de Cálculo - VERSÃO BETA"
  ],
  "summary": "Cálculo Base Unificada",
  "description": "Calcula as três bases de cálculo (RG/IBS-CBS, IS, SN) para um único item. Recebe todos os campos possíveis e aplica as regras de vigência conforme ano, natureza e modelo. Campos informados com valor diferente de zero que não compõem o contexto (fora de vigência, natureza incompatível ou modelo de documento inválido) são listados em 'avisos' com o motivo — comportamento informativo, não bloqueante: as bases retornadas já desconsideram esses campos. ",
  "operationId": "calcularBaseUnificada",
  "requestBody": {
    "description": "Dados completos para cálculo das 3 bases.",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/BaseCalculoUnificadaInput",
          "example": {
            "anoFatoGerador": 2026,
            "tipoDocumento": 55,
            "natureza": "BEM",
            "vProd": 1000.0,
            "vFrete": 50.0,
            "vSeg": 20.0,
            "vOutro": 10.0,
            "vII": 150.0,
            "vIS": 30.0,
            "vDesc": 50.0,
            "vPIS": 9.25,
            "vCOFINS": 46.25,
            "vICMS": 180.0,
            "vICMSUFDest": 20.0,
            "vICMSMono": 100.0,
            "vFCP": 10.0,
            "vFCPUFDest": 5.0,
            "vISSQN": 30.0
          }
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Cálculo realizado com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/BaseCalculoUnificadaOutput"
          }
        }
      }
    },
    "400": {
      "description": "Dados inconsistentes ou ano/modelo/natureza inválidos",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação de campos",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### POST /calculadora/base-calculo/base-calculo-unificada-nfse
[EXPERIMENTAL] Base de Cálculo Unificada NFS-e

```json
{
  "tags": [
    "Base de Cálculo - VERSÃO BETA"
  ],
  "summary": "[EXPERIMENTAL] Base de Cálculo Unificada NFS-e",
  "description": "Calcula as bases de cálculo de IBS/CBS (RG) e Simples Nacional (SN) para operações de NFS-e. Retorna bases, avisos e erros de negócio na mesma resposta.",
  "operationId": "calcularBaseUnificadaNfse",
  "requestBody": {
    "description": "Dados da operação NFS-e para cálculo das bases de cálculo unificadas.",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/BaseCalculoUnificadaNfseInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Cálculo realizado com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/BaseCalculoUnificadaNfseOutput"
          }
        }
      }
    },
    "400": {
      "description": "Campos obrigatórios ausentes ou valores inválidos",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /versao/status


```json
{
  "tags": [
    "versao-offline-controller"
  ],
  "operationId": "getVersaoStatus",
  "responses": {
    "200": {
      "description": "OK",
      "content": {
        "*/*": {
          "schema": {
            "$ref": "#/components/schemas/VersaoOfflineOutput"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/observabilidade/erros
Consultar descrição de erro

```json
{
  "tags": [
    "Observabilidade - Calculadora - VERSÃO BETA"
  ],
  "summary": "Consultar descrição de erro",
  "description": "Retorna título e descrição em PT-BR para o código de erro informado (REG, CAL ou VAL).",
  "operationId": "buscarErro",
  "parameters": [
    {
      "name": "codigo",
      "in": "query",
      "description": "Código do erro (ex: REG-020, CAL-001, VAL-001)",
      "required": true,
      "schema": {
        "type": "string"
      }
    }
  ],
  "responses": {
    "200": {
      "description": "Descrição do erro encontrada",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ErroDescricao"
          }
        }
      }
    },
    "404": {
      "description": "Código de erro não encontrado",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ErroDescricao"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/nfse/situacoes-classificacoes-tributarias
Consultar Classificações e Situações Tributárias por NBS

```json
{
  "tags": [
    "NFS-e - VERSÃO BETA"
  ],
  "summary": "Consultar Classificações e Situações Tributárias por NBS",
  "description": "Retorna todas as combinações de Classificações Tributárias e Situações Tributárias associadas a um código NBS em uma data específica",
  "operationId": "consultarSituacoesClassificacoesPorNbs",
  "parameters": [
    {
      "name": "nbs",
      "in": "query",
      "description": "Código NBS sem formatação",
      "required": true,
      "schema": {
        "type": "string",
        "pattern": "^\\d{9}$"
      },
      "example": 101011100
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-06-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NfseSituacaoClassificacaoOutput"
          },
          "examples": {
            "Classificações e Situações Example": {
              "description": "Classificações e Situações Example",
              "value": [
                {
                  "codigoClassificacaoTributaria": "200045",
                  "descricaoClassificacaoTributaria": "Operações relacionadas a projetos de reabilitação urbana de zonas históricas e de áreas críticas de recuperação e reconversão urbanística",
                  "codigoSituacaoTributaria": "200",
                  "descricaoSituacaoTributaria": "Alíquota reduzida"
                },
                {
                  "codigoClassificacaoTributaria": "200046",
                  "descricaoClassificacaoTributaria": "Operações com bens imóveis",
                  "codigoSituacaoTributaria": "200",
                  "descricaoSituacaoTributaria": "Alíquota reduzida"
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Parâmetros inválidos",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "NBS deve conter exatamente 9 dígitos numéricos",
                "instance": "/api/calculadora/nfse/classificacoes-situacoes-tributarias"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/nfse/local-operacao
Local da Operação

```json
{
  "tags": [
    "NFS-e - VERSÃO BETA"
  ],
  "summary": "Local da Operação",
  "description": "Consulta o local da operação baseado no código do Indicador de Operação (cIndOp) e data de ocorrência do fato gerador",
  "operationId": "consultarLocalOperacao",
  "parameters": [
    {
      "name": "cIndOp",
      "in": "query",
      "description": "Código do Indicador de Operação (6 dígitos)",
      "required": true,
      "schema": {
        "type": "string",
        "minLength": 1,
        "pattern": "^\\d{6}$"
      },
      "example": 100301
    },
    {
      "name": "dataOcorrenciaFatoGerador",
      "in": "query",
      "description": "Data de ocorrência do fato gerador no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NfseLocalOperacaoOutput"
          },
          "examples": {
            "Local Operação Example": {
              "description": "Local Operação Example",
              "value": {
                "cIndOp": "100301",
                "dataOcorrenciaFatoGerador": "2026-01-01",
                "codigoLocalFornecimento": 11,
                "localFornecimento": "Local do domicílio principal do adquirente residente ou domiciliado no País. Nas aquisições indicadas no art. 11, §4º, II, considera-se domicílio principal do adquirente o estabelecimentro matriz",
                "codigoLocalIncidencia": 2,
                "localIncidencia": "Endereço do Tomador/Adquirente"
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'cIndOp' is not present.",
                "instance": "/api/calculadora/nfse/local-operacao"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "about:blank",
                "title": "Not Found",
                "status": 404,
                "detail": "No static resource calculadora/nfse/local-operacao.",
                "instance": "/api/calculadora/nfse/local-operacao-invalido"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/nfse/local-operacao"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/nfse/locais-incidencia
Locais de Incidência

```json
{
  "tags": [
    "NFS-e - VERSÃO BETA"
  ],
  "summary": "Locais de Incidência",
  "description": "Retorna a lista de códigos e descrições dos locais de incidência. Se o parâmetro codigo for informado, retorna apenas o valor correspondente.",
  "operationId": "consultarLocaisIncidencia",
  "parameters": [
    {
      "name": "codigo",
      "in": "query",
      "description": "Código do local de incidência (opcional)",
      "required": false,
      "schema": {
        "type": "integer",
        "format": "int32"
      },
      "example": 3
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NfseCodigoDescricaoOutput"
          }
        }
      }
    },
    "400": {
      "description": "Código inválido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/nfse/locais-fornecimento
Locais de Fornecimento

```json
{
  "tags": [
    "NFS-e - VERSÃO BETA"
  ],
  "summary": "Locais de Fornecimento",
  "description": "Retorna a lista de códigos e descrições dos locais de fornecimento. Se o parâmetro codigo for informado, retorna apenas o valor correspondente.",
  "operationId": "consultarLocaisFornecimento",
  "parameters": [
    {
      "name": "codigo",
      "in": "query",
      "description": "Código do local de fornecimento (opcional)",
      "required": false,
      "schema": {
        "type": "integer",
        "format": "int32"
      },
      "example": 5
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NfseCodigoDescricaoOutput"
          }
        }
      }
    },
    "400": {
      "description": "Código inválido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/nfse/indicador-operacao
Indicador de Operação

```json
{
  "tags": [
    "NFS-e - VERSÃO BETA"
  ],
  "summary": "Indicador de Operação",
  "description": "Consulta os indicadores de operação baseado na data de ocorrência do fato gerador",
  "operationId": "consultarIndicadoresOperacao",
  "parameters": [
    {
      "name": "dataOcorrenciaFatoGerador",
      "in": "query",
      "description": "Data de ocorrência do fato gerador no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    },
    {
      "name": "nbs",
      "in": "query",
      "description": "Código NBS (9 dígitos numéricos) - quando informado, retorna campos adicionais prestacaoServicoOnerosa e adquirenteExterior",
      "required": false,
      "schema": {
        "type": "string",
        "pattern": "^\\d{9}$"
      },
      "example": 123456789
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NfseIndicadorOperacaoOutput"
          },
          "examples": {
            "Indicador Operação Example": {
              "description": "Indicador Operação Example",
              "value": [
                {
                  "cIndOp": "020101",
                  "tipoOperacao": "Operação com bem imóvel, bem imaterial, inclusive direito,  relacionada a bem imóvel",
                  "codigoLocalFornecimento": 14,
                  "localFornecimento": "Localidade do imóvel",
                  "codigoLocalIncidencia": 6,
                  "localIncidencia": "Localidade do Imóvel"
                },
                {
                  "cIndOp": "020201",
                  "tipoOperacao": "Serviço prestado fisicamente sobre bem imóvel",
                  "codigoLocalFornecimento": 14,
                  "localFornecimento": "Localidade do imóvel",
                  "codigoLocalIncidencia": 6,
                  "localIncidencia": "Localidade do Imóvel"
                },
                {
                  "cIndOp": "020301",
                  "tipoOperacao": "Serviço de administração e intermediação de bem imóvel",
                  "codigoLocalFornecimento": 14,
                  "localFornecimento": "Localidade do imóvel",
                  "codigoLocalIncidencia": 6,
                  "localIncidencia": "Localidade do Imóvel"
                }
              ]
            },
            "Indicador Operação com NBS Example": {
              "description": "Indicador Operação com NBS Example",
              "value": [
                {
                  "cIndOp": "100301",
                  "tipoOperacao": "Demais serviços, em operações onerosas",
                  "codigoLocalFornecimento": 11,
                  "localFornecimento": "Local do domicílio principal do adquirente residente ou domiciliado no País. Nas aquisições indicadas no art. 11, §4º, II, considera-se domicílio principal do adquirente o estabelecimentro matriz",
                  "codigoLocalIncidencia": 2,
                  "localIncidencia": "Endereço do Tomador/Adquirente",
                  "prestacaoServicoOnerosa": true,
                  "adquirenteExterior": false
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'dataOcorrenciaFatoGerador' is not present.",
                "instance": "/api/calculadora/nfse/indicador-operacao"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/nfse/indicador-operacao"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/versao
Versão do Aplicativo e do Banco de Dados

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Versão do Aplicativo e do Banco de Dados",
  "description": "Obtém a versão do aplicativo e do banco de dados",
  "operationId": "consultarVersao",
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/VersaoOutput"
          },
          "examples": {
            "Versão Example": {
              "description": "Versão Example",
              "value": {
                "versaoApp": "SNAPSHOT-b7bb06d6",
                "descricaoVersaoApp": "demanda5430315Cofis42615ValidadeNcm-SNAPSHOT-b7bb06d6",
                "versaoDb": "v0011",
                "descricaoVersaoDb": "Nova carga de classificação tributária e novos campos em CLASSIFICACAO_TRIBUTARIA e SITUACAO_TRIBUTARIA.",
                "dataVersaoDb": "2025-10-16",
                "ambiente": "online"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/versao"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/ufs
Unidade Federativa

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Unidade Federativa",
  "description": "Obtém a lista das unidades federativas cadastradas",
  "operationId": "consultarUfs",
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/UfDadosAbertosOutput"
          },
          "examples": {
            "UFs Example": {
              "description": "UFs Example",
              "value": [
                {
                  "sigla": "RO",
                  "nome": "RONDÔNIA",
                  "codigo": 11
                },
                {
                  "sigla": "AC",
                  "nome": "ACRE",
                  "codigo": 12
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Parâmetro inválido ou ausente.",
                "instance": "/api/calculadora/dados-abertos/ufs"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "Erro na URL da requisição",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "about:blank",
                "title": "Not Found",
                "status": 404,
                "detail": "No static resource calculadora/dados-abertos/ufs/1.",
                "instance": "/api/calculadora/dados-abertos/ufs/1"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/ufs"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/ufs/municipios
Município

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Município",
  "description": "Obtém a lista dos municípios cadastrados com base na sigla de uma unidade federativa",
  "operationId": "consultarMunicipiosPorSiglaUf",
  "parameters": [
    {
      "name": "siglaUf",
      "in": "query",
      "description": "Sigla da unidade federativa",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "RS"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/MunicipioDadosAbertosOutput"
          },
          "examples": {
            "Municípios Example": {
              "description": "Municípios Example",
              "value": [
                {
                  "codigo": 4314902,
                  "nome": "Porto Alegre"
                },
                {
                  "codigo": 4305108,
                  "nome": "Caxias do Sul"
                }
              ]
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/municipios/RS"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/transferencias-ibs
Transferência IBS para Entes Governamentais

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Transferência IBS para Entes Governamentais",
  "description": "Obtém a lista de todos os percentuais de transferência IBS cadastrados",
  "operationId": "consultarTransferenciasIBS",
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/TransferenciaIBSDadosAbertosOutput"
          },
          "examples": {
            "Transferências IBS Example": {
              "description": "Transferências IBS Example",
              "value": [
                {
                  "valor": 0,
                  "inicioVigencia": "2026-01-01",
                  "fimVigencia": "2026-12-31"
                },
                {
                  "valor": 100,
                  "inicioVigencia": "2027-01-01"
                }
              ]
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/transferencias-ibs"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/transferencias-cbs
Transferência CBS para Entes Governamentais

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Transferência CBS para Entes Governamentais",
  "description": "Obtém a lista de todos os percentuais de transferência CBS cadastrados",
  "operationId": "consultarTransferenciasCBS",
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/TransferenciaCBSDadosAbertosOutput"
          },
          "examples": {
            "Transferências CBS Example": {
              "description": "Transferências CBS Example",
              "value": [
                {
                  "valor": 0.15,
                  "inicioVigencia": "2026-01-01"
                },
                {
                  "valor": 0.1,
                  "inicioVigencia": "2025-01-01",
                  "fimVigencia": "2025-12-31"
                }
              ]
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/transferencias-cbs"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/situacoes-tributarias/is
Situações Tributárias (CSTs) com Classificações Tributárias - IS

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Situações Tributárias (CSTs) com Classificações Tributárias - IS",
  "description": "Obtém a lista de situações tributárias (CSTs) com suas classificações tributárias aplicáveis para o Imposto Seletivo (IS) em uma data informada. O parâmetro siglaDfe é opcional; quando informado e o Imposto Seletivo não for aplicável ao tipo de DFe, retorna lista vazia.",
  "operationId": "consultarCstsComClassificacoesIs",
  "parameters": [
    {
      "name": "siglaDfe",
      "in": "query",
      "description": "Sigla do tipo de Documento Fiscal Eletrônico (opcional); quando omitida, retorna todas as situações sem filtro de DFe",
      "required": false,
      "schema": {
        "type": "string"
      },
      "example": "NFE"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data do fato gerador (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/SituacaoClassificacaoAninhadoOutput"
          },
          "examples": {
            "CSTs IS with Classifications Example": {
              "description": "CSTs IS with Classifications Example",
              "value": [
                {
                  "codigo": "000",
                  "descricao": "Tributado com Imposto Seletivo",
                  "classificacoesTributarias": [
                    {
                      "codigo": "000001",
                      "descricao": "Primeiro fornecimento a qualquer título de bem"
                    }
                  ]
                },
                {
                  "codigo": "100",
                  "descricao": "Imunidade",
                  "classificacoesTributarias": [
                    {
                      "codigo": "100001",
                      "descricao": "Exportação"
                    }
                  ]
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição inválida",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Parâmetro inválido ou ausente",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/is"
              }
            }
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação nos parâmetros",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Validation Error Example": {
              "description": "Validation Error Example",
              "value": {
                "type": "http://url-ambiente/errors/sigla-dfe-nao-reconhecida",
                "title": "Sigla DFe não reconhecida",
                "status": 422,
                "detail": "Sigla DFe inválida: NFEJ",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/is",
                "timestamp": 1760729074.1335235
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-de-sistema-nao-previsto",
                "title": "Erro de sistema não previsto",
                "status": 500,
                "detail": "Falha ao acessar o banco de dados",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/is",
                "timestamp": 1760730286.2395124
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/situacoes-tributarias/imposto-seletivo
Situação Tributária (CST)

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Situação Tributária (CST)",
  "description": "Obtém a lista das situações tributárias cadastradas para Imposto Seletivo",
  "operationId": "consultarSituacoesTributariasImpostoSeletivo",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/SituacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Situações Tributárias Example": {
              "description": "Situações Tributárias Example",
              "value": [
                {
                  "id": 19,
                  "codigo": "000",
                  "descricao": "Tributado com Imposto Seletivo"
                },
                {
                  "id": 20,
                  "codigo": "100",
                  "descricao": "Imunidade"
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/imposto-seletivo"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/imposto-seletivo"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/situacoes-tributarias/cbs-ibs
Situações Tributárias (CSTs) com Classificações Tributárias - CBS/IBS

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Situações Tributárias (CSTs) com Classificações Tributárias - CBS/IBS",
  "description": "Obtém a lista de situações tributárias (CSTs) com suas classificações tributárias aplicáveis para CBS/IBS em uma data informada. Quando o parâmetro siglaDfe é informado, retorna apenas as CSTs e classificações aplicáveis ao tipo de DFe; quando omitido, retorna todas as situações sem filtro de DFe.",
  "operationId": "consultarCstsComClassificacoesCbsIbs",
  "parameters": [
    {
      "name": "siglaDfe",
      "in": "query",
      "description": "Sigla do tipo de Documento Fiscal Eletrônico (opcional); quando omitida, retorna todas as situações sem filtro de DFe",
      "required": false,
      "schema": {
        "type": "string"
      },
      "example": "NFE"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data do fato gerador (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/SituacaoClassificacaoAninhadoOutput"
          },
          "examples": {
            "CSTs CBS/IBS with Classifications Example": {
              "description": "CSTs CBS/IBS with Classifications Example",
              "value": [
                {
                  "id": 1,
                  "codigo": "000",
                  "descricao": "Tributação Integral",
                  "classificacoesTributarias": [
                    {
                      "codigo": "000001",
                      "descricao": "Situações tributadas integralmente pelo IBS e CBS."
                    },
                    {
                      "codigo": "000002",
                      "descricao": "Operação Interestadual"
                    }
                  ]
                },
                {
                  "id": 5,
                  "codigo": "060",
                  "descricao": "Diferimento",
                  "classificacoesTributarias": [
                    {
                      "codigo": "060001",
                      "descricao": "Operação com Diferimento"
                    }
                  ]
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição inválida",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Parâmetro inválido ou ausente",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/cbs-ibs"
              }
            }
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação nos parâmetros",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Validation Error Example": {
              "description": "Validation Error Example",
              "value": {
                "type": "http://url-ambiente/errors/sigla-dfe-nao-reconhecida",
                "title": "Sigla DFe não reconhecida",
                "status": 422,
                "detail": "Sigla DFe inválida: NFEJ",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/cbs-ibs",
                "timestamp": 1760729074.1335235
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-de-sistema-nao-previsto",
                "title": "Erro de sistema não previsto",
                "status": 500,
                "detail": "Falha ao acessar o banco de dados",
                "instance": "/api/calculadora/dados-abertos/situacoes-tributarias/cbs-ibs",
                "timestamp": 1760730286.2395124
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/redutores-compra-governamental
Redutor de Compra Governamental

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Redutor de Compra Governamental",
  "description": "Obtém a lista de todos os redutores de compra governamental cadastrados",
  "operationId": "consultarRedutoresCompraGovernamental",
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/RedutorCompraGovernamentalDadosAbertosOutput"
          },
          "examples": {
            "Redutores Example": {
              "description": "Redutores Example",
              "value": [
                {
                  "valor": 0,
                  "inicioVigencia": "2026-01-01",
                  "fimVigencia": "2026-12-31"
                },
                {
                  "valor": 50,
                  "inicioVigencia": "2027-01-01"
                }
              ]
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/redutores-compra-governamental"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/nomenclatura/{siglaDfe}/{cClassTrib}
Nomenclatura Aplicável

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Nomenclatura Aplicável",
  "description": "Determina qual nomenclatura (NCM, NBS, MISTO,SEM, EXCECAO_NCM ou EXCECAO_NBS) é aplicável para uma combinação de tipo de documento fiscal eletrônico, classificação tributária e data. Devolve também os sinais de obrigatoriedade: obrigatorio (true para NCM, NBS, MISTO, EXCECAO_NCM e EXCECAO_NBS; false para SEM) e, para desambiguar o resultado SEM, ncmOpcional (true quando SEM e o DFe é NF-e/NFC-e) e nbsOpcional (true quando SEM e o DFe é NFS-e)",
  "operationId": "consultarNomenclatura",
  "parameters": [
    {
      "name": "siglaDfe",
      "in": "path",
      "description": "Sigla do tipo de Documento Fiscal Eletrônico",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "NFe"
    },
    {
      "name": "cClassTrib",
      "in": "path",
      "description": "Código da classificação tributária",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data do fato gerador (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NomenclaturaDadosAbertosOutput"
          },
          "examples": {
            "NCM Aplicável": {
              "description": "NCM Aplicável",
              "value": {
                "siglaDfe": "NFe",
                "cClassTrib": "000001",
                "data": "2026-01-01",
                "nomenclatura": "NCM",
                "obrigatorio": true,
                "ncmOpcional": false,
                "nbsOpcional": false
              }
            },
            "NBS Aplicável": {
              "description": "NBS Aplicável",
              "value": {
                "siglaDfe": "NFSe",
                "cClassTrib": "000001",
                "data": "2026-01-01",
                "nomenclatura": "NBS",
                "obrigatorio": true,
                "ncmOpcional": false,
                "nbsOpcional": false
              }
            },
            "Nenhuma Aplicável (NCM opcional)": {
              "description": "Nenhuma Aplicável (NCM opcional)",
              "value": {
                "siglaDfe": "NFe",
                "cClassTrib": "200001",
                "data": "2026-01-01",
                "nomenclatura": "SEM",
                "obrigatorio": false,
                "ncmOpcional": true,
                "nbsOpcional": false
              }
            },
            "Nenhuma Aplicável": {
              "description": "Nenhuma Aplicável",
              "value": {
                "siglaDfe": "BPe",
                "cClassTrib": "000001",
                "data": "2026-01-01",
                "nomenclatura": "SEM",
                "obrigatorio": false,
                "ncmOpcional": false,
                "nbsOpcional": false
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/nomenclatura/NFe/000001"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "Classificação tributária ou siglaDfe não encontrada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "https://url-ambiente/errors/classificacao-tributaria-nao-encontrada",
                "title": "Classificação Tributária Não Encontrada",
                "status": 404,
                "detail": "Classificação tributária não encontrada para código 999999 e data 2026-01-01 (CBS/IBS)",
                "instance": "/api/calculadora/dados-abertos/nomenclatura/NFe/999999"
              }
            }
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação nos parâmetros",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Validation Error Example": {
              "description": "Validation Error Example",
              "value": {
                "type": "http://url-ambiente/errors/sigla-dfe-nao-reconhecida",
                "title": "Sigla DFe não reconhecida",
                "status": 422,
                "detail": "Sigla DFe inválida: NFEJ",
                "instance": "/api/calculadora/dados-abertos/nomenclatura/NFEJ/000001"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-de-sistema-nao-previsto",
                "title": "Erro de sistema não previsto",
                "status": 500,
                "detail": "Falha ao acessar o banco de dados",
                "instance": "/api/calculadora/dados-abertos/nomenclatura/NFe/000001"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/ncm
Nomenclatura Comum do Mercosul (NCM)

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Nomenclatura Comum do Mercosul (NCM)",
  "description": "Obtém informações sobre a NCM em relação ao Imposto Seletivo",
  "operationId": "consultarNcm",
  "parameters": [
    {
      "name": "ncm",
      "in": "query",
      "description": "Código NCM sem formatação",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": 24021000
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis: 1 (alíquotas do Imposto Seletivo ainda não definidas em lei).",
          "style": "simple",
          "schema": {
            "type": "boolean",
            "example": true
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NcmDadosAbertosOutput"
          },
          "examples": {
            "NCM Example": {
              "description": "NCM Example",
              "value": {
                "tributadoPeloImpostoSeletivo": true,
                "temAliquotaAdValorem": true,
                "temAliquotaAdRem": true,
                "capitulo": "Tabaco e seus sucedâneos manufaturados; produtos, mesmo com nicotina, destinados à inalação sem combustão; outros produtos que contenham nicotina destinados à absorção da nicotina pelo corpo humano.",
                "posicao": "Charutos, cigarrilhas e cigarros, de tabaco ou dos seus sucedâneos.",
                "subitem": "Charutos e cigarrilhas, que contenham tabaco",
                "unidade": "VN"
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/ncm/24021000"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "NCM não encontrada na data especificada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "http://url-ambiente/errors/ncm-nao-encontrada",
                "title": "NCM não encontrada",
                "status": 404,
                "detail": "NCM de código 24020009 não encontrada para a data 2026-08-25",
                "instance": "/api/calculadora/dados-abertos/ncm"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/ncm/24021000"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/ncm/vigentes
Consulta de NCMs Vigentes por Data

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Consulta de NCMs Vigentes por Data",
  "description": "Retorna todos os NCMs (Nomenclatura Comum do Mercosul) vigentes na data informada que possuam código com exatamente 8 dígitos (NCM completo).",
  "operationId": "consultarNcmsVigentes",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data de referência no padrão ISO 8601 (yyyy-MM-dd) para validar vigência",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NcmVigenciaOutput"
          },
          "examples": {
            "NCMs Vigentes - Exemplo com dados": {
              "description": "Lista de NCMs com 8 dígitos vigentes na data informada",
              "value": [
                {
                  "ncm": "01012100",
                  "descricao": "Cavalos reprodutores de raça pura"
                },
                {
                  "ncm": "01012900",
                  "descricao": "Outros cavalos vivos"
                },
                {
                  "ncm": "01013000",
                  "descricao": "Asnos, mulas e bardotos, vivos"
                },
                {
                  "ncm": "22030000",
                  "descricao": "Bebidas não alcoólicas, exceto sucos e bebidas à base de leite"
                }
              ]
            },
            "NCMs Vigentes - Lista vazia": {
              "description": "Sem erros quando nenhum NCM está vigente na data",
              "value": []
            }
          }
        }
      }
    },
    "400": {
      "description": "Parâmetro 'data' inválido ou ausente",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Data ausente": {
              "description": "Data ausente",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/calculadora/dados-abertos/ncm/vigentes"
              }
            },
            "Data inválida": {
              "description": "Data inválida",
              "value": {
                "type": "about:blank",
                "title": "Tipo de argumento inválido",
                "status": 400,
                "detail": "Parâmetro inválido [data: 2026-99-99]",
                "instance": "/calculadora/dados-abertos/ncm/vigentes?data=2026-99-99"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/nbs
Nomenclatura Brasileira de Serviços (NBS)

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Nomenclatura Brasileira de Serviços (NBS)",
  "description": "Obtém informações sobre a NBS em relação ao Imposto Seletivo",
  "operationId": "consultarNbs",
  "parameters": [
    {
      "name": "nbs",
      "in": "query",
      "description": "Código NBS sem formatação",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": 114052200
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis: 1 (alíquotas do Imposto Seletivo ainda não definidas em lei).",
          "style": "simple",
          "schema": {
            "type": "boolean",
            "example": true
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NbsDadosAbertosOutput"
          },
          "examples": {
            "NBS Example": {
              "description": "NBS Example",
              "value": {
                "tributadoPeloImpostoSeletivo": false,
                "temAliquotaAdValorem": false,
                "capitulo": "Serviços veterinários",
                "posicao": "Serviços veterinários para animais de corte",
                "item": "Serviços de atendimento, assistência ou tratamento para animais de corte"
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/nbs/114052200"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "NBS não encontrada na data especificada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "http://url-ambiente/errors/nbs-nao-encontrada",
                "title": "NBS não encontrada",
                "status": 404,
                "detail": "NBS de código 999999999 não encontrada para a data 2026-08-25",
                "instance": "/api/calculadora/dados-abertos/nbs"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/nbs/114052200"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/nbs/lista
Lista de Nomenclatura Brasileira de Serviços (NBS)

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Lista de Nomenclatura Brasileira de Serviços (NBS)",
  "description": "Obtém a lista de todas as NBS válidas em uma data, incluindo todos os níveis hierárquicos (capítulo, posição, subposições e itens)",
  "operationId": "listarNbs",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NbsListaDadosAbertosOutput"
          },
          "examples": {
            "Lista NBS Example": {
              "description": "Lista NBS Example",
              "value": [
                {
                  "codigo": "101",
                  "descricao": "Serviços de construção"
                },
                {
                  "codigo": "10101",
                  "descricao": "Serviços de construção de edificações"
                },
                {
                  "codigo": "101011",
                  "descricao": "Serviços de construção de edificações residenciais"
                },
                {
                  "codigo": "101011100",
                  "descricao": "Serviços de construção de edificações residenciais de um e dois pavimentos"
                },
                {
                  "codigo": "101011200",
                  "descricao": "Serviços de construção de edificações residenciais com mais de dois pavimentos"
                },
                {
                  "codigo": "101012",
                  "descricao": "Serviços de construção de edificações não residenciais"
                },
                {
                  "codigo": "101012100",
                  "descricao": "Serviços de construção de edificações industriais"
                },
                {
                  "codigo": "101012200",
                  "descricao": "Serviços de construção de edificações comerciais"
                },
                {
                  "codigo": "101012900",
                  "descricao": "Serviços de construção de edificações não residenciais não classificados em subposições anteriores"
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/nbs"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/nbs"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/nbs-aplicaveis
Lista de NBS aplicáveis por Classificação Tributária

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Lista de NBS aplicáveis por Classificação Tributária",
  "description": "Obtém a lista de NBS aplicáveis a um cClassTrib em uma determinada data. Se não houver NBS associados e a nomenclatura for aplicável a serviços (NBS ou 'NBS ou NCM'), retorna todos os NBS vigentes. Se não for aplicável a serviços (apenas NCM), retorna lista vazia.",
  "operationId": "listarNbsAplicaveisPorClassificacao",
  "parameters": [
    {
      "name": "cClassTrib",
      "in": "query",
      "description": "Código da Classificação Tributária (cClassTrib)",
      "required": true,
      "schema": {
        "type": "string",
        "pattern": "^\\d{6}$"
      },
      "example": "000001"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NbsListaDadosAbertosOutput"
          },
          "examples": {
            "Lista NBS Aplicáveis Example": {
              "description": "Lista NBS Aplicáveis Example",
              "value": [
                {
                  "codigo": "114052200",
                  "descricao": "Serviços de atendimento, assistência ou tratamento para animais de corte"
                },
                {
                  "codigo": "114052300",
                  "descricao": "Serviços de atendimento, assistência ou tratamento para animais de produção"
                }
              ]
            },
            "Lista NBS Aplicáveis Vazia Example": {
              "description": "Lista NBS Aplicáveis Vazia Example",
              "value": []
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/nbs/aplicaveis-por-classificacao"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "Classificação tributária não encontrada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "about:blank",
                "title": "Not Found",
                "status": 404,
                "detail": "Classificação tributária não encontrada para código 999999 e data 2026-01-01 (CBS/IBS)",
                "instance": "/api/calculadora/dados-abertos/nbs/aplicaveis-por-classificacao"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/nbs/aplicaveis-por-classificacao"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/fundamentacoes-legais
Fundamentação Legal

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Fundamentação Legal",
  "description": "Obtém informações sobre as fundamentações legais",
  "operationId": "consultarFundamentacoesLegais",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/FundamentacaoClassificacaoDadosAbertosOutput"
          },
          "examples": {
            "Fundamentações Legais Example": {
              "description": "Fundamentações Legais Example",
              "value": [
                {
                  "codigoClassificacaoTributaria": "000001",
                  "descricaoClassificacaoTributaria": "Situações tributadas integralmente pelo IBS e CBS.",
                  "codigoSituacaoTributaria": "000",
                  "descricaoSituacaoTributaria": "Tributação integral",
                  "conjuntoTributo": "CBS e IBS",
                  "texto": "",
                  "textoCurto": "",
                  "referenciaNormativa": "LIVRO I \n\nDO IMPOSTO SOBRE BENS E SERVIÇOS (IBS) E DA CONTRIBUIÇÃO SOCIAL SOBRE BENS E SERVIÇOS (CBS) \n\nTÍTULO I \n\nDAS NORMAS GERAIS DO IBS E DA CBS \n\nCAPÍTULO I \n\nDISPOSIÇÕES PRELIMINARES"
                },
                {
                  "codigoClassificacaoTributaria": "000002",
                  "descricaoClassificacaoTributaria": "Exploração de via",
                  "codigoSituacaoTributaria": "000",
                  "descricaoSituacaoTributaria": "Tributação integral",
                  "conjuntoTributo": "CBS e IBS",
                  "texto": "Art. 11. Considera-se local da operação com:\nVIII - serviço de exploração de via, mediante cobrança de valor a qualquer título, incluindo tarifas, pedágios e quaisquer outras formas de cobrança, o território de cada Município e Estado, ou do Distrito Federal, proporcionalmente à correspondente extensão da via explorada;",
                  "textoCurto": "Art. 11, VIII",
                  "referenciaNormativa": "LIVRO I \n\nDO IMPOSTO SOBRE BENS E SERVIÇOS (IBS) E DA CONTRIBUIÇÃO SOCIAL SOBRE BENS E SERVIÇOS (CBS) \n\nTÍTULO I \n\nDAS NORMAS GERAIS DO IBS E DA CBS \n\nCAPÍTULO II\n\nDO IBS E DA CBS SOBRE OPERAÇÕES COM BENS E SERVIÇOS\n\nSeção IV\n\nDo Local da Operação"
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/fundamentacoes-legais"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/fundamentacoes-legais"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/dfe/grupos
Tipos de DFe agrupados

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Tipos de DFe agrupados",
  "description": "Obtém os tipos de Documento Fiscal Eletrônico (DFe) vigentes, agrupados pela sua categoria, para a seleção do tipo de documento. O campo codigo de cada tipo é a sigla usada como siglaDfe nos demais endpoints. Cada tipo informa ainda se é tratado pela calculadora (suportado; false = o cálculo é rejeitado com REG-038) e se admite NCM zerado nos itens (permiteNcmZero)",
  "operationId": "consultarTiposDfeAgrupados",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data de vigência (yyyy-MM-dd); ausente usa a data atual",
      "required": false,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/GrupoDfeDadosAbertosOutput"
          },
          "examples": {
            "Grupos DFe Example": {
              "description": "Grupos DFe Example",
              "value": [
                {
                  "id": "1",
                  "titulo": "MERCADORIAS",
                  "ordem": 1,
                  "tipos": [
                    {
                      "codigo": "NFE",
                      "titulo": "Nota Fiscal Eletrônica",
                      "modelo": "55",
                      "ordem": 1,
                      "suportado": true,
                      "permiteNcmZero": true
                    },
                    {
                      "codigo": "NFCE",
                      "titulo": "Nota Fiscal de Consumidor Eletrônica",
                      "modelo": "65",
                      "ordem": 2,
                      "suportado": true,
                      "permiteNcmZero": true
                    }
                  ]
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Parâmetro inválido ou ausente.",
                "instance": "/api/calculadora/dados-abertos/dfe/grupos"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/dfe/grupos"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/{idSituacaoTributaria}
Classificação Tributária (cClassTrib) - DEPRECATED

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificação Tributária (cClassTrib) - DEPRECATED",
  "description": "Obtém a lista das classificações tributárias (cClassTrib) cadastradas com base no ID da situação tributária. DEPRECATED: Use os novos endpoints /classificacoes-tributarias/imposto-seletivo/{cst} ou /classificacoes-tributarias/cbs-ibs/{cst} que trabalham com CST ao invés de IDs.",
  "operationId": "consultarClassificacoesTributariasPorIdSituacaoTributaria",
  "parameters": [
    {
      "name": "idSituacaoTributaria",
      "in": "path",
      "description": "Id da Situação Tributária (CST)",
      "required": true,
      "schema": {
        "type": "integer",
        "format": "int64"
      },
      "example": 1
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificações Tributárias Example": {
              "description": "Classificações Tributárias Example",
              "value": [
                {
                  "codigo": "000003",
                  "descricao": "Regime automotivo - projetos incentivados (art. 311)",
                  "tipoAliquota": "Padrão",
                  "nomenclatura": "NCM",
                  "descricaoTratamentoTributario": "Tributação integral",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": false,
                  "indicaApropriacaoCreditoAdquirenteIbs": false,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false,
                  "tiposDfeClassificacao": [
                    {
                      "tipo": 55,
                      "sigla": "NFe",
                      "descricao": "Nota Fiscal Eletrônica"
                    }
                  ],
                  "dataAtualizacao": "2025-12-15"
                },
                {
                  "codigo": "000004",
                  "descricao": "Regime automotivo - projetos incentivados (art. 312)",
                  "tipoAliquota": "Padrão",
                  "nomenclatura": "NCM",
                  "descricaoTratamentoTributario": "Tributação integral",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": false,
                  "indicaApropriacaoCreditoAdquirenteIbs": false,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false,
                  "tiposDfeClassificacao": [
                    {
                      "tipo": 55,
                      "sigla": "NFe",
                      "descricao": "Nota Fiscal Eletrônica"
                    }
                  ],
                  "dataAtualizacao": "2025-12-15"
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/3244253"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/1"
              }
            }
          }
        }
      }
    }
  },
  "deprecated": true
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/ncm-aplicavel
Validar NCM Aplicável

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Validar NCM Aplicável",
  "description": "Valida se um NCM é aplicável para uma classificação tributária relacionada ao CBS e IBS em determinada data.",
  "operationId": "validarNcmAplicavel",
  "parameters": [
    {
      "name": "cClassTrib",
      "in": "query",
      "description": "Código da classificação tributária CBS/IBS",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    },
    {
      "name": "ncm",
      "in": "query",
      "description": "NCM",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "09024000"
    },
    {
      "name": "dataOcorrenciaFatoGerador",
      "in": "query",
      "description": "Data de ocorrência do fato gerador",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Validação realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NcmAplicavelOutput"
          },
          "examples": {
            "NCM Aplicável Example": {
              "description": "NCM Aplicável Example",
              "value": {
                "cClassTrib": "000001",
                "ncm": "09024000",
                "dataOcorrenciaFatoGerador": "2026-01-01",
                "valido": true
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Parâmetro inválido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "http://url-ambiente/errors/parametro-invalido",
                "title": "Parâmetro inválido",
                "status": 400,
                "detail": "NCM ou cClassTrib inválido.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/ncm-aplicavel"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/ncm-aplicavel"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/nbs
Classificações Tributárias aplicáveis por NBS

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificações Tributárias aplicáveis por NBS",
  "description": "Obtém a lista dos códigos cClassTrib aplicáveis a um NBS em uma determinada data, considerando vínculos e regras de exceção. Também inclui classificações de serviço vigentes não vinculadas a nenhum NBS.",
  "operationId": "listarClassificacoesTributariasPorNbs",
  "parameters": [
    {
      "name": "nbs",
      "in": "query",
      "description": "Código NBS sem formatação",
      "required": true,
      "schema": {
        "type": "string",
        "pattern": "^\\d{9}$"
      },
      "example": 114052200
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "type": "string"
          },
          "examples": {
            "cClassTrib por NBS Example": {
              "description": "cClassTrib por NBS Example",
              "value": [
                "000001",
                "000002",
                "000003"
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Parâmetro inválido ou ausente.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/nbs"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "NBS não encontrado na data especificada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "about:blank",
                "title": "Not Found",
                "status": 404,
                "detail": "Nenhum resultado foi encontrado para a NBS: 114052200 na data: 2026-01-01",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/nbs"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/nbs"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/nbs-aplicavel
Validar NBS Aplicável

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Validar NBS Aplicável",
  "description": "Valida se um NBS é aplicável para uma classificação tributária relacionada ao CBS e IBS em determinada data.",
  "operationId": "validarNbsAplicavel",
  "parameters": [
    {
      "name": "cClassTrib",
      "in": "query",
      "description": "Código da classificação tributária",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    },
    {
      "name": "nbs",
      "in": "query",
      "description": "NBS",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": 114052200
    },
    {
      "name": "dataOcorrenciaFatoGerador",
      "in": "query",
      "description": "Data de ocorrência do fato gerador",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Validação realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/NbsAplicavelOutput"
          },
          "examples": {
            "NBS Aplicável Example": {
              "description": "NBS Aplicável Example",
              "value": {
                "cClassTrib": "000001",
                "nbs": "114052200",
                "dataOcorrenciaFatoGerador": "2026-01-01",
                "valido": true
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Parâmetro inválido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "http://url-ambiente/errors/parametro-invalido",
                "title": "Parâmetro inválido",
                "status": 400,
                "detail": "NBS ou cClassTrib inválido.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/nbs-aplicavel"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/nbs-aplicavel"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/is/class-trib/{cClassTrib}
Classificação Tributária (cClassTrib) por código - IS

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificação Tributária (cClassTrib) por código - IS",
  "description": "Obtém uma classificação tributária específica por seu código (cClassTrib) para o Imposto Seletivo (IS)",
  "operationId": "consultarClassificacaoTributariaIsPorCodigo",
  "parameters": [
    {
      "name": "cClassTrib",
      "in": "path",
      "description": "Código da Classificação Tributária (cClassTrib)",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificação IS por código Example": {
              "description": "Classificação IS por código Example",
              "value": {
                "codigo": "000001",
                "descricao": "Primeiro fornecimento a qualquer título de bem",
                "tipoAliquota": "Alíquotas Combinadas (Ad Valorem e Ad Rem)",
                "nomenclatura": "NBS ou NCM",
                "descricaoTratamentoTributario": "Tributação com Imposto Seletivo",
                "incompativelComSuspensao": false,
                "exigeGrupoDesoneracao": false,
                "possuiPercentualReducao": false,
                "tiposDfeClassificacao": [
                  {
                    "tipo": 55,
                    "sigla": "NFe",
                    "descricao": "Nota Fiscal Eletrônica"
                  }
                ],
                "dataAtualizacao": "2025-12-15"
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Classificação não encontrada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/imposto-seletivo
Classificação Tributária (cClassTrib) para Imposto Seletivo

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificação Tributária (cClassTrib) para Imposto Seletivo",
  "description": "Obtém a lista das classificações tributárias (cClassTrib) para Imposto Seletivo",
  "operationId": "consultarClassificacoesTributariasImpostoSeletivo",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis: 1 (alíquotas da CBS e do IBS ainda não definidas em lei).",
          "style": "simple",
          "schema": {
            "type": "integer",
            "example": 1
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificações Tributárias Imposto Seletivo Example": {
              "description": "Classificações Tributárias Imposto Seletivo Example",
              "value": [
                {
                  "codigo": "000001",
                  "descricao": "Primeiro fornecimento a qualquer título de bem",
                  "tipoAliquota": "Alíquotas Combinadas (Ad Valorem e Ad Rem)",
                  "nomenclatura": "NBS ou NCM",
                  "descricaoTratamentoTributario": "Tributação pelo Imposto Seletivo - Com Cálculo",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": false,
                  "indicaApropriacaoCreditoAdquirenteIbs": false,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false
                },
                {
                  "codigo": "000002",
                  "descricao": "Arrematação em leilão público",
                  "tipoAliquota": "Alíquotas Combinadas (Ad Valorem e Ad Rem)",
                  "nomenclatura": "NBS ou NCM",
                  "descricaoTratamentoTributario": "Tributação pelo Imposto Seletivo - Com Cálculo",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": false,
                  "indicaApropriacaoCreditoAdquirenteIbs": false,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false
                }
              ]
            },
            "Classificações Tributárias Imposto Seletivo Vazia Example": {
              "description": "Classificações Tributárias Imposto Seletivo Vazia Example",
              "value": []
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/imposto-seletivo"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/imposto-seletivo"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/imposto-seletivo/{cst}
Classificações Tributárias por CST - Imposto Seletivo

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificações Tributárias por CST - Imposto Seletivo",
  "description": "Obtém a lista das classificações tributárias por CST para Imposto Seletivo",
  "operationId": "listarPorCstImpostoSeletivo",
  "parameters": [
    {
      "name": "cst",
      "in": "path",
      "description": "Código da Situação Tributária (CST)",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificações IS Example": {
              "description": "Classificações IS Example",
              "value": [
                {
                  "codigo": "000001",
                  "descricao": "Primeiro fornecimento a qualquer título de bem",
                  "tipoAliquota": "Alíquotas Combinadas (Ad Valorem e Ad Rem)",
                  "nomenclatura": "NBS ou NCM",
                  "descricaoTratamentoTributario": "Tributação pelo Imposto Seletivo - Com Cálculo",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": false,
                  "indicaApropriacaoCreditoAdquirenteIbs": false,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false,
                  "tiposDfeClassificacao": []
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs
Classificação Tributária (cClassTrib)

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificação Tributária (cClassTrib)",
  "description": "Obtém a lista das classificações tributárias (cClassTrib) para CBS e IBS",
  "operationId": "consultarClassificacoesTributariasCbsIbs",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificações Tributárias Example": {
              "description": "Classificações Tributárias Example",
              "value": [
                {
                  "codigo": "000004",
                  "descricao": "Regime automotivo - projetos incentivados (art. 312)",
                  "tipoAliquota": "Padrão",
                  "nomenclatura": "NCM",
                  "descricaoTratamentoTributario": "Tributação integral",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": true,
                  "indicaApropriacaoCreditoAdquirenteIbs": true,
                  "indicaCreditoPresumidoFornecedor": true,
                  "indicaCreditoPresumidoAdquirente": false,
                  "creditoOperacaoAntecedente": "Manutenção",
                  "percentualReducaoCbs": 0,
                  "percentualReducaoIbsUf": 0,
                  "percentualReducaoIbsMun": 0,
                  "tiposDfeClassificacao": [
                    {
                      "tipo": 55,
                      "sigla": "NFe",
                      "descricao": "Nota Fiscal Eletrônica"
                    }
                  ]
                },
                {
                  "codigo": "010001",
                  "descricao": "Operações do FGTS não realizadas pela Caixa Econômica Federal",
                  "tipoAliquota": "Uniforme setorial",
                  "nomenclatura": "NBS",
                  "descricaoTratamentoTributario": "Tributação com alíquotas uniformes - operações do FGTS",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": true,
                  "indicaApropriacaoCreditoAdquirenteIbs": true,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false,
                  "creditoOperacaoAntecedente": "Manutenção",
                  "percentualReducaoCbs": 0,
                  "percentualReducaoIbsUf": 0,
                  "percentualReducaoIbsMun": 0,
                  "tiposDfeClassificacao": [
                    {
                      "tipo": 91,
                      "sigla": "NFSe",
                      "descricao": "Nota Fiscal de Serviços Eletrônica"
                    },
                    {
                      "tipo": 94,
                      "sigla": "DERE",
                      "descricao": "Declaração Eletrônica de Regimes Específicos"
                    }
                  ]
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/{siglaDfe}/{cClassTrib}
Classificação Tributária CBS/IBS por DFe e cClassTrib

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificação Tributária CBS/IBS por DFe e cClassTrib",
  "description": "Obtém a classificação tributária CBS/IBS com base na sigla do DFe e código da classificação",
  "operationId": "consultarValidadeDfeClassificacaoTributaria",
  "parameters": [
    {
      "name": "siglaDfe",
      "in": "path",
      "description": "Sigla do tipo de Documento Fiscal Eletrônico",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "NFSE"
    },
    {
      "name": "cClassTrib",
      "in": "path",
      "description": "Código da classificação tributária",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data do fato gerador (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ValidadeDfeClassificacaoTributariaDadosAbertosOutput"
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/NFE/000001"
              }
            }
          }
        }
      }
    },
    "404": {
      "description": "Classificação tributária não encontrada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Not Found Example": {
              "description": "Not Found Example",
              "value": {
                "type": "https://url-ambiente/errors/classificacao-tributaria-nao-encontrada",
                "title": "Classificação Tributária Não Encontrada",
                "status": 404,
                "detail": "Classificação tributária não encontrada para DFe 'NFSE' e código '000001' na data '2026-01-01'",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/NFSE/000001",
                "timestamp": 1760724111.1784844
              }
            }
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação nos parâmetros",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Validation Error Example": {
              "description": "Validation Error Example",
              "value": {
                "type": "http://url-ambiente/errors/sigla-dfe-nao-reconhecida",
                "title": "Sigla DFe não reconhecida",
                "status": 422,
                "detail": "Sigla DFe inválida: NFEJ",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/NFEe/620002",
                "timestamp": 1760729074.1335235
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-de-sistema-nao-previsto",
                "title": "Erro de sistema não previsto",
                "status": 500,
                "detail": "Falha ao acessar o banco de dados",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/NFE/620001",
                "timestamp": 1760730286.2395124
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/{cst}
Classificações Tributárias por CST - CBS/IBS

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificações Tributárias por CST - CBS/IBS",
  "description": "Obtém a lista das classificações tributárias por CST para CBS/IBS",
  "operationId": "listarPorCstCbsIbs",
  "parameters": [
    {
      "name": "cst",
      "in": "path",
      "description": "Código da Situação Tributária (CST)",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2025-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificações CBS/IBS Example": {
              "description": "Classificações CBS/IBS Example",
              "value": [
                {
                  "codigo": "000001",
                  "descricao": "Situações tributadas integralmente pelo IBS e CBS.",
                  "tipoAliquota": "Padrão",
                  "nomenclatura": "NBS ou NCM",
                  "descricaoTratamentoTributario": "Tributação integral",
                  "dataAtualizacao": "2025-12-15",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": true,
                  "indicaApropriacaoCreditoAdquirenteIbs": true,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false,
                  "tiposDfeClassificacao": []
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/por-atores
Classificação Tributária (cClassTrib) por Atores - CBS/IBS

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificação Tributária (cClassTrib) por Atores - CBS/IBS",
  "description": "Obtém a lista das classificações tributárias (cClassTrib) para CBS e IBS aplicáveis à combinação de atores da operação. Uma classificação sem vínculo de ator vigente em um papel (fornecedor ou adquirente) é aplicável a qualquer ator naquele papel e é sempre retornada; quando fornecedor e adquirente são informados juntos, as duas condições devem ser satisfeitas simultaneamente. Sem filtros, o resultado é idêntico ao do endpoint de classificações tributárias CBS/IBS.",
  "operationId": "consultarClassificacoesTributariasCbsIbsPorAtores",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    },
    {
      "name": "fornecedor",
      "in": "query",
      "description": "ATOR_ID do ator no papel de fornecedor da operação (opcional)",
      "required": false,
      "schema": {
        "type": "integer",
        "format": "int64"
      },
      "example": 27
    },
    {
      "name": "adquirente",
      "in": "query",
      "description": "ATOR_ID do ator no papel de adquirente da operação (opcional)",
      "required": false,
      "schema": {
        "type": "integer",
        "format": "int64"
      },
      "example": 28
    },
    {
      "name": "siglaDfe",
      "in": "query",
      "description": "Sigla do tipo de DF-e (opcional), em qualquer formato (ex.: NFe, NF-e, nfe)",
      "required": false,
      "schema": {
        "type": "string"
      },
      "example": "NFSe"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "Cache-Control": {
          "description": "public, max-age=3600",
          "style": "simple"
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificações Tributárias por Atores Example": {
              "description": "Classificações Tributárias por Atores Example",
              "value": [
                {
                  "codigo": "200054",
                  "descricao": "Fornecimento de bens e serviços por agente financeiro do FGTS",
                  "tipoAliquota": "Padrão",
                  "nomenclatura": "NBS",
                  "descricaoTratamentoTributario": "Alíquota zero",
                  "incompativelComSuspensao": false,
                  "exigeGrupoDesoneracao": false,
                  "possuiPercentualReducao": true,
                  "indicaApropriacaoCreditoAdquirenteCbs": true,
                  "indicaApropriacaoCreditoAdquirenteIbs": true,
                  "indicaCreditoPresumidoFornecedor": false,
                  "indicaCreditoPresumidoAdquirente": false,
                  "creditoOperacaoAntecedente": "Manutenção",
                  "percentualReducaoCbs": 100,
                  "percentualReducaoIbsUf": 100,
                  "percentualReducaoIbsMun": 100,
                  "tipoReceitaBrutaSimplesNacional": 1,
                  "tiposDfeClassificacao": [
                    {
                      "tipo": 91,
                      "sigla": "NFSe",
                      "descricao": "Nota Fiscal de Serviços Eletrônica"
                    }
                  ],
                  "dataAtualizacao": "2025-12-15"
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/por-atores"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/por-atores"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/class-trib/{cClassTrib}
Classificação Tributária (cClassTrib) por código - CBS/IBS

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Classificação Tributária (cClassTrib) por código - CBS/IBS",
  "description": "Obtém uma classificação tributária específica por seu código (cClassTrib) para CBS/IBS",
  "operationId": "consultarClassificacaoTributariaCbsIbsPorCodigo",
  "parameters": [
    {
      "name": "cClassTrib",
      "in": "path",
      "description": "Código da Classificação Tributária (cClassTrib)",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ClassificacaoTributariaDadosAbertosOutput"
          },
          "examples": {
            "Classificação CBS/IBS por código Example": {
              "description": "Classificação CBS/IBS por código Example",
              "value": {
                "codigo": "000001",
                "descricao": "Situações tributadas integralmente pelo IBS e CBS.",
                "tipoAliquota": "Padrão",
                "nomenclatura": "NBS ou NCM",
                "descricaoTratamentoTributario": "Tributação integral",
                "incompativelComSuspensao": false,
                "exigeGrupoDesoneracao": false,
                "possuiPercentualReducao": true,
                "indicaApropriacaoCreditoAdquirenteCbs": true,
                "indicaApropriacaoCreditoAdquirenteIbs": true,
                "indicaCreditoPresumidoFornecedor": false,
                "indicaCreditoPresumidoAdquirente": false,
                "creditoOperacaoAntecedente": "Manutenção",
                "percentualReducaoCbs": 0,
                "percentualReducaoIbsUf": 0,
                "percentualReducaoIbsMun": 0,
                "tipoReceitaBrutaSimplesNacional": 1,
                "tiposDfeClassificacao": [
                  {
                    "tipo": 55,
                    "sigla": "NFe",
                    "descricao": "Nota Fiscal Eletrônica"
                  },
                  {
                    "tipo": 65,
                    "sigla": "NFCe",
                    "descricao": "Nota Fiscal de Consumidor Eletrônica"
                  }
                ],
                "dataAtualizacao": "2025-12-15"
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "404": {
      "description": "Classificação não encontrada",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/ator/grupos
Atores agrupados

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Atores agrupados",
  "description": "Obtém a lista de atores vigentes agrupados, com filtro opcional por papel.",
  "operationId": "consultarAtoresAgrupados",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2027-01-01"
    },
    {
      "name": "papel",
      "in": "query",
      "description": "Papel do ator (opcional)",
      "required": false,
      "schema": {
        "type": "string",
        "enum": [
          "FORNECEDOR",
          "ADQUIRENTE"
        ]
      },
      "example": "FORNECEDOR"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "Cache-Control": {
          "description": "public, max-age=3600",
          "style": "simple"
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/GrupoAtorDadosAbertosOutput"
          },
          "examples": {
            "Atores Agrupados Example": {
              "description": "Atores Agrupados Example",
              "value": [
                {
                  "id": 1,
                  "descricao": "Regime regular / contribuinte padrão (arts. 21 ss.)",
                  "ordem": 1,
                  "atores": [
                    {
                      "id": 22,
                      "descricao": "Contribuinte sujeito ao regime regular do IBS e da CBS",
                      "ordem": 1
                    }
                  ]
                },
                {
                  "id": 7,
                  "descricao": "Serviços financeiros, seguros, FGTS e consórcios (arts. 181-233)",
                  "ordem": 7,
                  "atores": [
                    {
                      "id": 4,
                      "descricao": "Agente financeiro do FGTS (exceto CEF)",
                      "ordem": 1
                    },
                    {
                      "id": 5,
                      "descricao": "Estabelecimento bancário (exceto CEF)",
                      "ordem": 2
                    }
                  ]
                }
              ]
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/ator/grupos"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/ator/grupos"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/aliquota-uniao
Alíquota Padrão ou de Referência

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Alíquota Padrão ou de Referência",
  "description": "Obtém a alíquota padrão ou de referência para CBS",
  "operationId": "consultarAliquotaUniao",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis: 1 (Classificações Tributárias para o Imposto Seletivo ainda não foram estabelecidas em lei).",
          "style": "simple",
          "schema": {
            "type": "integer",
            "example": 1
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/AliquotaDadosAbertosOutput"
          },
          "examples": {
            "Alíquota União Example": {
              "description": "Alíquota União Example",
              "value": {
                "aliquotaReferencia": 0.9,
                "aliquotaPropria": 0.9
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/aliquota-uniao"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/aliquota-uniao"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/aliquota-uf
Alíquota Padrão ou de Referência para IBS Estadual

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Alíquota Padrão ou de Referência para IBS Estadual",
  "description": "Obtém a alíquota padrão ou de referência para IBS Estadual",
  "operationId": "consultarAliquotaUf",
  "parameters": [
    {
      "name": "codigoUf",
      "in": "query",
      "description": "Código da UF",
      "required": true,
      "schema": {
        "type": "integer",
        "format": "int64"
      },
      "example": 43
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis: 1 (alíquotas da CBS ainda não definidas em lei).",
          "style": "simple",
          "schema": {
            "type": "integer",
            "example": 1
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/AliquotaDadosAbertosOutput"
          },
          "examples": {
            "Alíquota UF Example": {
              "description": "Alíquota UF Example",
              "value": {
                "aliquotaReferencia": 0.9,
                "aliquotaPropria": 0.9
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/aliquota-uf"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/aliquota-uf"
              }
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/dados-abertos/aliquota-municipio
Alíquota Padrão ou de Referência para IBS Municipal

```json
{
  "tags": [
    "Dados Abertos - VERSÃO BETA"
  ],
  "summary": "Alíquota Padrão ou de Referência para IBS Municipal",
  "description": "Obtém a alíquota padrão ou de referência para IBS Municipal",
  "operationId": "consultarAliquotaMunicipio",
  "parameters": [
    {
      "name": "codigoMunicipio",
      "in": "query",
      "description": "Código do Município (Tabela IBGE)",
      "required": true,
      "schema": {
        "type": "integer",
        "format": "int64"
      },
      "example": 4314902
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data no padrão ISO 8601 (yyyy-MM-dd)",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    }
  ],
  "responses": {
    "200": {
      "description": "Consulta realizada com sucesso",
      "headers": {
        "x-warning-dados-simulados": {
          "description": "Indica que os dados são simulados. Valores possíveis: 1 (alíquotas da CBS e do IBS ainda não definidas em lei).",
          "style": "simple",
          "schema": {
            "type": "integer",
            "example": 1
          }
        }
      },
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/AliquotaDadosAbertosOutput"
          },
          "examples": {
            "Alíquota Município Example": {
              "description": "Alíquota Município Example",
              "value": {
                "aliquotaReferencia": 0.9,
                "aliquotaPropria": 0.9
              }
            }
          }
        }
      }
    },
    "400": {
      "description": "Requisição com problema",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Bad Request Example": {
              "description": "Bad Request Example",
              "value": {
                "type": "about:blank",
                "title": "Bad Request",
                "status": 400,
                "detail": "Required parameter 'data' is not present.",
                "instance": "/api/calculadora/dados-abertos/aliquota-municipio"
              }
            }
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          },
          "examples": {
            "Internal Server Error Example": {
              "description": "Internal Server Error Example",
              "value": {
                "type": "http://url-ambiente/errors/erro-interno",
                "title": "Erro interno na API",
                "status": 500,
                "detail": "Falha ao processar a requisição.",
                "instance": "/api/calculadora/dados-abertos/aliquota-municipio"
              }
            }
          }
        }
      }
    }
  }
}
```

## simples

### POST /calculadora/observabilidade/simples-nacional
OBSOLETO — Cálculo do Simples Nacional com alíquotas por item (NT 2026.005)

```json
{
  "tags": [
    "Observabilidade - Calculadora do Simples Nacional"
  ],
  "summary": "OBSOLETO — Cálculo do Simples Nacional com alíquotas por item (NT 2026.005)",
  "description": "OBSOLETO: use POST calculadora/observabilidade/simples-nacional/nao-assistido (linha de alíquotas do contribuinte no corpo), que atende todos os documentos fiscais (NF-e, NFC-e, CT-e, BP-e, NFCom e NFS-e) com o mesmo contrato e escolhe o par de alíquotas com ou sem redistribuição do ISS. Este endpoint mantém o contrato e os resultados de sempre. Implementa a NT 2026.005 v1.00 (Reforma Tributária do Consumo — Simples Nacional; LC 123/2006, LC 214/2025, LC 227/2026). Recebe os dados da operação (data, tpDoc, CRT, tpRegimeIBSCBS e tpEnteGov — este último a nível de operação, espelhando a tag gCompraGov/tpEnteGov da identificação da nota, grupo B/ide do leiaute do DF-e) e os itens (cClassTrib, cAtivSN, base de cálculo, vIS, alíquotas efetivas pIBSSN/pCBSSN), resolve internamente o tpRBSN do cClassTrib (restrito ao grupo da CBS da tabela de classificação) e espelha, por item, o leiaute do Evento de Tributação do Simples Nacional (tpEvento 412140) — incluindo o código tpRBSN e sua descrição (tpRBSNDescricao) —, acumulando erros individuais por item. O comportamento do cálculo é parametrizado em banco de dados, sempre pela vigência da data do fato gerador: os tipos de documento suportados, o efeito de cada tipo de receita bruta, a matriz de regime de apuração e o fator de transição de compra governamental. O cAtivSN é validado contra o catálogo de atividades, com restrição de documento POR ATIVIDADE: atividade sem vínculo na associativa de tipos de DFE é admissível em qualquer tpDoc suportado pelo cálculo; atividade com vínculos, somente nos tpDoc vinculados — cAtivSN inadmissível leva ao estado NAO_CALCULADO, sem erro. Antes de qualquer outra validação do item, verifica-se (primeira consulta de banco) se o cClassTrib está vinculado, na data, a tratamento tributário ainda não implementado na Calculadora (indicador de ajuste): nesse caso o item sai com o estado NAO_IMPLEMENTADO e o erro VSN-027, sem cálculo e fora dos totais. Compras governamentais (tpEnteGov informado na operação) aplicam a todos os itens o deslocamento de alíquotas CBS-IBS dos arts. 372 e 473 da LC 214/2025 (o redutor dos arts. 370/472 não integra o evento). Precisão: as alíquotas são usadas com todas as casas informadas (até 34), inclusive após a transformação de compra governamental; cada valor de item é arredondado uma única vez a 2 casas (HALF_EVEN, ABNT NBR 5891) e os totais são a soma desses valores; pIBSSN/pCBSSN saem com 2 a 4 casas (tipo 3v2-4). Valores monetários de entrada no formato 13v2 (até 2 casas), sem notação científica.",
  "operationId": "calcularTributosSimplesNacional",
  "requestBody": {
    "description": "Dados de uma operação do Simples Nacional",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/OperacaoSimplesInput"
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Processamento realizado (itens podem ter erros individuais)",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ObservabilidadeSimplesDomain"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação global (data, itens, dados obrigatórios da operação, tpEnteGov inválido, parametrização de compra governamental indisponível) ou operação fora do escopo do cálculo (tpDoc não suportado, MEI, regime regular, regime normal puro, incoerências CRT × tpRegimeIBSCBS)",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  },
  "deprecated": true
}
```

### POST /calculadora/observabilidade/simples-nacional/nao-assistido
Cálculo NÃO ASSISTIDO do Simples Nacional para todos os documentos fiscais

```json
{
  "tags": [
    "Observabilidade - Calculadora do Simples Nacional"
  ],
  "summary": "Cálculo NÃO ASSISTIDO do Simples Nacional para todos os documentos fiscais",
  "description": "Calcula o IBS e a CBS no Simples Nacional para os documentos com CRT (55 NF-e, 65 NFC-e, 57 CT-e, 67 CT-e OS, 63 BP-e, 93 BP-e TM e 62 NFCom) e para a NFS-e (91), com o mesmo contrato. O regime chega no vocabulário do documento — CRT e tpRegimeIBSCBS, ou opSimpNac, regApIBSCBSSN e regApTribSN — e é convertido no código neutro devolvido em oper.regimeApuracao (SN_PLENO, SN_SUBLIMITE, PENDENTE, PENDENTE_SUBLIMITE ou SOMENTE_RECEITA; este último, do optante pelo regime regular do IBS e da CBS, devolve só a receita bruta). A linha de alíquotas efetivas do contribuinte no período vem em aliquotasEfetivas (pontos percentuais, texto, precisão integral; obrigatória, exceto no SOMENTE_RECEITA): fatorR, impedimentoSublimite e um par CBS/IBS por anexo, mais o par sem redistribuição do ISS nos anexos III a V. Para cada item, a Calculadora escolhe o anexo (cAtivSN e fator r) e o par com ou sem redistribuição do ISS — o par sem quando o ISS não entra no cálculo do Simples: ISS fora do Simples (impedimento, CRT 2, regApIBSCBSSN 2, regApTribSN 2 ou 3), atividade sem ISS, imunidade, exportação ou não incidência (tribISSQN 2, 3 ou 4), isenção municipal (tpBM 1) e ISS retido (tpRetISSQN 2 ou 3) — e devolve a decisão em resolucaoAliquotas (tipoAliquota, regraAliquota, alíquotas integrais, motivo e avisos). Na NFS-e: exatamente 1 item, sem Imposto Seletivo, alíquota com 2 casas no cálculo (arredondada depois da compra governamental) e só o tpRBSN 1 gera valor. Erros por item no padrão RFC 7807, como no endpoint clássico.",
  "operationId": "calcularTributosSimplesNacionalNaoAssistido",
  "requestBody": {
    "description": "Dados de uma operação do Simples Nacional, com a linha de alíquotas do contribuinte",
    "content": {
      "application/json": {
        "schema": {
          "$ref": "#/components/schemas/OperacaoSimplesNaoAssistidaInput"
        },
        "examples": {
          "NFS-e — construção civil com isenção municipal": {
            "summary": "Regra 7 (tpBM 1): par sem redistribuição; alíquota de 2 casas",
            "description": "NFS-e — construção civil com isenção municipal",
            "value": {
              "id": "op-1",
              "versao": "3.0.0",
              "data": "2027-03-15",
              "tpDoc": "91",
              "opSimpNac": "3",
              "regApIBSCBSSN": "1",
              "regApTribSN": "1",
              "aliquotasEfetivas": {
                "fatorR": false,
                "impedimentoSublimite": false,
                "anexoIII": {
                  "pCBSSN": "2.3874",
                  "pIBSSN": "0.0263",
                  "semRedistribuicaoISS": {
                    "pCBSSN": "2.3591",
                    "pIBSSN": "0.0260"
                  }
                }
              },
              "itens": [
                {
                  "numero": 1,
                  "cAtivSN": "12",
                  "cClassTrib": "000001",
                  "nbs": "114051000",
                  "baseCalculo": "10000.00",
                  "tribISSQN": "1",
                  "tpRetISSQN": "1",
                  "tpBM": "1"
                }
              ]
            }
          },
          "NF-e — CRT 1": {
            "summary": "Anexo I, par único",
            "description": "NF-e — CRT 1",
            "value": {
              "id": "op-2",
              "versao": "3.0.0",
              "data": "2027-03-15",
              "tpDoc": "55",
              "CRT": "1",
              "aliquotasEfetivas": {
                "fatorR": true,
                "impedimentoSublimite": false,
                "anexoI": {
                  "pCBSSN": "1.1612",
                  "pIBSSN": "0.0129"
                }
              },
              "itens": [
                {
                  "numero": 1,
                  "cAtivSN": "01",
                  "cClassTrib": "000001",
                  "baseCalculo": "1000.00",
                  "valorImpostoSeletivo": "0.00"
                }
              ]
            }
          }
        }
      }
    },
    "required": true
  },
  "responses": {
    "200": {
      "description": "Processamento realizado (itens podem ter erros individuais)",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ObservabilidadeSimplesDomain"
          }
        }
      }
    },
    "400": {
      "description": "Estrutura e/ou dados informados em formato não reconhecido",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "422": {
      "description": "Erro de validação global: dados obrigatórios da operação, tpDoc não habilitado, campos de regime inválidos, incoerentes ou do outro vocabulário (VSN-016 a 018, VSN-030 a 033), operação fora do escopo (VSN-019), número de itens (VSN-034), aliquotasEfetivas ausente (VSN-039) ou fora do formato (VSN-005/007), compra governamental (VSN-024/025)",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    },
    "500": {
      "description": "Erro interno na API",
      "content": {
        "application/problem+json": {
          "schema": {
            "$ref": "#/components/schemas/ProblemDetail"
          }
        }
      }
    }
  }
}
```

### GET /versao
Consultar as informações de versão da aplicação

```json
{
  "tags": [
    "Versão da aplicação"
  ],
  "summary": "Consultar as informações de versão da aplicação",
  "description": "Informa a versão da aplicação, a versão, descrição e data da base de dados em uso e o ambiente em que a aplicação está publicada.",
  "operationId": "getVersao",
  "responses": {
    "200": {
      "description": "Informações de versão da instalação",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/VersaoDomain"
          }
        }
      }
    }
  }
}
```

### GET /versao/status
Consultar o status de versão da aplicação offline

```json
{
  "tags": [
    "Versão da aplicação offline"
  ],
  "summary": "Consultar o status de versão da aplicação offline",
  "description": "Compara as versões locais da aplicação e do banco de dados com as versões remotas publicadas no endpoint /versao da instalação online e informa, campo a campo, se a instalação local está atualizada. Quando a consulta remota está indisponível, os campos remotos retornam nulos e os indicadores resultam falsos.",
  "operationId": "getVersaoStatus",
  "responses": {
    "200": {
      "description": "Comparativo de versões calculado",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/VersaoOfflineDomain"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/simples-nacional/atividades
Listar atividades do Simples Nacional

```json
{
  "tags": [
    "Atividades do Simples Nacional"
  ],
  "summary": "Listar atividades do Simples Nacional",
  "description": "Retorna TODAS as atividades do Simples Nacional vigentes na data de referência informada, cada uma com seu(s) anexo(s) e com o código oficial de Atividade do Simples Nacional (cAtivSN, NT 2026.005) como campo codigo. Três filtros-por-flag opcionais — nenhum deles remove atividades da listagem; as incompatíveis vêm marcadas, com motivos distinguíveis e combináveis: 'anexos' informa os anexos configurados pelo usuário e deriva 'disponivel'/'anexosFaltantes'/'modoFatorR'; 'tpDoc' informa o tipo do documento fiscal e devolve 'admissivelNoDocumento' (whitelist da associativa atividade × documento: admissível somente nos documentos com vínculo vigente — 'tpDocsAdmissiveis' é sempre devolvido, lista vazia = nenhum documento publicado para a atividade); 'cClassTrib' informa a classificação tributária escolhida e devolve 'compativelComClassTrib' (espelho da regra UB14-90 da NT 2026.005: classificações que declaram receita tornam indisponíveis as atividades de operações não tributáveis — prevenção na origem do erro VSN-023 do cálculo). Com qualquer filtro informado, 'disponivel' agrega os eixos correspondentes. Não inclui alíquotas: a relação anexo → alíquota é configurada externamente (via serviço de terceiros, por exemplo).",
  "operationId": "listarAtividades",
  "parameters": [
    {
      "name": "data",
      "in": "query",
      "description": "Data de referência da consulta (YYYY-MM-DD); os lookups de vigência usam esta data, nunca a data corrente do servidor",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    },
    {
      "name": "anexos",
      "in": "query",
      "description": "Anexos configurados pelo usuário, em numerais romanos maiúsculos (I..V). Aceita CSV (anexos=I,II) ou parâmetro repetido (anexos=I&anexos=II). Ausente = sem filtro (todos configurados); presente porém vazio (anexos=) = nenhum configurado.",
      "required": false,
      "schema": {
        "type": "array",
        "items": {
          "type": "string"
        }
      },
      "example": "I,II"
    },
    {
      "name": "tpDoc",
      "in": "query",
      "description": "Tipo do documento fiscal (valor da coluna TPDF_TIPO da TIPO_DFE: 55, 65, 91, ...). Opcional; ausente = admissibilidade não avaliada. Valor mal-formado ou sem linha correspondente na TIPO_DFE = 400. Não é exigido que o documento esteja habilitado para o cálculo (whitelist TIPO_DFE_CALCULO_SIMPLES_NACIONAL): essa rejeição (VSN-015) é papel do endpoint de cálculo.",
      "required": false,
      "schema": {
        "type": "string"
      },
      "example": 55
    },
    {
      "name": "cClassTrib",
      "in": "query",
      "description": "Código de classificação tributária (cClassTrib, 6 dígitos) escolhido pelo consumidor. Opcional; ausente = compatibilidade não avaliada. O tpRBSN do código é resolvido como no cálculo: restrito ao grupo da CBS (tributo 2) e pela vigência da data. Código inexistente ou fora de vigência = 400 (o filtro nunca é ignorado silenciosamente).",
      "required": false,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    }
  ],
  "responses": {
    "200": {
      "description": "Lista de atividades vigentes na data",
      "content": {
        "application/json": {
          "schema": {
            "type": "array",
            "items": {
              "$ref": "#/components/schemas/AtividadeSimplesDomain"
            }
          }
        }
      }
    },
    "400": {
      "description": "Data de referência ausente ou inválida, anexo fora do domínio I..V, tpDoc mal-formado/inexistente na TIPO_DFE, ou cClassTrib inexistente/fora de vigência na data (no grupo da CBS)",
      "content": {
        "application/json": {
          "schema": {
            "type": "array",
            "items": {
              "$ref": "#/components/schemas/AtividadeSimplesDomain"
            }
          }
        }
      }
    }
  }
}
```

### GET /calculadora/simples-nacional/atividades/{codigo}
Consultar atividade do Simples Nacional por código

```json
{
  "tags": [
    "Atividades do Simples Nacional"
  ],
  "summary": "Consultar atividade do Simples Nacional por código",
  "description": "Retorna uma atividade vigente na data de referência informada, pelo seu código oficial cAtivSN (ex.: 09, 90), ou 404 se não existir/não estar vigente. Os campos derivados de anexos vêm preenchidos como \"sem filtro\" (disponivel=true, anexosFaltantes=[]). Os parâmetros opcionais 'tpDoc' e 'cClassTrib' recebem o mesmo tratamento da listagem: 'tpDocsAdmissiveis' é sempre devolvido e, com os filtros informados, 'admissivelNoDocumento' e 'compativelComClassTrib' aparecem e compõem o 'disponivel'.",
  "operationId": "buscarAtividade",
  "parameters": [
    {
      "name": "codigo",
      "in": "path",
      "description": "Código oficial cAtivSN da atividade (ex.: 09)",
      "required": true,
      "schema": {
        "type": "string"
      },
      "example": "09"
    },
    {
      "name": "data",
      "in": "query",
      "description": "Data de referência da consulta (YYYY-MM-DD); os lookups de vigência usam esta data, nunca a data corrente do servidor",
      "required": true,
      "schema": {
        "type": "string",
        "format": "date"
      },
      "example": "2026-01-01"
    },
    {
      "name": "tpDoc",
      "in": "query",
      "description": "Tipo do documento fiscal (valor da coluna TPDF_TIPO da TIPO_DFE: 55, 65, 91, ...). Opcional; mal-formado ou inexistente = 400.",
      "required": false,
      "schema": {
        "type": "string"
      },
      "example": 55
    },
    {
      "name": "cClassTrib",
      "in": "query",
      "description": "Código de classificação tributária (cClassTrib, 6 dígitos). Opcional; inexistente ou fora de vigência na data (no grupo da CBS) = 400.",
      "required": false,
      "schema": {
        "type": "string"
      },
      "example": "000001"
    }
  ],
  "responses": {
    "200": {
      "description": "Atividade encontrada",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/AtividadeSimplesDomain"
          }
        }
      }
    },
    "400": {
      "description": "Data de referência ausente ou inválida, tpDoc mal-formado/inexistente na TIPO_DFE, ou cClassTrib inexistente/fora de vigência na data (no grupo da CBS)",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/AtividadeSimplesDomain"
          }
        }
      }
    },
    "404": {
      "description": "Atividade não encontrada",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/AtividadeSimplesDomain"
          }
        }
      }
    }
  }
}
```

### GET /calculadora/observabilidade/simples-nacional/erros
Consultar descrição de erro do Simples Nacional

```json
{
  "tags": [
    "Observabilidade - Calculadora do Simples Nacional"
  ],
  "summary": "Consultar descrição de erro do Simples Nacional",
  "description": "Retorna título e descrição em PT-BR para o código de erro VSN- informado.",
  "operationId": "buscarErro",
  "parameters": [
    {
      "name": "codigo",
      "in": "query",
      "description": "Código do erro (ex: VSN-001)",
      "required": true,
      "schema": {
        "type": "string"
      }
    }
  ],
  "responses": {
    "200": {
      "description": "Descrição do erro encontrada",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ErroDescricaoSimples"
          }
        }
      }
    },
    "404": {
      "description": "Código de erro não encontrado",
      "content": {
        "application/json": {
          "schema": {
            "$ref": "#/components/schemas/ErroDescricaoSimples"
          }
        }
      }
    }
  }
}
```
