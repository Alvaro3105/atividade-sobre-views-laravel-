# 📚 Introdução ao Laravel: Rotas e Blade Templates

Este repositório contém uma atividade prática focada no aprendizado do motor de templates **Blade** e no sistema de **Rotas** do framework PHP Laravel.

## 🚀 O que foi praticado

Neste pequeno projeto, apliquei os seguintes conceitos:

* **Roteamento Básico:** Criação de rotas `GET` no arquivo `web.php` retornando views.
* **Passagem de Dados:** Envio de variáveis e arrays das rotas para as views utilizando arrays associativos e a função `compact()`.
* **Herança de Layouts (Blade):** Criação de um template mestre (`layout.blade.php`) com áreas dinâmicas (`@yield`) para padronizar a estrutura HTML da aplicação.
* **Diretivas do Blade:** * Uso de `@extends` e `@section` nas views filhas (`perfil`, `tarefas`, `layout2`).
  * Exibição de variáveis com `{{ $variavel }}`.
  * Estruturas de repetição com `@foreach`.
  * Estruturas condicionais com `@if` e `@else`.
* **Variáveis de Loop:** Utilização da propriedade `$loop->first` do Blade para identificar e destacar a primeira iteração de um array (aplicado na lista de tarefas).

## 📁 Estrutura de Arquivos Principal

* `routes/web.php`: Arquivo onde as rotas `/perfil`, `/tarefas` e `/layout` foram definidas.
* `resources/views/layout.blade.php`: Template base contendo a estrutura HTML (head, body) e os blocos dinâmicos.
* `resources/views/perfil.blade.php`: View que exibe o nome de usuário passado pela rota.
* `resources/views/tarefas.blade.php`: View que lista um array de tarefas, destacando condicionalmente a primeira da lista.
* `resources/views/layout2.blade.php`: View de teste para injeção de conteúdo em uma sessão específica (`conteudo`).
