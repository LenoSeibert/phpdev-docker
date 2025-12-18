# Ambiente de Desenvolvimento PHP com Docker

Ambiente completo de desenvolvimento PHP usando Docker, Docker Compose, Apache, MariaDB e phpMyAdmin.

## Stack

- PHP 8.2 com Apache
- MariaDB 11.2
- phpMyAdmin
- Composer

## Estrutura do Projeto

```
phpdev/
├── src/                  # Código fonte PHP
│   └── index.php        # Página de exemplo
├── Dockerfile           # Imagem customizada PHP
├── docker-compose.yml   # Configuração dos containers
├── php.ini             # Configurações PHP
└── .dockerignore       # Arquivos ignorados no build
```

## Extensões PHP Incluídas

- PDO
- PDO MySQL
- MySQLi
- GD (manipulação de imagens)
- ZIP
- MBString

## Como Usar

### Iniciar o ambiente

```bash
docker-compose up -d
```

### Parar o ambiente

```bash
docker-compose down
```

### Reconstruir as imagens

```bash
docker-compose up -d --build
```

### Ver logs

```bash
docker-compose logs -f
```

## Acessos

- **Aplicação PHP:** http://localhost:8080
- **phpMyAdmin:** http://localhost:8081

## Credenciais do Banco de Dados

### Usuário Aplicação
- Host: `mariadb`
- Database: `phpdev_db`
- Usuário: `phpdev_user`
- Senha: `phpdev_password`

### Root
- Usuário: `root`
- Senha: `root_password`

## Usando o Composer

```bash
docker-compose exec php composer install
docker-compose exec php composer require nome/pacote
```

## Executar Comandos PHP

```bash
docker-compose exec php php arquivo.php
```

## Acessar o Container

```bash
docker-compose exec php bash
```

## Volumes

Os dados do MariaDB são persistidos no volume `mariadb_data`. Para remover completamente:

```bash
docker-compose down -v
```

## Desenvolvimento

Coloque seus arquivos PHP na pasta `src/`. As alterações são refletidas imediatamente devido ao volume montado.

## Notas

- O ambiente está configurado para **desenvolvimento**, com display de erros habilitado
- A timezone está configurada para `America/Sao_Paulo` (pode ser alterada em `php.ini`)
- O Opcache está desabilitado para facilitar o desenvolvimento
