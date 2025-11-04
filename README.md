# SGM - API simples (exemplo didático)

Esta versão fornece endpoints PHP muito simples, sem roteador, para uso em sala de aula com alunos iniciantes.

Estrutura (cada arquivo é um endpoint):

- `colaboradores/listar.php`         — lista todos
- `colaboradores/buscar.php?id=1`   — busca por id (use query param `id`)
- `colaboradores/criar.php`         — cria (POST com JSON: `nome`, `nif`, `email`, `senha`)
- `colaboradores/atualizar.php?id=1`— atualiza (POST/PUT com JSON: `nome`, `nif`, `email`, `senha` opcional)
- `colaboradores/deletar.php?id=1`  — deleta (use query param `id`)

Observações rápidas

- A conexão com o banco fica em `config/conexao.php`. Ajuste host/usuário/senha conforme seu ambiente.
- O código de operações usa `controllers/ColaboradorController.php` para manter a lógica simples e reutilizável.
- Todas as respostas são JSON e os endpoints definem `Content-Type: application/json`.

Testando localmente (exemplo com PHP embutido — PowerShell):

```powershell
php -S localhost:8000 -t .
```

Exemplos com curl

Listar:
```bash
curl -s http://localhost:8000/colaboradores/listar.php | jq
```

Buscar por id:
```bash
curl -s http://localhost:8000/colaboradores/buscar.php?id=1 | jq
```

Criar:
```bash
curl -s -X POST http://localhost:8000/colaboradores/criar.php \
  -H 'Content-Type: application/json' \
  -d '{"nome":"João","nif":"123","email":"j@exemplo.com","senha":"1234"}' | jq
```

Atualizar:
```bash
curl -s -X POST http://localhost:8000/colaboradores/atualizar.php?id=1 \
  -H 'Content-Type: application/json' \
  -d '{"nome":"João 2","nif":"1234","email":"joao2@exemplo.com"}' | jq
```

Deletar:
```bash
curl -s http://localhost:8000/colaboradores/deletar.php?id=1 | jq
```

Nota sobre segurança

Esta aplicação é propositalmente básica para fins didáticos. Antes de usar em produção, adicione validação de entrada, tratamento de erro, autenticação e proteções contra CSRF/SQL injection (a camada PDO já ajuda, mas outros controles são necessários).

Licença: uso educacional.
# SGM - API simples (exemplo didático)

Esta versão converte a aplicação original para uma API mínima sem views. É intencionalmente simples, para uso em aulas introdutórias.

Endpoints (JSON):

- GET  /colaboradores
- GET  /colaboradores/{id}
- POST /colaboradores        (body JSON: {"nome":"...","nif":"...","email":"...","senha":"..."})
- PUT  /colaboradores/{id}   (body JSON: {"nome":"...","nif":"...","email":"...","senha":"opcional"})
- DELETE /colaboradores/{id}

Observações rápidas:
- A conexão com o banco está em `config/conexao.php` (usuário `root` sem senha por padrão). Ajuste conforme necessário.
- O controller principal está em `controllers/ColaboradorController.php`.
- Para testar localmente, use o PHP embutido ou seu servidor Apache/Nginx configurado para apontar o diretório do projeto como raíz.

Exemplos (curl):

Listar:
```bash
curl -s http://localhost/sgm-dev/colaboradores | jq
```

Criar:
```bash
curl -s -X POST http://localhost/sgm-dev/colaboradores \
  -H 'Content-Type: application/json' \
  -d '{"nome":"João","nif":"123","email":"j@exemplo.com","senha":"1234"}' | jq
```

Atualizar:
```bash
curl -s -X PUT http://localhost/sgm-dev/colaboradores/1 \
  -H 'Content-Type: application/json' \
  -d '{"nome":"João 2","nif":"1234","email":"joao2@exemplo.com"}' | jq
```

Deletar:
```bash
curl -s -X DELETE http://localhost/sgm-dev/colaboradores/1 | jq
```

Segurança: Esta aplicação é propositalmente simples. Não implemente em produção sem adicionar validação, autenticação e proteções adicionais.
