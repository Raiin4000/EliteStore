<?php
require_once __DIR__ . '/includes/auth.php';

$action = $_POST['action'] ?? '';
$accKey = $_SESSION['active_account'];

if ($action === 'login') {
    $emailInput = strtolower(trim($_POST['email'] ?? ''));
    $passInput  = (string) ($_POST['senha'] ?? '');
    $foundKey = null;

    foreach ($_SESSION['accounts'] as $key => $acc) {
        if (strtolower($acc['email']) === $emailInput) {
            if ($passInput === '' || $passInput === ($acc['password'] ?? '1234')) {
                $foundKey = $key;
            } else {
                $_SESSION['flash_message'] = 'Senha incorreta para a conta informada.';
                header('Location: login.php');
                exit;
            }
            break;
        }
    }

    if ($foundKey) {
        // Migra itens adicionados como visitante ('guest') caso a conta esteja vazia ou soma
        if (!empty($_SESSION['carts']['guest'])) {
            foreach ($_SESSION['carts']['guest'] as $gItem) {
                $exists = false;
                foreach ($_SESSION['carts'][$foundKey] as &$cItem) {
                    if ($cItem['key'] === $gItem['key']) {
                        $cItem['qty'] += $gItem['qty'];
                        $exists = true;
                        break;
                    }
                }
                unset($cItem);
                if (!$exists) {
                    $_SESSION['carts'][$foundKey][] = $gItem;
                }
            }
            $_SESSION['carts']['guest'] = [];
        }
        $_SESSION['active_account'] = $foundKey;
        $_SESSION['flash_message'] = 'Bem-vindo(a), ' . $_SESSION['accounts'][$foundKey]['name'] . '!';
        $redirect = $_POST['redirect'] ?? 'index.php';
        header("Location: {$redirect}");
        exit;
    }

    $_SESSION['flash_message'] = 'Nenhuma conta encontrada com esse e-mail. Crie uma conta ao lado ou use uma conta demonstrativa.';
    header('Location: login.php');
    exit;
}

if ($action === 'quick_login') {
    $target = $_POST['account_key'] ?? '';
    if (isset($_SESSION['accounts'][$target])) {
        if (!empty($_SESSION['carts']['guest'])) {
            foreach ($_SESSION['carts']['guest'] as $gItem) {
                $_SESSION['carts'][$target][] = $gItem;
            }
            $_SESSION['carts']['guest'] = [];
        }
        $_SESSION['active_account'] = $target;
        $_SESSION['flash_message'] = 'Sessão iniciada como ' . $_SESSION['accounts'][$target]['name'] . '.';
    }
    $redirect = $_POST['redirect'] ?? 'index.php';
    header("Location: {$redirect}");
    exit;
}

if ($action === 'update_profile' && isLoggedIn()) {
    $_SESSION['accounts'][$accKey]['name'] = trim($_POST['nome'] ?? $_SESSION['accounts'][$accKey]['name']);
    $_SESSION['accounts'][$accKey]['city'] = trim($_POST['cidade'] ?? $_SESSION['accounts'][$accKey]['city']);
    $_SESSION['accounts'][$accKey]['region'] = trim($_POST['regiao'] ?? $_SESSION['accounts'][$accKey]['region']);
    $_SESSION['accounts'][$accKey]['address'] = trim($_POST['endereco'] ?? $_SESSION['accounts'][$accKey]['address']);
    $_SESSION['flash_message'] = 'Dados da conta atualizados.';
    header('Location: login.php');
    exit;
}

$pageTitle = 'Entrar ou Criar Conta — EliteStore';
require_once __DIR__ . '/includes/header.php';
$currentAcc = getActiveAccount();
?>

