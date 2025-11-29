# Docker Laravel Setup

## Estrutura do projeto

```
DockerELaravel/
├── docker-compose.yml  # Configuração do Docker Compose
├── Dockerfile          # Imagem PHP-FPM customizada
├── nginx.conf          # Configuração do Nginx
└── laravel/            # Sua aplicação Laravel (copie aqui)
    ├── app/
    ├── config/
    ├── routes/
    ├── public/
    ├── composer.json
    └── ...
```

## Como usar

### 1. Copie sua aplicação Laravel
Copie os arquivos do seu projeto Laravel para a pasta `laravel/` neste diretório.

### 2. Inicie os containers
```bash
docker-compose up -d
```

### 3. Acesse a aplicação
Abra seu navegador e acesse: `http://localhost:3000`

### 4. Parar os containers
```bash
docker-compose down
```

## Serviços

- **app** (PHP-FPM): Executa a aplicação Laravel
- **webserver** (Nginx): Servidor web na porta 3000
- **db** (MySQL 8.0): Banco de dados

## Portas

- **3000**: Nginx (Laravel)
- **3306**: MySQL (interno, não exposto)

## Variáveis de ambiente

As seguintes variáveis já estão configuradas:
- APP_ENV=local
- APP_DEBUG=true
- DB_CONNECTION=mysql
- DB_HOST=db
- DB_PORT=3306
- DB_DATABASE=laravel
- DB_USERNAME=laravel
- DB_PASSWORD=laravel
