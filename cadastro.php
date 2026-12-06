<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['nome'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $roleRaw = $_POST['role'] ?? 'trainer';
    $role = in_array($roleRaw, ['admin', 'trainer', 'champion'], true) ? $roleRaw : 'trainer';
    $city = trim($_POST['cidade'] ?? 'Pallet Town');
    $region = trim($_POST['regiao'] ?? 'Kanto');
    $address = trim($_POST['endereco'] ?? 'Rota 01, Casa do Treinador');

    if ($name !== '' && $email !== '') {
        foreach ($_SESSION['accounts'] as $existingKey => $existingAcc) {
            if (strtolower($existingAcc['email']) === $email) {
                $_SESSION['active_account'] = $existingKey;
                $_SESSION['flash_message'] = "Este e-mail já possuía conta. Sessão iniciada como {$existingAcc['name']}.";
                header('Location: index.php');
                exit;
            }
        }

        $roleLabels = [
            'admin' => 'Moderador',
            'trainer' => 'Treinador',
            'champion' => 'Campeão',
        ];
        $balances = [
            'admin' => 9999999,
            'trainer' => 200000,
            'champion' => 650000,
        ];

        $newKey = 'acc_' . bin2hex(random_bytes(3));
        $trainerId = '#' . random_int(10000, 99999);
        $_SESSION['accounts'][$newKey] = [
            'key' => $newKey,
            'role' => $role,
            'roleLabel' => $roleLabels[$role],
            'name' => $name,
            'trainerId' => $trainerId,
            'email' => $email,
            'password' => '1234',
            'city' => $city !== '' ? $city : 'Pallet Town',
            'region' => $region !== '' ? $region : 'Kanto',
            'address' => $address !== '' ? $address : 'Rota 01',
            'landmark' => 'Centro Pokémon',
            'balance' => $balances[$role],
            'orders' => [],
        ];

        if (!empty($_SESSION['carts']['guest'])) {
            $_SESSION['carts'][$newKey] = $_SESSION['carts']['guest'];
            $_SESSION['carts']['guest'] = [];
        } else {
            $_SESSION['carts'][$newKey] = [];
        }

        $_SESSION['active_account'] = $newKey;
        $_SESSION['flash_message'] = "Conta criada com sucesso! Bem-vindo(a), {$name} ({$trainerId}).";
        header('Location: index.php');
        exit;
    }
}

$_SESSION['flash_message'] = 'Preencha nome e e-mail válidos para criar uma conta.';
header('Location: login.php?tab=cadastro');
exit;
