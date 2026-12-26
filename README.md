# API de Tarefas — PHP

![Capa do projeto](capa.svg)


> Projeto de portfólio de **Bruno Henrique da Silva Magalhães** ([@BrunoxDev](https://github.com/BrunoxDev)), criado em **25/12/2026**.
> Skill: **PHP** · Nível: **Intermediário**

## O que é
API REST em PHP puro que gerencia tarefas em JSON: listar, criar, concluir e excluir, com respostas HTTP adequadas e persistência em arquivo.

## Como rodar
```bash
php -S localhost:8000 api.php
curl http://localhost:8000/tarefas
curl -X POST http://localhost:8000/tarefas -H 'Content-Type: application/json' -d '{"titulo":"Estudar PHP"}'
```

## O que este projeto demonstra
- Roteamento manual por método + caminho
- JSON de entrada/saída e códigos HTTP (200/201/404)
- Persistência simples em arquivo com lock

## Autor
Bruno Henrique da Silva Magalhães — professor de Robótica Educacional e desenvolvedor Front-end, Back-end e Mobile, Guarulhos/SP.
