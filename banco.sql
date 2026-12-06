-- EliteStore — Esquema SQL Completo (Pokémon, Todas as Pedras de Evolução, Eevee, Contas, Pedidos e Moderação)
CREATE DATABASE IF NOT EXISTS elitestore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elitestore;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    trainer_id VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'trainer', 'champion') NOT NULL DEFAULT 'trainer',
    role_label VARCHAR(40) NOT NULL DEFAULT 'Treinador',
    cidade VARCHAR(100) NOT NULL DEFAULT 'Ijuí',
    regiao VARCHAR(100) NOT NULL DEFAULT 'Rio Grande do Sul',
    endereco VARCHAR(255) NOT NULL DEFAULT 'Rua do Comércio, 410 — Centro',
    referencia VARCHAR(255) DEFAULT '',
    saldo DECIMAL(12,2) NOT NULL DEFAULT 250000.00,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pedidos (
    id VARCHAR(30) PRIMARY KEY,
    account_key VARCHAR(60) NOT NULL,
    cliente_nome VARCHAR(120) NOT NULL,
    trainer_id VARCHAR(20) NOT NULL,
    data_hora VARCHAR(30) NOT NULL,
    destino VARCHAR(255) NOT NULL,
    frete_descricao VARCHAR(150) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    desconto DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(12,2) NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Confirmado',
    itens_json LONGTEXT NOT NULL
);

INSERT INTO usuarios (nome, trainer_id, email, senha_hash, role, role_label, cidade, regiao, endereco, referencia, saldo) VALUES
('Administrador da Liga', '#00001', 'admin@elitestore.liga.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrador', 'Indigo Plateau', 'Kanto', 'Sede Central da Elite Four, Torre 01', 'Sala de Controle PokéMart', 9999999.00),
('Lucas Andrade', '#84920', 'lucas.andrade@liga.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'trainer', 'Treinador', 'Ijuí', 'Rio Grande do Sul', 'Rua do Comércio, 410 — Centro', 'Próximo ao Centro Pokémon Regional', 250000.00),
('Cynthia Shirona', '#00445', 'cynthia@sinnoh.liga.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'champion', 'Campeã', 'Celestic Town', 'Sinnoh', 'Alameda das Ruínas, 12', 'Instituto Histórico de Sinnoh', 680000.00)
ON DUPLICATE KEY UPDATE nome = VALUES(nome);
