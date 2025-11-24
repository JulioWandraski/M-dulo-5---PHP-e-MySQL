<?php
/**
 * ============================================================
 *  ARQUIVO: funcoes.php
 *  FINAL REVISADO, OTIMIZADO E 100% COMPATÍVEL COM O SISTEMA
 * ============================================================
 *
 *  Contém funções auxiliares de:
 *  - Formatação
 *  - Cálculo
 *  - Validação
 *  - Segurança
 *  - Mensagens (corrigido)
 *  - Utilidades
 *
 *  Autor: Julio — Revisado por ChatGPT
 */

// ========================================
// FUNÇÕES DE FORMATAÇÃO
// ========================================

function formatarData($data) {
    if (empty($data) || $data == '0000-00-00') return '-';
    return date('d/m/Y', strtotime($data));
}

function formatarDataHora($dataHora) {
    if (empty($dataHora)) return '-';
    return date('d/m/Y \à\s H:i', strtotime($dataHora));
}

function formatarMoeda($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function formatarTelefone($telefone) {
    $telefone = preg_replace('/[^0-9]/', '', $telefone);

    if (strlen($telefone) == 11) {
        return '(' . substr($telefone, 0, 2) . ') ' .
                substr($telefone, 2, 5) . '-' .
                substr($telefone, 7, 4);
    }
    if (strlen($telefone) == 10) {
        return '(' . substr($telefone, 0, 2) . ') ' .
                substr($telefone, 2, 4) . '-' .
                substr($telefone, 6, 4);
    }
    return $telefone;
}

function formatarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    if (strlen($cpf) == 11) {
        return substr($cpf, 0, 3) . '.' .
               substr($cpf, 3, 3) . '.' .
               substr($cpf, 6, 3) . '-' .
               substr($cpf, 9, 2);
    }
    return $cpf;
}

// ========================================
// FUNÇÕES DE CÁLCULO
// ========================================

function calcularDiasAtraso($data_prevista) {
    $hoje = strtotime(date('Y-m-d'));
    $prevista = strtotime($data_prevista);

    return ($hoje > $prevista)
        ? floor(($hoje - $prevista) / 86400)
        : 0;
}

function calcularMulta($dias_atraso) {
    if ($dias_atraso <= 0) return 0.00;
    return $dias_atraso * VALOR_MULTA_DIA;
}

function calcularDataDevolucao($data_emprestimo = null, $dias_prazo = null) {
    if ($data_emprestimo === null) $data_emprestimo = date('Y-m-d');
    if ($dias_prazo === null) $dias_prazo = PRAZO_EMPRESTIMO_DIAS;
    return date('Y-m-d', strtotime("$data_emprestimo +{$dias_prazo} days"));
}

// ========================================
// FUNÇÕES DE VALIDAÇÃO
// ========================================

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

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

function limparInput($dados) {
    if (is_array($dados)) return array_map('limparInput', $dados);

    return htmlspecialchars(trim(stripslashes($dados)), ENT_QUOTES, 'UTF-8');
}



// ========================================
// FUNÇÕES DE AUTENTICAÇÃO E SESSÃO
// ========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔹 Garante que o usuário esteja logado
function checkAuth() {
    if (!isset($_SESSION['usuario_id'])) {
        redirecionarComMensagem("login.php", "erro", "Você precisa estar logado para acessar esta página.");
    }
}

// 🔹 Garante que o usuário logado é ADMIN
function checkAuthAdmin() {
    checkAuth(); // Primeiro garante que está logado

    if ($_SESSION['usuario_tipo'] !== "admin") {
        redirecionarComMensagem("index.php", "erro", "Acesso permitido somente a administradores.");
    }
}

// 🔹 Função de logout reutilizável
function logout() {
    session_unset();
    session_destroy();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    header("Location: login.php");
    exit;
}

// ========================================
// CONSTANTES DO SISTEMA
// ========================================

if (!defined("MSG_ERRO"))        define("MSG_ERRO", "erro");
if (!defined("MSG_SUCESSO"))     define("MSG_SUCESSO", "sucesso");
if (!defined("MSG_AVISO"))       define("MSG_AVISO", "aviso");
if (!defined("MSG_INFO"))        define("MSG_INFO", "info");

if (!defined("PRAZO_EMPRESTIMO_DIAS")) define("PRAZO_EMPRESTIMO_DIAS", 7);
if (!defined("VALOR_MULTA_DIA"))       define("VALOR_MULTA_DIA", 1.50);







// ========================================
// FUNÇÕES DE MENSAGENS (CORRIGIDO)
// ========================================

function exibirMensagem($tipo, $mensagem) {
    $cores = [
        'sucesso' => ['bg' => '#d4edda', 'borda' => '#28a745', 'texto' => '#155724'],
        'erro'    => ['bg' => '#f8d7da', 'borda' => '#dc3545', 'texto' => '#721c24'],
        'aviso'   => ['bg' => '#fff3cd', 'borda' => '#ffc107', 'texto' => '#856404'],
        'info'    => ['bg' => '#d1ecf1', 'borda' => '#17a2b8', 'texto' => '#0c5460']
    ];

    $icones = ['sucesso' => '✓', 'erro' => '✗', 'aviso' => '⚠', 'info' => 'ℹ'];

    $cor = $cores[$tipo] ?? $cores['info'];
    $icone = $icones[$tipo] ?? $icones['info'];

    echo "<div style='background:{$cor['bg']}; color:{$cor['texto']};
                 padding:15px; border-left:4px solid {$cor['borda']};
                 border-radius:5px; margin:15px 0; display:flex; gap:10px;'>
            <strong style='font-size:20px'>{$icone}</strong>
            <span>{$mensagem}</span>
          </div>";
}

function redirecionarComMensagem($pagina, $tipo, $mensagem) {
    $msg = urlencode($mensagem);
    header("Location: {$pagina}?msg_tipo={$tipo}&msg={$msg}");
    exit;
}

function verificarExibirMensagens() {
    if (isset($_GET['msg_tipo']) && isset($_GET['msg'])) {
        exibirMensagem(
            limparInput($_GET['msg_tipo']),
            limparInput($_GET['msg'])
        );
    }
}

/**
 * FUNÇÃO CRUCIAL para o login.php
 * Retorna a mensagem em formato ARRAY
 */
function obterMensagem() {
    if (isset($_GET['msg_tipo']) && isset($_GET['msg'])) {
        return [
            'tipo' => limparInput($_GET['msg_tipo']),
            'mensagem' => limparInput($_GET['msg'])
        ];
    }
    return null;
}

// ========================================
// UTILIDADES
// ========================================

function resumirTexto($texto, $limite = 100, $complemento = "...") {
    return (strlen($texto) <= $limite)
        ? $texto
        : substr($texto, 0, $limite) . $complemento;
}

function obterClasseStatus($status) {
    $classes = [
        'Ativo' => 'status-ativo',
        'Devolvido' => 'status-devolvido',
        'Atrasado' => 'status-atrasado',
        'Cancelado' => 'status-cancelado'
    ];
    return $classes[$status] ?? 'status-default';
}

function debug($variavel, $die = false) {
    echo '<pre style="background:#eee;padding:10px;border:1px solid #ccc;">';
    print_r($variavel);
    echo '</pre>';
    if ($die) die();
}