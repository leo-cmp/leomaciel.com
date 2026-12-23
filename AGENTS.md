# Diretrizes do Projeto — leomaciel.com

## Deploy em Produção

O push para `origin/main` **não** publica automaticamente no servidor. Sempre que publicar alterações neste repositório, após o `git push origin main`, execute também o pull no servidor via SSH:

```bash
ssh hostgator 'git -C ~/repositories/leomaciel.com pull origin main'
```

Após o pull, valide que a alteração refletiu em `https://leomaciel.com` (ou na rota alterada, ex.: `https://leomaciel.com/curriculo/`).

## Controle de Acesso do Currículo (`/curriculo`)

- O acesso ao currículo não utiliza mais Evolution API.
- O visitante informa nome e WhatsApp (salvos no cookie `curriculo_visitor` e registrados em `sessions.php`) e é redirecionado ao WhatsApp do proprietário com mensagem pré-definida para solicitar o código.
- Códigos aceitos em `public_html/curriculo/process_access.php` (todos de 6 caracteres):
  - **Código diário genérico** (`getDailyAccessCode()` em `config.php`, timezone `America/Sao_Paulo`): `[Dia da semana PT-BR: D,S,T,Q,Q,S,S]` + `[Ano 2 dígitos]` + `[Inicial do mês PT-BR]` + `[Dia 2 dígitos]` (ex.: `Q26D23`).
  - **Hash da rota / Easter Egg do console** (`ROUTE_HASH`).
  - **Código mestre** (`MASTER_CODE`, definido em `.env` ou fallback em `config.php`).
