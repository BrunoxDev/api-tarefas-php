# API de Tarefas — PHP

![Capa do projeto](capa.svg)


> Projeto que desenvolvi para o meu portfólio — sou o **Bruno Henrique da Silva Magalhães** ([@BrunoxDev](https://github.com/BrunoxDev)).
> Skill: **PHP** · Nível: **Intermediário**

## O que é
API REST em PHP puro que gerencia tarefas em JSON: listar, criar, concluir e excluir, com respostas HTTP adequadas e persistência em arquivo.

## Como rodar
```bash
php -S localhost:8000 api.php
curl http://localhost:8000/tarefas
curl -X POST http://localhost:8000/tarefas -H 'Content-Type: application/json' -d '{"titulo":"Estudar PHP"}'
```


## Autor
Eu, Bruno Henrique da Silva Magalhães — professor de Robótica Educacional e desenvolvedor, de Guarulhos/SP.

## Habilidades desenvolvidas

Neste projeto, desenvolvi e pratiquei:

- API REST em PHP puro
- Roteamento por método HTTP e caminho
- Persistência em arquivo JSON com lock
