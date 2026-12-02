# Site Tábata Andrade — Proteção Veicular

Landing pessoal da consultora **Tábata Andrade** (Universo AGV). PHP + CSS + JS puro.

## Como abrir (local)

### Opção A — PHP embutido (XAMPP)

```powershell
& "C:\xampp\php\php.exe" -S localhost:8090 -t "C:\Users\Ricardo\Desktop\tabata-protecao-veicular"
```

Depois abra: http://localhost:8090

### Opção B — XAMPP Apache

1. Copie/aponte a pasta para `C:\xampp\htdocs\tabata-protecao-veicular`
2. Inicie Apache no XAMPP Control Panel
3. Abra: http://localhost/tabata-protecao-veicular/

### Opção C — Docker

```powershell
docker build -t tabata-site .
docker run --rm -p 8090:10000 -e PORT=10000 tabata-site
```

Abra: http://localhost:8090

## Deploy no Render (obrigatório: Docker)

Este projeto **não** usa Node/`yarn`. O start command `php -S …` só funciona dentro da imagem Docker.

### Serviço novo

1. [Dashboard Render](https://dashboard.render.com/) → **New** → **Web Service**
2. Conecte o repo `Ricardo-Santos-Tostas/tabata-protecao-veicular`
3. **Language / Runtime: Docker** (não Native / Node)
4. Deixe o Dockerfile na raiz (`./Dockerfile`); não configure Build Command nem Start Command Node
5. Deploy

O `render.yaml` na raiz já declara `runtime: docker`. Se o Blueprint for aplicado, o serviço nasce como Docker.

### Se o serviço atual já foi criado como Node

No serviço que falhou (`php: command not found`):

1. **Settings** → mude o runtime para **Docker**, **ou**
2. Delete o serviço Node e crie um **novo Web Service** com **Runtime: Docker** apontando para o mesmo repo

Não use Build Command `yarn` / Start Command `php -S` em runtime Native/Node.

## Contatos

- WhatsApp: https://wa.me/5571996153773
- Instagram: https://www.instagram.com/ftabata094/

## Estrutura

```
tabata-protecao-veicular/
  index.php
  includes/config.php
  assets/
  Dockerfile
  render.yaml
  README.md
```
