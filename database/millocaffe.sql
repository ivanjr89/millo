CREATE DATABASE IF NOT EXISTS millocaffe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE millocaffe;

DROP TABLE IF EXISTS imagens_site;
DROP TABLE IF EXISTS cardapio;
DROP TABLE IF EXISTS secoes_home;
DROP TABLE IF EXISTS paginas;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE paginas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(80) NOT NULL UNIQUE,
    titulo VARCHAR(180) NOT NULL,
    subtitulo VARCHAR(255) NULL,
    conteudo TEXT NULL,
    imagem_principal VARCHAR(255) NULL,
    status ENUM('ativo','inativo') NOT NULL DEFAULT 'ativo',
    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE secoes_home (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(80) NOT NULL UNIQUE,
    titulo VARCHAR(180) NOT NULL,
    subtitulo VARCHAR(255) NULL,
    conteudo TEXT NULL,
    imagem VARCHAR(255) NULL,
    ordem INT NOT NULL DEFAULT 0,
    ativo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cardapio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    descricao TEXT NULL,
    categoria VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    imagem VARCHAR(255) NULL,
    destaque TINYINT(1) NOT NULL DEFAULT 0,
    ativo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE imagens_site (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(160) NOT NULL,
    arquivo VARCHAR(255) NOT NULL,
    categoria VARCHAR(100) NOT NULL DEFAULT 'galeria',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO usuarios (nome, email, senha) VALUES
('Administrador', 'admin@millocaffe.com.br', '$2y$12$gYhF3LlH9/zN1VQBhDVRpu5F8pzAmuCdlMV3qgoovV8Ii0Jfp0Ada');

INSERT INTO paginas (slug, titulo, subtitulo, conteudo, imagem_principal, status) VALUES
('home', 'Millo Caffè', 'Café italiano premium para momentos memoráveis.', 'Uma experiência sofisticada, feita com grãos selecionados, preparo preciso e hospitalidade italiana.', 'assets/img/default.jpg', 'ativo'),
('quem-somos', 'Quem Somos', 'Tradição italiana, alma contemporânea.', 'A Millo Caffè nasceu para unir cafés especiais, ambiente elegante e atendimento acolhedor. Nossa curadoria valoriza grãos nobres, métodos cuidadosos e receitas artesanais para transformar cada pausa em um ritual de prazer.', 'assets/img/default.jpg', 'ativo'),
('contato', 'Contato', 'Estamos prontos para receber você.', 'Fale conosco para reservas, eventos, encomendas especiais ou para saber mais sobre a experiência Millo Caffè.', 'assets/img/default.jpg', 'ativo');

INSERT INTO secoes_home (chave, titulo, subtitulo, conteudo, imagem, ordem, ativo) VALUES
('hero', 'Millo Caffè', 'Café italiano premium para momentos memoráveis.', 'Um convite para saborear a elegância de um espresso perfeito em um ambiente moderno e acolhedor.', 'assets/img/default.jpg', 1, 1),
('nossa_essencia', 'Tradição, aroma e presença', 'A alma italiana em cada detalhe.', 'Selecionamos grãos de origem nobre e preparamos cada bebida com precisão, criando uma experiência premium do primeiro aroma ao último gole.', 'assets/img/default.jpg', 2, 1),
('feitos_para_voce', 'Favoritos da casa', 'Bebidas e delícias preparadas para tornar cada pausa mais especial.', 'Receitas assinadas, ingredientes selecionados e finalização impecável para diferentes momentos do dia.', 'assets/img/default.jpg', 3, 1),
('ambiente', 'Elegância em cada detalhe', 'Um espaço premium para pausar, encontrar e celebrar.', 'Design contemporâneo, iluminação acolhedora e atmosfera sofisticada para cafés rápidos, encontros e tardes sem pressa.', 'assets/img/default.jpg', 4, 1);

INSERT INTO cardapio (nome, descricao, categoria, preco, imagem, destaque, ativo) VALUES
('Espresso Millo', 'Espresso encorpado, crema persistente e notas de chocolate amargo.', 'Cafés', 12.00, 'assets/img/default.jpg', 1, 1),
('Cappuccino Dourado', 'Espresso intenso, leite vaporizado e finalização cremosa com toque de cacau.', 'Cafés', 18.00, 'assets/img/default.jpg', 1, 1),
('Latte Freddo', 'Café gelado premium com textura leve e finalização elegante.', 'Bebidas Geladas', 21.00, 'assets/img/default.jpg', 0, 1),
('Cornetto Italiano', 'Massa leve e amanteigada com recheio delicado de creme.', 'Doces', 19.00, 'assets/img/default.jpg', 1, 1),
('Tiramisù Millo', 'Camadas de mascarpone, café e cacau em versão exclusiva da casa.', 'Doces', 28.00, 'assets/img/default.jpg', 0, 1),
('Focaccia Caprese', 'Focaccia artesanal com tomate, mozzarella e manjericão fresco.', 'Salgados', 32.00, 'assets/img/default.jpg', 0, 1);

INSERT INTO imagens_site (titulo, arquivo, categoria) VALUES
('Café premium', 'assets/img/default.jpg', 'galeria'),
('Ambiente Millo', 'assets/img/default.jpg', 'galeria'),
('Detalhe espresso', 'assets/img/default.jpg', 'galeria'),
('Mesa italiana', 'assets/img/default.jpg', 'galeria');
