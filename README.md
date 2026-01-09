# 🛠️ Estudo de Autenticação Personalizada (Manual)

O objetivo deste módulo foi desmistificar a "mágica" dos pacotes prontos, construindo um sistema de autenticação completo **do zero**, utilizando apenas os recursos nativos do framework Laravel.

## 🚀 O que foi abordado

Aqui toda a lógica foi implementada manualmente:

- **Arquitetura MVC:** Criação manual de *Migrations*, *Models* e *Controllers* (`AuthController`) para gerenciar o acesso.
- **Fluxo de Autenticação:** Lógica de Login e Logout construída passo a passo.
- **Blade Components:** Utilização de componentes para criar layouts reaproveitáveis e limpos.
- **Registro de Usuários:**
  - Validação robusta de formulários.
  - Envio de **e-mail de confirmação** de conta.
  - Verificação de registro via token.
- **Gestão de Perfil:**
  - Página de perfil do usuário.
  - Alteração de senha.
  - **Exclusão de conta** (Soft delete ou Hard delete).
- **Recuperação de Senha Manual:** Implementação das 3 etapas (Solicitação, Email com Link, Redefinição) sem depender do *scaffolding* padrão.

## 🛠️ Tecnologias Utilizadas

- **PHP 8.x**
- **Laravel 11**
- **Blade Components** (Foco em reutilização de UI)
- **Mailtrap/Log** (Para teste de envio de e-mails)
- **MySQL/SQLite**
