# Millo Caffè

Mini CMS em PHP + MySQL para a cafeteria premium italiana Millo Caffè. O projeto funciona no XAMPP e permite editar páginas, textos, seções da home, imagens e produtos do cardápio por um painel administrativo simples.

## Requisitos

- PHP 8 ou superior
- MySQL ou MariaDB
- XAMPP

## Instalação no XAMPP

1. Copie a pasta do projeto para `htdocs/millocaffe`.
2. Abra o XAMPP e inicie Apache e MySQL.
3. Acesse `http://localhost/phpmyadmin`.
4. Importe o arquivo `database/millocaffe.sql`.
5. Confira as credenciais do banco em `config/database.php`.
6. Acesse o site em `http://localhost/millocaffe`.

## Painel administrativo

Acesse:

`http://localhost/millocaffe/admin/login.php`

Usuário inicial:

- Email: `admin@millocaffe.com.br`
- Senha: `admin123`

A senha inicial está salva no banco com hash compatível com `password_hash` e validada com `password_verify`.

## Como editar o site

- Em `Páginas e Home`, edite Home, Quem Somos e Contato.
- Na mesma tela, altere as seções da Home: hero, Nossa Essência, Feitos para você e Ambiente.
- Em `Imagens`, envie arquivos para a biblioteca e copie o caminho exibido para usar nas seções.
- Em `Cardápio`, cadastre produtos, preço, categoria, imagem, destaque e status.
- Produtos marcados como destaque aparecem na Home.
- Imagens da categoria `galeria` aparecem na seção Instagram.

## Uploads

O sistema aceita apenas `jpg`, `jpeg`, `png` e `webp`, com limite de 5MB por arquivo. Os uploads são salvos em `assets/uploads`.

## Configuração

Se o projeto estiver em outra pasta, ajuste `APP_URL` em `config/app.php`. Para outro usuário ou senha de banco, ajuste `config/database.php`.