<div class="space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Acesso à Loja</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Entrar ou Criar Conta</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                Por padrão, o site inicia sem conta. Entre em uma conta existente ou crie uma nova para finalizar compras e acompanhar pedidos.
            </p>
        </div>
        <?php if ($currentAcc): ?>
            <div class="surface-card rounded-xl px-4 py-2.5 text-xs">
                <span class="text-slate-500">Conectado como:</span>
                <strong class="text-slate-900 ml-1"><?= htmlspecialchars($currentAcc['name']) ?></strong>
                <span class="text-slate-500 ml-1">(<?= formatPoke($currentAcc['balance']) ?>)</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Formulário de Login -->
        <div class="lg:col-span-6 surface-card rounded-2xl p-6 space-y-5">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-red-600">Já possui conta</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Fazer Login</h2>
            </div>

            <form action="login.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="login">
                <div>
                    <label for="login-email" class="block text-xs font-semibold text-slate-600 mb-1">E-mail</label>
                    <input type="email" id="login-email" name="email" required placeholder="ex: lucas.andrade@liga.org"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label for="login-senha" class="block text-xs font-semibold text-slate-600 mb-1">Senha (opcional na demo — padrão 1234)</label>
                    <input type="password" id="login-senha" name="senha" placeholder="••••"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition">
                    Entrar na conta
                </button>
            </form>

            <!-- Acesso rápido às contas seedadas -->
            <div class="pt-4 border-t border-slate-200 space-y-2.5">
                <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Contas de demonstração</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <?php foreach ($_SESSION['accounts'] as $a): ?>
                        <form action="login.php" method="POST" class="bg-slate-100 border border-slate-200 rounded-xl p-3 flex flex-col justify-between gap-2">
                            <input type="hidden" name="action" value="quick_login">
                            <input type="hidden" name="account_key" value="<?= htmlspecialchars($a['key']) ?>">
                            <div>
                                <p class="text-xs font-bold text-slate-900 truncate"><?= htmlspecialchars($a['name']) ?></p>
                                <p class="text-[10px] text-slate-500"><?= htmlspecialchars($a['roleLabel']) ?> • <?= formatPoke($a['balance']) ?></p>
                            </div>
                            <button type="submit" class="w-full py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 border border-slate-300 text-slate-800 text-[11px] font-semibold">
                                Entrar
                            </button>
                        </form>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Formulário de Criação de Conta -->
        <div class="lg:col-span-6 surface-card rounded-2xl p-6 space-y-5">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Novo registro</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Criar Nova Conta</h2>
            </div>

            <form action="cadastro.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="cad-nome" class="block text-xs font-semibold text-slate-600 mb-1">Nome completo</label>
                        <input type="text" id="cad-nome" name="nome" required placeholder="Ex: Red Ketchum"
                               class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label for="cad-role" class="block text-xs font-semibold text-slate-600 mb-1">Perfil inicial</label>
                        <select id="cad-role" name="role" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
                            <option value="trainer">Treinador (₽ 200.000)</option>
                            <option value="champion">Campeão (₽ 650.000)</option>
                            <option value="admin">Moderador / Admin (₽ 9.999.999)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="cad-email" class="block text-xs font-semibold text-slate-600 mb-1">E-mail</label>
                    <input type="email" id="cad-email" name="email" required placeholder="red@pallet.org"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="cad-cidade" class="block text-xs font-semibold text-slate-600 mb-1">Cidade</label>
                        <input type="text" id="cad-cidade" name="cidade" value="Pallet Town" required
                               class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label for="cad-regiao" class="block text-xs font-semibold text-slate-600 mb-1">Região</label>
                        <input type="text" id="cad-regiao" name="regiao" value="Kanto" required
                               class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
                    </div>
                </div>

                <div>
                    <label for="cad-endereco" class="block text-xs font-semibold text-slate-600 mb-1">Endereço de entrega</label>
                    <input type="text" id="cad-endereco" name="endereco" value="Rota 01, Casa do Treinador" required
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-yellow-100 hover:bg-yellow-200 border border-yellow-400 text-yellow-900 font-bold text-sm transition">
                    Criar conta e entrar
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
