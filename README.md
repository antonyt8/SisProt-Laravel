# SisProt Laravel

Migracao do SisProt legado para Laravel 11, com evolucao incremental por RFs.

## Requisitos

- PHP 8.2+
- Composer 2+
- PostgreSQL 14+
- Extensoes PHP: pgsql e pdo_pgsql

## Configuracao rapida

1. Copie o arquivo de ambiente:

```bash
cp .env.example .env
```

2. Ajuste o banco no `.env` (padrao recomendado):

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sisprot_laravel
DB_USERNAME=postgres
DB_PASSWORD=
DB_CHARSET=utf8
```

3. Instale dependencias e inicialize dados:

```bash
composer install
php artisan key:generate
php artisan migrate:fresh --seed
```

4. Suba a aplicacao:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

## Credenciais iniciais

- Email: `admin@sisprot.local`
- Senha: `admin123`

## RFs implementados

- RF-001 a RF-015 (incluindo autenticacao, cadastro/listagem, historico, finalizacao e filtros).
- RF-017, RF-018, RF-019.
- RF-020 (padronizacao de mensagens).
- RF-021 (controle de permissao por perfil).
- RF-022 e RF-030 (indicadores e timeline global).
- RF-024 (exportacao CSV/PDF).
- RF-026 (consulta publica por protocolo).
- RF-028 (trilha de auditoria).

Detalhes de cobertura funcional em [docs/status-implementacao.md](docs/status-implementacao.md).

## Testes

Executar:

```bash
php artisan test
```

Ultima validacao local: **20 testes passando, 0 falhas** (08/04/2026).

## Limpeza aplicada

- Removida a tela padrao nao utilizada do Laravel: `resources/views/welcome.blade.php`.
- Removidos testes boilerplate sem regra de negocio: `tests/Unit/ExampleTest.php` e `tests/Feature/ExampleTest.php`.

## Rotas principais

- Publico:
	- `/` (consulta publica por CPF/protocolo)
	- `/consulta-publica`
- Interno:
	- `/login`
	- `/dashboard`
	- `/processos`
	- `/dashboard/historico`
	- `/admin`
- Saude:
	- `/health`

## Pendencias atuais

- RF-016 (complementar regras finas de edicao por perfil/campo).
- RF-023, RF-025, RF-027 e RF-029.
