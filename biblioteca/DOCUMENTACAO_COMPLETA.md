# 📚 DOCUMENTAÇÃO TÉCNICA COMPLETA
## Sistema de Gerenciamento de Biblioteca

**Versão:** 1.0.0  
**Data:** Novembro 2025  
**Módulo:** 5 - Banco de Dados II  
**Linguagem:** PHP 7.4+ | MySQL 5.7+

---

## 📑 Índice

1. [Visão Geral do Sistema](#visão-geral-do-sistema)
2. [Arquitetura](#arquitetura)
3. [Estrutura de Arquivos](#estrutura-de-arquivos)
4. [Banco de Dados](#banco-de-dados)
5. [Funcionalidades Detalhadas](#funcionalidades-detalhadas)
6. [Padrões e Boas Práticas](#padrões-e-boas-práticas)
7. [Fluxos de Dados](#fluxos-de-dados)
8. [Segurança](#segurança)
9. [API de Funções](#api-de-funções)
10. [Guia de Customização](#guia-de-customização)
11. [Troubleshooting](#troubleshooting)
12. [Glossário](#glossário)

---

## 🎯 Visão Geral do Sistema

### Propósito

Sistema completo de gerenciamento de biblioteca desenvolvido para fins educacionais, demonstrando conceitos avançados de banco de dados, PHP orientado a objetos, segurança e boas práticas de desenvolvimento.

### Objetivos de Aprendizado

- **PDO (PHP Data Objects)** - Interface moderna de acesso a banco de dados
- **Prepared Statements** - Prevenção de SQL Injection
- **Transações** - Garantia de integridade de dados
- **Padrão Singleton** - Gerenciamento de conexão única
- **MVC Simplificado** - Separação de responsabilidades
- **Validações** - Server-side e client-side
- **UX/UI** - Interface amigável e feedback ao usuário

### Características Principais

✅ Gerenciamento completo de livros, autores e clientes  
✅ Sistema de empréstimos com regras de negócio  
✅ Cálculo automático de multas por atraso  
✅ Relatórios gerenciais detalhados  
✅ Sistema de mensagens de feedback  
✅ Validações em múltiplas camadas  
✅ Interface responsiva e moderna  
✅ Código comentado para fins didáticos  

---

## 🏗️ Arquitetura

### Modelo de Arquitetura

O sistema utiliza uma arquitetura **MVC Simplificada**:

```
┌─────────────────────────────────────┐
│         CAMADA VIEW (UI)            │
│  HTML + CSS inline + JavaScript     │
│  (header.php, footer.php)           │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│      CAMADA CONTROLLER (PHP)        │
│  Páginas PHP (index.php, etc)       │
│  - Recebem requisições              │
│  - Validam dados                    │
│  - Chamam funções                   │
│  - Retornam respostas               │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│       CAMADA MODEL (Database)       │
│  - Database.php (Singleton)         │
│  - PDO prepared statements          │
│  - Transações                       │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│         BANCO DE DADOS              │
│  MySQL com 4 tabelas principais     │
│  (autores, livros, clientes,        │
│   emprestimos)                      │
└─────────────────────────────────────┘
```

### Padrões de Design Utilizados

1. **Singleton Pattern** - Classe Database
2. **Factory Pattern** - Criação de conexões
3. **Strategy Pattern** - Validações diferentes por contexto
4. **Template Method** - Header e Footer reutilizáveis

---

## 📁 Estrutura de Arquivos

```
biblioteca/
│
├── 📁 config/                      # Configurações do sistema
│   ├── config.php                 # Constantes e configurações gerais
│   ├── database.php               # Classe Database (Singleton PDO)
│   ├── database_mysqli.php        # [LEGADO] Conexão MySQLi
│   └── database_pdo.php           # [LEGADO] PDO alternativo
│
├── 📁 includes/                    # Componentes reutilizáveis
│   ├── header.php                 # Cabeçalho HTML + Menu + CSS
│   ├── footer.php                 # Rodapé HTML + JavaScript
│   └── funcoes.php                # Biblioteca de funções auxiliares
│
├── 📁 assets/                      # [OPCIONAL] Recursos estáticos
│   ├── css/                       # Folhas de estilo externas
│   ├── js/                        # Scripts JavaScript
│   └── images/                    # Imagens do sistema
│
├── 📄 index.php                    # Dashboard principal
│
├── 📄 CLIENTES                     # Módulo de Clientes
│   ├── clientes.php               # Listagem com filtros
│   ├── cliente_novo.php           # Formulário de cadastro
│   ├── cliente_salvar.php         # Processa cadastro
│   ├── cliente_editar.php         # Formulário de edição
│   ├── cliente_atualizar.php      # Processa edição
│   └── cliente_excluir.php        # Exclui cliente
│
├── 📄 LIVROS                       # Módulo de Livros
│   ├── livros.php                 # Catálogo com filtros
│   ├── livro_novo.php             # Formulário de cadastro
│   ├── livro_salvar.php           # Processa cadastro
│   ├── livro_editar.php           # [CRIAR] Formulário de edição
│   ├── livro_atualizar.php        # [CRIAR] Processa edição
│   └── livro_excluir.php          # [CRIAR] Exclui livro
│
├── 📄 AUTORES                      # Módulo de Autores
│   ├── autores.php                # Listagem de autores
│   ├── autor_novo.php             # Formulário de cadastro
│   ├── autor_salvar.php           # Processa cadastro
│   ├── autor_editar.php           # [CRIAR] Formulário de edição
│   ├── autor_atualizar.php        # [CRIAR] Processa edição
│   └── autor_excluir.php          # [CRIAR] Exclui autor
│
├── 📄 EMPRÉSTIMOS                  # Módulo de Empréstimos
│   ├── emprestimos.php            # Listagem com filtros
│   ├── emprestimo_novo.php        # Formulário de novo empréstimo
│   ├── emprestimo_registrar.php   # Processa empréstimo
│   ├── emprestimo_devolver.php    # Processa devolução
│   └── emprestimo_renovar.php     # Renova prazo
│
├── 📄 relatorios.php               # Relatórios gerenciais
│
├── 📄 database.sql                 # Script de criação do BD
│
└── 📄 DOCUMENTAÇÃO
    ├── README.md                  # Guia básico de uso
    ├── INSTALACAO.txt             # Guia de instalação passo a passo
    └── DOCUMENTACAO_COMPLETA.md   # Este arquivo
```

---

## 🗄️ Banco de Dados

### Diagrama Entidade-Relacionamento (ER)

```
┌─────────────┐         ┌─────────────┐         ┌─────────────┐
│   AUTORES   │         │   LIVROS    │         │ EMPRESTIMOS │
├─────────────┤         ├─────────────┤         ├─────────────┤
│ id (PK)     │◄────┐   │ id (PK)     │◄────┐   │ id (PK)     │
│ nome        │     │   │ titulo      │     │   │ cliente_id  │
│ nacionalid. │     └───│ autor_id(FK)│     └───│ livro_id(FK)│
│ data_nasc   │         │ isbn        │         │ data_emp    │
│ biografia   │         │ ano_public  │         │ data_dev_pr │
│ created_at  │         │ editora     │         │ data_dev_re │
│ updated_at  │         │ num_paginas │         │ status      │
└─────────────┘         │ qtd_total   │         │ multa       │
                        │ qtd_disp    │         │ observacoes │
                        │ categoria   │         │ created_at  │
                        │ localizacao │         │ updated_at  │
                        │ created_at  │         └─────────────┘
                        │ updated_at  │                │
                        └─────────────┘                │
                                                       │
                        ┌─────────────┐                │
                        │  CLIENTES   │◄───────────────┘
                        ├─────────────┤
                        │ id (PK)     │
                        │ nome        │
                        │ email       │
                        │ telefone    │
                        │ cpf         │
                        │ data_nasc   │
                        │ endereco    │
                        │ cidade      │
                        │ estado      │
                        │ cep         │
                        │ status      │
                        │ observacoes │
                        │ created_at  │
                        │ updated_at  │
                        └─────────────┘
```

### Relacionamentos

| Tabela | Relacionamento | Tabela | Tipo | Cardinalidade |
|--------|---------------|---------|------|---------------|
| autores | possui | livros | 1:N | Um autor pode ter vários livros |
| livros | possui | emprestimos | 1:N | Um livro pode ter vários empréstimos |
| clientes | realiza | emprestimos | 1:N | Um cliente pode ter vários empréstimos |

### Índices Criados

```sql
-- Tabela livros
INDEX idx_titulo (titulo)
INDEX idx_autor (autor_id)
INDEX idx_isbn (isbn)

-- Tabela clientes
INDEX idx_email (email)
INDEX idx_nome (nome)
INDEX idx_status (status)

-- Tabela emprestimos
INDEX idx_cliente (cliente_id)
INDEX idx_livro (livro_id)
INDEX idx_status (status)
INDEX idx_data_emprestimo (data_emprestimo)
INDEX idx_data_devolucao (data_devolucao_prevista)
```

### Views Criadas

#### vw_emprestimos_completos
```sql
CREATE VIEW vw_emprestimos_completos AS
SELECT 
    e.id,
    e.data_emprestimo,
    e.data_devolucao_prevista,
    e.data_devolucao_real,
    e.status,
    e.multa,
    c.nome AS cliente_nome,
    l.titulo AS livro_titulo,
    a.nome AS autor_nome,
    DATEDIFF(CURDATE(), e.data_devolucao_prevista) AS dias_atraso
FROM emprestimos e
INNER JOIN clientes c ON e.cliente_id = c.id
INNER JOIN livros l ON e.livro_id = l.id
INNER JOIN autores a ON l.autor_id = a.id;
```

#### vw_estatisticas_biblioteca
```sql
CREATE VIEW vw_estatisticas_biblioteca AS
SELECT 
    (SELECT COUNT(*) FROM livros) AS total_livros,
    (SELECT SUM(quantidade_total) FROM livros) AS total_exemplares,
    (SELECT SUM(quantidade_disponivel) FROM livros) AS exemplares_disponiveis,
    (SELECT COUNT(*) FROM clientes WHERE status = 'Ativo') AS clientes_ativos,
    (SELECT COUNT(*) FROM emprestimos WHERE status = 'Ativo') AS emprestimos_ativos,
    (SELECT COUNT(*) FROM emprestimos WHERE status = 'Ativo' AND data_devolucao_prevista < CURDATE()) AS emprestimos_atrasados;
```

---

## ⚙️ Funcionalidades Detalhadas

### 1. Gestão de Clientes

#### 1.1 Listar Clientes (clientes.php)

**Funcionalidades:**
- Listagem paginada (15 registros por página)
- Filtros por nome/email e status
- Contagem de empréstimos ativos/atrasados
- Indicação visual de clientes bloqueados

**Query Principal:**
```sql
SELECT 
    c.*,
    (SELECT COUNT(*) FROM emprestimos WHERE cliente_id = c.id AND status = 'Ativo') AS emprestimos_ativos,
    (SELECT COUNT(*) FROM emprestimos WHERE cliente_id = c.id AND status = 'Ativo' AND data_devolucao_prevista < CURDATE()) AS emprestimos_atrasados,
    (SELECT COUNT(*) FROM emprestimos WHERE cliente_id = c.id) AS total_emprestimos
FROM clientes c
WHERE [filtros]
ORDER BY c.nome
LIMIT :limite OFFSET :offset
```

#### 1.2 Cadastrar Cliente (cliente_novo.php + cliente_salvar.php)

**Validações Server-side:**
- Nome mínimo 3 caracteres
- E-mail válido e único
- Telefone mínimo 10 dígitos
- CPF válido (algoritmo de validação)
- Data nascimento não pode ser futura

**Validações Client-side:**
- Máscaras de entrada (telefone, CPF, CEP)
- Validação em tempo real
- Confirmação antes de enviar

**Mensagem de Sucesso:**
```
✅ Cliente '{nome}' cadastrado com sucesso! ID: {id}
```

#### 1.3 Editar Cliente (cliente_editar.php + cliente_atualizar.php)

**Funcionalidades:**
- Pré-preenchimento de todos os campos
- Validação de duplicidade (email/CPF exceto próprio registro)
- Alteração de status (Ativo/Inativo/Bloqueado)
- Histórico de cadastro (created_at, updated_at)

**Mensagem de Sucesso:**
```
✅ Cliente '{nome}' atualizado com sucesso!
```

#### 1.4 Excluir Cliente (cliente_excluir.php)

**Regras de Negócio:**
- ❌ Não pode excluir se tem empréstimos ativos
- ⚠️ Se tem histórico, marca como Inativo ao invés de excluir
- ✅ Só exclui se não tem nenhum empréstimo

**Mensagens:**
```
// Sucesso
✅ Cliente '{nome}' excluído com sucesso!

// Com histórico
⚠️ O cliente '{nome}' possui histórico de empréstimos e foi marcado como Inativo ao invés de excluído.

// Com empréstimos ativos
❌ Não é possível excluir o cliente '{nome}' pois ele possui {n} empréstimo(s) ativo(s).
```

---

### 2. Gestão de Livros

#### 2.1 Listar Livros (livros.php)

**Funcionalidades:**
- Visualização em grid/cards
- Filtros por título, autor, categoria e disponibilidade
- Paginação automática
- Badge de status (disponível/indisponível)
- Link direto para emprestar

**Features Visuais:**
- Cards coloridos
- Ícones informativos
- Opacidade reduzida para indisponíveis
- Informações de localização física

#### 2.2 Cadastrar Livro (livro_novo.php + livro_salvar.php)

**Campos Obrigatórios:**
- Título
- Autor (select de autores cadastrados)
- Quantidade total
- Quantidade disponível

**Campos Opcionais:**
- ISBN (único no sistema)
- Ano de publicação (1000 até ano atual)
- Editora
- Número de páginas
- Categoria (16 opções pré-definidas)
- Localização física

**Validações Especiais:**
- Quantidade disponível ≤ Quantidade total
- ISBN único (se preenchido)
- Autor deve existir
- Ajuste automático de quantidade disponível

**Mensagem de Sucesso:**
```
✅ Livro cadastrado com sucesso!
Título: {titulo}
Autor: {autor}
ID: {id}
```

---

### 3. Gestão de Autores

#### 3.1 Listar Autores (autores.php)

**Funcionalidades:**
- Visualização em cards
- Contagem de livros por autor
- Exibição de biografia (resumida)
- Botão desabilitado para excluir se tem livros

**Informações Exibidas:**
- Nome
- Nacionalidade
- Data de nascimento
- Biografia (truncada em 150 caracteres)
- Total de livros cadastrados

#### 3.2 Cadastrar Autor (autor_novo.php + autor_salvar.php)

**Validações:**
- Nome mínimo 3 caracteres
- Verifica duplicidade (aviso, não bloqueia)
- Data nascimento não pode ser futura

**Mensagem de Sucesso:**
```
✅ Autor cadastrado com sucesso!
Nome: {nome}
ID: {id}
```

---

### 4. Gestão de Empréstimos

#### 4.1 Listar Empréstimos (emprestimos.php)

**Funcionalidades:**
- Filtros: Todos, Ativos, Atrasados, Devolvidos
- Busca por cliente ou livro
- Paginação
- Ordenação: Atrasados primeiro
- Cards de estatísticas rápidas

**Cores e Status:**
- 🔵 Ativo (no prazo) - azul
- 🔴 Atrasado - vermelho
- 🟢 Devolvido - verde

#### 4.2 Registrar Empréstimo (emprestimo_novo.php + emprestimo_registrar.php)

**Validações em Tempo Real:**

```php
// 1. Verificar disponibilidade do livro
if ($livro['quantidade_disponivel'] <= 0) {
    throw new Exception("Livro indisponível");
}

// 2. Verificar limite de empréstimos (padrão: 3)
if ($emprestimos_ativos >= LIMITE_EMPRESTIMOS_CLIENTE) {
    throw new Exception("Limite atingido");
}

// 3. Verificar empréstimos em atraso
if ($emprestimos_atrasados > 0) {
    throw new Exception("Cliente bloqueado");
}
```

**Transação SQL:**
```sql
BEGIN TRANSACTION;

-- Inserir empréstimo
INSERT INTO emprestimos (...) VALUES (...);

-- Atualizar estoque
UPDATE livros SET quantidade_disponivel = quantidade_disponivel - 1 WHERE id = :livro_id;

COMMIT;
```

**Mensagem de Sucesso:**
```
✅ Empréstimo #123 registrado com sucesso!
Cliente: João Silva
Livro: Dom Casmurro
Devolução prevista: 18/11/2025
Prazo: 7 dias
```

#### 4.3 Devolver Livro (emprestimo_devolver.php)

**Processo:**

1. **Buscar empréstimo ativo**
2. **Calcular dias de atraso**
```php
$dias_atraso = calcularDiasAtraso($data_prevista);
```

3. **Calcular multa**
```php
$multa = $dias_atraso * VALOR_MULTA_DIA; // R$ 2,50/dia
```

4. **Atualizar empréstimo e estoque (transação)**
```sql
BEGIN TRANSACTION;

UPDATE emprestimos SET 
    status = 'Devolvido',
    data_devolucao_real = CURDATE(),
    multa = :multa
WHERE id = :id;

UPDATE livros SET 
    quantidade_disponivel = quantidade_disponivel + 1 
WHERE id = :livro_id;

COMMIT;
```

**Mensagens:**
```
// Sem atraso
✅ Devolução registrada com sucesso!
✓ Devolução no prazo! Sem multa.

// Com atraso
⚠️ Devolução registrada com sucesso!
⚠️ Atraso: 3 dia(s)
💰 Multa: R$ 7,50
```

#### 4.4 Renovar Empréstimo (emprestimo_renovar.php)

**Regras:**
- ❌ Não pode renovar se estiver atrasado
- ✅ Adiciona mais dias ao prazo (padrão: +7 dias)

**Mensagem de Sucesso:**
```
🔄 Empréstimo renovado com sucesso!
Data de Devolução Anterior: 10/11/2025
Nova Data de Devolução: 17/11/2025
Prazo adicional: +7 dias
```

---

### 5. Relatórios (relatorios.php)

#### 5.1 Filtros de Período

- Hoje
- Última Semana
- Mês Atual
- Mês Passado
- Ano Atual
- Todo o Período
- **Personalizado** (data início e fim)

#### 5.2 Relatórios Disponíveis

**1. Estatísticas Gerais**
- Total de livros
- Exemplares disponíveis
- Clientes ativos
- Empréstimos ativos

**2. Estatísticas do Período**
- Empréstimos realizados
- Devoluções
- Empréstimos atrasados
- Total em multas

**3. Top 10 Livros Mais Emprestados**
- Com medalhas (🥇🥈🥉)
- Total de empréstimos no período
- Empréstimos atualmente ativos

**4. Top 10 Clientes Mais Ativos**
- Total de empréstimos
- Empréstimos ativos
- Total pago em multas

**5. Empréstimos por Categoria**
- Cards com total por categoria
- Empréstimos ativos por categoria

**6. Situação Financeira (Multas)**
- Agrupado por mês
- Total de devoluções
- Devoluções com multa
- Total arrecadado
- **Total geral** no rodapé

#### 5.3 Funcionalidades Extras

- 🖨️ **Botão de Impressão** (oculta menu e botões)
- 📊 **Gráficos visuais** com cores
- 📅 **Resumo com data/hora** de geração

---

## 🛡️ Segurança

### SQL Injection Protection

**Uso de Prepared Statements:**
```php
// ❌ ERRADO (vulnerável)
$sql = "SELECT * FROM clientes WHERE email = '$email'";

// ✅ CORRETO (seguro)
$sql = "SELECT * FROM clientes WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);
```

### XSS Protection

**Sanitização de Output:**
```php
// ❌ ERRADO (vulnerável)
echo $cliente['nome'];

// ✅ CORRETO (seguro)
echo htmlspecialchars($cliente['nome'], ENT_QUOTES, 'UTF-8');
```

### Validação de Inputs

**Função limparInput():**
```php
function limparInput($dados) {
    if (is_array($dados)) {
        return array_map('limparInput', $dados);
    }
    
    $dados = trim($dados);
    $dados = stripslashes($dados);
    $dados = htmlspecialchars($dados, ENT_QUOTES, 'UTF-8');
    
    return $dados;
}
```

### Validação de CPF

**Algoritmo Completo:**
```php
function validarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    if (strlen($cpf) != 11) return false;
    if (preg_match('/^(\d)\1{10}$/', $cpf)) return false;
    
    for ($t = 9; $t < 11; $t++) {
        $d = 0;
        for ($c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) return false;
    }
    
    return true;
}
```

---

## 📚 API de Funções (funcoes.php)

### Formatação

| Função | Descrição | Exemplo |
|--------|-----------|---------|
| `formatarData($data)` | Converte Y-m-d para d/m/Y | 2025-11-06 → 06/11/2025 |
| `formatarDataHora($dataHora)` | Formata datetime completo | 2025-11-06 14:30:00 → 06/11/2025 às 14:30 |
| `formatarMoeda($valor)` | Formata para R$ 0,00 | 10.5 → R$ 10,50 |
| `formatarTelefone($tel)` | Formata telefone brasileiro | 11999887766 → (11) 99988-7766 |
| `formatarCPF($cpf)` | Formata CPF | 12345678900 → 123.456.789-00 |

### Cálculos

| Função | Descrição | Retorno |
|--------|-----------|---------|
| `calcularDiasAtraso($data)` | Dias desde a data | int |
| `calcularMulta($dias)` | Multa baseada em dias | float |
| `calcularDataDevolucao($data, $dias)` | Data + dias | string (Y-m-d) |

### Validações

| Função | Descrição | Retorno |
|--------|-----------|---------|
| `validarEmail($email)` | Valida formato de e-mail | bool |
| `validarCPF($cpf)` | Valida CPF com algoritmo | bool |
| `limparInput($dados)` | Sanitiza string/array | string/array |

### Mensagens

| Função | Descrição | Parâmetros |
|--------|-----------|------------|
| `exibirMensagem($tipo, $msg)` | Exibe mensagem colorida | 'sucesso', 'erro', 'aviso', 'info' |
| `redirecionarComMensagem($pag, $tipo, $msg)` | Redireciona com mensagem | página, tipo, mensagem |
| `verificarExibirMensagens()` | Verifica e exibe msgs da URL | - |

### Utilidades

| Função | Descrição |
|--------|-----------|
| `resumirTexto($texto, $limite, $complemento)` | Trunca texto |
| `obterClasseStatus($status)` | Retorna classe CSS do status |
| `debug($variavel, $die)` | Debug melhorado (apenas DEV) |

---

## ⚙️ Guia de Customização

### Alterar Prazo de Empréstimo

**Arquivo:** `config/config.php`
```php
// Altere o valor (em dias)
define('PRAZO_EMPRESTIMO_DIAS', 14); // Era 7, agora 14
```

### Alterar Valor da Multa

**Arquivo:** `config/config.php`
```php
// Altere o valor (em reais)
define('VALOR_MULTA_DIA', 5.00); // Era 2.50, agora 5.00
```

### Alterar Limite de Empréstimos

**Arquivo:** `config/config.php`
```php
// Altere o número máximo
define('LIMITE_EMPRESTIMOS_CLIENTE', 5); // Era 3, agora 5
```

### Alterar Cores do Sistema

**Arquivo:** `includes/header.php`

Procure por:
```css
nav {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    /* Altere para suas cores */
}
```

### Adicionar Nova Categoria de Livro

**Arquivo:** `livro_novo.php`

Adicione no select:
```html
<option value="Quadrinhos">Quadrinhos</option>
<option value="Mangá">Mangá</option>
```

### Mudar Registros por Página

**Arquivo:** `config/config.php`
```php
define('REGISTROS_POR_PAGINA', 20); // Era 15
```

---

## 🔧 Troubleshooting

### Problema: Página em Branco

**Causa:** Erro de sintaxe PHP  
**Solução:**
1. Ative debug em `config/config.php`:
```php
define('DEBUG_MODE', true);
```
2. Verifique logs do Apache em `xampp/logs/error.log`

### Problema: Erro de Conexão

**Causa:** Credenciais incorretas  
**Solução:** Verifique `config/database.php`:
```php
private $host = "localhost";     // ✓
private $db = "biblioteca";      // ✓
private $user = "root";          // ✓
private $pass = "SUA_SENHA";     // ← Coloque sua senha
```

### Problema: Mensagens Não Aparecem

**Causa:** Sessão não iniciada ou funções não carregadas  
**Solução:**
1. Verifique se `includes/funcoes.php` está sendo incluído
2. Verifique se há `verificarExibirMensagens()` no header
3. Limpe o cache do navegador (Ctrl+Shift+Del)

### Problema: CSS Não Carrega

**Causa:** Caminho incorreto  
**Solução:**
- Acesse sempre via `http://localhost/biblioteca/`
- Nunca abra pelo caminho físico (`C:\xampp\...`)

### Problema: SQL Error "Table doesn't exist"

**Causa:** Banco não foi criado  
**Solução:**
1. Abra phpMyAdmin
2. Execute todo o conteúdo de `database.sql`
3. Verifique se as 4 tabelas foram criadas

### Problema: Multa Não Calcula

**Causa:** Função não definida ou constante errada  
**Solução:**
1. Verifique se `VALOR_MULTA_DIA` está definida em `config/config.php`
2. Verifique se `calcularMulta()` existe em `includes/funcoes.php`
3. Teste manualmente:
```php
echo calcularMulta(5); // Deve retornar 12.50
```

### Problema: Transação Falha

**Causa:** PDO não está em modo de exceção  
**Solução:** Em `config/database.php`, verifique:
```php
$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

### Problema: Caracteres Estranhos (�)

**Causa:** Encoding incorreto  
**Solução:**
1. Salve todos arquivos PHP em **UTF-8 sem BOM**
2. No banco, use `utf8mb4_unicode_ci`
3. Na conexão:
```php
$dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
```

---

## 📊 Fluxogramas

### Fluxo de Cadastro de Cliente

```
┌─────────────────────┐
│  Usuário acessa     │
│  cliente_novo.php   │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│  Preenche formulário│
│  - Nome             │
│  - E-mail           │
│  - Telefone         │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│  Validação JS       │
│  (client-side)      │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│  Submit para        │
│  cliente_salvar.php │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│  Validação PHP      │
│  (server-side)      │
└──────────┬──────────┘
           │
           ▼
    ┌──────┴──────┐
    │  Válido?    │
    └──────┬──────┘
           │
    ┌──────┴──────┐
    │             │
   SIM           NÃO
    │             │
    ▼             ▼
┌────────┐   ┌────────┐
│ Verif. │   │ Redir. │
│ Duplic.│   │ c/ erro│
└───┬────┘   └────────┘
    │
    ▼
┌────────────┐
│ INSERT no  │
│ banco      │
└─────┬──────┘
      │
      ▼
┌────────────┐
│ Redireciona│
│ c/ sucesso │
└────────────┘
```

### Fluxo de Empréstimo

```
┌─────────────────────┐
│ Selecionar Cliente  │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ Cliente tem atraso? │
└──────────┬──────────┘
           │
    ┌──────┴──────┐
    │             │
   SIM           NÃO
    │             │
    ▼             ▼
┌────────┐   ┌────────────┐
│ BLOQUEAR│   │Cliente tem │
│         │   │limite (3)? │
└────────┘   └─────┬──────┘
                   │
            ┌──────┴──────┐
            │             │
           SIM           NÃO
            │             │
            ▼             ▼
        ┌────────┐   ┌─────────┐
        │BLOQUEAR│   │Selecionar│
        │        │   │Livro    │
        └────────┘   └────┬────┘
                          │
                          ▼
                   ┌─────────────┐
                   │Livro disp.? │
                   └──────┬──────┘
                          │
                   ┌──────┴──────┐
                   │             │
                  SIM           NÃO
                   │             │
                   ▼             ▼
            ┌─────────────┐  ┌──────┐
            │BEGIN TRANS. │  │ ERRO │
            └──────┬──────┘  └──────┘
                   │
                   ▼
            ┌─────────────┐
            │INSERT emp.  │
            └──────┬──────┘
                   │
                   ▼
            ┌─────────────┐
            │UPDATE livro │
            │(qtd -1)     │
            └──────┬──────┘
                   │
                   ▼
            ┌─────────────┐
            │   COMMIT    │
            └──────┬──────┘
                   │
                   ▼
            ┌─────────────┐
            │   SUCESSO   │
            └─────────────┘
```

### Fluxo de Devolução

```
┌─────────────────────┐
│ Selecionar          │
│ Empréstimo Ativo    │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ Calcular dias atraso│
│ = hoje - prev       │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ Calcular multa      │
│ = dias × R$ 2,50    │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ BEGIN TRANSACTION   │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ UPDATE emprestimos  │
│ - status = Devolvido│
│ - data_dev_real     │
│ - multa             │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ UPDATE livros       │
│ qtd_disp + 1        │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│     COMMIT          │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ Redireciona com msg │
│ (com/sem multa)     │
└─────────────────────┘
```

---

## 📖 Glossário

### Termos Técnicos

| Termo | Definição |
|-------|-----------|
| **PDO** | PHP Data Objects - Interface para acessar bancos de dados |
| **Prepared Statement** | Query SQL com placeholders, compilada antes da execução |
| **Singleton** | Padrão que garante apenas uma instância de uma classe |
| **MVC** | Model-View-Controller - Padrão de arquitetura |
| **SQL Injection** | Ataque que insere SQL malicioso via inputs |
| **XSS** | Cross-Site Scripting - Injeção de scripts maliciosos |
| **CRUD** | Create, Read, Update, Delete - Operações básicas |
| **Transação** | Conjunto de operações que devem ser executadas juntas |
| **ACID** | Atomicidade, Consistência, Isolamento, Durabilidade |
| **Foreign Key** | Chave estrangeira - Referência entre tabelas |
| **Index** | Índice para acelerar buscas no banco |
| **View** | Consulta SQL salva como tabela virtual |

### Termos do Domínio (Biblioteca)

| Termo | Definição |
|-------|-----------|
| **Acervo** | Conjunto de todos os livros da biblioteca |
| **Exemplar** | Cópia física de um livro (pode ter vários do mesmo título) |
| **Empréstimo** | Registro de um livro emprestado a um cliente |
| **Devolução** | Retorno do livro emprestado |
| **Prazo** | Período permitido para manter o livro (padrão: 7 dias) |
| **Multa** | Taxa cobrada por atraso na devolução |
| **Renovação** | Extensão do prazo de empréstimo |
| **Cliente Bloqueado** | Cliente com atraso que não pode fazer novos empréstimos |
| **Disponível** | Exemplares que podem ser emprestados |
| **Indisponível** | Todos exemplares estão emprestados |
| **ISBN** | International Standard Book Number - Código único do livro |
| **Categoria** | Gênero literário do livro (Romance, Ficção, etc) |

---

## 🎓 Conceitos Didáticos Aplicados

### 1. PDO vs MySQLi

**Por que usar PDO?**

| Característica | PDO | MySQLi |
|---------------|-----|--------|
| Suporta múltiplos bancos | ✅ Sim (MySQL, PostgreSQL, SQLite) | ❌ Só MySQL |
| Prepared Statements | ✅ Sim | ✅ Sim |
| Exceções | ✅ Nativo | ⚠️ Precisa configurar |
| Orientação a Objetos | ✅ Sim | ⚠️ Opcional |
| Named Parameters | ✅ `:nome` | ❌ Só `?` |

**Exemplo de Prepared Statement:**

```php
// MySQLi (procedural)
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

// PDO (mais limpo)
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
```

### 2. Transações ACID

**O que são transações?**

Um conjunto de operações que devem ser executadas **todas juntas** ou **nenhuma**.

**Exemplo Real:**

Ao fazer um empréstimo:
1. Inserir registro na tabela `emprestimos`
2. Diminuir quantidade disponível em `livros`

Se (1) funcionar mas (2) falhar → **Problema!**

**Solução com Transação:**

```php
try {
    $pdo->beginTransaction(); // Inicia
    
    // Operação 1
    $pdo->query("INSERT INTO emprestimos...");
    
    // Operação 2
    $pdo->query("UPDATE livros SET qtd...");
    
    $pdo->commit(); // Confirma TUDO
    
} catch (Exception $e) {
    $pdo->rollBack(); // Desfaz TUDO
}
```

**Propriedades ACID:**

- **A**tomicidade: Tudo ou nada
- **C**onsistência: Dados sempre válidos
- **I**solamento: Transações não interferem entre si
- **D**urabilidade: Dados persistem após commit

### 3. Padrão Singleton

**Problema:** Criar muitas conexões com banco desperdiça recursos.

**Solução:** Garantir que existe apenas UMA conexão.

```php
class Database {
    private static $instance = null; // Única instância
    
    private function __construct() { 
        // Construtor privado - ninguém pode fazer "new Database()"
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database(); // Cria só uma vez
        }
        return self::$instance; // Sempre retorna a mesma
    }
}

// Uso
$db1 = Database::getInstance(); // Cria a conexão
$db2 = Database::getInstance(); // Retorna a mesma
// $db1 === $db2 → TRUE
```

### 4. Índices em Banco de Dados

**O que são índices?**

Como o índice de um livro: facilita encontrar informações rapidamente.

**Sem índice:**
```sql
SELECT * FROM clientes WHERE email = 'joao@email.com';
-- Percorre TODAS as linhas (lento)
```

**Com índice:**
```sql
CREATE INDEX idx_email ON clientes(email);
SELECT * FROM clientes WHERE email = 'joao@email.com';
-- Busca direto no índice (rápido)
```

**Quando criar índices:**
- ✅ Colunas usadas em WHERE
- ✅ Colunas usadas em JOIN
- ✅ Colunas usadas em ORDER BY
- ❌ Colunas com poucos valores distintos
- ❌ Tabelas muito pequenas

### 5. Views (Visões)

**O que são views?**

Consultas SQL salvas como se fossem tabelas.

**Vantagens:**
- Simplifica queries complexas
- Reutilizável
- Segurança (esconde colunas sensíveis)

**Exemplo:**

```sql
-- Criar view
CREATE VIEW vw_emprestimos_completos AS
SELECT e.*, c.nome, l.titulo
FROM emprestimos e
INNER JOIN clientes c ON e.cliente_id = c.id
INNER JOIN livros l ON e.livro_id = l.id;

-- Usar view (como se fosse tabela)
SELECT * FROM vw_emprestimos_completos 
WHERE nome = 'João';
```

### 6. Normalização de Dados

**Formas Normais:**

**1FN - Primeira Forma Normal:**
- Cada célula tem apenas um valor
- Sem grupos repetidos

❌ Errado:
```
livros(id, titulo, autores)
1, "Dom Casmurro", "Machado de Assis, Clarice Lispector"
```

✅ Correto:
```
livros(id, titulo, autor_id)
autores(id, nome)
```

**2FN - Segunda Forma Normal:**
- Estar em 1FN
- Todos atributos dependem da chave completa

**3FN - Terceira Forma Normal:**
- Estar em 2FN
- Sem dependências transitivas

**Nosso Sistema está em 3FN!**

---

## 🚀 Melhorias futuras a serem implementadas (Roadmap):

### Curto Prazo (V1.1)

- [ ] Sistema de login/autenticação
- [ ] Perfis de usuário (Admin, Bibliotecário, Cliente)
- [ ] Log de ações (auditoria)
- [ ] Foto/capa dos livros
- [ ] Impressão de comprovante de empréstimo
- [ ] E-mail de lembrete de devolução

### Médio Prazo (V2.0)

- [ ] API REST para integração
- [ ] Aplicativo mobile
- [ ] Reserva de livros
- [ ] Lista de espera
- [ ] Avaliações e comentários
- [ ] Sistema de recomendação
- [ ] Gráficos interativos (Chart.js)
- [ ] Exportação de relatórios (PDF, Excel)

### Longo Prazo (V3.0)

- [ ] Integração com biblioteca digital
- [ ] QR Code para check-in/check-out
- [ ] Sistema de notificações push
- [ ] Dashboard analytics avançado
- [ ] Integração com redes sociais
- [ ] Gamificação (badges, conquistas)
- [ ] Multi-biblioteca (network)

---

## 📞 Suporte e Recursos

### Documentação Oficial PHP
- PDO: https://www.php.net/manual/pt_BR/book.pdo.php
- MySQL: https://dev.mysql.com/doc/

### Tutoriais Recomendados
- PHP do Zero: https://www.php.net/manual/pt_BR/getting-started.php
- SQL Tutorial: https://www.w3schools.com/sql/
- Git/GitHub: https://git-scm.com/book/pt-br/v2

### Ferramentas Úteis
- **XAMPP**: Ambiente de desenvolvimento
- **VSCode**: Editor de código recomendado
- **phpMyAdmin**: Gerenciador de MySQL
- **Postman**: Testar APIs (futuro)

### Comunidades
- Stack Overflow: https://pt.stackoverflow.com/
- GitHub Discussions: Comunidade de desenvolvedores
- PHP Brasil (Facebook): Grupo de ajuda

---

## 📝 Notas Finais

### Para Estudantes

Este sistema foi desenvolvido com foco educacional. Cada linha de código foi cuidadosamente comentada para facilitar o aprendizado. 

**Dicas de Estudo:**
1. Leia os comentários no código
2. Teste modificações pequenas
3. Quebre o código para entender (e depois conserte!)
4. Crie novas funcionalidades
5. Estude os conceitos aplicados

**Sugestões de Exercícios:**
1. Adicionar sistema de login
2. Criar relatório personalizado
3. Implementar busca avançada
4. Adicionar foto aos livros
5. Criar API REST

### Para Desenvolvedores

Este código segue boas práticas, mas foi simplificado para fins didáticos. Em produção, considere:

- Framework PHP (Laravel, Symfony)
- ORM (Eloquent, Doctrine)
- Autenticação robusta (OAuth, JWT)
- Testes automatizados (PHPUnit)
- CI/CD pipeline
- Docker para deploy
- Monitoramento e logs

---

## ✅ Checklist de Implementação

### Instalação
- [ ] XAMPP/WAMP instalado
- [ ] Apache rodando
- [ ] MySQL rodando
- [ ] Pasta no htdocs
- [ ] Banco de dados criado
- [ ] Script SQL executado
- [ ] Conexão configurada
- [ ] Acesso via localhost funcionando

### Testes Básicos
- [ ] Página inicial carrega
- [ ] Menu de navegação funciona
- [ ] Cadastrar cliente
- [ ] Cadastrar autor
- [ ] Cadastrar livro
- [ ] Registrar empréstimo
- [ ] Devolver livro
- [ ] Ver relatórios

### Validações
- [ ] Não permite email duplicado
- [ ] Não permite CPF duplicado
- [ ] Valida formato de CPF
- [ ] Bloqueia cliente com atraso
- [ ] Verifica disponibilidade do livro
- [ ] Calcula multa corretamente
- [ ] Limita empréstimos por cliente

### Interface
- [ ] Mensagens de sucesso aparecem
- [ ] Mensagens de erro aparecem
- [ ] Cards coloridos exibem corretamente
- [ ] Tabelas responsivas
- [ ] Filtros funcionam
- [ ] Paginação funciona
- [ ] Impressão funciona

---

## 🎉 Conclusão

Este sistema representa um exemplo completo de aplicação web moderna com PHP e MySQL, incorporando as melhores práticas de desenvolvimento e segurança.

**O que você aprendeu:**
✅ Conexão segura com banco de dados  
✅ Prepared statements e prevenção de SQL Injection  
✅ Transações e integridade de dados  
✅ Padrão Singleton  
✅ Validações em múltiplas camadas  
✅ Interface amigável com feedback  
✅ Relatórios e análises de dados  
✅ Código limpo e documentado  

**Próximos Passos:**
1. Explore o código fonte
2. Faça modificações
3. Adicione funcionalidades
4. Compartilhe conhecimento
5. Continue aprendendo!

---

**Desenvolvido para o Módulo 5 - Banco de Dados II**

**Professor:** Lucas Mateus Dressler de Barros
**Versão:** 1.0.0  
**Data:** Novembro 2025  
**Licença:** Uso Educacional

---

*"A educação é a arma mais poderosa que você pode usar para mudar o mundo." - Nelson Mandela*